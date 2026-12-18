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
$query = "SELECT * FROM `users` WHERE `user_id` = ?";
$stmt = $database->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = $_POST['phone_number']; // Only updating the phone number

    // Handle profile image upload (if needed)
    $profile_image = $user['profile_image'];
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "uploads/profiles/";
        $target_file = $target_dir . basename($_FILES['profile_image']['name']);
        if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target_file)) {
            $profile_image = $target_file;
        }
    }

    // Update user details in the database (only phone number and profile image)
    $update_query = "UPDATE patients SET full_name = ?, phone_number = ?, dental_history = ?, profile_picture = ? WHERE user_id = ?";
        $update_stmt = $database->prepare($update_query);
        $update_stmt->bind_param("ssssi", $full_name, $phone_number, $dental_history, $profile_picture, $user_id);
        
        if ($update_stmt->execute()) {
            $_SESSION['message'] = "Profile updated successfully.";
        } else {
            $_SESSION['error'] = "Profile update failed. Please try again.";
        }

        header("Location: patient_profile.php");
        exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="css/main.css">
    <title>Patient Profile</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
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

    <div class="container">
    <a href="dashboard.php" class="back-button">
                <i class="fas fa-arrow-left"></i>
            </a>
        <h1>Patient Profile</h1>
        <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-success"><?= $_SESSION['message'] ?></div>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error'] ?></div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

        <form action="update_profile_patient.php" method="POST" enctype="multipart/form-data">
        <div class="profile-image" style="text-align: center;">
        <?php if (!empty($user['profile_image']) && file_exists($user['profile_image'])): ?>
            <img src="<?= $user['profile_image'] ?>" alt="Profile Image" width="150" height="150">
        <?php else: ?>
            <img src="uploads/default_profile.jpg" alt="Default Profile Image" width="150" height="150">
        <?php endif; ?>
    </div>

                <!-- Custom "Choose File" button -->
                <!-- <div class="button-wrap" style="display: inline-block; margin-top: 10px;">
                    <label class="button" for="profile_image_input" style="padding: 12px 18px; background-color: #007bff; font-size: 16px; font-weight: bold; color: #fff; cursor: pointer;">
                        Choose File
                    </label>
                    <!-- Hidden file input -->
                <!--    <input type="file" name="profile_image" id="profile_image_input" style="display: none;" accept="image/*">
                </div> -->
            

            <div class="form-group">
                <label for="full_name">Name:</label>
                <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" readonly >
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" readonly >
            </div>

            <div class="form-group" style="display: flex; gap: 10px;">
                <div style="flex: 1;">
                    <label for="phone_number">Phone Number:</label>
                    <input type="text" name="phone_number" value="<?= htmlspecialchars($user['phone_number'] ?? '') ?>" readonly>
                    </div>

                <div style="flex: 1;">
                    <label for="age">Age:</label>
                    <input type="text" name="age" value="<?= htmlspecialchars($user['age']) ?>" readonly>
                </div>

                <div style="flex: 1;">
                    <label for="gender">Gender:</label>
                    <input type="text" name="gender" value="<?= htmlspecialchars($user['gender']) ?>" readonly>
                </div>
            </div>
            
            
            <!-- Update Profile Button -->
            <div style="text-align: right; margin-top: 20px;">
                <a href="update_profile_patient.php" class="button" style="padding: 12px 18px; background-color: #007bff; font-size: 16px; font-weight: bold; color: #fff; text-decoration: none; border-radius: 5px;">
            Update Profile
                </a>
            </div>
        </form>
    </div>
</body>
</html>
