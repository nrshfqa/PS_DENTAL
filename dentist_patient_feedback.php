<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Feedback</title>
    <link rel="stylesheet" href="css/dentist_patientFeedback.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>

<div class="sidebar">
<img src="img/gmbr.png" alt="PS Dental Logo" class="logo">
    <ul>
        <li><a href="dentist_dashboard.php" ><i class="fas fa-home"></i> Home</a></li>
        <li class="dropdown">
            <a href="javascript:void(0)" class="dropdown-toggle" class="active"><i class="fas fa-user"></i> My Patients</a>
            <ul class="dropdown-menu">
                <li><a href="dentist_patient.php">Patient Info</a></li>
                <li><a href="dentist_patient_feedback.php"class="active">Feedback</a></li>
            </ul>
        </li>
        <li><a href="dentist_appointment.php"><i class="fas fa-calendar"></i> My Appointments</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<div class="main">
    <div class="header">
        <h1>Dentist Dashboard</h1>
        <p>Today's Date: <?php echo date("Y-m-d"); ?></p>
    </div>

    <div class="main-content">
        <h2>Provide Feedback</h2>
        
        <!-- Feedback Form -->
        <form action="#" method="POST">
            <div class="form-container">
                <textarea name="feedback" placeholder="Enter your feedback here..." required></textarea>
                <button type="submit" class="upload-button">Save</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
