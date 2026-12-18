<?php
session_start();
include 'db_connect.php'; // Ensure this initializes $database as a valid mysqli object

// Display success notification if feedback was submitted
$feedback_success = isset($_GET['feedback_success']) && $_GET['feedback_success'] == 1;

// Clear feedback success flag from URL after page reload
if ($feedback_success) {
    echo '<script>
        document.addEventListener("DOMContentLoaded", function() {
            showThankYouPopup();
            const currentUrl = new URL(window.location.href);
            currentUrl.searchParams.delete("feedback_success");
            window.history.replaceState({}, document.title, currentUrl);
        });
    </script>';
}

// Display success notification if feedback was submitted
if (isset($_SESSION['feedback_success'])) {
    $feedback_success = true;
    unset($_SESSION['feedback_success']); // Clear the session variable
} else {
    $feedback_success = false;
}

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$filter = $_GET['filter'] ?? 'Upcoming';
$search = $_GET['search'] ?? '';
$current_date = date('Y-m-d');

// Prepare appointments query based on filter
// Prepare appointments query based on filter
if ($filter === 'Past') {
    $sql = "SELECT * FROM appointments 
            WHERE user_id = ? AND appointment_date < ? AND status = 'Completed' 
            ORDER BY appointment_date DESC";
    $stmt_appointments = $database->prepare($sql);
    $stmt_appointments->bind_param("is", $user_id, $current_date);
}
 elseif ($filter === 'Cancelled') {
    $sql = "SELECT * FROM appointments WHERE user_id = ? AND status = 'Cancelled' ORDER BY appointment_date DESC";
    $stmt_appointments = $database->prepare($sql);
    $stmt_appointments->bind_param("i", $user_id);
} elseif ($filter === 'Upcoming') {
    $sql = "SELECT * FROM appointments WHERE user_id = ? AND appointment_date >= ? AND status NOT IN ('Cancelled', 'Completed') ORDER BY appointment_date ASC";
    $stmt_appointments = $database->prepare($sql);
    $stmt_appointments->bind_param("is", $user_id, $current_date);
} else {
    // ✅ Ensure that `$stmt_appointments` is always initialized
    $sql = "SELECT * FROM appointments WHERE user_id = ? ORDER BY appointment_date DESC";
    $stmt_appointments = $database->prepare($sql);
    $stmt_appointments->bind_param("i", $user_id);
}

// Now execute safely
if ($stmt_appointments) {
    $stmt_appointments->execute();
    $appointments = $stmt_appointments->get_result();
} else {
    die("Database query error: " . $database->error);
}


$stmt_appointments->execute();
$appointments = $stmt_appointments->get_result();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'] ?? null;
    $appointment_id = $_POST['appointment_id'] ?? null;
    $rating = $_POST['rating'] ?? null;
    $feedback = $_POST['feedback'] ?? '';

    if ($user_id && $appointment_id && $rating && !empty($feedback)) {
        $sql = "INSERT INTO feedback (appointment_id, user_id, rating, feedback) VALUES (?, ?, ?, ?)";
        $stmt = $database->prepare($sql);
        $stmt->bind_param("iiis", $appointment_id, $user_id, $rating, $feedback);

        if ($stmt->execute()) {
            $redirectFilter = isset($_GET['filter']) ? $_GET['filter'] : 'Completed';
            header("Location: appointment.php?filter=" . urlencode($redirectFilter) . "&feedback_success=1");
            exit();
            

        }
        else {
            echo "Failed to submit feedback. Please try again.";
        }
    } else {
        echo "All fields are required.";
    }
} else {
    echo "Invalid request.";
}

// Auto-cancel expired pending appointments
$current_date = date('Y-m-d');
$cancel_reason = 'System did not proceed.';

$sql_auto_cancel = "UPDATE appointments 
                    SET status = 'Cancelled', cancellation_reason = ? 
                    WHERE status = 'Pending' AND appointment_date < ?";
$stmt_auto_cancel = $database->prepare($sql_auto_cancel);
$stmt_auto_cancel->bind_param("ss", $cancel_reason, $current_date);

if (!$stmt_auto_cancel->execute()) {
    die("Error updating expired appointments: " . $database->error);
}

$current_date = date('Y-m-d');
$cancel_reason = 'System did not approve the reschedule.';

$sql_auto_cancel_rescheduled = "UPDATE appointments 
                                SET status = 'Cancelled', cancellation_reason = ? 
                                WHERE status = 'Pending' 
                                  AND rescheduled_to_date < ?";
