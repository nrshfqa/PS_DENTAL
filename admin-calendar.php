<?php
// Include database connection
include ('db_connect.php');

// Get the selected date or default to today's date
$selectedDate = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// Determine if the selected day is a weekend
$dayOfWeek = date('w', strtotime($selectedDate));
$isWeekend = ($dayOfWeek == 0 || $dayOfWeek == 6); // 0 = Sunday, 6 = Saturday

// Fetch scheduled appointments and patient names for the selected date
$appointmentsData = [];
$appointmentsQuery = "
    SELECT 
        a.appointment_date, 
        a.appointment_time, 
        a.dentist_id, 
        u.full_name AS patient_name
    FROM appointments a
    JOIN users u ON a.user_id = u.user_id
    WHERE a.appointment_date = ?
";

$appointmentsStmt = $database->prepare($appointmentsQuery);
$appointmentsStmt->bind_param("s", $selectedDate);
$appointmentsStmt->execute();
$appointmentsResult = $appointmentsStmt->get_result();

while ($row = $appointmentsResult->fetch_assoc()) {
    $appointmentsData[$row['dentist_id']][$row['appointment_time']] = $row['patient_name'];
}


// Fetch all dentist names
$dentistsQuery = "SELECT dentist_id, full_name FROM dentists WHERE full_name LIKE '%Dr.%' ";
$dentistsResult = $database->query($dentistsQuery);

$dentists = [];
while ($row = $dentistsResult->fetch_assoc()) {
    $dentists[$row['dentist_id']] = $row['full_name'];
}

// Define time slots
$timeSlots = [
    "09:00:00", "09:30:00", "10:00:00", "10:30:00", "11:00:00", "11:30:00",
    "12:00:00", "12:30:00", "13:00:00 - 14:30:00", // Break period
    "14:30:00", "15:00:00", "15:30:00", "16:00:00", "16:30:00"
];

// Calculate previous and next dates for navigation
$prevDate = date('Y-m-d', strtotime('-1 day', strtotime($selectedDate)));
$nextDate = date('Y-m-d', strtotime('+1 day', strtotime($selectedDate)));

// Close database connection
$database->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dentist Availability</title>
    <link rel="stylesheet" href="css/admin_calendar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
   
</head>
<body>



<div class="section">
<div class="main">
<h1 >Dentist Availability for:  <?= htmlspecialchars($selectedDate) ?></h1>
</div>


<!-- Date navigation -->
<div class="date-picker">
    <button class="nav-buttons" onclick="changeDate('<?= $prevDate ?>')">◀ Previous</button>
    <input type="date" id="date" value="<?= htmlspecialchars($selectedDate) ?>" onchange="changeDate(this.value)">
    <button class="nav-buttons" onclick="changeDate('<?= $nextDate ?>')">Next ▶</button>
</div>



<!-- Display availability table -->
<div class="table">
<table>
    <thead>
        <tr>
            <th>Time Slot</th>
            <?php foreach ($dentists as $dentistName): ?>
                <th><?= htmlspecialchars($dentistName) ?></th>
            <?php endforeach; ?> 
        </tr>
    </div>
    </thead>
    <tbody>
        <?php foreach ($timeSlots as $slot): ?>
            <tr>
                <td class="<?= strpos($slot, '13:00') !== false ? 'break' : '' ?>"><?= htmlspecialchars($slot) ?></td>
                <?php foreach ($dentists as $dentistId => $dentistName): ?>
                    <?php if (strpos($slot, '13:00') !== false): ?>
                        <td class="break">Break</td>
                    <?php elseif ($isWeekend): ?>
                        <td class="unavailable">Unavailable</td>
                    <?php else: ?>
                        <?php
                        // Determine slot content
                        $patientName = $appointmentsData[$dentistId][$slot] ?? null;
                        $statusClass = $patientName ? 'booked' : 'available';
                        $statusText = $patientName ? htmlspecialchars($patientName) : 'Available';
                        ?>
                        <td class="<?= $statusClass ?>"><?= $statusText ?></td>
                    <?php endif; ?>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
    </tbody>
    
</table>
</div>
</div>  
</div>

<script>
    function changeDate(date) {
        window.location.href = "?date=" + date;
    }
</script>

</body>
</html>