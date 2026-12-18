<?php
session_start();
include 'db_connect.php'; // Ensure this points to the correct DB connection file
// Set the timezone to Malaysia
date_default_timezone_set('Asia/Kuala_Lumpur'); // Set the timezone to Malaysia time


// Ensure the patient is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch patient information
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE user_id = ?";
$stmt = $database->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    // Handle the case where the user record is not found
    session_destroy();
    header("Location: login.php");
    exit();
}


// Handle appointment form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $service_id = $_POST['service_id'];
    $appointment_date = $_POST['date'];
    $appointment_time = $_POST['time'];

    if (empty($service_id) || empty($appointment_date) || empty($appointment_time)) {
        echo "<script>alert('Please fill in all fields.');</script>";
    } else {
        // Check if the user already has a booking for the selected date
        $checkUserBookingSQL = "
            SELECT COUNT(*) as user_appointments
            FROM appointments
            WHERE user_id = ? AND appointment_date = ?
        ";
        $stmt = $database->prepare($checkUserBookingSQL);
        $stmt->bind_param("is", $user_id, $appointment_date);
        $stmt->execute();
        $userBookingResult = $stmt->get_result();
        $userBooking = $userBookingResult->fetch_assoc();

        if ($userBooking['user_appointments'] > 0) {
            echo "<script>alert('You already have an appointment booked for this date.');</script>";
        } else {
            // Proceed with booking
            $dentist_id = null; // Assign dentist logic here based on availability or round-robin
            $checkSlotsSQL = "
                SELECT COUNT(*) as total_appointments
                FROM appointments
                WHERE dentist_id = ? AND appointment_date = ?
            ";
            $stmt = $database->prepare($checkSlotsSQL);
            $stmt->bind_param("is", $dentist_id, $appointment_date);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();

            if ($row['total_appointments'] >= 12) {
                echo "<script>alert('No slots available for the selected dentist on this date.');</script>";
            } else {
                // Fetch service name
                $serviceSQL = "SELECT service_name FROM services WHERE service_id = ?";
                $stmt = $database->prepare($serviceSQL);
                $stmt->bind_param("i", $service_id);
                $stmt->execute();
                $serviceResult = $stmt->get_result();
                $service = $serviceResult->fetch_assoc();

                if ($service) {
                    $service_name = $service['service_name'];
                    $insertSQL = "
                    INSERT INTO appointments (
                        user_id, dentist_id, service_id, appointment_date, appointment_time, 
                        service_name, status, notification_status, created_at, updated_at
                    ) VALUES (
                        ?, ?, ?, ?, ?, ?, 'Pending', 'Pending', NOW(), NOW()
                    )
                ";
                
                $stmt = $database->prepare($insertSQL);
                $stmt->bind_param(
                    "iiisss",
                    $user_id, $dentist_id, $service_id,
                    $appointment_date, $appointment_time, $service_name
                );
                
                    $stmt = $database->prepare($insertSQL);
                    $stmt->bind_param(
                        "iiisss",
                        $user_id, $dentist_id, $service_id,
                        $appointment_date, $appointment_time, $service_name
                    );

                    if ($stmt->execute()) {
                        echo "<script>alert('Appointment booked successfully!'); window.location.href='appointment.php';</script>";
                    } else {
                        echo "<script>alert('Error booking appointment. Please try again.');</script>";
                    }
                } else {
                    echo "<script>alert('Invalid service selected.');</script>";
                }
            }
        }
    }
}




// Fetch available services from the services table
$serviceSQL = "SELECT * FROM services";
$serviceResult = $database->query($serviceSQL);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar/index.global.min.js'></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="css/book_appointment.css">
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar/index.global.min.css" rel="stylesheet">
    <title>Book Appointment</title>
</head>
<body>
<div class="sidebar">
            <img src="img/gmbr.png" alt="PS Dental Logo" class="logo">
    <ul>
        <li><a href="dashboard.php"><i class="fas fa-home"></i> Home</a></li>
        <li class="dropdown">
            <a href="#" class="dropdown-toggle">
                <i class="fas fa-calendar-check"class="active"></i> Booking
                <span class="toggle-plus">+</span>
            </a>
            <ul class="dropdown-menu">
                <li><a href="book_appointment.php"><i class="fas fa-calendar-plus"></i> Book Appointment</a></li>
                <li><a href="appointment.php"><i class="fas fa-list"></i> My Appointments</a></li>
            </ul>
        </li>
        <li><a href="services.php"><i class="fas fa-concierge-bell"></i> Services Provided</a></li>
        <li><a href="user_setting.php"><i class="fas fa-cog"></i> Settings</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>
