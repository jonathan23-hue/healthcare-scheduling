<?php
include("config/db.php");

$message = "";
$ADMIN_CODE = "admin123";

if(isset($_POST['register'])){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];
    $role = $_POST['role']; // KEEP ADMIN OPTION

    if($password !== $confirm){
        $message = "Passwords do not match!";
    } else {

        $check = $conn->prepare("SELECT id FROM users WHERE email=?");
        $check->bind_param("s",$email);
        $check->execute();
        $check->store_result();

        if($check->num_rows > 0){
            $message = "Email already registered!";
        } else {

            // ADMIN VALIDATION
            if($role == "admin"){
                $inputCode = $_POST['admin_code'] ?? "";

                if($inputCode !== $ADMIN_CODE){
                    $message = "Invalid Admin Code!";
                    $role = "user";
                }
            }

            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)");
            $stmt->bind_param("ssss",$name,$email,$hashed,$role);

            if($stmt->execute()){
                header("Location: index.php?success=1");
                exit();
            } else {
                $message = "Registration failed!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Create Account</title>

<link rel="stylesheet" href="assets/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

</head>

<body>

<div class="container">
    <div class="flex">

        <div class="card login-box">

            <h2>Create Account</h2>

            <?php if($message) echo "<p class='msg-error'>$message</p>"; ?>

            <form method="POST">

                <input type="text" name="name" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="password" name="confirm" placeholder="Confirm Password" required>

                <!-- ROLE SELECT -->
                <select name="role" id="role">
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>

                <!-- ADMIN CODE -->
                <input type="password" name="admin_code" placeholder="Enter Admin Code">

                <button name="register">Register</button>

            </form>

            <p class="text-link">
                Already have an account? <a href="index.php">Login</a>
            </p>

        </div>

    </div>
</div>

</body>
</html>