<?php
session_start();
include('db_connect.php'); // Include database connection

// Set timezone to Malaysia
date_default_timezone_set('Asia/Kuala_Lumpur');

// Ensure dentist is logged in
if (!isset($_SESSION['dentist_id'])) {
    header("Location: login.php");
    exit();
}




// Fetch dentist information from the database
$dentist_id = $_SESSION['dentist_id'];
$sql = "SELECT dentists.dentist_id, u.full_name, dentists.specialization, dentists.phone_number, u.email AS dentist_email
FROM dentists JOIN users u ON dentists.user_id = u.user_id WHERE dentist_id = ?";
$stmt = $database->prepare($sql);
$stmt->bind_param("i", $dentist_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $dentist = $result->fetch_assoc();
} else {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Handle "Mark All as Read" Action
if (isset($_POST['mark_all_read'])) {
    $sql_mark_all = "UPDATE feedback SET status = 'read' WHERE archived = 0";
    $database->query($sql_mark_all); // Execute the query
    $_SESSION['success_message'] = "All feedbacks marked as read.";
    header("Location: dentist_feedback.php");
    exit();
}

// Handle "Delete All" Action (now replaced with archive all)
if (isset($_POST['archive_all'])) {
    $sql_archive_all = "UPDATE feedback SET archived = 1 WHERE archived = 0";
    $database->query($sql_archive_all); // Execute the query
    $_SESSION['success_message'] = "All active feedbacks archived.";
    header("Location: dentist_feedback.php");
    exit();
}

// Handle marking feedback as read
if (isset($_GET['mark_read'])) {
    $feedback_id = intval($_GET['mark_read']); // Get feedback ID from the URL
    $sql_update_status = "UPDATE feedback SET status = 'read' WHERE id = ?";
    $stmt = $database->prepare($sql_update_status);
    $stmt->bind_param("i", $feedback_id);
    $stmt->execute();
}
// Handle "Mark as Unread" Action
if (isset($_POST['mark_unread'])) {
    $feedback_id = intval($_POST['feedback_id']); // Get the feedback ID
    $sql_mark_unread = "UPDATE feedback SET status = 'unread' WHERE id = ?";
    $stmt = $database->prepare($sql_mark_unread);
    $stmt->bind_param("i", $feedback_id);
    $stmt->execute();
    $_SESSION['success_message'] = "Feedback marked as unread.";
    header("Location: dentist_feedback.php");
    exit();
}
// Handle "Unarchive Feedback" Action
if (isset($_POST['unarchive_feedback'])) {
    $feedback_id = intval($_POST['feedback_id']); // Get the feedback ID
    $sql_unarchive = "UPDATE feedback SET archived = 0 WHERE id = ?";
    $stmt = $database->prepare($sql_unarchive);
    $stmt->bind_param("i", $feedback_id);
    $stmt->execute();

    $_SESSION['success_message'] = "Feedback successfully unarchived.";
    header("Location: dentist_feedback.php?view=archived"); // Stay on the archive page
    exit();
}



// Handle filters and search inputs
$view = $_GET['view'] ?? 'active'; // Default to active feedback
$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';
$rating = $_GET['rating'] ?? '';
// Pagination Setup
$page = $_GET['page'] ?? 1; // Get the current page from the URL (default is page 1)
$limit = 10; // Number of feedback rows to show per page
$offset = ($page - 1) * $limit; // Calculate the offset for SQL LIMIT clause


// Build the WHERE clause
$where_clauses = [];
if ($view === 'archived') {
    $where_clauses[] = "archived = 1";
} else {
    $where_clauses[] = "archived = 0";
}
if (!empty($search)) {
    $where_clauses[] = "f.feedback LIKE ?";
    $search = "%$search%";
}
if (!empty($status)) {
    $where_clauses[] = "f.status = ?";
}
if (!empty($rating)) {
    $where_clauses[] = "f.rating = ?";
}

// Combine WHERE clauses and prepare the SQL query
$where_sql = implode(" AND ", $where_clauses);
$sql_feedback = "SELECT f.id, f.rating, f.feedback, f.created_at, 
                        a.service_name, a.appointment_date, a.appointment_time, 
                        u.full_name AS patient_name, a.appointment_id, f.status
                 FROM feedback f 
                 JOIN appointments a ON f.appointment_id = a.appointment_id 
                 JOIN users u ON f.user_id = u.user_id 
                 WHERE $where_sql
                 ORDER BY f.created_at DESC
                 LIMIT ? OFFSET ?";


$stmt_feedback = $database->prepare($sql_feedback);

$bind_params[] = $limit;  // Add LIMIT value
$bind_params[] = $offset; // Add OFFSET value

$stmt_feedback->bind_param(str_repeat("s", count($bind_params) - 2) . "ii", ...$bind_params);


// Bind parameters dynamically
$bind_params = [];
if (!empty($search)) $bind_params[] = $search;
if (!empty($status)) $bind_params[] = $status;
if (!empty($rating)) $bind_params[] = $rating;

if (!empty($bind_params)) {
    $stmt_feedback->bind_param(str_repeat("s", count($bind_params)), ...$bind_params);
}

$stmt_feedback->execute();
$feedback_result = $stmt_feedback->get_result();

// Fetch feedback rating counts for pie chart
$sql_rating_counts = "SELECT rating, COUNT(*) AS count FROM feedback WHERE archived = 0 GROUP BY rating";
$stmt_rating_counts = $database->prepare($sql_rating_counts);
$stmt_rating_counts->execute();
$rating_counts_result = $stmt_rating_counts->get_result();
$rating_counts = [];
while ($row = $rating_counts_result->fetch_assoc()) {
    $rating_counts[$row['rating']] = $row['count'];
}

// Ensure all rating categories (1-5) exist in the pie chart data
for ($i = 1; $i <= 5; $i++) {
    if (!isset($rating_counts[$i])) {
        $rating_counts[$i] = 0;
    }
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dentist Feedback</title>
  
    <link rel="stylesheet" href="css/dentist_feedback.css"> <!-- Feedback CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> <!-- Chart.js -->
</head>
<body>

<div class="sidebar">
<img src="img/gmbr.png" alt="PS Dental Logo" class="logo">
    <ul>
        <li><a href="dentist_dashboard.php" ><i class="fas fa-home"></i> Home</a></li>
        <!-- Dropdown for My Patients (to the right side) -->
        <li class="dropdown">
            <a href="javascript:void(0)" class="dropdown-toggle"><i class="fas fa-user"></i> My Patients</a>
            <ul class="dropdown-menu">
                <li><a href="dentist_patient.php">Patient Info</a></li>
                <li><a href="dentist_feedback.php"class="active">Feedback</a></li>
            </ul>
        </li>
        <li><a href="dentist_appointment.php"><i class="fas fa-calendar"></i> My Appointments</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>


<div class="main">
    <div class="header">
        <h1>Feedback</h1>
        <p>Today's Date: <?php echo date("Y-m-d"); ?></p>
    </div>

    <div class="container">
        <!-- Success Message -->
        
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success">
                <?php 
                    echo htmlspecialchars($_SESSION['success_message']); 
                    unset($_SESSION['success_message']); 
                ?>
            </div>
        <?php endif; ?>

        <!-- Action Buttons -->
     <!-- Action Buttons (Above the Table) -->
<div class="feedback-actions">
    <form method="POST" style="display: inline;">
        <button name="mark_all_read" class="btn btn-dark">
            <i class="fas fa-check-double"></i> Mark all as read
        </button>
    </form>

    <form method="POST" style="display: inline;">
        <button name="archive_all" class="btn btn-danger" 
            onclick="return confirm('Are you sure you want to archive all active feedback?')">
            <i class="fas fa-archive"></i> Archive All
        </button>
    </form>
</div>


        <!-- Search/Filter Form -->
        <form method="GET" action="dentist_feedback.php" class="mb-4">
            <div class="row">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Search feedback..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-control">
                        <option value="">All Status</option>
                        <option value="read" <?php echo ($_GET['status'] ?? '') === 'read' ? 'selected' : ''; ?>>Read</option>
                        <option value="unread" <?php echo ($_GET['status'] ?? '') === 'unread' ? 'selected' : ''; ?>>Unread</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="rating" class="form-control">
                        <option value="">All Ratings</option>
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <option value="<?php echo $i; ?>" <?php echo ($_GET['rating'] ?? '') == $i ? 'selected' : ''; ?>><?php echo $i; ?> Stars</option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary">Filter</button>
                </div>
            </div>
        </form>
        <?php if ($view === 'archived'): ?>
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> These feedback entries are archived. You can unarchive them to move them back to active feedback.
    </div>
<?php endif; ?>


        <!-- Feedback Table -->
        <div class="table-responsive-md">
            <h3>Patient Feedback</h3>
            <table class="table table-hover text-center">
                <thead class="bg-dark text-white">
                    <tr>
                        <th>Appt. ID</th>
                        <th>Patient Name</th>
                        <th>Service</th>
                        <th style="width:95px;">Date</th>
                        <th>Time</th>
                        <th style="width:120px;">Rating</th>
                        <th>Feedback</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($feedback = $feedback_result->fetch_assoc()): ?>
<tr>
    <td><?php echo htmlspecialchars($feedback['appointment_id'] ?? 'N/A'); ?></td>
    <td><?php echo htmlspecialchars($feedback['patient_name'] ?? 'N/A'); ?></td>
    <td><?php echo htmlspecialchars($feedback['service_name'] ?? 'N/A'); ?></td>
    <td><?php echo htmlspecialchars($feedback['appointment_date'] ?? 'N/A'); ?></td>
    <td><?php echo htmlspecialchars($feedback['appointment_time'] ?? 'N/A'); ?></td>
    <td>
        <?php for ($i = 1; $i <= $feedback['rating']; $i++): ?>
            <i class="fas fa-star text-warning"></i>
        <?php endfor; ?>
        <?php for ($i = $feedback['rating'] + 1; $i <= 5; $i++): ?>
            <i class="far fa-star text-muted"></i>
        <?php endfor; ?>
    </td>
    <!-- Feedback Column -->
    <td><?php echo nl2br(htmlspecialchars($feedback['feedback'] ?? 'No feedback provided')); ?></td>
    <!-- Status Column -->
    <td>
        <?php if ($feedback['status'] === 'read'): ?>
            <span class="badge bg-success">Read</span>
        <?php else: ?>
            <span class="badge bg-warning text-dark">Unread</span>
        <?php endif; ?>
    </td>
    <!-- Actions -->
    <td>
    <?php if ($view === 'archived'): ?> 
        <!-- Unarchive Button -->
        <form method="POST" action="dentist_feedback.php" style="display: inline;">
            <input type="hidden" name="feedback_id" value="<?php echo $feedback['id']; ?>">
            <button type="submit" name="unarchive_feedback" class="btn btn-success btn-sm"
                onclick="return confirm('Are you sure you want to unarchive this feedback?');">
                <i class="fas fa-box-open"></i> Unarchive
            </button>
        </form>
    <?php else: ?>
        <?php if ($feedback['status'] === 'read'): ?>
            <form method="POST" action="dentist_feedback.php" style="display: inline;">
                <input type="hidden" name="feedback_id" value="<?php echo $feedback['id']; ?>">
                <button type="submit" name="mark_unread" class="btn btn-warning btn-sm">
                    <i class="fas fa-envelope"></i> Mark as Unread
                </button>
            </form>
        <?php else: ?>
            <a href="dentist_feedback.php?mark_read=<?php echo $feedback['id']; ?>" class="btn btn-info btn-sm"
            onclick="return confirm('Are you sure you want to mark this feedback as read?');">
                <i class="fas fa-eye"></i> View
            </a>
        <?php endif; ?>

        <form action="dentist_archive_feedback.php" method="POST" style="display: inline;">
            <input type="hidden" name="feedback_id" value="<?php echo $feedback['id']; ?>">
            <button type="submit" class="btn btn-secondary btn-sm" onclick="return confirm('Are you sure you want to archive this feedback?');">
                <i class="fas fa-archive"></i> Archive
            </button>
        </form>
    <?php endif; ?>
</td>

</tr>
<?php endwhile; ?>
<?php if ($feedback_result->num_rows === 0): ?>
    <tr>
        <td colspan="9">No feedback found matching your criteria.</td>
    </tr>
<?php endif; ?>


                </tbody>
            </table>
            <!-- Action Buttons (Below the Table) -->
<div class="feedback-actions-below">
    <a href="dentist_feedback.php?view=active" class="btn btn-primary">
        <i class="fas fa-eye"></i> View Active Feedback
    </a>
    <a href="dentist_feedback.php?view=archived" class="btn btn-secondary">
        <i class="fas fa-archive"></i> View Archived Feedback
    </a>
</div>
<?php
// Count total feedback for pagination
$count_query = "SELECT COUNT(*) AS total FROM feedback f 
                JOIN appointments a ON f.appointment_id = a.appointment_id 
                JOIN users u ON f.user_id = u.user_id 
                WHERE $where_sql";
$stmt_count = $database->prepare($count_query);

// Bind parameters to count query
if (!empty($bind_params)) {
    array_pop($bind_params); // Remove LIMIT
    array_pop($bind_params); // Remove OFFSET
    $stmt_count->bind_param(str_repeat("s", count($bind_params)), ...$bind_params);
}

$stmt_count->execute();
$count_result = $stmt_count->get_result();
$total_feedback = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_feedback / $limit);
?>

<!-- Pagination Links -->
<nav>
    <ul class="pagination justify-content-center">
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                <a class="page-link" href="dentist_feedback.php?view=<?php echo $view; ?>&page=<?php echo $i; ?>">
                    <?php echo $i; ?>
                </a>
            </li>
        <?php endfor; ?>
    </ul>
</nav>

        </div>

        <!-- Pie Chart -->
        <div style="text-align: center; width: 100%; max-width: 350px; margin:50px auto;">
            <h3>Feedback Rating Overview</h3>
            <canvas id="feedbackChart"></canvas>
            <script>
                const ctx = document.getElementById('feedbackChart').getContext('2d');
                const feedbackChart = new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: ['1 Star', '2 Stars', '3 Stars', '4 Stars', '5 Stars'],
                        datasets: [{
                            data: [
                                <?php echo $rating_counts[1]; ?>,
                                <?php echo $rating_counts[2]; ?>,
                                <?php echo $rating_counts[3]; ?>,
                                <?php echo $rating_counts[4]; ?>,
                                <?php echo $rating_counts[5]; ?>
                            ],
                            backgroundColor: [
                                'rgba(255, 99, 132, 0.2)',
                                'rgba(54, 162, 235, 0.2)',
                                'rgba(255, 206, 86, 0.2)',
                                'rgba(75, 192, 192, 0.2)',
                                'rgba(153, 102, 255, 0.2)'
                            ],
                            borderColor: [
                                'rgba(255, 99, 132, 1)',
                                'rgba(54, 162, 235, 1)',
                                'rgba(255, 206, 86, 1)',
                                'rgba(75, 192, 192, 1)',
                                'rgba(153, 102, 255, 1)'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function(tooltipItem) {
                                        const count = tooltipItem.raw;
                                        const total = <?php echo array_sum($rating_counts); ?>;
                                        const percentage = ((count / total) * 100).toFixed(2);
                                        return `${tooltipItem.label}: ${count} (${percentage}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            </script>
        </div>
    </div>
</div>
<script>
// JavaScript to toggle dropdown menu
document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
    toggle.addEventListener('click', function () {
        const dropdown = this.parentElement; // Get the parent <li> of the toggle
        dropdown.classList.toggle('active'); // Toggle the 'active' class
    });
});

</script>
</body>
</html>
