<?php
session_start();
include ('db_connect.php'); // Include your database connection file

// Set the timezone to Malaysia
date_default_timezone_set('Asia/Kuala_Lumpur'); // Set the timezone to Malaysia time

// Check if the admin is logged in, otherwise redirect to login page
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}




// Fetch admin information from the database
$admin_id = $_SESSION['admin_id'];
$sql = "SELECT * FROM admin WHERE admin_id = ?";
$stmt = $database->prepare($sql); // Use $database (mysqli object) to prepare the statement
$stmt->bind_param("i", $admin_id); // Bind the admin_id parameter
$stmt->execute();
$result = $stmt->get_result(); // Get the result set

if ($result->num_rows > 0) {
    $admin = $result->fetch_assoc();
} else {
    // If admin doesn't exist, logout and redirect to login
    session_destroy();
    header("Location: login.php");
    exit();
}


// Fetch number of doctors
$doctor_sql = "SELECT COUNT(*) AS doctor_count FROM dentists WHERE full_name LIKE '%Dr.%'";
$doctor_result = $database->query($doctor_sql);
$doctor_count = $doctor_result->fetch_assoc()['doctor_count'];

// Fetch number of new bookings (pending status)
$booking_sql = "SELECT COUNT(*) AS new_bookings FROM appointments WHERE status = 'Pending'";
$booking_result = $database->query($booking_sql);
$new_bookings = $booking_result->fetch_assoc()['new_bookings'];

// Fetch number of today's appointments (scheduled status)
$today_appointments_sql = "SELECT COUNT(appointment_id) AS today_appointments FROM appointments WHERE appointment_date = CURDATE() AND status = 'Scheduled'";
$today_appointments_result = $database->query($today_appointments_sql);
$today_appointments = $today_appointments_result->fetch_assoc()['today_appointments'];


// Fetch total number of appointments
$total_appointments_sql = "SELECT COUNT(*) AS total_appointments FROM appointments";
$total_appointments_result = $database->query($total_appointments_sql);
$total_appointments = $total_appointments_result->fetch_assoc()['total_appointments'];

// Fetch appointment status counts
$status_counts_sql = "SELECT status, COUNT(*) AS count 
    FROM appointments GROUP BY status";
$status_counts_result = $database->query($status_counts_sql);

$appointments_statuses = [
    'Pending' => 0,
    'Scheduled' => 0,
    'Completed' => 0,
    'Cancelled' => 0,
];

if ($status_counts_result->num_rows > 0) {
    while ($row = $status_counts_result->fetch_assoc()) {
        $appointments_statuses[$row['status']] = $row['count'];
    }
}

// Calculate percentages
$pending_percentage = ($appointments_statuses['Pending'] / $total_appointments) * 100;
$scheduled_percentage = ($appointments_statuses['Scheduled'] / $total_appointments) * 100;
$completed_percentage = ($appointments_statuses['Completed'] / $total_appointments) * 100;
$cancelled_percentage = ($appointments_statuses['Cancelled'] / $total_appointments) * 100;


if ($status_counts_result->num_rows > 0) {
    while ($row = $status_counts_result->fetch_assoc()) {
        $appointments_statuses[$row['status']] = $row['count'];
    }
}

