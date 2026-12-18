<?php
session_start();
include("db_connect.php");

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch user details
$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM users WHERE user_id = ?";
$stmt = $database->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone_number = $_POST['phone_number']; // Only updating the phone number
    $profile_image = $_POST['profile_image'];

    // Validate phone number based on starting digits
    $valid = false;

    // Check for valid phone numbers
    if (preg_match("/^01[0-9]{8}$/", $phone_number)) {
        // Starts with 010, 012, 013, 014, 015, 016, 017, 018, 019 and has 10 digits
        $valid = true;
    } elseif (preg_match("/^011[0-9]{8}$/", $phone_number)) {
        // Starts with 011 and has 11 digits (011 followed by 8 more digits)
        $valid = true;
    }

    // If phone number is not valid
    if (!$valid) {
        $error_message = "Invalid Phone Number. Please enter a valid phone number.";
    } else {
        // Handle profile image upload (if needed)
        $profile_image = $user['profile_image'];
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
            $target_dir = "uploads/profiles/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            $target_file = $target_dir . basename($_FILES['profile_image']['name']);
            if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target_file)) {
                $profile_image = $target_file;
            }
        }

        // Update user details in the database (only phone number and profile image)
        $update_query = "UPDATE users SET phone_number = ?, profile_image = ? WHERE user_id = ?";
        $update_stmt = $database->prepare($update_query);
        $update_stmt->bind_param("ssi", $phone_number, $profile_image, $user_id);
        $update_stmt->execute();

        if ($update_stmt->execute()) {
            $_SESSION['message'] = "Profile updated successfully.";
        } else {
            $_SESSION['error'] = "Profile update failed. Please try again.";
        }
        header("Location: patient_profile.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Patient Profile</title>
    <link rel="stylesheet" href="css/styles.css">
    
</head>
<body>

<!-- Modal content -->
<div id="updateModal" class="modal">
    <div class="modal-content">
        <span class="close" id="closeBtn">&times;</span>
        <h2>Update Your Profile</h2>

        <!-- Display error message if phone number is invalid -->
        <?php if (isset($error_message)): ?>
            <p class="error"><?= $error_message ?></p>
        <?php endif; ?>

        <!-- Form to update profile -->
        <form action="update_profile_patient.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="phone_number">Phone Number:</label>
                <input type="text" name="phone_number" value="<?= htmlspecialchars($user['phone_number']) ?>" required>
            </div>

            <!-- Custom "Choose File" button -->
            <label for="profile_image">Profile Image:</label>
                <div class="button-wrap" style="display: inline-block; margin-top: 10px;">
                    <label class="button" for="profile_image_input" style="padding: 12px 18px; background-color: #007bff; font-size: 16px; font-weight: bold; color: #fff; cursor: pointer;">
                        Choose File
                    </label>
                    <!-- Hidden file input -->
                    <input type="file" name="profile_image" id="profile_image_input" style="display: none;" accept="image/*">
                </div>

            <button type="submit">Update Profile</button>
        </form>
    </div>
</div>

<script>
    // Open the modal when the page loads
    window.onload = function() {
        var modal = document.getElementById('updateModal');
        modal.style.display = "block";

        // Close the modal when the user clicks on <span> (x)
        var closeBtn = document.getElementById('closeBtn');
        closeBtn.onclick = function() {
            modal.style.display = "none";
        }

        // Close the modal if the user clicks outside of the modal
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    }
</script>

</body>
</html>
