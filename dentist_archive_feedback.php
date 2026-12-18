<?php
session_start();
include('../db_connect.php'); // Database connection

if (isset($_POST['feedback_id'])) {
    $feedback_id = intval($_POST['feedback_id']);
    $sql_archive = "UPDATE feedback SET archived = 1 WHERE id = ?";
    $stmt = $database->prepare($sql_archive);
    $stmt->bind_param("i", $feedback_id);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Feedback archived successfully.";
    } else {
        $_SESSION['error_message'] = "Failed to archive feedback. Please try again.";
    }
}

header("Location: dentist_feedback.php");
exit();
?>