//for update appoinment to reschedule
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['appointment_id']) && isset($_POST['status'])) {
    // Get the appointment_id and status from the POST data
    $appointment_id = $_POST['appointment_id'];
    $appointments_status = $_POST['status'];

    // Update the appointment status to the value from POST
    $sql = "UPDATE appointments SET status = ? WHERE appointment_id = ?";
    $stmt = $database->prepare($sql);
    $stmt->bind_param('si', $appointments_status, $appointment_id);

    // Execute the status update query
    if ($stmt->execute()) {
        // Fetch the user_id, appointment_date, and appointment_time associated with the appointment
        $user_sql = "SELECT u.user_id, a.appointment_date, a.appointment_time
                     FROM appointments a
                     JOIN users u ON a.user_id = u.user_id
                     WHERE a.appointment_id = ?";
        $stmt_user = $database->prepare($user_sql);
        $stmt_user->bind_param('i', $appointment_id);
        $stmt_user->execute();
        $result_user = $stmt_user->get_result();

        if ($result_user->num_rows > 0) {
            $user_data = $result_user->fetch_assoc();
            $user_id = $user_data['user_id'];
            $appointment_date = $user_data['appointment_date'];
            $appointment_time = $user_data['appointment_time'];


            // Create the notification message
            $notification_message = "Your appointment on $appointment_date at $appointment_time has been rescheduled. Please make another appointment.";

           // Insert notification into the database
            $insert_notification_sql = "INSERT INTO notifications (user_id, appointment_id, message,  created_at) 
            VALUES (?, ?, ?,  CURRENT_TIME())"; 
            $stmt_notification = $database->prepare($insert_notification_sql);
           // Bind the parameters correctly
            $stmt_notification->bind_param("iis", $user_id, $appointment_id, $notification_message);

            if (!$stmt_notification->execute()) {
                // If notification insertion fails, respond with error
                echo json_encode(['success' => false, 'error' => 'Failed to send notification']);
            } else {
                // Successfully inserted notification
                echo json_encode(['success' => true, 'message' => 'Appointment rescheduled and notification sent.']);
            }
        } else {
            // If user is not found
            echo json_encode(['success' => false, 'error' => 'User not found for this appointment']);
        }
    } else {
        // Error: Respond with failure status for status update
        echo json_encode(['success' => false, 'error' => 'Failed to update status']);
    }
    exit; // Exit to ensure no further output is processed
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> 
    <link rel="stylesheet" href="css/admin_dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
   
</head>
<body>
    
  <div class="sidebar">
    <img src="img/gmbr.png" alt="PS Dental Logo" class="logo">

    <ul>
        <li><a href="admin_dashboard.php " class="active"><i class="fas fa-home "></i>  Home</a></li>
        <li><a href="admin_user.php"><i class="fas fa-user "></i>  User</a></li>
        <li><a href="admin_appointment.php"><i class="fas fa-calendar "></i>  Appointment</a></li>
        <li><a href="admin_feedback.php"><i class="fas fa-comments "></i>  Feedback</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i></i>Logout</a></li>

</div>


<div class="main">
    <div class="header">
        <h1>Admin Dashboard</h1>
        <p>Today's Date: <?php echo date("Y-m-d"); ?></p>
    </div>

     <!-- Profile Section -->
   <div class="profile-section">
        <h2>Profile Information</h2>
        <div class="profile-info">
            <div class="profile-image">
                <img src="img/profile.jpg" alt=" Profile Image" class="profile-img">
            </div>
            <div class="profile-details">
                <p><strong>Admin ID:</strong> <?php echo htmlspecialchars($admin['admin_id']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($admin['email']); ?></p>
            </div>
        </div>
    </div>

    <div class="header2">
        <img src="img/header2.jpg" >
    </div>


  

    <!-- Status Cards -->
    <div class="status-cards">
        <div class="card">
            <h2><?php echo $doctor_count; ?></h2>
            <p>Doctors</p>
        </div>
        <div class="card">
            <h2><?php echo $new_bookings; ?></h2>
            <p>New Booking</p>
        </div>
        <div class="card">
            <h2><?php echo $today_appointments; ?></h2>
            <p>Today Sessions</p>
        </div>
    </div>
    

    <!-- Right Section - Appointment Status Overview -->
    <div class="right-section">
        <div class="appointment-status-section">
            <h2>Appointments Status Overview</h2>
            <div class="chart-container">
                <canvas id="appointmentChart" class="chart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="section">
            <h2>Scheduled Patients</h2>
            <table>
                <thead>
                    <tr>
                        <th>Appointment ID</th>
                        <th>Patient Name</th>
                        <th>Appointment Time</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php

                    // Fetch scheduled appointments
                    $sql = " SELECT u.full_name AS patient_name, a.appointment_time, a.appointment_date, a.appointment_id, s.service_name AS treatment
                        FROM appointments a
                        JOIN users u ON a.user_id = u.user_id
                        JOIN services s ON a.service_id = s.service_id
                        WHERE a.status = 'Scheduled'
                        ORDER BY a.appointment_date ASC, a.appointment_time ASC
                    ";

$result = $database->query($sql);

// Check if there are appointments to display
if ($result->num_rows > 0) {
    $count = 1; // Initialize the counter before starting the loop
    while ($row = $result->fetch_assoc()) {
        // Display each appointment in a table row
        echo "<tr id='appointment-row-{$row['appointment_id']}'>";
        echo "<td>{$count}</td>";
        echo "<td>{$row['patient_name']}</td>";
        echo "<td>{$row['appointment_time']}</td>";
        echo "<td>{$row['appointment_date']}</td>";
        echo "<td><button class='schedule-btn' onclick='rescheduleAppointment({$row['appointment_id']})'>Reschedule</button></td>";

        echo "</tr>";
        $count++;
    }
} else {
    echo "<tr><td colspan='5' style='text-align:center;'>No scheduled appointments</td></tr>";
}
?>
                </tbody>
            </table>
        </div>
    </div>





<script>
// Chart.js setup
const ctx = document.getElementById('appointmentChart').getContext('2d');
const appointmentChart = new Chart(ctx, {
    type: 'pie',
    data: {
        labels: ['Pending', 'Scheduled','Completed', 'Cancelled'],
        datasets: [{
            data: [
                <?php echo $appointments_statuses['Pending']; ?>, 
                <?php echo $appointments_statuses['Scheduled']; ?>, 
                <?php echo $appointments_statuses['Completed']; ?>, 
                <?php echo $appointments_statuses['Cancelled']; ?>
            ],
            backgroundColor: ['#ffcc00', '#4caf50', '#0047AB', 'rgb(255, 17, 0)'], // Colors for the segments
            borderColor: ['#fff', '#fff', '#fff', '#fff'], // Optional border color
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top', // Position of the legend
            },
            tooltip: {
                callbacks: {
                    label: function (tooltipItem) {
                        const count = tooltipItem.raw;
                        let percentage = 0;
                        switch (tooltipItem.label) {
                            case 'Pending':
                                percentage = <?php echo $pending_percentage; ?>;
                                break;
                                case 'Scheduled':
                                percentage = <?php echo $scheduled_percentage; ?>;
                                break;
                            case 'Completed':
                                percentage = <?php echo $completed_percentage; ?>;
                                break;
                            case 'Cancelled':
                                percentage = <?php echo $cancelled_percentage; ?>;
                                break;
                        }
                        return `${tooltipItem.label}: ${count} (${percentage.toFixed(2)}%)`;
                    }
                }
            }
        }
    }
});


// JavaScript function to handle rescheduling
function rescheduleAppointment(appointmentId) {
    // Confirmation dialog before rescheduling
    if (confirm("Are you sure you want to reschedule this appointment?")) {
        // Send the AJAX request
        fetch('admin_dashboard.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                appointment_id: appointmentId,
                status: 'Rescheduled' // New status for rescheduling
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update the row in the table if the request was successful
                const row = document.getElementById('appointment-row-' + appointmentId);
                if (row) {
                    row.querySelector('td:nth-child(4)').textContent = 'Rescheduled'; // Update status
                }
                alert('Appointment has been rescheduled!');
            } else {
                alert('Failed to reschedule appointment. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        });
    }
}
    </script>


   
</body>
</html>