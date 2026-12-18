<?php

include 'db_connect.php'; // Include your database connection file

$response = ['status' => 'error', 'message' => 'Something went wrong.'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && isset($_POST['appointment_id'])) {
        $appointment_id = intval($_POST['appointment_id']);

        if ($_POST['action'] === 'accept') {
            // Accept appointment: Set status to 'Scheduled'
            $sql = "UPDATE appointments SET status = 'Scheduled' WHERE appointment_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $appointment_id);

            if ($stmt->execute()) {
                $response = ['status' => 'success', 'message' => 'Appointment accepted successfully!'];
            } else {
                $response = ['status' => 'error', 'message' => 'Error accepting appointment. Please try again.'];
            }
        } elseif ($_POST['action'] === 'reject') {
            // Reject appointment: Set status to 'Cancelled'
            $sql = "UPDATE appointments SET status = 'Cancelled' WHERE appointment_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $appointment_id);

            if ($stmt->execute()) {
                $response = ['status' => 'success', 'message' => 'Appointment rejected successfully!'];
            } else {
                $response = ['status' => 'error', 'message' => 'Error rejecting appointment. Please try again.'];
            }
        }
        $stmt->close();
    } 
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_appointment_id'])) {
      $appointment_id = intval($_POST['edit_appointment_id']);
      $dentist_id = intval($_POST['dentist_id']);
  
      // Update the dentist for the selected appointment
      $sql = "UPDATE appointments SET dentist_id = ? WHERE appointment_id = ?";
      $stmt = $conn->prepare($sql);
      $stmt->bind_param("ii", $dentist_id, $appointment_id);
  
      if ($stmt->execute()) {
          $response = ['status' => 'success', 'message' => 'Dentist updated successfully!'];
      } else {
          $response = ['status' => 'error', 'message' => 'Error updating dentist. Please try again.'];
      }
      $stmt->close();
    }
}

$conn->close();

// Return response as JSON
echo json_encode($response);
?>