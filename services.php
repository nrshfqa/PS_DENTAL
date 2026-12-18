<?php
// Start the session at the beginning of the script
session_start();

// Include the database connection file
include("db_connect.php");

if (isset($_SESSION['user'])) {
    $user = $_SESSION['user']; // Retrieve user data from the session
    $email = htmlspecialchars($user['email']);
} else {
    $user = null; // Set user to null if not logged in
    $email = "Guest"; // Provide a default or placeholder email
    // Optionally, you could redirect the user to the login page:
    // header("Location: login.php");
    // exit();
}
// Fetch patient information from the database, if the user is logged in
if ($user) {
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT * FROM users WHERE user_id = ?";
    $stmt = $database->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
}

// Fetch all active services
$services = $database->query("SELECT * FROM `services` ORDER BY `service_name` ASC")->fetch_all(MYSQLI_ASSOC);

// Validate and fetch a single service detail if service_id is provided
if (isset($_GET['service_id']) && is_numeric($_GET['service_id'])) {
    $service_id = intval($_GET['service_id']);
    $qry = $database->query("SELECT * FROM `services` WHERE service_id = $service_id");

    if ($qry && $qry->num_rows > 0) {
        $service = $qry->fetch_assoc();
    } else {
        echo '<script>alert("Service ID is not valid."); location.replace("services.php")</script>';
        exit();
    }
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/services.css">
    <title>Our Services - PS Dental</title>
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
        <li><a href="services.php"class="active"><i class="fas fa-concierge-bell"></i> Services Provided</a></li>
        <li><a href="user_setting.php"><i class="fas fa-cog"></i> Settings</a></li>
        <li class="logout"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>
<div class="main">
    <div class="container">
    <div class="banner" style="background-image: url('img/banner.jpg');">
    <div class="banner-overlay">
        <h1>OUR SERVICES</h1>
        <p>Pusat Sejahtera Dental Clinic provides comprehensive dental services to all USM students, staff, retirees, and the general public.</p>
    </div>
</div>


        <!-- Service List Section -->
        <div class="container-sm">
        <div class="search-container">
    <input type="text" id="serviceSearch" placeholder="Search for services..." />
    <button id="searchButton">Search</button>
    <button id="clearSearchButton" style="display: none;">Clear</button>
</div>


        <div id="service-list">
    <?php if (count($services) > 0): ?>
        <?php foreach ($services as $row): ?>
            <div class="service-item text-decoration-none text-reset" data-id="<?= $row['service_id'] ?>" data-name="<?= htmlspecialchars($row['service_name']) ?>" data-description="<?= htmlspecialchars($row['description']) ?>">
                <div class="card">
                    <div class="service-card-img">
                        <img src="img/services/<?= $row['service_id'] ?>.jpg" alt="<?= htmlspecialchars($row['service_name']) ?>">
                    </div>
                    <div class="card-body pt-3">
                        <h4 class="card-title"><?= htmlspecialchars($row['service_name']) ?></h4>
                        <a href="book_appointment.php?service_id=<?= $row['service_id'] ?>" class="btn btn-primary">Book Now</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="text-muted text-center">No Service Listed Yet</div>
    <?php endif; ?>
</div>

<script>
   document.getElementById('clearSearchButton').addEventListener('click', function () {
    document.getElementById('serviceSearch').value = '';
    document.querySelectorAll('.service-item').forEach(service => {
        service.style.display = 'block'; // Show all services
    });
    this.style.display = 'none'; // Hide the clear button
});

// Update the live search
document.getElementById('serviceSearch').addEventListener('input', function () {
    const searchQuery = this.value.toLowerCase();
    const services = document.querySelectorAll('.service-item');
    let hasVisible = false;

    services.forEach(service => {
        const serviceName = service.getAttribute('data-name').toLowerCase();
        if (serviceName.includes(searchQuery)) {
            service.style.display = 'block';
            hasVisible = true;
        } else {
            service.style.display = 'none';
        }
    });

    const noResults = document.querySelector('.no-results');
    if (!hasVisible) {
        if (!noResults) {
            const message = document.createElement('div');
            message.className = 'no-results';
            message.textContent = 'No services match your search.';
            document.getElementById('service-list').appendChild(message);
        }
        document.getElementById('clearSearchButton').style.display = 'inline-block'; // Show clear button
    } else {
        if (noResults) noResults.remove();
        document.getElementById('clearSearchButton').style.display = 'inline-block';
    }
});

</script>


<!-- Modal -->
<div id="serviceModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2 id="modalTitle"></h2>
        <p id="modalDescription"></p>
        <a id="bookNowLink" class="btn btn-primary" href="#">Book Now</a>
    </div>
    </div>

    <!-- Why Choose Us Section -->
  <div class="why-choose-us">
            <h2>Why Choose PS Dental?</h2>
            <div class="features">
                <div class="feature-item">
                    <i class="fas fa-tooth fa-2x"></i>
                    <h4>Expert Dentists</h4>
                    <p>Our team comprises highly skilled and experienced dentists dedicated to your care.</p>
                </div>
                <div class="feature-item">
                    <i class="fas fa-smile-beam fa-2x"></i>
                    <h4>Modern Equipment</h4>
                    <p>We use the latest technology and equipment for optimal results.</p>
                </div>
                <div class="feature-item">
                    <i class="fas fa-heartbeat fa-2x"></i>
                    <h4>Personalized Care</h4>
                    <p>We tailor our services to meet your unique dental needs.</p>
                </div>
            </div>
        </div>
        </div>

    </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('serviceModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalDescription = document.getElementById('modalDescription');
    const bookNowLink = document.getElementById('bookNowLink');
    const closeModal = modal.querySelector('.close');

    document.querySelectorAll('.service-item').forEach(item => {
        item.addEventListener('click', () => {
            const serviceId = item.getAttribute('data-id');
            const serviceName = item.getAttribute('data-name');
            const serviceDescription = item.getAttribute('data-description');

            modalTitle.textContent = serviceName;
            modalDescription.textContent = serviceDescription;
            bookNowLink.href = `book_appointment.php?service_id=${serviceId}`;

            modal.style.display = 'block';
        });
    });

    closeModal.addEventListener('click', () => {
        modal.style.display = 'none';
    });

    window.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });
});
    </script>
    <script>
        document.getElementById('serviceSearch').addEventListener('input', function () {
    const searchQuery = this.value.toLowerCase();
    const services = document.querySelectorAll('.service-item');
    let hasVisible = false;

    services.forEach(service => {
        const serviceName = service.getAttribute('data-name').toLowerCase();
        if (serviceName.includes(searchQuery)) {
            service.style.display = 'block';
            hasVisible = true;
        } else {
            service.style.display = 'none';
        }
    });

    const noResults = document.querySelector('.no-results');
    if (!hasVisible) {
        if (!noResults) {
            const message = document.createElement('div');
            message.className = 'no-results';
            message.textContent = 'No services match your search.';
            document.getElementById('service-list').appendChild(message);
        }
    } else if (noResults) {
        noResults.remove();
    }
});

    </script>
</body>
</html>

