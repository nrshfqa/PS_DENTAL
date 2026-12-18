<?php
session_start();
include 'db_connect.php'; // Include your database connection file
// Set the timezone to Malaysia
date_default_timezone_set('Asia/Kuala_Lumpur'); // Set the timezone to Malaysia time


// Check if the patient is logged in, otherwise redirect to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch patient information from the database
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE user_id = ?";
$stmt = $database->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    // If patient doesn't exist, logout and redirect to login
    session_destroy();
    header("Location: login.php");
    exit();
}

// Count unread notifications
$sql_unread_count = "SELECT COUNT(*) AS unread_count FROM notifications WHERE user_id = ? AND is_read = 0";
$stmt_unread_count = $database->prepare($sql_unread_count);
$stmt_unread_count->bind_param("i", $user_id);
$stmt_unread_count->execute();
$result_unread_count = $stmt_unread_count->get_result();
$unread_count = $result_unread_count->fetch_assoc()['unread_count'];


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_as_read'])) {
    $sql_mark_read = "UPDATE notifications SET is_read = 1 WHERE user_id = ?";
    $stmt_mark_read = $database->prepare($sql_mark_read);
    $stmt_mark_read->bind_param("i", $user_id);
    $stmt_mark_read->execute();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard</title>
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.12.2/lottie.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <script src="slider.js"></script>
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

<script>
    document.addEventListener('DOMContentLoaded', function() {
    // Add click event listener to the plus sign
    document.querySelector('.dropdown .toggle-plus').addEventListener('click', function(event) {
        event.preventDefault(); // Prevent default link behavior
        const dropdown = this.closest('.dropdown'); // Find the parent dropdown

        // Toggle the 'open' class on the dropdown
        dropdown.classList.toggle('open');
    });
});

</script>
<div class="main">
<div class="header">
    <h1>Welcome, <?php echo htmlspecialchars($user['full_name']); ?></h1>
    <div class="date-user-container">
        <p class="date">Today's Date: <?php echo date("Y-m-d"); ?></p>
        <div class="notification-menu">
        <i class="fas fa-bell" onclick="toggleNotificationDropdown()">
        <!-- Show count if there are unread notifications -->
        <?php if ($unread_count > 0): ?>
            <span class="notification-count"><?php echo $unread_count; ?></span>
        <?php endif; ?>
    </i>
    <div class="dropdown-menu" id="notification-dropdown">
        <!-- Notifications will be dynamically populated here -->
        <?php
        $sql_notifications = "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 5";
        $stmt_notifications = $database->prepare($sql_notifications);
        $stmt_notifications->bind_param("i", $user_id);
        $stmt_notifications->execute();
        $result_notifications = $stmt_notifications->get_result();

        if ($result_notifications->num_rows > 0) {
            while ($notification = $result_notifications->fetch_assoc()) {
                echo "<a href='#'>
                        <i class='fas fa-info-circle'></i> " . htmlspecialchars($notification['message']) . "
                        <span class='time'>" . date("M d, Y h:i A", strtotime($notification['created_at'])) . "</span>
                      </a>";
            }
        } else {
            echo "<p>No new notifications</p>";
        }
        ?>

      <!-- Clear All Notifications -->
<form method="POST" action="clear_notifications.php" style="text-align: center; margin-top: 10px;">
    <button type="submit" class="button clear-notifications"
        style="background-color: #f44336; color: white; border: none; padding: 5px 10px; border-radius: 4px;"
        <?php echo ($result_notifications->num_rows == 0) ? 'disabled' : ''; ?>>
        Clear All Notifications
    </button>
</form>
    </div>
</div>

<script>
    function toggleNotificationDropdown() {
    const dropdown = document.getElementById("notification-dropdown");
    dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";

    // Send an AJAX request to mark notifications as read
    if (dropdown.style.display === "block") {
        fetch('mark_notifications_read.php', { method: 'POST' });
    }
}

