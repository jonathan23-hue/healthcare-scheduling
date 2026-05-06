<?php
include_once(__DIR__ . "/../config/db.php");

if (!isset($conn)) {
    $conn = mysqli_connect("localhost", "root", "", "clinic_system");
    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }
}

$count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM appointment"));
?>

<h3>Total Appointments: <?php echo $count['total']; ?></h3>