$stmt_auto_cancel_rescheduled = $database->prepare($sql_auto_cancel_rescheduled);
$stmt_auto_cancel_rescheduled->bind_param("ss", $cancel_reason, $current_date);

if (!$stmt_auto_cancel_rescheduled->execute()) {
    die("Error auto-cancelling unapproved reschedules: " . $database->error);
}



// Handle Appointment Cancellation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_appointment_id'], $_POST['cancellation_reason'])) {
    $appointment_id = $_POST['cancel_appointment_id'];
    $cancellation_reason = $_POST['cancellation_reason'];

    // Prevent empty cancellation reasons
    if (empty($cancellation_reason)) {
        echo "Cancellation reason cannot be empty.";
    } else {
        // Prepare SQL statement to update the appointment's status to "Cancelled" and store the reason
        $sql_cancel = "UPDATE appointments SET status = 'Cancelled', cancellation_reason = ? WHERE appointment_id = ? AND user_id = ?";
        $stmt_cancel = $database->prepare($sql_cancel);
        $stmt_cancel->bind_param("sii", $cancellation_reason, $appointment_id, $user_id);

        // Execute the cancellation query
        if ($stmt_cancel->execute()) {
            echo "Appointment successfully cancelled.";
            // Redirect or refresh the page after successful cancellation
            header("Location: appointment.php?filter=Upcoming");
            exit();
        } else {
            echo "Error cancelling the appointment. Please try again.";
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reschedule_appointment_id'], $_POST['new_date'], $_POST['new_time'])) {
    $appointment_id = $_POST['reschedule_appointment_id'];
    $new_date = $_POST['new_date'];
    $new_time = $_POST['new_time'];

    // Update the original appointment's status to 'Rescheduled'
    $sql_reschedule = "UPDATE appointments 
                       SET status = 'Rescheduled', rescheduled_to_date = ?, rescheduled_to_time = ? 
                       WHERE appointment_id = ? AND user_id = ?";
    $stmt_reschedule = $database->prepare($sql_reschedule);
    $stmt_reschedule->bind_param("ssii", $new_date, $new_time, $appointment_id, $user_id);

    if ($stmt_reschedule->execute()) {
        echo "Appointment successfully rescheduled!";
        header("Location: appointment.php?filter=Upcoming");
        exit();
    } else {
        echo "Error rescheduling appointment. Please try again.";
    }
}


// Fetch user data
$sql_user = "SELECT email FROM users WHERE user_id = ?";
$stmt_user = $database->prepare($sql_user);
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$user = $stmt_user->get_result()->fetch_assoc();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="css/appointment.css">
    <title>My Appointments</title>

    <script>
        // JavaScript to toggle feedback form
        function toggleFeedbackForm(appointment_id) {
    const form = document.getElementById(`feedback-form-${appointment_id}`);
    if (form) {
        form.style.display = form.style.display === 'block' ? 'none' : 'block';
    }
}


    </script>
 <script>
 function showCancelConfirmation(appointment_id) {
    console.log("Cancel button clicked for Appointment ID:", appointment_id); // Debugging line
    const formHTML = `
        <div id="cancel-modal-${appointment_id}" class="cancel-modal" style="display: flex;">
            <div class="cancel-modal-content">
                <span class="close-modal" onclick="closeCancelForm(${appointment_id})">&times;</span>
                <form action="cancel_appointment.php" method="post">
                    <input type="hidden" name="appointment_id" value="${appointment_id}">
                    <label for="cancellation_reason">Are you sure you want to cancel this appointment?</label>
                    <textarea name="cancellation_reason" placeholder="Enter reason for cancellation" required></textarea>
                    <button type="submit">Confirm Cancellation</button>
                </form>
            </div>
        </div>
    `;
    document.body.insertAdjacentHTML('beforeend', formHTML);
}


function closeCancelForm(appointment_id) {
    const modal = document.getElementById(`cancel-modal-${appointment_id}`);
    modal.remove();  // Close the modal by removing it from the DOM
}

function showRescheduleForm(appointment_id) {
    console.log("Reschedule button clicked for Appointment ID:", appointment_id); // Debugging line
    // Redirect the user to the booking page with the appointment ID
    window.location.href = `reschedule_appointment.php?reschedule=${appointment_id}`;
}


function showFeedbackForm(appointment_id) {
    // Remove any existing modal with the same ID
    const existingModal = document.getElementById(`feedback-modal-${appointment_id}`);
    if (existingModal) existingModal.remove();

    // Create the Bootstrap modal
    const modalHTML = `
        <div class="modal fade" id="feedback-modal-${appointment_id}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
            <div class="modal-content lovely-feedback">
    <form action="submit_feedback.php" method="POST">
        <div class="modal-header">
            <h5 class="modal-title d-flex align-items-center">
                <i class="bi bi-chat-square-heart-fill fs-3 me-2 text-danger"></i> 
                We Hear Your Feedback!
            </h5>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
            <p class="text-center text-muted">
                Your thoughts help us improve! Rate your experience below. 
            </p>

            <input type="hidden" name="appointment_id" value="${appointment_id}">


            <!-- Improved Star Rating UI -->
            <div class="star-rating text-center mb-3">
                <input type="radio" name="rating" value="5" id="star5-${appointment_id}">
                <label for="star5-${appointment_id}">★</label>
                
                <input type="radio" name="rating" value="4" id="star4-${appointment_id}">
                <label for="star4-${appointment_id}">★</label>
                
                <input type="radio" name="rating" value="3" id="star3-${appointment_id}">
                <label for="star3-${appointment_id}">★</label>
                
                <input type="radio" name="rating" value="2" id="star2-${appointment_id}">
                <label for="star2-${appointment_id}">★</label>
                
                <input type="radio" name="rating" value="1" id="star1-${appointment_id}">
                <label for="star1-${appointment_id}">★</label>
            </div>

            <!-- More Encouraging Feedback Box -->
            <div class="mb-4">
                <label class="form-label">Tell us more! </label>
                <textarea name="feedback" rows="3" required class="form-control shadow-none lovely-textarea" placeholder="Share your thoughts... 😊"></textarea>
            </div>
        </div>

        <div class="modal-footer">
    <!-- Cancel Button -->
    <button type="reset" class="btn btn-secondary shadow-none" data-bs-dismiss="modal">
        Cancel
    </button>

    <!-- Submit Button -->
    <button type="submit" class="btn btn-success shadow-none">
        Submit Feedback
    </button>
</div>

    </form>
</div>

            </div>
        </div>
    `;

    // Add modal to the page
    document.body.insertAdjacentHTML('beforeend', modalHTML);

    // Use Bootstrap's modal function to open it
    const feedbackModal = new bootstrap.Modal(document.getElementById(`feedback-modal-${appointment_id}`));
    feedbackModal.show();
}

</script>

</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
            <img src="img/gmbr.png" alt="PS Dental Logo" class="logo">
    <ul>
        <li><a href="dashboard.php"><i class="fas fa-home"></i> Home</a></li>
        <li class="dropdown">
            <a href="#" class="dropdown-toggle">
                <i class="fas fa-calendar-check"></i> Booking
                <span class="toggle-plus">+</span>
            </a>
            <ul class="dropdown-menu">
                <li><a href="book_appointment.php"class="active"><i class="fas fa-calendar-plus"></i> Book Appointment</a></li>
                <li><a href="appointment.php"><i class="fas fa-list"></i> My Appointments</a></li>
            </ul>
        </li>
        <li><a href="services.php"><i class="fas fa-concierge-bell"></i> Services Provided</a></li>
        <li><a href="user_setting.php"><i class="fas fa-cog"></i> Settings</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
    // Add click event listener to the plus sign
    document.querySelector('.dropdown .toggle-plus').addEventListener('click', function(event) {
        event.preventDefault(); // Prevent default link behavior
        const dropdown = this.closest('.dropdown'); // Find the parent dropdown

        // Toggle the 'open' class on the dropdown
        dropdown.classList.toggle('open');
    });
});

