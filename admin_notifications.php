

<?php

//this code in hold not use//


session_start();
include ('db_connect.php'); // Include your database connection file

// Set the timezone to Malaysia
date_default_timezone_set('Asia/Kuala_Lumpur'); // Set the timezone to Malaysia time

// Check if the admin is logged in, otherwise redirect to login page
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Get the current date and time
$current_date = new DateTime();

// Fetch appointment details from the database where the status is 'Scheduled'
$fetch_sql = "SELECT a.appointment_id, a.appointment_date, a.appointment_time, u.user_id, a.appointments_status
              FROM appointments a
              JOIN users u ON a.user_id = u.user_id
              WHERE a.status = 'Scheduled'"; // Fetch scheduled appointments

$stmt_fetch = $database->prepare($fetch_sql);
$stmt_fetch->execute();
$stmt_fetch->bind_result($appointment_id, $appointment_date, $appointment_time, $user_id, $appointments_status);

while ($stmt_fetch->fetch()) {
    // Convert the appointment date to a DateTime object
    $appointment_date_time = new DateTime($appointment_date);

    // Calculate the difference between the current date and the appointment date
    $interval = $current_date->diff($appointment_date_time);

    // Check if the appointment is exactly 2 days from the current date
    if ($interval->days == 2 && $interval->invert == 0) {
        // Prepare the notification message
        $notification_message = "Reminder: Your appointment is in 2 days on $appointment_date at $appointment_time.";

        // Insert notification into the database
        $insert_notification_sql = "INSERT INTO notifications (user_id, appointment_id, message, created_at) 
                                    VALUES (?, ?, ?, CURRENT_TIME())";
        $stmt_notification = $database->prepare($insert_notification_sql);
        $stmt_notification->bind_param("iis", $user_id, $appointment_id, $notification_message);

        if (!$stmt_notification->execute()) {
            // Get the error if the notification could not be sent
            echo "Error: " . $stmt_notification->error;
        } else {
            echo "Notification sent successfully to user $user_id for appointment $appointment_id.<br>";
        }
    }
}

$stmt_fetch->close();
?>
