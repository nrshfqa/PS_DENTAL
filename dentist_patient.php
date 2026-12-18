<?php
session_start();
include ('db_connect.php'); // Include your database connection file

// Set the timezone to Malaysia
date_default_timezone_set('Asia/Kuala_Lumpur'); // Set the timezone to Malaysia time

// Check if the dentist is logged in, otherwise redirect to login page
if (!isset($_SESSION['dentist_id'])) {
    header("Location: login.php");
    exit();
}


// Fetch dentist information from the database
$dentist_id = $_SESSION['dentist_id'];
$sql = "SELECT dentists.dentist_id, users.full_name, dentists.specialization, dentists.phone_number, users.email AS dentist_email 
FROM dentists JOIN users ON dentists.user_id = users.user_id  WHERE dentist_id = ?";
$stmt = $database->prepare($sql);
$stmt->bind_param("i", $dentist_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $dentist = $result->fetch_assoc();
} else {
    // If dentist doesn't exist, logout and redirect to login
    session_destroy();
    header("Location: login.php");
    exit();
}


// For add dental records (Scheduled patients)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['comment']) && isset($_POST['appointment_id'])) {
    $comment = $_POST['comment'];
    $appointment_id = $_POST['appointment_id'];

    // Update the record with the new comment
    $sql_update = "UPDATE appointments SET records = ?, status = 'Completed' WHERE appointment_id = ?";
    $stmt_update = $database->prepare($sql_update);
    $stmt_update->bind_param("si", $comment, $appointment_id);
    $stmt_update->execute();

    if ($stmt_update->affected_rows > 0) {
        // Successfully updated the comment
        echo "Record saved successfully.";
    } else {
        // Error occurred
        echo "Error saving record.";
    }
}

// Pagination for Scheduled Patients
$limit = 10; // Number of records per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;




// Fetch scheduled patients for the current page
$sql_patients = "SELECT u.full_name AS patient_name, 
                        a.service_name AS treatment, 
                        a.appointment_date, 
                        a.appointment_time, 
                        a.records, 
                        a.appointment_id 
                 FROM appointments a
                 LEFT JOIN users u ON a.user_id = u.user_id
                 WHERE a.dentist_id = ? AND a.status = 'Scheduled'
                 LIMIT ?, ?";
$stmt_patients = $database->prepare($sql_patients);
$stmt_patients->bind_param("iii", $dentist_id, $offset, $limit);
$stmt_patients->execute();
$result_patients = $stmt_patients->get_result();

// Pagination for History Patients
$limit_history = 20; // Number of records per page
$page_history = isset($_GET['page_history']) ? (int)$_GET['page_history'] : 1;
$offset_history = ($page_history - 1) * $limit_history;

// Handle search functionality for history patients
$search = isset($_GET['search']) ? '%' . $_GET['search'] . '%' : '%';

// Fetch history patients for the current page based on search
$sql_history_patients = "SELECT u.full_name AS patient_name, 
                                a.service_name AS treatment, 
                                a.appointment_date, 
                                a.appointment_time, 
                                a.records, 
                                a.appointment_id 
                         FROM appointments a
                         LEFT JOIN users u ON a.user_id = u.user_id
                         WHERE a.dentist_id = ? AND a.status = 'Completed' 
                         AND (u.full_name LIKE ? OR a.service_name LIKE ?)
                         LIMIT ?, ?";
$stmt_history_patients = $database->prepare($sql_history_patients);
$stmt_history_patients->bind_param("ssiii", $dentist_id, $search, $search, $offset_history, $limit_history);
$stmt_history_patients->execute();
$result_history_patients = $stmt_history_patients->get_result();


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dentist Dashboard</title>
    <link rel="stylesheet" href="css/dentist_patient.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
     
</head>
<body>


