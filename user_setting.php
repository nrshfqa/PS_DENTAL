<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
include 'db_connect.php';

// Check if the user is logged in, otherwise redirect to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM `faqs`";
$result = $database->query($query);

// Check if email is set in session, if not fetch it from the database
if (!isset($_SESSION['email'])) {
    $sql_get_email = "SELECT email FROM users WHERE user_id = ?";
    $stmt_email = $database->prepare($sql_get_email);
    $stmt_email->bind_param("i", $user_id);
    $stmt_email->execute();
    $result_email = $stmt_email->get_result();
    if ($result_email->num_rows > 0) {
        $user_data = $result_email->fetch_assoc();
        $_SESSION['email'] = $user_data['email'];
    } else {
        $_SESSION['error'] = "Unable to retrieve email from database.";
        header("Location: logout.php");
        exit();
    }
}

$email = $_SESSION['email'];

// Update password functionality
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    $sql_check_password = "SELECT password FROM users WHERE email = ?";
    $stmt_check = $database->prepare($sql_check_password);
    if ($stmt_check === false) {
        die('MySQL prepare error: ' . $database->error);
    }

    $stmt_check->bind_param("s", $email);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        $user_data = $result_check->fetch_assoc();

        if (password_verify($current_password, $user_data['password'])) {
            if ($new_password === $confirm_password) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $sql_update_password = "UPDATE users SET password = ? WHERE email = ?";
                $stmt_update = $database->prepare($sql_update_password);
                if ($stmt_update === false) {
                    die('MySQL prepare error: ' . $database->error);
                }
                $stmt_update->bind_param("ss", $hashed_password, $email);
                if ($stmt_update->execute()) {
                    $_SESSION['message'] = "Password updated successfully.";
                } else {
                    die('Execute failed: ' . $stmt_update->error);
                }
            } else {
                $_SESSION['error'] = "New passwords do not match.";
            }
        } else {
            $_SESSION['error'] = "Current password is incorrect.";
        }
    } else {
        $_SESSION['error'] = "No user found with that email.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <style>
        body {
            display: flex;
       
    font-family: 'Roboto', sans-serif;
        }
 /* Logo image styling */
.logo {
    width: 200px; /* Adjust the size of the logo */
      height: auto; /* Maintain aspect ratio */
     align-items: left;
}


.sidebar {
    width: 250px;
    height: 100vh;
    background-color: rgb(98, 137, 177);
    color: white;
    position: fixed; /* Keeps the sidebar fixed on the left */
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: space-between;
    padding: 20px 0;
}

.sidebar h2 {
    font-size: 24px;
    margin-bottom: 20px;
}

.sidebar p {
    margin-bottom: 30px;
    font-size: 14px;
    text-align: center;
    color: #bdc3c7;
}

.sidebar ul {
    width: 100%;
    list-style: none;
    padding: 0;
    flex-grow: 1;
}

.sidebar ul li {
    width: 100%;
    margin: 10px 0;
}

.sidebar ul li a {
    display: flex;
    align-items: center;
    color: white;
    text-decoration: none;
    padding: 10px;
    border-radius: 5px;
    transition: background-color 0.3s;
}

.sidebar ul li a:hover,
.sidebar ul li a.active {
    background-color: rgb(16, 25, 33);
}

.sidebar ul li a i {
    margin-right: 10px;
    font-size: 18px;
}

.sidebar ul li:last-child {
    margin-top: auto; /* Pushes the logout button to the bottom */
}

/* Dropdown menu for the Booking section */
.sidebar .dropdown {
    position: relative;
}

.sidebar .dropdown .dropdown-toggle {
    display: flex;
    align-items: center;
    padding: 10px;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    transition: background-color 0.3s;
}

.sidebar .dropdown .dropdown-toggle:hover {
    background-color: rgb(16, 25, 33); /* Hover effect */
}

.sidebar .dropdown .dropdown-menu {
    display: none;
    position: absolute;
    top: 50px; /* Adjust this to your layout */
    left: 0;
    background-color: rgb(98, 137, 177);
    width: 100%;
    list-style: none;
    padding: 0;
    margin: 0;
    border-radius: 5px;
    box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
}

.sidebar .dropdown .dropdown-menu li {
    width: 100%;
}

.sidebar .dropdown .dropdown-menu li a {
    display: flex;
    align-items: center;
    color: white;
    padding: 10px;
    text-decoration: none;
    transition: background-color 0.3s;
}

.sidebar .dropdown .dropdown-menu li a:hover {
    background-color: rgb(16, 25, 33);
}

.sidebar .dropdown .dropdown-menu li a i {
    margin-right: 10px;
}

.sidebar .dropdown .toggle-plus {
    margin-left: auto;
    font-size: 20px;
    cursor: pointer;
}

/* Hide the dropdown menu by default */
.sidebar .dropdown.open .dropdown-menu {
    display: block; /* Show the dropdown when the parent has the 'open' class */
}
        .container-fluid {
            margin-left: 250px; /* Leave space for the first sidebar */
            padding: 20px;
            width: calc(100% - 250px); /* Adjust content width */
        }
        .second-sidebar {
    padding: 25px;
    border-radius: 8px;
}



.second-sidebar h4 {
    color: black;
    font-weight: bold;
}
        .main-content {
            padding-left: 20px;
            flex-grow: 1;
        }
        .icon {
            margin-right: 8px;
        }
    </style>
</head>
<body>
    <!-- First Sidebar -->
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
            <li><a href="user_setting.php"class="active"><i class="fas fa-cog"></i> Settings</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content with Second Sidebar -->
    <div class="container-fluid d-flex">
        <!-- Second Sidebar -->
        <div class="second-sidebar">
            <h4>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="icon bi bi-gear" viewBox="0 0 16 16">
                    <path d="M8 4.754a3.246 3.246 0 1 0 0 6.492 3.246 3.246 0 0 0 0-6.492M5.754 8a2.246 2.246 0 1 1 4.492 0 2.246 2.246 0 0 1-4.492 0"/>
                    <path d="M9.796 1.343c-.527-1.79-3.065-1.79-3.592 0l-.094.319a.873.873 0 0 1-1.255.52l-.292-.16c-1.64-.892-3.433.902-2.54 2.541l.159.292a.873.873 0 0 1-.52 1.255l-.319.094c-1.79.527-1.79 3.065 0 3.592l.319.094a.873.873 0 0 1 .52 1.255l-.16.292c-.892 1.64.901 3.434 2.541 2.54l.292-.159a.873.873 0 0 1 1.255.52l.094.319c.527 1.79 3.065 1.79 3.592 0l.094-.319a.873.873 0 0 1 1.255-.52l.292.16c1.64.893 3.434-.902 2.54-2.541l-.159-.292a.873.873 0 0 1 .52-1.255l.319-.094c1.79-.527 1.79-3.065 0-3.592l-.319-.094a.873.873 0 0 1-.52-1.255l.16-.292c.893-1.64-.902-3.433-2.541-2.54l-.292.159a.873.873 0 0 1-1.255-.52zm-2.633.283c.246-.835 1.428-.835 1.674 0l.094.319a1.873 1.873 0 0 0 2.693 1.115l.291-.16c.764-.415 1.6.42 1.184 1.185l-.159.292a1.873 1.873 0 0 0 1.116 2.692l.318.094c.835.246.835 1.428 0 1.674l-.319.094a1.873 1.873 0 0 0-1.115 2.693l.16.291c.415.764-.42 1.6-1.185 1.184l-.291-.159a1.873 1.873 0 0 0-2.693 1.116l-.094.318c-.246.835-1.428.835-1.674 0l-.094-.319a1.873 1.873 0 0 0-2.692-1.115l-.292.16c-.764.415-1.6-.42-1.184-1.185l.159-.291A1.873 1.873 0 0 0 1.945 8.93l-.319-.094c-.835-.246-.835-1.428 0-1.674l.319-.094A1.873 1.873 0 0 0 3.06 4.377l-.16-.292c-.415-.764.42-1.6 1.185-1.184l.292.159a1.873 1.873 0 0 0 2.692-1.115z"/>
                </svg>
                Settings
            </h4>
            <ul class="list-group">
                <li class="list-group-item">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="icon bi bi-key" viewBox="0 0 16 16">
                        <path d="M0 8a4 4 0 0 1 7.465-2H14a.5.5 0 0 1 .354.146l1.5 1.5a.5.5 0 0 1 0 .708l-1.5 1.5a.5.5 0 0 1-.708 0L13 9.207l-.646.647a.5.5 0 0 1-.708 0L11 9.207l-.646.647a.5.5 0 0 1-.708 0L9 9.207l-.646.647A.5.5 0 0 1 8 10h-.535A4 4 0 0 1 0 8m4-3a3 3 0 1 0 2.712 4.285A.5.5 0 0 1 7.163 9h.63l.853-.854a.5.5 0 0 1 .708 0l.646.647.646-.647a.5.5 0 0 1 .708 0l.646.647.646-.647a.5.5 0 0 1 .708 0l.646.647.793-.793-1-1h-6.63a.5.5 0 0 1-.451-.285A3 3 0 0 0 4 5"/>
                        <path d="M4 8a1 1 0 1 1-2 0 1 1 0 0 1 2 0"/>
                    </svg>
                    <a href="#" id="link-login-credentials">Login Credentials</a>
                </li>
                <li class="list-group-item">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="icon bi bi-question-octagon" viewBox="0 0 16 16">
                        <path d="M4.54.146A.5.5 0 0 1 4.893 0h6.214a.5.5 0 0 1 .353.146l4.394 4.394a.5.5 0 0 1 .146.353v6.214a.5.5 0 0 1-.146.353l-4.394 4.394a.5.5 0 0 1-.353.146H4.893a.5.5 0 0 1-.353-.146L.146 11.46A.5.5 0 0 1 0 11.107V4.893a.5.5 0 0 1 .146-.353zM5.1 1 1 5.1v5.8L5.1 15h5.8l4.1-4.1V5.1L10.9 1z"/>
                        <path d="M5.255 5.786a.237.237 0 0 0 .241.247h.825c.138 0 .248-.113.266-.25.09-.656.54-1.134 1.342-1.134.686 0 1.314.343 1.314 1.168 0 .635-.374.927-.965 1.371-.673.489-1.206 1.06-1.168 1.987l.003.217a.25.25 0 0 0 .25.246h.811a.25.25 0 0 0 .25-.25v-.105c0-.718.273-.927 1.01-1.486.609-.463 1.244-.977 1.244-2.056 0-1.511-1.276-2.241-2.673-2.241-1.267 0-2.655.59-2.75 2.286m1.557 5.763c0 .533.425.927 1.01.927.609 0 1.028-.394 1.028-.927 0-.552-.42-.94-1.029-.94-.584 0-1.009.388-1.009.94"/>
                    </svg>
                    <a href="#" id="link-faqs">FAQs</a>
                </li>
            </ul>
        </div>

        <!-- Main Content Area -->
        <div class="main-content">
            <div id="login-credentials-section">
    <h2>Change Password</h2>
    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-success"><?= $_SESSION['message'] ?></div>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error'] ?></div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <form action="user_setting.php" method="POST">
        <div class="form-group">
            <label for="current_password">Current Password:</label>
            <input type="password" name="current_password" class="form-control" required>
        </div>
        <div class="form-group">
    <label for="new_password">New Password:</label>
    <input type="password" id="new_password" name="new_password" class="form-control" oninput="checkPasswordStrength(this.value)" required>
    <div id="password-strength" class="mt-2"></div>
</div>
        <div class="form-group">
            <label for="confirm_password">Confirm New Password:</label>
            <input type="password" name="confirm_password" class="form-control" required>
        </div>
        <button type="submit" name="update_password" class="btn btn-primary">Change Password</button>
    </form>

    <div class="form-group">
    <button class="btn btn-danger" onclick="confirmAccountDeletion()">Delete Account</button>
</div>
<div id="deleteAccountModal" class="modal" style="display:none;">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2>Confirm Account Deletion</h2>
        <p>Are you sure you want to delete your account? This action cannot be undone.</p>
        <button class="btn btn-secondary" onclick="closeModal()">Cancel</button>
        <button class="btn btn-danger" onclick="deleteAccount()">Delete</button>
    </div>
</div>


<script>
 function confirmAccountDeletion() {
    document.getElementById('deleteAccountModal').style.display = 'block';
}

function closeModal() {
    document.getElementById('deleteAccountModal').style.display = 'none';
}

function deleteAccount() {
    // Handle the delete account logic
    alert('Account deletion in process...');
    closeModal();
}

</script>

<script>
    function checkPasswordStrength(password) {
    const strengthText = document.getElementById('password-strength');
    const strength = getPasswordStrength(password);
    strengthText.innerHTML = `<span style="color: ${strength.color}">${strength.message}</span>`;
}

function getPasswordStrength(password) {
    const strongRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;
    const mediumRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[A-Za-z\d@$!%*?&]{6,}$/;

    if (strongRegex.test(password)) {
        return { message: 'Strong', color: 'green' };
    } else if (mediumRegex.test(password)) {
        return { message: 'Medium', color: 'orange' };
    } else {
        return { message: 'Weak', color: 'red' };
    }
}

</script>
</div>

<?php
// Handle the password update logic
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate new password and confirmation match
    if ($new_password !== $confirm_password) {
        $_SESSION['error'] = "New password and confirmation do not match.";
        header("Location: user_setting.php");
        exit();
    }

    // Fetch the current password from the database
    $stmt = $database->prepare("SELECT password FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // Verify the current password
        if (password_verify($current_password, $row['password'])) {
            // Hash the new password
            $hashed_new_password = password_hash($new_password, PASSWORD_DEFAULT);

            // Update the password in the database
            $stmt = $database->prepare("UPDATE users SET password = ? WHERE user_id = ?");
            $stmt->bind_param("si", $hashed_new_password, $user_id);

            if ($stmt->execute()) {
                $_SESSION['message'] = "Password updated successfully.";
            } else {
                $_SESSION['error'] = "Error updating password.";
            }
        } else {
            $_SESSION['error'] = "Current password is incorrect.";
        }
    } else {
        $_SESSION['error'] = "User not found.";
    }

    $stmt->close();
    header("Location: user_setting.php");
    exit();
}
?>

