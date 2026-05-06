<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../index.php");
    exit();
}

$data = $conn->query("
    SELECT a.*, u.name as patient, d.name as doctor
    FROM appointment a
    JOIN users u ON a.userID = u.id
    JOIN doctor d ON a.doctorID = d.doctorID
    ORDER BY a.appointmentID DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Appointments</title>

<link rel="stylesheet" href="../assets/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

<!-- HAMBURGER -->
<button class="menu-btn" onclick="toggleMenu()">☰</button>

<!-- SIDEBAR -->
<div class="sidebar">
    <h3>Clinic Admin</h3>
    <a href="dashboard.php">Home</a>
    <a href="appointments.php">Appointments</a>
    <a href="prescription.php">Prescription</a>
    <a href="../logout.php">Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

<h2>Appointments Overview</h2>

<div class="app-grid">

<?php while($row = $data->fetch_assoc()){ ?>

<div class="app-card">

    <h3><?php echo $row['patient']; ?></h3>

    <p>Doctor: <?php echo $row['doctor']; ?></p>
    <p>Date: <?php echo $row['date']; ?></p>
    <p>Time: <?php echo $row['time']; ?></p>

    <p>
        Status:
        <?php if($row['status'] == 'Pending'){ ?>
            <span class="badge pending" id="status-<?php echo $row['appointmentID']; ?>">
                Pending
            </span>
        <?php } else { ?>
            <span class="badge approved" id="status-<?php echo $row['appointmentID']; ?>">
                Approved
            </span>
        <?php } ?>
    </p>

    <?php if($row['status'] == 'Pending'){ ?>
        <button class="btn"
            id="btn-<?php echo $row['appointmentID']; ?>"
            onclick="approveAppointment(<?php echo $row['appointmentID']; ?>)">
            Approve
        </button>
    <?php } else { ?>
        ✔ Done
    <?php } ?>

</div>

<?php } ?>

</div>

</div>

<script src="../assets/script.js"></script>

<script>
function approveAppointment(id){
    fetch("approve.php?id=" + id)
    .then(res => res.text())
    .then(data => {

        document.getElementById("status-"+id).innerText = "Approved";
        document.getElementById("status-"+id).classList.remove("pending");
        document.getElementById("status-"+id).classList.add("approved");

        document.getElementById("btn-"+id).style.display = "none";
    });
}
</script>

</body>
</html>