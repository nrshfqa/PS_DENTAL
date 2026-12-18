<?php
session_start();
include ('db_connect.php');


// Set the timezone to Malaysia
date_default_timezone_set('Asia/Kuala_Lumpur');

// Check if the admin is logged in, otherwise redirect to login page
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch admin information from the database
$admin_id = $_SESSION['admin_id'];
$sql = "SELECT * FROM admin WHERE admin_id = ?";
$stmt = $database->prepare($sql);
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $admin = $result->fetch_assoc();
} else {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Handle appointment actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && isset($_POST['appointment_id'])) {
        $appointment_id = $_POST['appointment_id'];
        $action = $_POST['action'];
        $status = '';
        $notification = ''; // Initialize the notification message

        // Fetch the current dentist_id for the appointment
        $fetch_dentist_sql = "SELECT dentist_id FROM appointments WHERE appointment_id = ?";
        $stmt_fetch_dentist = $database->prepare($fetch_dentist_sql);
        $stmt_fetch_dentist->bind_param("i", $appointment_id);
        $stmt_fetch_dentist->execute();
        $stmt_fetch_dentist->bind_result($dentist_id);
        $stmt_fetch_dentist->fetch();
        $stmt_fetch_dentist->close();

        // Check if dentist_id is NULL (only for 'accept' action)
        if ($action == 'accept' && $dentist_id == NULL) {
                // Set an error message to be displayed after redirection
                $_SESSION['notification'] = "Please select the dentist.";
            }
             else {
            // Proceed with updating the status
            if ($action == 'accept') {
                $status = 'Scheduled';
            } elseif ($action == 'reject') {
                $status = 'Cancelled';
            }

            // Update appointment status
            $update_sql = "UPDATE appointments SET status = ? WHERE appointment_id = ?";
            $stmt_update = $database->prepare($update_sql);
            $stmt_update->bind_param("si", $status, $appointment_id);
            if ($stmt_update->execute()) {
                // Fetch appointment details for notification
                $fetch_sql = "SELECT a.appointment_date, a.appointment_time, u.user_id 

                              FROM appointments a
                              JOIN users u ON a.user_id = u.user_id
                              WHERE a.appointment_id = ?";
                $stmt_fetch = $database->prepare($fetch_sql);
                $stmt_fetch->bind_param("i", $appointment_id);
                $stmt_fetch->execute();
                $stmt_fetch->bind_result($appointment_date, $appointment_time, $user_id);
                $stmt_fetch->fetch();
                $stmt_fetch->close();

             
             // Handle accept action
                if ($action == 'accept') {
                    // Update appointment status to 'Scheduled'
                    $update_sql = "UPDATE appointments SET status = 'Scheduled' WHERE appointment_id = ?";
                    $stmt_update = $database->prepare($update_sql);
                    $stmt_update->bind_param("i", $appointment_id);
                    $stmt_update->execute();
                    $stmt_update->close();

                    // Insert notification for accepted appointment
                    $notification_message = "Your appointment on $appointment_date at $appointment_time is accepted and scheduled.";
                }
                // Handle reject action
                elseif ($action == 'reject') {
                    // Update appointment status to 'Rejected'
                    $update_sql = "UPDATE appointments SET status = 'Cancelled' WHERE appointment_id = ?";
                    $stmt_update = $database->prepare($update_sql);
                    $stmt_update->bind_param("i", $appointment_id);
                    $stmt_update->execute();
                    $stmt_update->close();

                    // Insert notification for rejected appointment
                    $notification_message = "Your appointment request on $appointment_date at $appointment_time is rejected. Please choose another date.";
                }



                // Handle reject action
                elseif ($action == 'reject') {
                    // Update appointment status to 'Rejected'
                    $update_sql = "UPDATE appointments SET status = 'Cancelled' WHERE appointment_id = ?";
                    $stmt_update = $database->prepare($update_sql);
                    $stmt_update->bind_param("i", $appointment_id);
                    $stmt_update->execute();
                    $stmt_update->close();

                    // Insert notification for rejected appointment
                    $notification_message = "Your appointment request on $appointment_date at $appointment_time is rejected. Please choose another date.";
                }

                // Insert notification to the patient
                $insert_notification_sql = "INSERT INTO notifications (user_id, appointment_id, message, created_at) 
                                            VALUES (?, ?, ?, CURRENT_TIME())";
                $stmt_notification = $database->prepare($insert_notification_sql);
                $stmt_notification->bind_param("iis", $user_id, $appointment_id, $notification_message);

                // Check if the notification was inserted successfully
                if ($stmt_notification->execute()) {
                    // Set a success message to be displayed after redirection
                    $_SESSION['notification'] = "Successfully updated.";
                } else {
                    // Set an error message to be displayed after redirection
                    $_SESSION['notification'] = "Error sending notification.";
                }
            } else {
                // Set error message for status update failure
                $_SESSION['notification'] = "Error updating appointment status.";
            }
        }

        // Redirect to refresh the page and display the notification
        header("Location: admin_appointment.php");
        exit();
    }
}





    // Update dentist selection (this runs when the admin chooses a dentist in the modal)
    if (isset($_POST['appointment_id']) && isset($_POST['dentist_id'])) {
        $appointment_id = $_POST['appointment_id'];
        $dentist_id = $_POST['dentist_id'];

        // Update the dentist_id in the appointments table
        $update_dentist_sql = "UPDATE appointments SET dentist_id = ? WHERE appointment_id = ?";
        $stmt_update_dentist = $database ->prepare($update_dentist_sql);
        $stmt_update_dentist->bind_param("ii", $dentist_id, $appointment_id);
        $stmt_update_dentist->execute();

        // After updating the dentist, redirect to refresh the page and show the updated info
        header("Location: admin_appointment.php");
        exit();
    }


  

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 5;
$offset = ($page - 1) * $limit;