<div class="faq-container">
    <!-- FAQ Section -->
    <div id="faqs-section" style="display: none;">
    <h2>Frequently Asked Questions</h2>
    <div class="faq-list">
        <?php while ($faq = $result->fetch_assoc()): ?>
            <div class="faq-item">
                <h3 class="faq-question" style="cursor: pointer;">
                    <?= htmlspecialchars($faq['question']) ?>
                    <span style="float: right;">&#9660;</span>
                </h3>
                <div class="faq-answer" style="display: none; margin-top: 10px;">
                    <?= nl2br(htmlspecialchars($faq['answer'])) ?>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <!-- Image Section -->
    <div class="faq-image">
        <img src="img/faq2.gif" alt="FAQ Illustration">
    </div>
</div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const faqQuestions = document.querySelectorAll('.faq-question');

        faqQuestions.forEach(question => {
            question.addEventListener('click', () => {
                const answer = question.nextElementSibling;
                const isVisible = answer.style.display === 'block';

                // Toggle the answer's visibility
                answer.style.display = isVisible ? 'none' : 'block';

                // Update the arrow direction
                const arrow = question.querySelector('span');
                arrow.innerHTML = isVisible ? '&#9660;' : '&#9650;';
            });
        });
    });
</script>

<style>
    #faqs-section {
        margin: 20px auto;
        max-width: 800px;
        font-family: Arial, sans-serif;
    }
    .faq-list {
        border: 1px solid #ddd;
        border-radius: 5px;
        padding: 10px;
        background-color: #f9f9f9;
    }
    .faq-item {
        margin-bottom: 15px;
    }
    .faq-question {
        font-size: 18px;
        font-weight: bold;
        margin: 0;
        padding: 10px;
        background-color: #e7e7e7;
        border: 1px solid #ccc;
        border-radius: 3px;
    }
    .faq-question:hover {
        background-color: #d7d7d7;
    }
    .faq-answer {
        font-size: 16px;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 3px;
        background-color: #fff;
    }
</style>

        </div>
    </div>

    <script>
        // JavaScript to toggle between sections
        document.getElementById('link-login-credentials').addEventListener('click', function () {
            document.getElementById('login-credentials-section').style.display = 'block';
            document.getElementById('faqs-section').style.display = 'none';
        });

        document.getElementById('link-faqs').addEventListener('click', function () {
            document.getElementById('faqs-section').style.display = 'block';
            document.getElementById('login-credentials-section').style.display = 'none';
        });
    </script>
</body>
</html>


