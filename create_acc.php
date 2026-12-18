<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/signup.css">
        
    <title>Create Account</title>
    <style>
        .container{
            animation: transitionIn-X 0.5s;
        }
    </style>
</head>
<body>


<?php
session_start();

// Initialize error and timezone
$error = '';
date_default_timezone_set('Asia/Kuala_Lumpur'); // Set the timezone to Malaysia time
$date = date('Y-m-d H:i:s');

// Database connection
include("db_connect.php");

if ($_POST) {
    // Safely access session variables
    $personalData = $_SESSION['personal'] ?? [];
    $fname = $personalData['fname'] ?? '';
    $lname = $personalData['lname'] ?? '';
    $phone = $personalData['phone'] ?? '';
    $age = $personalData['age'] ?? '';
    $gender = $personalData['gender'] ?? '';
    $usertype = $personalData['usertype'] ?? ''; // Default to 'user'
    $dental_history = $personalData['dental_history'] ?? null;
    $specialization = $personalData['specialization'] ?? null;

    $full_name = trim("$fname $lname");
    $email = $_POST['newemail'];
    $password = $_POST['newpassword'];
    $confirm_password = $_POST['cpassword'];

    if ($password === $confirm_password) {
        // Check if the email is already registered
        $sqlCheck = "SELECT * FROM users WHERE email = ?";
        $stmt = $database->prepare($sqlCheck);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = '<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Email is already registered.</label>';
        } else {
            // Start a transaction
            $database->begin_transaction();

            try {
                // Insert user into the users table
                $sqlInsertUser = "INSERT INTO users (full_name, email, password, phone_number, user_type, created_at, updated_at, age, gender) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $database->prepare($sqlInsertUser);
                $stmt->bind_param("sssssssis", $full_name, $email, $password, $phone, $usertype, $date, $date, $age, $gender);
                $stmt->execute();

                // Get the user_id of the newly inserted user
                $user_id = $database->insert_id;

                // If the user type is 'user', insert into the patients table
                if ($usertype === 'patient') {
                    $sqlInsertPatient = "INSERT INTO patients (user_id, full_name, phone_number, age, gender, dental_history, registration_date) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)";
                    $stmt = $database->prepare($sqlInsertPatient);
                    $stmt->bind_param("ississs", $user_id, $full_name, $phone, $age, $gender, $dental_history, $date);
                    $stmt->execute();
                }

                // Commit the transaction
                $database->commit();

                // Set session variables for the user
                $_SESSION["users"] = $email;
                $_SESSION["user_type"] = $usertype;
                $_SESSION["username"] = $fname;

                // Redirect based on user type
                if ($usertype === 'patient') {
                    header("Location: dashboard.php");
                } elseif ($usertype === 'dentist') {
                    header("Location: dentist_dashboard.php");
                }
                exit();
            } catch (Exception $e) {
                // Rollback the transaction on error
                $database->rollback();
                $error = '<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Error creating account: ' . $e->getMessage() . '</label>';
            }
        }
    } else {
        $error = '<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Passwords do not match. Please try again.</label>';
    }
}

?>



<center>
    <div class="container">
        <table border="0" style="width: 69%;">
            <tr>
                <td colspan="2">
                    <p class="header-text">Let's Get Started</p>
                    <p class="sub-text">It's okay, now create your user account.</p>
                </td>
            </tr>
            <form action="" method="POST">
            <tr>
                <td class="label-td" colspan="2">
                    <label for="newemail" class="form-label">Email: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="email" name="newemail" class="input-text" placeholder="Email Address" required>
                </td>
            <tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="newpassword" class="form-label">Create New Password: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="password" name="newpassword" class="input-text" placeholder="New Password" required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="cpassword" class="form-label">Confirm Password: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="password" name="cpassword" class="input-text" placeholder="Confirm Password" required>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <?php echo $error; ?>
                </td>
            </tr>
            <tr>
                <td>
                    <input type="reset" value="Reset" class="login-btn btn-primary-soft btn">
                </td>
                <td>
                    <input type="submit" value="Sign Up" class="login-btn btn-primary btn">
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <br>
                    <label for="" class="sub-text" style="font-weight: 280;">Already have an account&#63; </label>
                    <a href="login.php" class="hover-link1 non-style-link">Login</a>
                    <br><br><br>
                </td>
            </tr>
            </form>
        </table>
    </div>
</center>
</body>
</html>