// Fetch pending appointments with pagination
$appointments_sql = "SELECT u.full_name AS patient_name, d.full_name AS dentist_name,
                            a.service_name, a.appointment_date, a.appointment_time, a.appointment_id, a.dentist_id
                     FROM appointments a
                     LEFT JOIN users u ON a.user_id = u.user_id
                     LEFT JOIN dentists d ON a.dentist_id = d.dentist_id
                     WHERE a.status = 'Pending'
                     ORDER BY a.appointment_date ASC, a.appointment_time ASC
                     LIMIT ? OFFSET ?";

$stmt_appointments = $database->prepare($appointments_sql);
$stmt_appointments->bind_param("ii", $limit, $offset);
$stmt_appointments->execute();
$appointments_result = $stmt_appointments->get_result();

// Get the total number of pending appointments
$total_appointments_sql = "SELECT COUNT(*) AS total FROM appointments WHERE status = 'Pending'";
$total_result = $database->query($total_appointments_sql);
$total_appointments = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_appointments / $limit);

// Fetch dentists for the dropdown list
$dentists_sql = "SELECT dentist_id, full_name FROM dentists WHERE full_name LIKE '%Dr.%'";
$stmt_dentists = $database->prepare($dentists_sql);
$stmt_dentists->execute();
$dentists_result = $stmt_dentists->get_result();
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="css/admin_appointment.css">
</head>
<body>


 
<div class="sidebar">
    <img src="img/gmbr.png" alt="PS Dental Logo" class="logo">

    <ul>
        <li><a href="admin_dashboard.php " ><i class="fas fa-home "></i>  Home</a></li>
        <li><a href="admin_user.php" ><i class="fas fa-user "></i>  User</a></li>
        <li><a href="admin_appointment.php" class="active"><i class="fas fa-calendar "></i>  Appointment</a></li>
        <li><a href="admin_feedback.php"><i class="fas fa-comments "></i>  Feedback</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i></i>Logout</a></li>
</div>



<div class="main">
    <div class="header">
        <h1>Appointments</h1>
        <p>Today's Date: <?php echo date("Y-m-d"); ?></p>
    </div>
    </div>

    <?php if (!empty($_SESSION['notification'])): ?>
    <div class="notification alert alert-warning" >
        <span><?php echo htmlspecialchars($_SESSION['notification']); ?></span>
        <button class="close-btn" id="close-notification">&times;</button>
    </div>
    <?php unset($_SESSION['notification']); ?>
