<?php
session_start();
include 'db_connect.php'; // Include your database connection file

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

// Fetch dentists and users
$dentist_sql = "SELECT * FROM dentists";
$dentist_result = $database->query($dentist_sql);

$patient_sql = "SELECT * FROM patients";
$patient_result = $database->query($patient_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/admin_users.css">
    <title>Admin - User Management</title>
</head>
<body>

<div class="sidebar">
    <h2>Admin Dashboard</h2>
    <p> <?php echo htmlspecialchars($admin['email']); ?></p>
    <ul>
        <li><a href="admin_dashboard.php" class="active">Home</a></li>
        <li><a href="admin_users.php">User</a></li>
        <li><a href="#">Appointment</a></li>
        <li><a href="admin-setting.php">Setting</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>
<div class="container">
    <h1>Manage Dentists and Patients</h1>

    <div class="search-bar">
        <input type="text" id="searchInput" placeholder="Search by name...">
        <button onclick="searchTable()">Search</button>
    </div>

    <h2>Dentist List</h2>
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
                    <td><?php echo htmlspecialchars($dentist['email']); ?></td>
                    <td><?php echo htmlspecialchars($dentist['specialization']); ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <h2>User List</h2>
    <table class="table" id="userTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Registered Date</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($patient = $patient_result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $user['id']; ?></td>
                    <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td><?php echo htmlspecialchars($user['registration_date']); ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<script>
    function searchTable() {
        const input = document.getElementById('searchInput').value.toLowerCase();
        const tables = [document.getElementById('dentistTable'), document.getElementById('userTable')];

        tables.forEach(table => {
            const rows = table.getElementsByTagName('tr');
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
        });
    }
</script>
</body>
</html>
