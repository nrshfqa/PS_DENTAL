<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/signup.css">
    <title>Reset Password</title>
</head>
<body>
    <?php
    $error = '';
    $success = '';

    if ($_POST) {
        include("db_connect.php");

        $email = $_POST['useremail'];
        $newPassword = $_POST['newpassword'];
        $confirmPassword = $_POST['confirmpassword'];

        if ($newPassword === $confirmPassword) {
            // Check if the email exists
            $result = $database->query("SELECT * FROM users WHERE email='$email'");
            if ($result->num_rows == 1) {
                // Update the password
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                $update = $database->query("UPDATE users SET password='$hashedPassword' WHERE email='$email'");
                if ($update) {
                    $success = '<label class="form-label" style="color:rgb(62, 255, 62); text-align:center;">Password successfully updated.</label>';
                } else {
                    $error = '<label class="form-label" style="color:rgb(255, 62, 62); text-align:center;">Error updating password. Please try again later.</label>';
                }
            } else {
                $error = '<label class="form-label" style="color:rgb(255, 62, 62); text-align:center;">No account found with this email.</label>';
            }
        } else {
            $error = '<label class="form-label" style="color:rgb(255, 62, 62); text-align:center;">Passwords do not match.</label>';
        }
    } else {
        $error = '<label class="form-label">&nbsp;</label>';
    }
    ?>

    <center>
        <div class="container">
            <table border="0" style="margin: 0; padding: 0; width: 60%;">
                <tr>
                    <td>
                        <p class="header-text">Reset Password</p>
                    </td>
                </tr>
                <div class="form-body">
                    <tr>
                        <td>
                            <p class="sub-text">Enter your email and new password</p>
                        </td>
                    </tr>
                    <tr>
                        <form action="" method="POST">
                        <td class="label-td">
                            <label for="useremail" class="form-label">Email: </label>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-td">
                            <input type="email" name="useremail" class="input-text" placeholder="Email Address" required>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-td">
                            <label for="newpassword" class="form-label">New Password: </label>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-td">
                            <input type="password" name="newpassword" class="input-text" placeholder="New Password" required>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-td">
                            <label for="confirmpassword" class="form-label">Confirm Password: </label>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-td">
                            <input type="password" name="confirmpassword" class="input-text" placeholder="Confirm Password" required>
                        </td>
                    </tr>
                    <tr>
                        <td><br><?php echo $error; ?><?php echo $success; ?></td>
                    </tr>
                    <tr>
                        <td>
                            <input type="submit" value="Reset Password" class="login-btn btn-primary btn">
                        </td>
                    </tr>
                    </form>
                </div>
                <tr>
                    <td>
                        <br>
                        <label for="" class="sub-text" style="font-weight: 280;">Remembered your password&#63; </label>
                        <a href="login.php" class="hover-link1 non-style-link">Login</a>
                        <br><br><br>
                    </td>
                </tr>
            </table>
        </div>
    </center>
</body>
</html>
