<?php
session_start();
include 'db_connect.php'; // Include your database connection file

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Clear all notifications for the logged-in user
$sql_clear_notifications = "DELETE FROM notifications WHERE user_id = ?";
$stmt_clear = $database->prepare($sql_clear_notifications);
$stmt_clear->bind_param("i", $user_id);

if ($stmt_clear->execute()) {
    // Redirect back to the previous page or a confirmation page
    header("Location: dashboard.php"); // Adjust this if necessary
} else {
    echo "Error clearing notifications.";
}
?>