</script>
        <div class="user-menu">
           <i class="fas fa-solid fa-user" onclick="toggleDropdown()"></i> 
            <div class="dropdown-menu" id="dropdown-menu">
                <a href="patient_profile.php"><i class="fas fa-solid fa-address-card"></i>My Profile</a>
                <a href="user_setting.php"><i class="fas fa-cog"></i> Settings</a>
                <ul class="logout-section">
        <li class="logout"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
            </div>
        </div>
    </div>
</div>
<script>

    function toggleNotificationDropdown() {
        const dropdown = document.getElementById("notification-dropdown");
        dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
    }

    // Close notification dropdown if clicked outside
    window.onclick = function(event) {
        if (!event.target.matches('.fa-bell')) {
            const dropdown = document.getElementById("notification-dropdown");
            if (dropdown && dropdown.style.display === "block") {
                dropdown.style.display = "none";
            }
        }
    };

</script>

<script>
    function toggleDropdown() {
        const dropdown = document.getElementById("dropdown-menu");
        dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
    }

    // Close dropdown if clicked outside
    window.onclick = function(event) {
        if (!event.target.matches('.fas.fa-user')) {
            const dropdown = document.getElementById("dropdown-menu");
            if (dropdown && dropdown.style.display === "block") {
                dropdown.style.display = "none";
            }
        }
    };
</script>

    <section class="home">
    <div class="static-slide" style="background:url('img/hospital.png') no-repeat center center; background-size:cover;">
        <div class="content">
            <span> Book Your Appointment Now</span>
            <h3>Need a dental check-up or consultation? Book your appointment with just a click!</h3>
            <a href="book_appointment.php" class="button">Book Now</a>
        </div>
    </div>
