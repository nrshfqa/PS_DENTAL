<?php
session_start();
include 'db_connect.php'; // Include your database connection file
date_default_timezone_set('Asia/Kuala_Lumpur'); // Set the timezone to Malaysia time

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(403); // Forbidden
    echo json_encode(['error' => 'Unauthorized access']);
    exit();
}

// Read and decode the POST data
$data = json_decode(file_get_contents("php://input"), true);
$date = $data['date'] ?? null;

// Validate the input
if (!$date) {
    http_response_code(400); // Bad Request
    echo json_encode(['error' => 'Invalid date provided']);
    exit();
}

// Define available time slots for the day (09:00 AM to 04:00 PM in 30-minute intervals)
$allSlots = [];
for ($hour = 9; $hour <= 16; $hour++) { // Loop from 09:00 to 16:00
    for ($minute = 0; $minute < 60; $minute += 30) { // 30-minute intervals
        $time = sprintf('%02d:%02d:00', $hour, $minute); // Format as HH:MM:SS
        $allSlots[] = $time;
    }
}

// Remove break time slots (1:00 PM to 2:00 PM)
$allSlots = array_filter($allSlots, function ($slot) {
    return !($slot >= '13:00:00' && $slot < '14:30:00');
});

// Check if the provided date is today and filter out past time slots
$currentDate = date('Y-m-d');
$currentTime = date('H:i:s');
if ($date === $currentDate) {
    $allSlots = array_filter($allSlots, function ($slot) use ($currentTime) {
        return $slot >= $currentTime; // Only include slots from the current time onwards
    });
}

// Query to fetch booked slots and their counts for the selected date
$sql = "
    SELECT appointment_time, COUNT(*) as slot_count
    FROM appointments
    WHERE appointment_date = ? AND status = 'booked'
    GROUP BY appointment_time
";
$stmt = $database->prepare($sql);
if (!$stmt) {
    http_response_code(500); // Internal Server Error
    echo json_encode(['error' => 'Database error: ' . $database->error]);
    exit();
}

$stmt->bind_param("s", $date);
$stmt->execute();
$result = $stmt->get_result();

$bookedSlots = [];
while ($row = $result->fetch_assoc()) {
    $bookedSlots[$row['appointment_time']] = $row['slot_count'];
}
$stmt->close();

// Create a response array with availability status
$response = [];
foreach ($allSlots as $slot) {
    $isAvailable = true;

    // Check if the slot is fully booked
    if (isset($bookedSlots[$slot]) && $bookedSlots[$slot] >= 12) {
        $isAvailable = false;
    }

    $response[] = [
        'time' => $slot,
        'is_available' => $isAvailable
    ];
}

// Return the response as JSON
header('Content-Type: application/json');
echo json_encode($response);
?>
