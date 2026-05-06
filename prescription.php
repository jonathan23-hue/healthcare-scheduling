<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../index.php");
    exit();
}

$msg = "";

/* SAVE PRESCRIPTION */
if(isset($_POST['add'])){

    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $msg = "Invalid request!";
    } else {

        $aid = $_POST['appointmentID'];
        $diag = $_POST['diagnosis'];
        $notes = $_POST['notes'];

        $stmt = $conn->prepare("
            INSERT INTO prescription (appointmentID, diagnosis, notes)
            VALUES (?, ?, ?)
        ");
        $stmt->bind_param("iss", $aid, $diag, $notes);
        $stmt->execute();

        $msg = "Prescription saved successfully!";
    }
}

/* CSRF TOKEN */
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Prescription Module</title>

<link rel="stylesheet" href="../assets/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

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

<div class="card">

<h2>Prescription Form</h2>

<p style="opacity:0.8; margin-bottom:10px;">
Create and manage patient prescriptions safely and efficiently.
</p>

<!-- MESSAGE -->
<?php if($msg != "") echo "<div class='msg'>$msg</div>"; ?>

<!-- FORM -->
<form method="POST">

<input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

<div class="form-group">
    <label>Appointment ID</label>
    <input type="number" name="appointmentID" placeholder="Enter appointment ID" required>
</div>

<div class="form-group">
    <label>Diagnosis</label>
    <input type="text" name="diagnosis" placeholder="Enter diagnosis">
</div>

<div class="form-group">
    <label>Doctor Notes</label>
    <textarea name="notes" placeholder="Enter prescription instructions..."></textarea>
</div>

<button class="btn-save" name="add">Save Prescription</button>

</form>

</div>

</div>

<script src="../assets/script.js"></script>
</body>
</html>