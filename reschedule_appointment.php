<?php
session_start();
include 'db_connect.php'; // Ensure this points to the correct database connection file

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$reschedule_date = '';
$reschedule_time = '';
$reschedule_service = '';

// Handle rescheduling logic
if (isset($_GET['reschedule'])) {
    $appointment_id = intval($_GET['reschedule']);

    // Fetch the appointment details
    $sql = "SELECT appointment_date, appointment_time, service_id FROM appointments WHERE appointment_id = ? AND user_id = ?";
    $stmt = $database->prepare($sql);
    $stmt->bind_param("ii", $appointment_id, $user_id);
    $stmt->execute();
    $rescheduleResult = $stmt->get_result();

    if (!$rescheduleResult->num_rows) {
        echo "<script>alert('Invalid appointment ID.'); window.location.href = 'appointment.php';</script>";
        exit();
    }

    $appointment = $rescheduleResult->fetch_assoc();
    $reschedule_date = $appointment['appointment_date'];
    $reschedule_time = $appointment['appointment_time'];
    $reschedule_service = $appointment['service_id'];
}

// Handle reschedule form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['date']) || empty($_POST['time'])) {
        echo "<script>alert('Please select a valid date and time.'); window.history.back();</script>";
        exit();
    }

    $new_date = $_POST['date'];
    $new_time = $_POST['time'];
    $service_id = $_POST['service_id'];

    $sql_reschedule = "
    UPDATE appointments 
    SET appointment_date = ?, appointment_time = ?, service_id = ?, 
        status = 'Rescheduled', appointments_status = 'Rescheduled', 
        updated_at = NOW() 
    WHERE appointment_id = ? AND user_id = ?
";

$stmt = $database->prepare($sql_reschedule);
$stmt->bind_param("ssiii", $new_date, $new_time, $service_id, $appointment_id, $user_id);

    if ($stmt->execute()) {
        echo "<script>alert('Appointment rescheduled successfully!'); window.location.href = 'appointment.php';</script>";
    } else {
        echo "<script>alert('Error rescheduling appointment. Please try again.');</script>";
    }
}


// Fetch available services
$serviceSQL = "SELECT * FROM services";
$serviceResult = $database->query($serviceSQL);



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.7/index.global.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.7/index.global.min.js"></script>

    <link rel="stylesheet" href="css/book_appointment.css"> <!-- Same styling as booking page -->
    <title>Reschedule Appointment</title>
</head>