<?php endif; ?>

    
 
    <div class="section">
        <h2>Pending Appointments</h2>
        <table class="table-container">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Patient Name</th>
                    <th>Treatment</th>
                    <th>Doctor</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($appointments_result->num_rows > 0): ?>
                    <?php 
                        $counter = 1; // Initialize counter
                        while ($appointment = $appointments_result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $counter++; ?></td>
                                <td><?php echo htmlspecialchars($appointment['patient_name']); ?></td>
                                <td><?php echo htmlspecialchars($appointment['service_name']); ?></td>
                                <td><?php echo htmlspecialchars($appointment['dentist_name'] ?? 'Not Assigned'); ?></td>
                                <td><?php echo htmlspecialchars($appointment['appointment_date']); ?></td>
                                <td><?php echo htmlspecialchars($appointment['appointment_time']); ?></td>
                                <td>
                                    <form method="POST" action="" style="display:inline;">
                                        <input type="hidden" name="appointment_id" value="<?php echo $appointment['appointment_id']; ?>">
                                        <button type="submit" name="action" value="accept" class="btn btn-success btn-sm">Accept</button>
                                    </form>
                                    <form method="POST" action="" style="display:inline;">
                                        <input type="hidden" name="appointment_id" value="<?php echo $appointment['appointment_id']; ?>">
                                        <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm">Reject</button>
                                    </form>
                                    
                                <td>
                                    <!-- Edit button to trigger modal -->
                                    <button class="btn btn-info btn-sm" data-toggle="modal" data-target="#editDoctorModal<?php echo $appointment['appointment_id']; ?>">Edit</button>
                                </td>
                            </tr>

                            <!-- Modal for editing dentist -->
                            <div class="modal fade" id="editDoctorModal<?php echo $appointment['appointment_id']; ?>" tabindex="-1" role="dialog" aria-labelledby="editDoctorModalLabel<?php echo $appointment['appointment_id']; ?>" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="editDoctorModalLabel<?php echo $appointment['appointment_id']; ?>">Select a Dentist</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <form method="post" action="">
                                                <input type="hidden" name="appointment_id" value="<?php echo $appointment['appointment_id']; ?>">
                                                <div class="form-group">
                                                    <label for="dentist">Choose a dentist:</label>
                                                    <select class="form-control" name="dentist_id" required>
                                                        <?php 
                                                            $dentists_result->data_seek(0); // Reset pointer to first row
                                                            while ($dentist = $dentists_result->fetch_assoc()): 
                                                        ?>
                                                            <option value="<?php echo $dentist['dentist_id']; ?>"
                                                                <?php echo ($appointment['dentist_id'] == $dentist['dentist_id']) ? 'selected' : ''; ?>>
                                                                <?php echo htmlspecialchars($dentist['full_name']); ?>
                                                            </option>
                                                        <?php endwhile; ?>
                                                    </select>
                                                </div>
                                                <button type="submit" class="btn btn-primary">Save</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center">No pending appointments</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    

    <!-- Pagination -->
    <div class="pagination">
        <?php if ($page > 1): ?>
            <a href="admin_appointment.php?page=<?php echo $page - 1; ?>">Previous</a>
        <?php else: ?>
            <a href="javascript:void(0);" class="btn btn-secondary btn-sm disabled">Previous</a>
        <?php endif; ?>
        
        <?php if ($page < $total_pages): ?>
            <a href="admin_appointment.php?page=<?php echo $page + 1; ?>">Next</a>
        <?php else: ?>
            <a href="javascript:void(0);" class="btn btn-secondary btn-sm disabled">Next</a>
        <?php endif; ?>
        <span>Page <?php echo $page; ?> of <?php echo $total_pages; ?></span>
    </div>
</div>

<script>

// Check if the notification element exists
if (document.querySelector('.notification')) {
    const notification = document.querySelector('.notification');
    const closeButton = document.getElementById('close-notification');

    // Show the notification with a fade-in effect
    notification.classList.add('show');

    // Automatically hide the notification after 5 seconds
    setTimeout(function () {
        notification.classList.remove('show');
    }, 5000);

    // Close the notification when the close button is clicked
    closeButton.addEventListener('click', function () {
        notification.classList.remove('show');
    });
}



</script>

<?php
include 'admin-calendar.php'; // Include your calendar file
?>

</body>
</html>