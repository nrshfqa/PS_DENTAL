<?php
session_start();
include 'db_connect.php'; // Make sure this file includes a valid database connection

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the values from the form
    $appointment_id = $_POST['appointment_id'];
    $rating = $_POST['rating'] ?? null;
    $feedback = $_POST['feedback'];

    // Validate feedback data
    if (empty($feedback) || empty($rating)) {
        echo "Rating and feedback cannot be empty!";
        exit();
    }

    // Insert the feedback into the database
    $sql = "INSERT INTO feedback (appointment_id, user_id, rating, feedback) VALUES (?, ?, ?, ?)";
    $stmt = $database->prepare($sql);
    $stmt->bind_param("iiis", $appointment_id, $user_id, $rating, $feedback);

    // Execute the query and check for success
    if ($stmt->execute()) {
        // Redirect to appointment.php with success message
        // Redirect to the same filter (default to 'Past' if not set)
$redirectFilter = isset($_GET['filter']) ? $_GET['filter'] : 'Past';
header("Location: appointment.php?filter=" . urlencode($redirectFilter) . "&feedback_success=1");

        exit();
    }
    else {
        echo "Error submitting feedback. Please try again.";
    }
}
?>
