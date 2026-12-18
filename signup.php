<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/signup.css">
    <title>Sign Up</title>
</head>
<body>
<?php

// Start session
session_start();

// Unset all the server-side session variables
$_SESSION["users"] = "";
$_SESSION["user_type"] = "";

// Set the new timezone
date_default_timezone_set('Asia/Kuala_Lumpur'); // Set the timezone to Malaysia time
$date = date('Y-m-d H:i:s');


// Store the current date in session
$_SESSION["date"] = $date;


    // Import database connection
    include("db_connect.php");
// Get user type from URL parameter
$usertype = isset($_GET['usertype']) ? $_GET['usertype'] : 'patient'; // Default to 'user'

// Redirect back to selection if no user type provided
if (!in_array($usertype, ['patient', 'dentist'])) {
    header("location: signup_select.php");
    exit();
}

if ($_POST) {
    // Create the personal session array with new form fields
    $_SESSION["personal"] = array(
        'fname' => $_POST['fname'],
        'lname' => $_POST['lname'],
        'phone' => $_POST['phone'],
        'age' => $_POST['age'],
        'gender' => $_POST['gender'],
        'usertype' => $usertype,
        'dental_history' => $usertype == 'patient' ? $_POST['dental_history'] : null,
        'specialization' => $usertype == 'dentist' ? $_POST['specialization'] : null,
    );

    header("location: create_acc.php");
    exit();
}

?>

<center>
    <div class="container">
        <table border="0">
            <tr>
                <td colspan="2">
                    <p class="header-text">Sign Up as <?php echo ucfirst($usertype); ?></p>
                    <p class="sub-text">Add Your Personal Details to Continue</p>
                </td>
            </tr>
            <tr>
            <form action="signup.php?usertype=<?php echo $usertype; ?>" method="POST">
                <td class="label-td" colspan="2">
                    <label for="name" class="form-label">Full Name: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td">
                    <input type="text" name="fname" class="input-text" placeholder="First Name" required>
                </td>
                <td class="label-td">
                    <input type="text" name="lname" class="input-text" placeholder="Last Name" required>
                </td>
            </tr>

            <tr>
                <td class="label-td" colspan="2">
                    <label for="phone" class="form-label">Phone Number: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="text" name="phone" class="input-text" placeholder="Phone Number" required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="age" class="form-label">Age: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="number" name="age" class="input-text" placeholder="Age" required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="gender" class="form-label">Gender: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <select name="gender" class="input-text" required>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </td>
            </tr>

            <!-- Fields for users -->
            <?php if ($usertype == 'patient') { ?>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="dental_history" class="form-label">Dental History: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <textarea name="dental_history" class="input-text" placeholder="Any dental history?" required></textarea>
                </td>
            </tr>
            <?php } ?>

            <!-- Fields for dentists -->
            <?php if ($usertype == 'dentist') { ?>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="specialization" class="form-label">Dental Specialization: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="text" name="specialization" class="input-text" placeholder="Enter Specialization (e.g., Orthodontist)" required>
                </td>
            </tr>
            <?php } ?>

            <tr>
                <td>
                    <input type="reset" value="Reset" class="login-btn btn-primary-soft btn" >
                </td>
                <td>
                    <input type="submit" value="Next" class="login-btn btn-primary btn">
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
            </tr>
        </table>
    </div>
</center>
</body>
</html>
