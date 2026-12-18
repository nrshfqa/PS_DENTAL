<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/login.css">
    <title>Login</title>
</head>
<body>
    <?php
session_start();

$_SESSION["users"] = "";
$_SESSION["user_type"] = "";
$_SESSION['user_id'] = "";

// Set the new timezone
date_default_timezone_set('Asia/Kuala_Lumpur'); // Set the timezone to Malaysia time
$date = date('Y-m-d H:i:s');

$_SESSION["date"] = $date;

// Import database connection
include("db_connect.php");

$error = '';

if ($_POST) {
    $email = $_POST['useremail'];
    $password = $_POST['userpassword'];

    // Query to check if the email exists
    $result = $database->query("SELECT * FROM users WHERE email='$email'");
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        $utype = $user['user_type'];

        // Check user type and credentials
        $checker = $database->query("SELECT * FROM users WHERE email='$email' AND password='$password'");
        if ($checker->num_rows == 1) {
            $_SESSION['users'] = $email;
            $_SESSION['user_type'] = $utype;
            $_SESSION['user_id'] = $user['user_id'];

            if ($rememberMe) {
                setcookie("useremail", $email, time() + (86400 * 30), "/"); // Cookie valid for 30 days
                setcookie("userpassword", $password, time() + (86400 * 30), "/");
            } else {
                setcookie("useremail", "", time() - 3600, "/"); // Delete cookie
                setcookie("userpassword", "", time() - 3600, "/");
            }

            if ($utype == 'patient') {
                header('Location: dashboard.php');
                exit();
            } elseif ($utype == 'admin') {
                $_SESSION['admin_id'] = $user['user_id']; 
                header('Location: admin_dashboard.php');
                exit();
            } elseif ($utype == 'dentist') {
                $_SESSION['dentist_id'] = $user['user_id']; // Set dentist-specific session
                header('Location: dentist_dashboard.php');
                exit();
            }
        } else {
            $error = '<label class="form-label" style="color:rgb(255, 62, 62); text-align:center;">Wrong credentials: Invalid email or password</label>';
        }
    } else {
        $error = '<label class="form-label" style="color:rgb(255, 62, 62); text-align:center;">We can\'t find any account for this email.</label>';
    }
} else {
    if (isset($_COOKIE['useremail']) && isset($_COOKIE['userpassword'])) {
        $_POST['useremail'] = $_COOKIE['useremail'];
        $_POST['userpassword'] = $_COOKIE['userpassword'];
    }
    $error = '<label class="form-label">&nbsp;</label>';
}
?>

    <center>
    <div class="container">
        <table border="0" style="margin: 0; padding: 0; width: 60%;">
            <tr>
                <td>
                    <p class="header-text">Welcome Back!</p>
                </td>
            </tr>
            <div class="form-body">
                <tr>
                    <td>
                        <p class="sub-text">Login with your details to continue</p>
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
                        <label for="userpassword" class="form-label">Password: </label>
                    </td>
                </tr>
                <tr>
                    <td class="label-td">
                        <input type="password" name="userpassword" class="input-text" placeholder="Password" required>
                    </td>
                </tr>
                <tr>
                    <td><br><?php echo $error ?></td>
                </tr>
                <tr>
                    <td>
                        <input type="submit" value="Login" class="login-btn btn-primary btn">
                    </td>
                </tr>
                <tr>
                   <td class="label-td" colspan="2" style="display: flex; justify-content: space-between; align-items: center;">
                   <div>
                   <input type="checkbox" name="remember_me" id="remember_me">
                  <label for="remember_me" class="form-label">Remember Me</label>
              </div>
                 <a href="forgot_pass.php" class="hover-link1 non-style-link">Forgot Password?</a>
              </td>
              </tr>


            </div>
            <tr>
                <td>
                    <br>
                    <label for="" class="sub-text" style="font-weight: 280;">Don't have an account&#63; </label>
                    <a href="signup_select.php" class="hover-link1 non-style-link">Sign Up</a>
                    <br><br><br>
                </td>
            </tr>
            </form>
        </table>
    </div>
    </center>
</body>
</html>