<div class="main">
<h1>Book Appointment</h1>

    <div class="content-container">
        <!-- Left Panel -->
        <div class="left-panel">
            <!-- Calendar Section -->
            <div id="calendar"></div>

            <!-- Form Section -->
            <div class="form-container">
                <form id="appointmentForm" method="POST">
                    
                    <input type="hidden" id="selectedDate" name="date">
                    <input type="hidden" id="selectedTime" name="time">
                   <label for="service"><i class="fas fa-stethoscope"></i><strong> Select Treatment: </strong> </label>
                    <div class="select-container">
                    <select name="service_id" id="service" required>
                        <?php
                        if ($serviceResult->num_rows > 0) {
                            while ($row = $serviceResult->fetch_assoc()) {
                                echo "<option value='" . $row['service_id'] . "'>" . $row['service_name'] . "</option>";
                            }
                        } else {
                            echo "<option>No services available</option>";
                        }
                        ?>
                    </select>
                    </div>
                    <button type="submit" class="button">Next</button>

        </div>
                </form>
                </div>

        <!-- Right Panel -->
        <div class="right-panel">
            <!-- Time Slots Section -->
            <div class="time-slots-container">
                <h2>Available Time Slots</h2>
                <div id="time-container"></div>
                <input type="hidden" id="selectedTime" name="time">
            </div>
        </div>

        <div class="modal" id="confirmationModal">
    <div class="modal-content">
        <h2>Appointment Confirmation</h2>
        <p id="appointmentDetails"></p>
        <button id="confirmButton">Confirm Booking</button>
        <button id="cancelButton">Cancel</button>
    </div>
</div>
</div>
    </div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');
    const today = new Date().toISOString().split('T')[0];
    const confirmationModal = document.getElementById('confirmationModal');
    const confirmButton = document.getElementById('confirmButton');
    const cancelButton = document.getElementById('cancelButton');
    const appointmentDetails = document.getElementById('appointmentDetails');

    const calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: 'dayGridMonth',
    validRange: { start: today }, // Disable past dates
    dateClick: function (info) {
        // Remove 'selected-date' class from all cells
        document.querySelectorAll('.fc-daygrid-day').forEach(cell => cell.classList.remove('selected-date'));
        
        // Add 'selected-date' class to the clicked cell
        info.dayEl.classList.add('selected-date');
        
        // Update the hidden input with the selected date
        document.getElementById('selectedDate').value = info.dateStr;

        // Fetch available slots for the selected date
        fetchAvailableSlots(info.dateStr);
    }
});
    calendar.render();

    // Fetch available slots for today's date when the page loads
    document.getElementById('selectedDate').value = today;
    fetchAvailableSlots(today);

    function fetchAvailableSlots(date) {
    fetch('fetch_slots.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ date: date })
    })
    .then(response => response.json())
    .then(slots => {
        const timeContainer = document.getElementById('time-container');
        timeContainer.innerHTML = '';
        if (slots.length > 0) {
            slots.forEach(slot => {
                const div = document.createElement('div');
                div.className = 'time-slot';
                div.textContent = slot.time; // Assuming backend sends `time` property

                // Check if the slot is available
                if (slot.is_available) {
                    div.addEventListener('click', () => {
                        document.querySelectorAll('.time-slot').forEach(el => el.classList.remove('selected'));
                        div.classList.add('selected');
                        document.getElementById('selectedTime').value = slot.time; // Set selected time to the input field
                    });
                } else {
                    // Add a 'disabled' class for unavailable slots
                    div.classList.add('disabled');
                }

                timeContainer.appendChild(div);
            });
        } else {
            timeContainer.textContent = 'No available slots';
        }
    })
    .catch(error => {
        console.error('Error fetching time slots:', error);
    });
}

    // Show modal on Next button click
    const nextButton = document.querySelector('.button');
    nextButton.addEventListener('click', function (event) {
    event.preventDefault(); // Prevent form submission
    const selectedDate = document.getElementById('selectedDate').value;
    const selectedTime = document.getElementById('selectedTime').value; // Retrieve the selected time from input
    const selectedService = document.getElementById('service').value;

    // Check if the date and time are selected
    if (selectedTime && selectedDate) {
        appointmentDetails.innerHTML = `
            <div class="detail">
                <span class="label">Date:</span>
                <span class="value">${selectedDate}</span>
            </div>
            <div class="detail">
                <span class="label">Time:</span>
                <span class="value">${selectedTime}</span>
            </div>
            <div class="detail">
                <span class="label">Treatment:</span>
                <span class="value">${selectedService}</span>
            </div>
        `;
        confirmationModal.style.display = 'block';
    } else {
        alert('Please select a date, time, and treatment');
    }
});

    // Handle Confirm and Cancel buttons
    confirmButton.addEventListener('click', function () {
    const selectedDate = document.getElementById('selectedDate').value;
    const selectedTime = document.getElementById('selectedTime').value;
    const selectedService = document.getElementById('service').value;

    console.log({ selectedDate, selectedTime, selectedService });

    document.getElementById('appointmentForm').submit(); // Submit form after confirming
});


    cancelButton.addEventListener('click', function () {
        confirmationModal.style.display = 'none'; // Close the modal on cancel
    });
});
</script>
</script>
</body>
</html>
