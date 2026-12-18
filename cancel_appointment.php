<?php
session_start();
include 'db_connect.php'; // Ensure this file includes a valid database connection

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the appointment ID and cancellation reason
    $appointment_id = $_POST['appointment_id'];
    $cancellation_reason = $_POST['cancellation_reason'];

    // Prevent empty cancellation reason
    if (empty($cancellation_reason)) {
        echo "Cancellation reason cannot be empty.";
        exit();
    }

    // Update the appointment status to "Cancelled" and store the cancellation reason
    $sql_cancel = "UPDATE appointments SET status = 'Cancelled', cancellation_reason = ? WHERE appointment_id = ? AND user_id = ?";
    $stmt_cancel = $database->prepare($sql_cancel);
    $stmt_cancel->bind_param("sii", $cancellation_reason, $appointment_id, $user_id);

    // Execute the cancellation query
    if ($stmt_cancel->execute()) {
        // Redirect or show success message
        echo "Appointment successfully cancelled.";
        header("Location: appointment.php?filter=Upcoming"); // Redirect back to the appointments page
        exit();
    } else {
        echo "Error cancelling the appointment. Please try again.";
    }
}
?>
