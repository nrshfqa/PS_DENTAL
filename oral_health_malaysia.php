<?php
session_start();
include 'db_connect.php';

// Ensure the patient is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch patient information
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE user_id = ?";
$stmt = $database->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oral Health Tips</title>
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        /* General Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background-color: rgb(98, 137, 177);
            color: white;
            display: flex;
            flex-direction: column;
            padding: 20px 0;
            height: 100vh;
            position: fixed;
        }

        .sidebar img.logo {
            width: 180px;
            margin: 0 auto 20px auto;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar ul li {
            margin: 10px 0;
        }

        .sidebar ul li a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 10px;
            border-radius: 5px;
            transition: 0.3s;
        }

        .sidebar ul li a:hover {
            background-color: rgb(16, 25, 33);
        }

        .main {
            margin-left: 270px;
            padding: 40px 20px;
            flex: 1;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .back-button {
            display: inline-block;
            background-color: #2980b9;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 16px;
            margin-bottom: 20px;
            transition: background-color 0.3s ease;
        }

        .back-button:hover {
            background-color: #3498db;
        }

        h1 {
            font-size: 32px;
            color: #2c3e50;
            text-align: center;
            margin-bottom: 20px;
        }

        .accordion {
            margin-bottom: 20px;
        }

        .accordion-item {
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 10px;
            overflow: hidden;
        }

        .accordion-header {
            background-color: #3498db;
            color: white;
            padding: 15px;
            cursor: pointer;
            font-size: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .accordion-header:hover {
            background-color: #2980b9;
        }

        .accordion-body {
            display: none;
            padding: 15px;
            background-color: #f9f9f9;
            font-size: 16px;
            line-height: 1.6;
            color: #555;
        }

        .accordion-body.show {
            display: block;
        }

        .share-section {
            text-align: center;
            margin-top: 30px;
        }

        .share-section p {
            font-size: 18px;
            color: #555;
            margin-bottom: 10px;
        }

        .share-buttons {
            display: flex;
            justify-content: left;
            gap: 15px;
        }

        .share-button {
            width: 50px;
            height: 50px;
            background-color: #3498db;
            border-radius: 50%;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 20px;
            transition: background-color 0.3s ease;
        }

        .share-button:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <img src="img/gmbr.png" alt="PS Dental Logo" class="logo">
        <ul>
            <li><a href="dashboard.php"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="appointment.php"><i class="fas fa-calendar-alt"></i> Appointments</a></li>
            <li><a href="services.php"><i class="fas fa-concierge-bell"></i> Services</a></li>
            <li><a href="user_setting.php"><i class="fas fa-cog"></i> Settings</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main">
        <a href="dashboard.php" class="back-button">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>

        <h1>Oral Health Tips for Malaysians</h1>

        <div class="accordion">
        <div class="accordion-item">
            <button class="accordion-header">Brush Twice a Day</button>
            <div class="accordion-body">
                <p>Brush your teeth twice a day with fluoride toothpaste. This helps to remove plaque, prevent cavities, and maintain good oral hygiene.</p>
            </div>
        </div>

        <div class="accordion-item">
            <button class="accordion-header">Floss Daily</button>
            <div class="accordion-body">
                <p>Flossing once a day helps remove food particles and plaque from between your teeth, where a toothbrush can't reach.</p>
            </div>
        </div>

        <div class="accordion-item">
            <button class="accordion-header">Visit Your Dentist Regularly</button>
            <div class="accordion-body">
                <p>See a dentist at least once a year for a check-up and professional cleaning. Early detection of problems can prevent major dental issues.</p>
            </div>
        </div>

        <div class="accordion-item">
            <button class="accordion-header">Avoid Sugary Snacks</button>
            <div class="accordion-body">
                <p>Limit sugary and acidic foods and drinks, as they can contribute to tooth decay. Opt for healthier alternatives like fruits and vegetables.</p>
            </div>
        </div>

        <div class="accordion-item">
            <button class="accordion-header">Drink Plenty of Water</button>
            <div class="accordion-body">
                <p>Drinking water throughout the day helps to wash away food particles and bacteria. It also keeps your mouth moist and aids in saliva production.</p>
            </div>
        </div>

        <div class="accordion-item">
            <button class="accordion-header">Use Mouthwash</button>
            <div class="accordion-body">
                <p>Using an antimicrobial mouthwash helps kill bacteria and freshens breath. It can also aid in reducing plaque and gingivitis.</p>
            </div>
        </div>

        <div class="accordion-item">
            <button class="accordion-header">Quit Smoking</button>
            <div class="accordion-body">
                <p>Smoking can stain your teeth, cause gum disease, and increase the risk of oral cancer. Quitting is beneficial for both your oral and overall health.</p>
            </div>
        </div>
        </div>


        <div class="share-section">
            <p>Share this article:</p>
            <div class="share-buttons">
                <button class="share-button" onclick="window.open('https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(window.location.href), '_blank');">
                    <i class="fab fa-facebook-f"></i>
                </button>
                <button class="share-button" onclick="window.open('https://x.com/intent/tweet?url=' + encodeURIComponent(window.location.href), '_blank');">
                    <i class="fab fa-twitter"></i>
                </button>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.accordion-header').forEach(header => {
            header.addEventListener('click', () => {
                const body = header.nextElementSibling;
                body.classList.toggle('show');
            });
        });
    </script>
</body>
</html>
