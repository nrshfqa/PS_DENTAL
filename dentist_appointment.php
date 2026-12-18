<?php
session_start();
include('db_connect.php'); // Include your database connection file

// Set the timezone to Malaysia
date_default_timezone_set('Asia/Kuala_Lumpur');

// Check if the dentist is logged in, otherwise redirect to login page
if (!isset($_SESSION['dentist_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch dentist information from the database
$dentist_id = $_SESSION['dentist_id'];
$sql = "SELECT dentists.dentist_id, users.full_name, dentists.specialization, dentists.phone_number, users.email AS dentist_email 
        FROM dentists 
        JOIN users ON dentists.user_id = users.user_id 
        WHERE dentist_id = ?";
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

// Get the logged-in dentist's ID from the session
$loggedInDentistId = $_SESSION['dentist_id'];

// Get the selected date or default to today's date
$selectedDate = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// Determine if the user is in weekly, daily, or monthly view
$view = isset($_GET['view']) ? $_GET['view'] : 'daily';

// Calculate the start and end of the week (Sunday to Saturday)
$startOfWeek = date('Y-m-d', strtotime('last Sunday', strtotime($selectedDate)));
$endOfWeek = date('Y-m-d', strtotime('next Saturday', strtotime($selectedDate)));

// Initialize appointments data
$appointmentsData = [];

// Fetch appointments for the selected date
$appointmentQuery = "
    SELECT appointment_id, appointment_date, appointment_time, u.full_name AS patient_name, a.service_name
    FROM appointments a
    JOIN users u ON a.user_id = u.user_id
    WHERE a.dentist_id = ? AND appointment_date = ?";
$appointmentStmt = $database->prepare($appointmentQuery);
$appointmentStmt->bind_param("is", $loggedInDentistId, $selectedDate);
$appointmentStmt->execute();
$appointmentResult = $appointmentStmt->get_result();

while ($row = $appointmentResult->fetch_assoc()) {
    $timeSlot = $row['appointment_time'];
    $appointmentsData[$selectedDate][$timeSlot][] = $row;
}


// Define time slots for daily and weekly views (30-minute intervals)
$timeSlots = [];
for ($hour = 9; $hour < 13; $hour++) {
    $timeSlots[] = sprintf("%02d:%02d:00", $hour, 0);
    $timeSlots[] = sprintf("%02d:%02d:00", $hour, 30);
}
$timeSlots[] = "13:00:00 - 14:00:00"; // Start of break

// Start generating time slots from 14:30 onwards
for ($hour = 14; $hour < 17; $hour++) {
    if ($hour == 14) {
        $timeSlots[] = sprintf("%02d:%02d:00", $hour, 30); // Only add 14:30 for the first hour
    } else {
        $timeSlots[] = sprintf("%02d:%02d:00", $hour, 0);  // Add the full hour
        $timeSlots[] = sprintf("%02d:%02d:00", $hour, 30); // Add the half hour
    }
}



// Calculate previous and next date logic
if ($view == 'daily') {
    $prevDate = date('Y-m-d', strtotime("$selectedDate -1 day"));
    $nextDate = date('Y-m-d', strtotime("$selectedDate +1 day"));
} elseif ($view == 'weekly') {
    $prevDate = date('Y-m-d', strtotime("$startOfWeek -7 days"));
    $nextDate = date('Y-m-d', strtotime("$startOfWeek +7 days"));
} elseif ($view == 'monthly') {
    $startOfMonth = date('Y-m-01', strtotime($selectedDate));
    $prevDate = date('Y-m-d', strtotime("$startOfMonth -1 month"));
    $nextDate = date('Y-m-d', strtotime("$startOfMonth +1 month"));
}

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PS Dental System</title>
    <link rel="stylesheet" href="css/dentist_appointment.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

</head>
<body>

<div class="main">
    <div class="header">
        <h1>Welcome,  <?php echo htmlspecialchars($dentist['full_name']); ?></h1>
        <p>Today's Date: <?php echo date("Y-m-d"); ?></p>
    </div>

<div class="sidebar">
<img src="img/gmbr.png" alt="PS Dental Logo" class="logo">
    <ul>
        <li><a href="dentist_dashboard.php" ><i class="fas fa-home"></i> Home</a></li>
        <!-- Dropdown for My Patients (to the right side) -->
        <li class="dropdown">
            <a href="javascript:void(0)" class="dropdown-toggle"><i class="fas fa-user"></i> My Patients</a>
            <ul class="dropdown-menu">
                <li><a href="dentist_patient.php">Patient Info</a></li>
                <li><a href="dentist_feedback.php">Feedback</a></li>
            </ul>
        </li>
        <li><a href="dentist_appointment.php"class="active"><i class="fas fa-calendar"></i> My Appointments</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>


<!-- Main Content -->
<div class="main-content">
    <h1>Schedule:</h1>
    <h2><?= $view == 'daily' ? "Daily Schedule for " . htmlspecialchars($selectedDate) : ($view == 'weekly' ? "Weekly Schedule for Week of " . htmlspecialchars($startOfWeek) : "Monthly Schedule for " . htmlspecialchars($startOfMonth)) ?></h2>


<!-- Modal for Appointment Details -->
<div id="appointmentModal" class="modal">
    <div class="modal-content">
        <span class="close-btn">×</span> <!-- "X" symbol as the close button -->
        <h2>Appointment Details</h2>
        <div id="appointmentDetails">
            <!-- Details will be dynamically inserted here -->
        </div>
    </div>
</div>


    <!-- Date Navigation -->
    <div class="date-navigation">
        <button onclick="changeDate('<?= $prevDate ?>', '<?= $view ?>')">◀️ Previous</button>
        <input type="date" id="datePicker" value="<?= htmlspecialchars($selectedDate) ?>" onchange="changeDate(this.value, '<?= $view ?>')">
        <button onclick="changeDate('<?= $nextDate ?>', '<?= $view ?>')">Next ▶️</button>


        <!-- Switch to Weekly View, Daily View, or Monthly View -->
           <button onclick="changeView('daily')">Daily View</button>
           <button onclick="changeView('weekly')">Weekly View</button>
            <button onclick="changeView('monthly')">Monthly View</button>
        </div>



    <?php if ($view == 'daily'): ?>
        <table>
            <thead>
                <tr>
                    <th>Time Slot</th>
                    <th>Patient Name</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($timeSlots as $slot): ?>
                <tr>
                    <td><?= $slot ?></td>
                    <td>
                        <?php
                        if ($slot === "13:00:00 - 14:00:00") {
                            // Mark the break times
                            echo "<span class='break'>Break</span>";
                        } elseif (!empty($appointmentsData[$selectedDate][$slot])) {
                            // Display appointments if available
                            foreach ($appointmentsData[$selectedDate][$slot] as $appointment) {
                                echo "<a href='javascript:void(0);' class='booked' onclick='showAppointmentDetails(\"{$appointment['appointment_id']}\", \"{$appointment['patient_name']}\", \"{$appointment['appointment_date']}\", \"{$appointment['appointment_time']}\", \"{$appointment['service_name']}\")'>{$appointment['patient_name']}</a><br>";
                            }
                        } else {
                           
                            echo ""; //blank text for available slot
                        }
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>






<?php if ($view == 'weekly'): ?>
    <table>
        <thead>
            <tr>
                <th>Time Slot</th>
                <?php for ($day = 0; $day < 7; $day++): ?>
                    <?php $currentDate = date('Y-m-d', strtotime("+$day days", strtotime($startOfWeek))); ?>
                    <th class="<?= $currentDate == date('Y-m-d') ? 'current-day' : '' ?>">
                        <?= date('l, Y-m-d', strtotime($currentDate)) ?>
                    </th>
                <?php endfor; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($timeSlots as $slot): ?>
                <tr>
                    <td><?= $slot ?></td>
                    <?php for ($day = 0; $day < 7; $day++): ?>
                        <?php 
                        $currentDate = date('Y-m-d', strtotime("+$day days", strtotime($startOfWeek)));
                        ?>
                        <td>
                            <?php if ($slot === "13:00:00 - 14:00:00"): ?>
                                <span class="break">Break</span>
                            <?php elseif (!empty($appointmentsData[$currentDate][$slot])): ?>
                                <!-- Display Appointments -->
                                <?php foreach ($appointmentsData[$currentDate][$slot] as $appointment): ?>
                                    <a href="javascript:void(0);" class="booked" 
                                       onclick="showAppointmentDetails('<?= $appointment['appointment_id'] ?>', '<?= htmlspecialchars($appointment['patient_name']) ?>', '<?= $appointment['appointment_date'] ?>', '<?= $appointment['appointment_time'] ?>', '<?= htmlspecialchars($appointment['service_name']) ?>')">
                                        <?= htmlspecialchars($appointment['patient_name']) ?>
                                    </a><br>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <!-- Leave Empty for Available Slots -->
                            <?php endif; ?>
                        </td>
                    <?php endfor; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>



    <?php if ($view == 'monthly'): ?>
    <!-- Monthly View -->
    <table class="monthly-table">
        <thead>
            <tr><th>Sun</th><th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th></tr>
        </thead>
        <tbody>
            <?php
            $currentDate = strtotime($startOfMonth);
            $daysInMonth = date('t', $currentDate);
            $startDayOfWeek = date('w', $currentDate);
            $cell = 1;

            for ($row = 0; $row < 6; $row++) {
                echo "<tr>";
                for ($col = 0; $col < 7; $col++) {
                    if ($row == 0 && $col < $startDayOfWeek) {
                        echo "<td></td>";
                    } elseif ($cell <= $daysInMonth) {
                        $currentDay = date('Y-m-d', strtotime("$startOfMonth +$cell days -1 day"));
                        $isToday = ($currentDay == date('Y-m-d'));
                        echo "<td class='monthly-cell' style='position: relative;'>";

                       // Display the day number
                        echo "<div style='position: absolute; top: 5px; right: 5px; font-size: 16px; font-weight: bold; " . ($isToday ? "background-color: #ff9800; color: white; border-radius: 50%; padding: 5px;" : "") . "'>
                        " . $cell . "
                    </div>";

                        // Count the appointments for the current day
                        $appointmentCount = isset($appointmentsData[$currentDay]) ? count($appointmentsData[$currentDay]) : 0;

                        // Display the appointment count for the day
                        if ($appointmentCount > 0) {
                            echo "<div class='appointment-count'>" . $appointmentCount . " appointments</div>";
                        }

                        echo "</td>";
                        $cell++;
                    } else {
                        break;
                    }
                }
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
<?php endif; ?>


    <script>
        function changeDate(date, view) {
            window.location.href = "?date=" + date + "&view=" + view;
        }

        function changeView(view) {
            window.location.href = "?date=<?= $selectedDate ?>&view=" + view;
        }
    </script>
</div>

<!-- Add JavaScript at the bottom of the page -->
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


<script>
    // Function to open the appointment modal and display details
    function showAppointmentDetails(appointmentId, patientName, appointmentDate, appointmentTime, appointmentService) {
        // Create a string of details to display
        var details = `
            <p><strong>Appointment ID:</strong> ${appointmentId}</p>
            <p><strong>Patient Name:</strong> ${patientName}</p>
            <p><strong>Appointment Date:</strong> ${appointmentDate}</p>
            <p><strong>Appointment Time:</strong> ${appointmentTime}</p>
            <p><strong>Treatment:</strong> ${appointmentService}</p> <!-- Display treatment (service_name) -->
        `;

        // Insert the details into the modal
        document.getElementById("appointmentDetails").innerHTML = details;

        // Show the modal
        var modal = document.getElementById("appointmentModal");
        modal.style.display = "block";
    }

    // Close the modal when the close button (×) is clicked
    const closeButton = document.querySelector(".close-btn");
    closeButton.addEventListener("click", function() {
        var modal = document.getElementById("appointmentModal");
        modal.style.display = "none";
    });

    // Close the modal if the user clicks anywhere outside of the modal
    window.onclick = function(event) {
        var modal = document.getElementById("appointmentModal");
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
</script>

</body>
</html>