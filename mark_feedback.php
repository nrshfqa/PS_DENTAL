<?php
session_start();
include('../db_connect.php'); // Include the database connection

// Check if the feedback ID is provided
if (isset($_POST['feedback_id'])) {
    $feedback_id = intval($_POST['feedback_id']); // Get feedback ID securely

    // Update the feedback status to 'read'
    $sql_mark = "UPDATE feedback SET status = 'read' WHERE id = ?";
    $stmt = $database->prepare($sql_mark);
    $stmt->bind_param("i", $feedback_id);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Feedback marked as read successfully.";
    } else {
        $_SESSION['error_message'] = "Failed to mark feedback as read. Please try again.";
    }
}

// Redirect back to admin_feedback.php
header("Location: dentist_feedback.php");
exit();
?>
