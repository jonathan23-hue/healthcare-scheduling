<?php
session_start();
include("../config/db.php");

if(isset($_POST['book'])){
    $uid=$_SESSION['user']['id'];
    $doc=$_POST['doctor'];
    $date=$_POST['date'];
    $time=$_POST['time'];

    $purpose = isset($_POST['purpose']) ? implode(",",$_POST['purpose']) : "";

    $stmt=$conn->prepare("INSERT INTO appointment(userID,doctorID,date,time,purpose) VALUES(?,?,?,?,?)");
    $stmt->bind_param("iisss",$uid,$doc,$date,$time,$purpose);
    $stmt->execute();

    $msg="Booked successfully!";
}

$doctors=$conn->query("SELECT * FROM doctor");
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../assets/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    
<button class="menu-btn" onclick="toggleMenu()">☰</button>

<div class="sidebar">
    <h3>User</h3>
    <a href="dashboard.php">Dashboard</a>
    <a href="book.php">Book</a>
    <a href="appointments.php">My Appointments</a>
    <a href="../logout.php">Logout</a>
</div>

<div class="content">

<div class="card">
<h2>Book Appointment</h2>

<?php if(isset($msg)) echo "<p style='color:lightgreen;'>$msg</p>"; ?>

<form method="POST">
    
<input type="date" name="date" required>
<input type="time" name="time" required>

<select name="doctor">
<?php while($d=$doctors->fetch_assoc()){ ?>
<option value="<?php echo $d['doctorID']; ?>">
<?php echo $d['name']; ?>
</option>
<?php } ?>
</select>

<div class="checkbox-group">
    <label class="check-item">
        <input type="checkbox" name="purpose[]" value="Checkup">
        <span>Checkup</span>
    </label>

    <label class="check-item">
        <input type="checkbox" name="purpose[]" value="Consult">
        <span>Consult</span>
    </label>
</div>

<button name="book">Book</button>

</form>
</div>

</div>

<script src="../assets/script.js"></script>
</body>
</html>