</script>

<div class="main">

    <!-- Appointments Container -->
    <div class="appointments-container">
    <h1>My Appointments</h1>
            <!-- Filter Buttons -->
    <div class="filter-buttons">
        <a href="appointment.php?filter=Upcoming" class="<?php echo $filter === 'Upcoming' ? 'active' : ''; ?>">Upcoming</a>
        <a href="appointment.php?filter=Past" class="<?php echo $filter === 'Past' ? 'active' : ''; ?>">Past</a>
        <a href="appointment.php?filter=Cancelled" class="<?php echo $filter === 'Cancelled' ? 'active' : ''; ?>">Cancelled</a>
    </div>
        <?php if ($appointments->num_rows > 0): ?>
            <table class="appointments-table">
                <thead>
                    <tr>
                        <th>Appointment ID</th>
                        <th>Service</th>
                        <th style="width:105px;">Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
    <?php while ($row = $appointments->fetch_assoc()): ?>
        <?php if ($row['appointment_date'] === date('Y-m-d')): ?>
            <tr class="highlight-upcoming">
        <?php else: ?>
            <tr>
        <?php endif; ?>
            <td><?php echo htmlspecialchars($row['appointment_id']); ?></td>
            <td><?php echo htmlspecialchars($row['service_name']); ?></td>
            <td><?php echo htmlspecialchars($row['appointment_date']); ?></td>
            <td><?php echo htmlspecialchars($row['appointment_time']); ?></td>

            <td class="status-<?php echo strtolower($row['status']); ?>">
    <span class="badge 
        <?php 
            if ($row['status'] === 'Pending') {
                echo 'bg-warning'; 
            } elseif ($row['status'] === 'Scheduled') {
                echo 'bg-success'; 
            } elseif ($row['status'] === 'Cancelled') {
                echo 'bg-danger'; 
            } elseif ($row['status'] === 'Completed') {
                echo 'bg-success';  // Green color for Completed
            }
            elseif ($row['status'] === 'Rescheduled') {
                echo 'bg-rescheduled'; // Light blue badge for Rescheduled 
            }
        ?>">
        <?php echo htmlspecialchars($row['status']); ?>
    </span>
