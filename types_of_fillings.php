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
// Hardcoded author name and publication date
$author_name = "Dr. Aishah Azman";
$published_date = "January 20, 2024";


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Types of Fillings - PS Dental</title>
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
    font-size: 36px;
    color: #2C3E50;
    margin-bottom: 10px;
    text-align: left;
}


.tip-item p {
    font-size: 18px;
    line-height: 1.8;
    color: #34495e;
    font-family: 'Georgia', serif;
    margin-bottom: 10px;
}

.overview-container {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 10px; /* Reduced margin */
    gap: 20px;
}


.overview-text {
    flex: 1;
    max-width: 60%;
}

.overview-image {
    flex: 1;
    max-width: 40%;
    display: flex;
    justify-content: center;
    align-items: center;
    height: auto;
}

.overview-image img {
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    max-width: 40%;
    height: auto;
}

.overview-text h2 {
    font-size: 28px;
    color: #2980b9;
    margin-bottom: 10px;
    margin-left: 15px;
}

.overview-text p {
    font-size: 18px; /* Larger and consistent font size */
    line-height: 1.8; /* Comfortable line spacing */
    color: #34495e; /* Better contrast for readability */
    font-family: 'Georgia', serif; /* Consistent font across the content */
    margin-bottom: 15px; /* Space between paragraphs */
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
    line-height: 1.8;
    color: #34495e;
    font-family: 'Georgia', serif;
    margin-bottom: 10px;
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
    background: url('img/fillings.jpg') no-repeat center center; /* Background image */
    background-size: cover; /* Ensure the image covers the entire container */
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

        .modal {
            display: none; /* Hidden by default */
            position: fixed;
            z-index: 999; /* Ensure it's above everything else */
            padding-top: 100px; /* Location of the box */
            left: 0;
            top: 0;
            width: 100%; /* Full width */
            height: 100%; /* Full height */
            overflow: auto; /* Enable scrolling if needed */
            background-color: rgb(0,0,0); /* Fallback color */
            background-color: rgba(0,0,0,0.9); /* Black w/ opacity */
        }

        .modal-content {
            margin: auto;
            display: block;
            width: 40%;
            max-width: 700px;
            max-height: 80%;
            
        }

        .modal-content img {
            width: 50%;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
        }

        /* Close button for modal */
        .close {
            position: absolute;
            top: 15px;
            right: 35px;
            color: #f1f1f1;
            font-size: 40px;
            font-weight: bold;
            transition: 0.3s;
        }

        .close:hover,
        .close:focus {
            color: #bbb;
            text-decoration: none;
            cursor: pointer;
        }

.cta-button {
    display: inline-block;
    padding: 10px 20px;
    background-color: #3498db;
    color: white;
    font-size: 18px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.cta-button:hover {
    background-color: #2980b9;
}

.article-meta {
    font-size: 14px;
    color: #7f8c8d;
    margin-bottom: 20px;
    text-align: left;
}
.article-meta strong {
    color: #2C3E50;
}


    </style>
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
    <div class="main">
    <a href="dashboard.php" class="back-button">
                <i class="fas fa-arrow-left"></i>
            </a>
        <div class="container">
        <div class="slide">
        <div class="content">
            <h1 class="pageTitle">Types of Fillings</h1>
            <p class="article-meta">
                    By <strong><?php echo $author_name; ?></strong> |
                    Published on <strong><?php echo $published_date; ?></strong>
                </p>
            <p class="text-center">
                Learn about the different types of dental fillings available and how they can restore your smile.
            </p>
            <button class="cta-button" onclick="window.location.href='book_appointment.php'">
                Book a Consultation
            </button>
        </div>
    </div>

    <!-- Overview Section -->
    <div class="overview-container">
        <div class="overview-text">
            <h2>Overview</h2>
            <p>Dental fillings are used to repair cavities or fix minor chips and cracks in your teeth. They restore the function and appearance of damaged teeth.</p>
            <p>If you protect your oral health with good oral hygiene practices, fillings can last a long time, providing you with a healthy smile.</p>
        </div>
        <div class="overview-image">
            <img src="img/dental-filling.jpg" alt="Dental Fillings" onclick="openModal()">
        </div>
    </div>

    <!-- Modal Section -->
    <div id="myModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <img src="img/dental-filling.jpg" alt="Dental Fillings">
        </div>
    </div>
    <!-- Your existing JavaScript and HTML -->
    <script>
        // JavaScript to open and close the modal
        function openModal() {
            document.getElementById('myModal').style.display = "block";
        }

        function closeModal() {
            document.getElementById('myModal').style.display = "none";
        }
    </script>



            <!-- Fillings List Section -->
            <div id="fillings-list">
                <div class="tip-item">
                    <h3>1. Amalgam Fillings</h3>
                    <p>These silver-colored fillings are strong and durable, often used for back teeth that endure heavy chewing forces.</p>
                </div>

                <div class="tip-item">
                    <h3>2. Composite Fillings</h3>
                    <p>Tooth-colored and aesthetically pleasing, composite fillings blend seamlessly with your natural teeth.</p>
                </div>

                <div class="tip-item">
                    <h3>3. Gold Fillings</h3>
                    <p>Gold fillings are durable and long-lasting, though they are more expensive than other options.</p>
                </div>

                <div class="tip-item">
                    <h3>4. Glass Ionomer Fillings</h3>
                    <p>These fillings release fluoride, which helps protect teeth from further decay. They're commonly used for children or temporary fillings.</p>
                </div>

                <div class="tip-item">
                    <h3>5. Porcelain Fillings</h3>
                    <p>Highly resistant to staining, porcelain fillings are custom-made in a lab and bonded to your teeth for a natural appearance.</p>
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

