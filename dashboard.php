<?php
session_start();
include("../config/db.php");

// Establish database connection if not already defined in db.php
$conn = mysqli_connect("localhost", "root", "", "clinic_db");

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../index.php");
    exit();
}

/* DATA */
$count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM appointment"));
$pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM appointment WHERE status='Pending'"));
$approved = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM appointment WHERE status='Approved'"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<link rel="stylesheet" href="../assets/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

<button class="menu-btn" onclick="toggleMenu()">☰</button>

<div class="sidebar">
    <h3>Clinic Admin</h3>
    <a href="dashboard.php">Home</a>
    <a href="appointments.php">Appointments</a>
    <a href="prescription.php">Prescription</a>
    <a href="../logout.php">Logout</a>
</div>

<div class="content">

<!-- WELCOME -->
<div class="card">
    <h1> Welcome Back, Admin</h1>
    <p>
        Manage appointments, approve schedules, and monitor clinic operations in real time.
        This system helps improve patient flow and reduce waiting time.
    </p>
</div>

<!-- STATS -->
<div class="card pulse">
    <h2>System Overview</h2>
    <p>Live clinic status updates:</p>

    <br>

    <p>Total Appointments: <b><?php echo $count['total']; ?></b></p>
    <p style="color:#ffb703;">Pending: <b><?php echo $pending['total']; ?></b></p>
    <p style="color:#2ecc71;">Approved: <b><?php echo $approved['total']; ?></b></p>
</div>

<!-- INFO -->
<div class="card">
    <h2>Admin Reminder</h2>
    <ul style="margin-left:20px; line-height:1.8;">
        <li>Check pending appointments daily.</li>
        <li>Approve valid bookings only.</li>
        <li>Keep schedule organized to avoid conflicts.</li>
        <li>Update patient records properly.</li>
    </ul>
</div>

<!-- MOTIVATION -->
<div class="card">
    <h2>Clinic Mission</h2>
    <p>
        A well-managed system leads to faster healthcare service, better patient experience,
        and efficient clinic operations.
    </p>

    <p style="margin-top:10px;">
         “Efficiency today, better healthcare tomorrow.”
    </p>
</div>

</div>

<script src="../assets/script.js"></script>
</body>
</html>