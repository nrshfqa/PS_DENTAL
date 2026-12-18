<?php
session_start();
include 'db_connect.php'; // Ensure this points to the correct DB connection file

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
    // Handle the case where the user record is not found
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
    <title>Dental Care Tips - PS Dental</title>
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/services.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
            * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        .main {
            flex: 1;
            margin-left: 250px;
        }


        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            display: flex;
            min-height: 100vh;
        }
.back-button {
            display: flex;
            align-items: center;
            margin: 20px 0;
            font-size: 18px;
            color: #2980b9;
            text-decoration: none;
        }

        .back-button i {
            margin-right: 10px;
        }

        .back-button:hover {
            color: #1c5d89;
            text-decoration: underline;
        }
.container {
    width: 100%;
    padding: 20px;
    background-color: white;
    box-sizing: border-box; /* Include padding and borders in the element's width */
}

.pageTitle {
    font-size: 32px;
    color: #2C3E50;
    margin-bottom: 20px;
}

.text-center {
    text-align: center;
    font-size: 18px;
    color: #7f8c8d;
    margin-bottom: 20px;
}

.overview-container {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 20px;
    gap: 20px;
}

.overview-text {
    flex: 1;
    max-width: 60%;
}

.overview-video {
    flex: 1;
    max-width: 40%;
    display: flex;
    justify-content: center;
    align-items: center;
}

.overview-video iframe {
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}


.overview-text h2 {
    font-size: 28px;
    color: #2980b9;
    margin-bottom: 10px;
    margin-left: 15px;
}

.overview-text p {
    font-size: 20px;
    line-height: 1.6;
    color: #34495e;
    margin-bottom: 10px;
    margin-left: 15px;
}


.tip-item {
    background-color: #ecf0f1;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
    box-sizing: border-box; /* Ensure padding and border are included in the total size */
}

.tip-item h3 {
    font-size: 24px;
    color: #2980b9;
    margin-bottom: 10px;
}

.tip-item p {
    font-size: 18px;
    line-height: 1.6;
    color: #34495e;
}

.tip-item:hover {
    background-color: #dfe6e9;
    cursor: pointer;
}

.slide {
    background-size: cover;
    height: 250px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    border-radius: 10px;
    margin-bottom: 20px;
}

.content {
    text-align: center;
    background: url('img/oralcare.jpg') no-repeat center center; /* Background image */
    background-size: cover; /* Cover the entire container while maintaining aspect ratio */
    background-position: center center; /* Center the image in the container */
    padding: 30px; 
    border-radius: 10px;
    width: 100%;
    height: 250px;
}


.pageTitle {
    margin-top: 20px;
    font-size: 36px;
    color: white;
    margin: 0;
}

hr {
    width: 50px;
    border: 1px solid #3498db;
    margin: 20px auto;
}

.share-section {
            display: flex;
            justify-content: left;
            align-items: left;
            margin-top: 40px;
        }

        .share-section .share-text {
            font-size: 18px;
            color: #34495e;
            margin-right: 20px;
        }

        .share-buttons {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .share-button {
            background-color: #3498db;
            border: none;
            padding: 10px;
            margin: 0 10px;
            border-radius: 50%;
            color: white;
            font-size: 20px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .share-button:hover {
            background-color: #2980b9;
        }

        .share-button i {
            margin: 0;
        }


    </style>
</head>
<body>
<div class="sidebar">
            <img src="img/gmbr.png" alt="PS Dental Logo" class="logo">
    <ul>
        <li><a href="dashboard.php"class="active"><i class="fas fa-home"></i> Home</a></li>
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
    <div class="main">
    <a href="dashboard.php" class="back-button">
                <i class="fas fa-arrow-left"></i>
            </a>
        <div class="container">
            <div class="slide">
                <div class="content">
                    <h1 class="pageTitle">Dental Care Tips</h1>
                    <p class="text-center">
                        Good dental care habits start early and are key to maintaining oral health. Here are some essential tips to help you keep your teeth and gums healthy.
                    </p>
                    <hr>
                </div>
            </div>

            <div class="overview-container">
    <div class="overview-text">
        <h2>Overview</h2>
        <p>
            Good oral health helps you enjoy life. It lets you: speak clearly; taste, chew, and swallow delicious and nutritious foods; and show your feelings through facial expressions such as smiling.
        </p>
        <p>
            If you protect your oral health with good oral hygiene practices (brushing and flossing), the odds are in your favor you can keep your teeth for a lifetime.
        </p>
    </div>
    <div class="overview-video">
        <iframe width="400" height="225" 
                src="https://www.youtube.com/embed/OMDb6cZj2RM?si=TmFb-TDVL1UQkLs8" 
                title="YouTube video player" 
                frameborder="0" 
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                allowfullscreen>
        </iframe>
    </div>
</div>


            <!-- Tips List Section -->
            <div id="tips-list">
                <div class="tip-item">
                    <h3>1. Brush Your Teeth Twice Daily</h3>
                    <p>Use a soft-bristled toothbrush and fluoride toothpaste to clean your teeth thoroughly twice a day, in the morning and before bedtime.</p>
                </div>

                <div class="tip-item">
                    <h3>2. Use Fluoride Toothpaste</h3>
                    <p>Fluoride helps to strengthen tooth enamel and protect against cavities. Choose a toothpaste with fluoride for optimal oral care.</p>
                </div>

                <div class="tip-item">
                    <h3>3. Floss Daily</h3>
                    <p>Flossing removes plaque and food particles from between your teeth where your toothbrush can't reach.</p>
                </div>

                <div class="tip-item">
                    <h3>4. Regular Dental Check-ups</h3>
                    <p>Visit your dentist every six months for professional cleanings, cavity checks, and personalized oral health advice.</p>
                </div>

                <div class="tip-item">
                    <h3>5. Maintain a Healthy Diet</h3>
                    <p>Limit sugary and acidic foods to protect your teeth and gums. Opt for a balanced diet with plenty of water.</p>
                </div>
            </div>

            <div class="share-section">
                <p class="share-text">Share this post:</p>
                <div class="share-buttons">
                    <button class="share-button" onclick="window.open('https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(window.location.href), '_blank');">
                        <i class="fab fa-facebook"></i>
                    </button>
                    <button class="share-button" onclick="window.open('https://x.com/intent/tweet?url=' + encodeURIComponent(window.location.href), '_blank');">
                        <i class="fab fa-twitter"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