<div class="main">
    <div class="header">
        <h1>Welcome,  <?php echo htmlspecialchars($dentist['full_name']); ?></h1>
        <p>Today's Date: <?php echo date("Y-m-d"); ?></p>
    </div>

    <div class="sidebar">
    <img src="img/gmbr.png" alt="PS Dental Logo" class="logo">
    <ul>
        <li><a href="dentist_dashboard.php"><i class="fas fa-home"></i> Home</a></li>
        <!-- Dropdown for My Patients -->
        <li class="dropdown">
            <a href="javascript:void(0)" class="dropdown-toggle">
                <i class="fas fa-user"></i> My Patients
            </a>
            <ul class="dropdown-menu">
                <li><a href="dentist_patient.php" class="active">Patient Info</a></li>
                <li><a href="dentist_feedback.php">Feedback</a></li>
            </ul>
        </li>
        <li><a href="dentist_appointment.php"><i class="fas fa-calendar"></i> My Appointments</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>


    

    <div class="section">
        <h2>Scheduled Patients</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Patient Name</th>
                    <th>Treatment</th>
                    <th>Date & Time</th>
                    <th>Dental Records</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result_patients->num_rows > 0) { 
                    while ($row = $result_patients->fetch_assoc()) { ?>
                    <tr id="row-<?php echo $row['appointment_id']; ?>">
                        <td><?php echo htmlspecialchars($row['patient_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['treatment']); ?></td>
                        <td><?php echo htmlspecialchars($row['appointment_date'] . ' ' . $row['appointment_time']); ?></td>
                        <td>
                        <form action="javascript:void(0);" method="POST" onsubmit="saveComment(<?php echo $row['appointment_id']; ?>, document.getElementById('comment-<?php echo $row['appointment_id']; ?>').value)">
                            <textarea id="comment-<?php echo $row['appointment_id']; ?>" name="comment" placeholder="Add comment" required></textarea>
                            <button type="submit" class="upload-button">Save</button>
                            <input type="hidden" name="appointment_id" value="<?php echo $row['appointment_id']; ?>">
                        </form>

                        </td>
                    </tr>
                    <?php } 
                } else { ?>
                <tr>
                    <td colspan="4">No scheduled patients found.</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <!-- Pagination for Scheduled Patients -->
        <div class="pagination">
            <?php
            // Get the total number of pages for scheduled patients
            $sql_total = "SELECT COUNT(*) AS total FROM appointments WHERE dentist_id = ? AND status = 'Scheduled'";
            $stmt_total = $database->prepare($sql_total);
            $stmt_total->bind_param("i", $dentist_id);
            $stmt_total->execute();
            $result_total = $stmt_total->get_result();
            $total_rows = $result_total->fetch_assoc()['total'];
            $total_pages = ceil($total_rows / $limit);
            ?>
            <a href="?page=<?php echo max(1, $page - 1); ?>" class="prev">Previous</a>
            <a href="?page=<?php echo min($total_pages, $page + 1); ?>" class="next">Next</a>
        </div>
    </div>

    <div class="section2">
        <h2>History Patients</h2>
        <!-- Search Bar for History Patients -->
        <div class="search-bar">
            <form method="get" action="">
                <input type="text" name="search" placeholder="Search by patient or treatment..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                <button type="submit">Search</button>
            </form>
        </div>

        <table class="table">
            <thead>
                <tr>
                <th>Appointment ID</th>
                    <th>Patient Name</th>
                    <th>Treatment</th>
                    <th>Date & Time</th>
                    <th>Dental Records</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result_history_patients->num_rows > 0) {
                    while ($row = $result_history_patients->fetch_assoc()) { ?>
                    <tr>
                    <td><?php echo htmlspecialchars($row['appointment_id']); ?></td>
                        <td><?php echo htmlspecialchars($row['patient_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['treatment']); ?></td>
                        <td><?php echo htmlspecialchars($row['appointment_date'] . ' ' . $row['appointment_time']); ?></td>
                        <td><?php echo htmlspecialchars($row['records']); ?></td>
                    </tr>
                    <?php } 
                } else { ?>
                <tr>
                    <td colspan="4">No history patients found.</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>


        <!-- Pagination for History Patients -->
        <div class="pagination">
            <?php
            // Get the total number of pages for history patients
            $sql_history_total = "SELECT COUNT(*) AS total FROM appointments JOIN users u  WHERE dentist_id = ? AND status = 'Completed' AND (u.full_name LIKE ? OR service_name LIKE ?)";
            $stmt_history_total = $database->prepare($sql_history_total);
            $stmt_history_total->bind_param("sss", $dentist_id, $search, $search);
            $stmt_history_total->execute();
            $result_history_total = $stmt_history_total->get_result();
            $total_history_rows = $result_history_total->fetch_assoc()['total'];
            $total_history_pages = ceil($total_history_rows / $limit_history);
            ?>
            <a href="?page_history=<?php echo max(1, $page_history - 1); ?>" class="prev">Previous</a>
            <a href="?page_history=<?php echo min($total_history_pages, $page_history + 1); ?>" class="next">Next</a>
        </div>
    </div>
</div>




<script>
// JavaScript to toggle dropdown menu
document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
    toggle.addEventListener('click', function () {
        const dropdown = this.parentElement; // Get the parent <li> of the toggle
        dropdown.classList.toggle('active'); // Toggle the 'active' class
    });
});

</script>


<script> 
// JavaScript for dynamic update to  history patient table
function saveComment(appointmentId, comment) {
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "", true); // Submit to the current page
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    // Send the comment and appointment_id data via POST
    xhr.send("appointment_id=" + appointmentId + "&comment=" + encodeURIComponent(comment));

    xhr.onload = function() {
        if (xhr.status == 200) {
            // Check for success message from PHP
            if (xhr.responseText.includes("Record saved successfully")) {
                alert('Record saved successfully.');
                location.reload(); // Reload the page to reflect changes
            } else {
                alert('Error saving record.');
            }
        } else {
            alert('Request failed.');
        }
    };
}
</script>


</body>
</html>