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
$sql = "SELECT dentists.dentist_id, u.full_name, dentists.specialization, dentists.phone_number, u.email AS dentist_email
FROM dentists JOIN users u ON dentists.user_id = u.user_id WHERE dentist_id = ?";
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

// Get today's date and calculate tomorrow's date
$today = date('Y-m-d');
$tomorrow = date('Y-m-d', strtotime('+1 day'));

// Query to fetch tomorrow's appointments
$appointments_sql_tomorrow = "SELECT u.full_name AS patient_name, a.appointment_date, a.appointment_time, s.service_name AS treatment
FROM appointments a
JOIN users u ON u.user_id = a.user_id
JOIN services s ON s.service_id = a.service_id
WHERE a.dentist_id = ? 
AND a.appointment_date = CURDATE() + INTERVAL 1 DAY 
AND a.status = 'Scheduled'";

$stmt_appointments_tomorrow = $database->prepare($appointments_sql_tomorrow);
$stmt_appointments_tomorrow->bind_param("i", $dentist_id); // Only bind dentist_id as integer
$stmt_appointments_tomorrow->execute();
$appointments_result_tomorrow = $stmt_appointments_tomorrow->get_result();
$appointment_count_tomorrow = $appointments_result_tomorrow->num_rows; // Corrected variable name


// Query to fetch today's appointments
$appointments_sql_today = "
SELECT u.full_name AS patient_name, a.appointment_date, a.appointment_time, s.service_name AS treatment
FROM appointments a
JOIN users u ON u.user_id = a.user_id
JOIN services s ON s.service_id = a.service_id
WHERE a.dentist_id = ? AND a.appointment_date = ? AND a.status = 'Scheduled'
";

$stmt_appointments_today = $database->prepare($appointments_sql_today); // Fixed the '>' to '->'
$stmt_appointments_today->bind_param("is", $dentist_id, $today);
$stmt_appointments_today->execute();
$appointments_result_today = $stmt_appointments_today->get_result();

// Count today's appointments
$appointment_count = $appointments_result_today->num_rows;

// Count the number of scheduled patients for this dentist(FOR DENTAL RECORD)
$sql_count_patients = "SELECT COUNT(*) AS patient_count
                       FROM appointments a
                       LEFT JOIN users u ON a.user_id = u.user_id
                       WHERE a.dentist_id = ? AND a.status = 'Scheduled'";
$stmt_count_patients = $database->prepare($sql_count_patients);
$stmt_count_patients->bind_param("i", $dentist_id);
$stmt_count_patients->execute();
$result_count_patients = $stmt_count_patients->get_result();
$row_count_patients = $result_count_patients->fetch_assoc();
$patient_count = $row_count_patients['patient_count'];
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dentist Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="css/dentist_dashboard.css">
</head>
<body>
    
 <div class="main">
        <div class="header">
            <h1>Welcome, <?php echo htmlspecialchars($dentist['full_name']); ?></h1>
            <p>Today's Date: <?php echo date("Y-m-d"); ?></p>
        </div>

<div class="sidebar">
<img src="img/gmbr.png" alt="PS Dental Logo" class="logo">
    <ul>
        <li><a href="dentist_dashboard.php"class="active" ><i class="fas fa-home"></i> Home</a></li>
        <!-- Dropdown for My Patients (to the right side) -->
        <li class="dropdown">
            <a href="javascript:void(0)" class="dropdown-toggle"><i class="fas fa-user"></i> My Patients</a>
            <ul class="dropdown-menu">
                <li><a href="dentist_patient.php">Patient Info</a></li>
                <li><a href="dentist_feedback.php">Feedback</a></li>
            </ul>
        </li>
        <li><a href="dentist_appointment.php"><i class="fas fa-calendar"></i> My Appointments</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>
    

   
           <!-- Profile Section -->
   <div class="profile-section">
        <h2>Profile Information</h2>
        <div class="profile-info">
            <div class="profile-image">
            <img src="img/profile.jpg" alt=" Profile Image" class="profile-img">
            </div>
            <div class="profile-details">
                <p><strong>Dentist ID:</strong> <?php echo htmlspecialchars($dentist['dentist_id']); ?></p>
                <p><strong>Full name:</strong> <?php echo htmlspecialchars($dentist['full_name']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($dentist['dentist_email']); ?></p>
            </div>
        </div>
    </div>

        <div class="status-cards">
            <div class="card">
                <h2><?php echo $appointment_count; ?></h2>
                <p>Today's Sessions</p>
            </div>
            <div class="card">
                <h2><?php echo $appointment_count_tomorrow; ?></h2>
                <p>Upcoming Appointments</p>
            </div>
            <div class="card">
                <h2><?php echo $patient_count; ?></h2>
                <p>Patients Follow-Up</p>
            </div>
        </div>

        <div class="section">
            <h2>Today's Appointments</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Patient Name</th>
                        <th>Scheduled Time</th>
                        <th>Treatment</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $appointment_number = 1; //No. in table
                    if ($appointments_result_today->num_rows > 0) {
                        while ($appointment = $appointments_result_today->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $appointment_number . "</td>";
                            echo "<td>" . htmlspecialchars($appointment['patient_name']) . "</td>";
                            echo "<td>" . htmlspecialchars($appointment['appointment_time']) . "</td>";
                            echo "<td>" . htmlspecialchars($appointment['treatment']) . "</td>";
                            echo "</tr>";
                            $appointment_number++;
                        }
                    } else {
                        echo "<tr><td colspan='4' style='text-align: center;'>No appointments today</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>




 <!--  JavaScript for sidebar -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const dropdownToggle = document.querySelector('.dropdown-toggle');
    const dropdownMenu = document.querySelector('.dropdown-menu');
    
    if (dropdownToggle && dropdownMenu) {
        dropdownToggle.addEventListener('click', function () {
            dropdownMenu.classList.toggle('active');
        });
    } else {
        console.error('Dropdown elements not found.');
    }
});


</script>

</body>
</html>