</td> 

<td> 
                <?php if ($row['status'] === 'Pending' || $row['status'] === 'Scheduled'): ?>
                    <button onclick="showCancelConfirmation(<?php echo $row['appointment_id']; ?>)" class="cancel-button">
                        Cancel Appointment
                    </button>
                    <button onclick="showRescheduleForm(<?php echo $row['appointment_id']; ?>)" class="reschedule-button">
                        Reschedule
                    </button>
                <?php endif; ?>
                <?php if ($row['status'] === 'Cancelled'): ?>
                    <div class="cancellation-reason">
                        <p><strong>Cancellation Reason:</strong></p>
                        <p><?php echo nl2br(htmlspecialchars($row['cancellation_reason'])); ?></p>
                    </div>
                <?php endif; ?>

                <?php if ($row['status'] === 'Completed'): ?> 
                    
                    <?php
                        // Check if feedback has already been given for this appointment
                        $feedback_query = "SELECT * FROM feedback WHERE appointment_id = ? AND user_id = ?";
                        $stmt_feedback = $database->prepare($feedback_query);
                        $stmt_feedback->bind_param("ii", $row['appointment_id'], $user_id);
                        $stmt_feedback->execute();
                        $feedback_result = $stmt_feedback->get_result();

                        if ($feedback_result->num_rows === 0): // Feedback not given
                    ?>
                        <button onclick="showFeedbackForm(<?php echo $row['appointment_id']; ?>)" class="feedback-button">
                            🌟 Give Feedback
                        </button>
                    <?php else: ?>
                        <?php $feedback = $feedback_result->fetch_assoc(); ?>
                        <div class="feedback-given">
                            <p>
                                <strong>Rating:</strong>
                                <!-- Show star icons dynamically -->
                                <span class="star-icons">
                                    <?php for ($i = 1; $i <= $feedback['rating']; $i++): ?>
                                        <i class="fas fa-star text-warning"></i>
                                    <?php endfor; ?>
                                    <?php for ($i = $feedback['rating'] + 1; $i <= 5; $i++): ?>
                                        <i class="far fa-star text-muted"></i>
                                    <?php endfor; ?>
                                </span>
                            </p>

                            <p><strong>Feedback:</strong> <?php echo nl2br(htmlspecialchars($feedback['feedback'])); ?></p>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </td>
        </tr>
    <?php endwhile; ?>
</tbody>

            </table>
        <?php else: ?>
            <div class="empty-list">
                <i class="fas fa-times-circle"></i>
                <p>No appointments found</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Bootstrap 5 JS (Required for modals) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Thank You Popup -->
<div id="thank-you-popup" class="thank-you-popup" style="display: none;">
    <h3>Thank You! 🎉</h3>
    <p>Your feedback has been submitted successfully.</p>
</div>

<script>
function showThankYouPopup() {
    const popup = document.getElementById("thank-you-popup");
    if (popup) {
        popup.style.display = "block"; // Show the popup

        // Hide the popup after 10 seconds
        setTimeout(() => {
            popup.style.display = "none";
        }, 5000);
    }
}

</script>

<?php if (isset($_GET['feedback_success']) && $_GET['feedback_success'] == 1): ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            showThankYouPopup(); // Show popup when page loads
        });

        // Remove feedback_success=1 from URL after showing popup
        window.history.replaceState(null, "", window.location.pathname + window.location.search.replace("&feedback_success=1", ""));
    </script>
<?php endif; ?>



</body>
</html>
