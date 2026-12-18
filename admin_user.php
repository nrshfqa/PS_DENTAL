<?php
session_start();
include ('db_connect.php'); // Include your database connection file

// Set the timezone to Malaysia
date_default_timezone_set('Asia/Kuala_Lumpur'); // Set the timezone to Malaysia time

// Check if the admin is logged in, otherwise redirect to login page
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}




// Fetch admin information from the database
$admin_id = $_SESSION['admin_id'];
$sql = "SELECT * FROM admin WHERE admin_id = ?";
$stmt = $database->prepare($sql);
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $admin = $result->fetch_assoc();
} else {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Pagination setup
$limit = 30; // Entries per page
$dentist_page = isset($_GET['dentist_page']) ? $_GET['dentist_page'] : 1;
$user_page = isset($_GET['user_page']) ? $_GET['user_page'] : 1;
$dentist_offset = ($dentist_page - 1) * $limit;
$user_offset = ($user_page - 1) * $limit;

// Fetch dentists with pagination
$dentist_sql = "SELECT dentists.dentist_id, users.full_name, dentists.specialization, dentists.phone_number, users.email AS dentist_email 
FROM dentists 
JOIN users ON dentists.user_id = users.user_id 
LIMIT $limit OFFSET $dentist_offset";
$dentist_result = $database->query($dentist_sql);

// Fetch users with pagination
$user_sql = "SELECT * FROM users LIMIT $limit OFFSET $user_offset";
$user_result = $database->query($user_sql);

// Count total records for pagination
$dentist_count_sql = "SELECT COUNT(*) AS total FROM dentists";
$dentist_count_result = $database->query($dentist_count_sql);
$dentist_count = $dentist_count_result->fetch_assoc()['total'];

$user_count_sql = "SELECT COUNT(*) AS total FROM users";
$user_count_result = $database->query($user_count_sql);
$user_count = $user_count_result->fetch_assoc()['total'];

// Calculate total pages
$dentist_pages = ceil($dentist_count / $limit);
$user_pages = ceil($user_count / $limit);
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - User Management</title>
    <link rel="stylesheet" href="css/admin_user.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
   
</head>
<body>


<div class="sidebar">
    <img src="img/gmbr.png" alt="PS Dental Logo" class="logo">

    <ul>
        <li><a href="admin_dashboard.php " ><i class="fas fa-home "></i>  Home</a></li>
        <li><a href="admin_user.php" class="active"><i class="fas fa-user "></i>  User</a></li>
        <li><a href="admin_appointment.php"><i class="fas fa-calendar "></i>  Appointment</a></li>
        <li><a href="admin_feedback.php"><i class="fas fa-comments "></i>  Feedback</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i></i>Logout</a></li>
</div>



<div class="main">
    <div class="header">
        <h1>User Management</h1>
        <p>Today's Date: <?php echo date("Y-m-d"); ?></p>
    </div>

    <div class="container">
     <h1>Manage Dentists and Users</h1>

        <div class="table-container">
            <div class="search-container">
                <h2>Dentist</h2>
                <div>
                    <input type="text" id="searchDentistInput" placeholder="Search by name...">
                    <button onclick="searchDentistTable()">Search</button>
                </div>
            </div>
            
            <table class="table" id="dentistTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Specialization</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($dentist = $dentist_result->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $dentist['dentist_id']; ?></td>
                            <td><?php echo htmlspecialchars($dentist['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($dentist['dentist_email']); ?></td>
                            <td><?php echo htmlspecialchars($dentist['specialization']); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

            <div class="pagination">
                <?php for ($i = 1; $i <= $dentist_pages; $i++) { ?>
                    <a href="?dentist_page=<?php echo $i; ?>"><?php echo $i; ?></a>
                <?php } ?>
            </div>
        </div>

        <div class="table-container">
            <div class="search-container">
                <h2>User</h2>
                <div>
                    <input type="text" id="searchUserInput" placeholder="Search by name...">
                    <button onclick="searchUserTable()">Search</button>
                </div>
            </div>
            
            <table class="table" id="userTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        
                    </tr>
                </thead>
                <tbody>
                    <?php while ($user = $user_result->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $user['user_id']; ?></td>
                            <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
        
                        </tr>
                    <?php } ?>
                </tbody>
            </table>


            <div class="pagination">
                <?php for ($i = 1; $i <= $user_pages; $i++) { ?>
                    <a href="?user_page=<?php echo $i; ?>"><?php echo $i; ?></a>
                <?php } ?>
            </div>
        </div>
    </div>




    <script>
        // Javascript Search for dentists
        function searchDentistTable() {
            const input = document.getElementById('searchDentistInput').value.toLowerCase();
            const rows = document.getElementById('dentistTable').getElementsByTagName('tr');
            for (let i = 1; i < rows.length; i++) {
                const cells = rows[i].getElementsByTagName('td');
                let match = false;
                for (let j = 0; j < cells.length; j++) {
                    if (cells[j].innerText.toLowerCase().includes(input)) {
                        match = true;
                        break;
                    }
                }
                rows[i].style.display = match ? '' : 'none';
            }
        }

        // Javascript Search for users
        function searchUserTable() {
            const input = document.getElementById('searchUserInput').value.toLowerCase();
            const rows = document.getElementById('userTable').getElementsByTagName('tr');
            for (let i = 1; i < rows.length; i++) {
                const cells = rows[i].getElementsByTagName('td');
                let match = false;
                for (let j = 0; j < cells.length; j++) {
                    if (cells[j].innerText.toLowerCase().includes(input)) {
                        match = true;
                        break;
                    }
                }
                rows[i].style.display = match ? '' : 'none';
            }
        }
    </script>
</body>
</html>