<style>
   
    body {
    background: linear-gradient(to bottom, #f8f9fa, #e9ecef);
    font-family: 'Arial', sans-serif;
}

.header-container {
    display: flex;
    align-items: center; /* Vertically center items */
    gap: 10px; /* Space between the back button and title */
    margin: 20px; /* Adjust overall spacing */
}

.header-container .back-button a {
    color: #007bff; /* Link color */
    text-decoration: none; /* Remove underline */
    font-weight: bold; /* Make text bold */
    display: inline-flex; /* Align icon and text */
    align-items: center;
    gap: 8px; /* Space between icon and text */
    transition: color 0.3s ease; /* Smooth hover effect */
}

.header-container .back-button a:hover {
    color: #0056b3; /* Darker color on hover */
}

.header-container h1.reschedule-title {
    font-size: 24px; /* Adjust the font size */
    margin: 0; /* Remove default margins */
    color: #2c3e50; /* Text color */
}


/* Two-Panel Layout */
.content-container {
    display: flex;
    justify-content: space-between;
    gap: 20px;
    padding: 20px;
}

.left-panel, .right-panel {
    flex: 1;
    background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.right-panel {
    text-align: center;
    background-color: #f4f6f9;
}

/* Appointment Receipt Styling */
.appointment-receipt {
    border: 2px solid #ddd;
    border-radius: 10px;
    padding: 20px;
    background-color: #fff;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    text-align: left;
}

.appointment-receipt h2 {
    font-size: 24px;
    color: #2c3e50;
    text-align: center;
    margin-bottom: 20px;
}

.receipt-header,
.receipt-details,
.receipt-footer {
    margin-bottom: 15px;
}

.receipt-header p,
.receipt-details p,
.receipt-footer p {
    font-size: 16px;
    margin: 5px 0;
    color: #555;
}

.receipt-header p strong,
.receipt-details p strong,
.receipt-footer p strong {
    color: #000;
}

.receipt-footer {
    text-align: center;
    font-style: italic;
    color: #666;
}

hr {
    border: 0;
    border-top: 1px solid #eee;
    margin: 15px 0;
}


.illustration {
    max-width: 100%;
    height: auto;
    margin-top: 20px;
    border-radius: 8px;
}
.back-button {
    margin: 20px; /* Adjust spacing from the top and sides */
    font-size: 16px; /* Adjust the font size */
}

.back-button a {
    color: #007bff; /* Link color */
    text-decoration: none; /* Remove underline */
    font-weight: bold; /* Make text bold */
    display: inline-flex; /* Align icon and text */
    align-items: center;
    gap: 8px; /* Space between icon and text */
    transition: color 0.3s ease; /* Smooth hover effect */
}

.back-button a:hover {
    color: #0056b3; /* Darker color on hover */
}

.back-button i {
    font-size: 20px; /* Adjust the arrow icon size */
}

/* Highlight selected date in calendar */
.fc-day.selected-date {
    background-color: #007bff;
    color: white;
    border-radius: 5px;
}

/* Time Slots Container */
.time-slots {
    margin-top: 20px;
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.time-slot {
    padding: 10px 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
    cursor: pointer;
    background-color: #f9f9f9;
    transition: background-color 0.3s ease;
}

.time-slot:hover {
    background-color: #f1f1f1;
}

.time-slot.selected {
    background-color: #007bff;
    color: white;
    border-color: #007bff;
}

.time-slot.unavailable {
    background-color: #ddd;
    color: #888;
    cursor: not-allowed;
}



</style>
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
                    <li><a href="book_appointment.php"><i class="fas fa-calendar-plus"></i> Book Appointment</a></li>
                    <li><a href="appointment.php"><i class="fas fa-list"></i> My Appointments</a></li>
                </ul>
            </li>
            <li><a href="services.php"><i class="fas fa-concierge-bell"></i> Services Provided</a></li>
            <li><a href="user_setting.php"><i class="fas fa-cog"></i> Settings</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main">
    <div class="header-container">
        <div class="back-button">
            <a href="appointment.php">
                <i class="fas fa-arrow-left"></i>
            </a>
        </div>
        <h1 class="reschedule-title">Reschedule Appointment</h1>
    </div>
        <div class="content-container">
            <!-- Left Panel -->
            <div class="left-panel">
            <form id="rescheduleForm" method="POST">
    <input type="hidden" name="appointment_id" value="<?php echo isset($_GET['reschedule']) ? htmlspecialchars($appointment_id) : ''; ?>">
    <input type="hidden" name="date" id="date">
    <input type="hidden" name="time" id="time">
    
    <label for="service"><i class="fas fa-stethoscope"></i> Select Treatment:</label>
    <div class="select-container">
        <select name="service_id" id="service" required>
            <?php
            if ($serviceResult->num_rows > 0) {
                while ($row = $serviceResult->fetch_assoc()) {
                    $selected = ($reschedule_service == $row['service_id']) ? 'selected' : '';
                    echo "<option value='" . $row['service_id'] . "' $selected>" . $row['service_name'] . "</option>";
                }
            } else {
                echo "<option>No services available</option>";
            }
            ?>
        </select>
    </div>
    <div id="calendar"></div>
    <h3>Available Time Slots</h3>
    <div id="time-slots-container" class="time-slots"></div>

    <button type="submit" class="button">Reschedule Appointment</button>
</form>

            </div>

            <div class="right-panel">
    <div class="appointment-receipt">
        <h2>Appointment Receipt</h2>
        <div class="receipt-header">
            <p><strong>Receipt No:</strong> <?php echo htmlspecialchars($appointment_id ?? 'N/A'); ?></p>
            <p><strong>Date:</strong> <?php echo htmlspecialchars($reschedule_date ?? 'N/A'); ?></p>
        </div>
        <hr>
        <div class="receipt-details">
            <p><strong>Service:</strong> 
                <?php
                    if ($reschedule_service) {
                        $serviceNameSQL = "SELECT service_name FROM services WHERE service_id = ?";
                        $stmt = $database->prepare($serviceNameSQL);
                        $stmt->bind_param("i", $reschedule_service);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        $service = $result->fetch_assoc();
                        echo htmlspecialchars($service['service_name']);
                    } else {
                        echo "N/A";
                    }
                ?>
            </p>
            <p><strong>Time:</strong> <?php echo htmlspecialchars($reschedule_time ?? 'N/A'); ?></p>
        </div>
        <hr>
        <div class="receipt-footer">
            <p><strong>Status:</strong> Pending Reschedule</p>
            <p><strong>Issued by:</strong> PS Dental</p>
        </div>
    </div>
    <img src="img/reschedule.png" alt="Reschedule Illustration" class="illustration">
</div>

        </div>
    </div>
</body>

<script> 
document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');
    const timeSlotsContainer = document.getElementById('time-slots-container');
    const dateInput = document.getElementById('date'); // Hidden date input
    const timeInput = document.getElementById('time'); // Hidden time input

    const today = new Date().toISOString().split('T')[0];

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        selectable: true,
        validRange: { start: today },
        dateClick: function (info) {
            const selectedDate = info.dateStr;

            if (new Date(selectedDate) < new Date(today)) {
                alert('You cannot select a past date.');
                return;
            }

            document.querySelectorAll('.fc-day').forEach(cell => cell.classList.remove('selected-date'));
            info.dayEl.classList.add('selected-date');

            // Set the date in the hidden input
            dateInput.value = selectedDate;

            // Fetch and display available time slots
            fetchTimeSlots(selectedDate);
        }
    });

    calendar.render();

    function fetchTimeSlots(date) {
        fetch('fetch_slots.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ date: date })
        })
        .then(response => response.json())
        .then(slots => {
            timeSlotsContainer.innerHTML = '';
            if (slots.length > 0) {
                slots.forEach(slot => {
                    const slotDiv = document.createElement('div');
                    slotDiv.className = 'time-slot';
                    slotDiv.textContent = slot.time;

                    if (slot.is_available) {
                        slotDiv.addEventListener('click', () => {
                            document.querySelectorAll('.time-slot').forEach(el => el.classList.remove('selected'));
                            slotDiv.classList.add('selected');

                            // Set the time in the hidden input
                            timeInput.value = slot.time;
                        });
                    } else {
                        slotDiv.classList.add('unavailable');
                    }

                    timeSlotsContainer.appendChild(slotDiv);
                });
            } else {
                timeSlotsContainer.innerHTML = '<p>No available time slots for this date.</p>';
            }
        })
        .catch(error => {
            console.error('Error fetching time slots:', error);
        });
    }
});
</script>
</html>