</section>


    <div class="section">
        <h2>YOUR UPCOMING BOOKINGS</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Appointment Number</th>
                    <th>Session Title</th>
                    <th>Doctor</th>
                    <th>Scheduled Date & Time</th>
                </tr>
            </thead>
            <tbody>
                <?php
               $sql_appointments = "SELECT * FROM appointments WHERE user_id = ? AND appointment_date >= ? AND status IN ('Pending', 'Approved') ORDER BY appointment_date ASC";
                $stmt_appointments = $database->prepare($sql_appointments);
                $today = date("Y-m-d");
                $stmt_appointments->bind_param("is", $user_id, $today);
                $stmt_appointments->execute();
                $appointments_result = $stmt_appointments->get_result();
                
                if ($appointments_result->num_rows > 0) {
                    while ($appointment = $appointments_result->fetch_assoc()) {
                        echo "<tr>
                            <td>{$appointment['appointment_id']}</td>
                            <td>{$appointment['service_name']}</td>
                            <td>{$appointment['dentist_id']}</td>
                            <td>{$appointment['appointment_date']} at {$appointment['appointment_time']}</td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' style='text-align:center;'>No data available</td></tr>";
                }
                ?>
            </tbody>
        </table>
        <a href="appointment.php" class="button">Show all Bookings</a>
    </div>

    <div class="section">
    <h2>AVAILABLE SERVICES</h2>
    <div class="services-grid">
        <?php
        // Fetch a limited number of services from the database
        $sql_services = "SELECT service_id, service_name FROM services LIMIT 4"; // Fetch only necessary fields
        $result_services = $database->query($sql_services);

        if ($result_services->num_rows > 0) {
            while ($service = $result_services->fetch_assoc()) {
                echo "
                    <div class='service-card'>
                        <div class='service-image'>
                            <img src='img/services/{$service['service_id']}.jpg' alt='" . htmlspecialchars($service['service_name']) . "'>
                        </div>
                        <h3>" . htmlspecialchars($service['service_name']) . "</h3>
                    </div>
                ";
            }
        } else {
            echo "<p>No services available at the moment.</p>";
        }
        ?>
    </div>
    <a href="services.php" class="button">View All Services</a>
</div>

<div class="section">
    <div class="slider-and-dental-composite">
        <!-- Slider Section -->
        <div class="slider-section">
            <h3>Read Our Articles</h3>
            <p>Tips for a Bright and Healthy Smile</p>
            <div class="slider">
                <div class="slide active">
                    <img src="img/oralcare.jpg" alt="Dental Care" class="slide-image">
                    <div class="slide-content">
                        <h3>How to Take Care of Your Teeth</h3>
                        <p>Learn the basics of dental hygiene and tips for healthy teeth.</p>
                        <a href="dental_care_tips.php" class="button">Read More</a>
                    </div>
                </div>
                <div class="slide">
            <img src="img/smiling.jpg" alt="Oral Health" class="slide-image">
            <div class="slide-content">
                <h3>Oral Health Among Malaysians</h3>
                <p>Discover the current state of oral health in Malaysia and tips for improvement.</p>
                <a href="oral_health_malaysia.php" class="button">Learn More</a>
            </div>
        </div>
        <div class="slide">
            <img src="img/fillings2.jpg" alt="Dental Fillings" class="slide-image">
            <div class="slide-content">
                <h3>Types of Fillings</h3>
                <p>Best Dental Options for Cavity Treatments.</p>
                <a href="types_of_fillings.php" class="button">Read More</a>
            </div>
        </div>
                <!-- Additional slides -->
                <div class="slider-controls">
    <button class="prev">
        <span class="icon">&larr;</span>
    </button>
    <button class="next">
        <span class="icon">&rarr;</span>
    </button>
</div>
            </div>
        </div>

        <!-- Dental Composite (Lottie Animation) -->
        <div class="dental-composite">
            <div id="shape-animation"></div>
        </div>
    </div>
</div>

<!-- Info Section -->
<div class="section">
  <div class="info-section">
    <div class="map-container">
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3972.377906697022!2d100.30016607581416!3d5.35917313559586!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x304ac1a7d62cc801%3A0xc88b5f2dfa1530aa!2sPusat%20Sejahtera%20(Kesihatan%20%26%20Pergigian)%20USM!5e0!3m2!1sen!2smy!4v1735886101254!5m2!1sen!2smy"
        width="100%"
        height="100%"
        style="border:0;"
        allowfullscreen=""
        loading="lazy">
      </iframe>
    </div>

    <div class="clinic-details">
    <h2>ABOUT US</h2>
      <p>
        Pusat Sejahtera Dental at Universiti Sains Malaysia (USM) is committed to providing high-quality dental care to students, staff, and their dependents. Established in 1969, it offers a range of services, from routine check-ups to specialized treatments, in a professional and caring environment. Focused on both prevention and treatment, Pusat Sejahtera Dental plays a vital role in promoting oral health and overall well-being within the USM community.
      </p>
      <hr>
      <h2>VISIT US</h2>
      <div class="detail">
        <i class="fas fa-solid fa-map-pin"></i>
        <p><strong>Address:</strong> Pusat Sejahtera (Kesihatan & Pergigian) USM, Penang</p>
      </div>
      <div class="detail">
        <i class="fas fa-solid fa-phone"></i>
        <p><strong>Phone:</strong> 04-653 4900</p>
      </div>
      <div class="detail">
        <i class="fas fa-solid fa-clock"></i>
        <p><strong>Working Hours:</strong> Mon-Fri: 9:00 AM - 5:00 PM</p>
      </div>
    </div>
  </div>
</div>
</div>
</div>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    lottie.loadAnimation({
      container: document.getElementById('shape-animation'), // Element to render animation
      renderer: 'svg', // Render type: 'svg', 'canvas', or 'html'
      loop: true, // Set to true for continuous looping
      autoplay: true, // Play automatically
      path: 'Animation - 1736267631930.json' // Path to the Lottie JSON file
    });
  });

</script>
</body>
</html>
