<?php
require_once __DIR__ . "/../config/db.php";

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $stmt = $conn->prepare("UPDATE appointment SET status='Approved' WHERE appointmentID=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();

    echo "success";
}
?>