<?php
session_start();
include("config/db.php");

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if($user && password_verify($password,$user['password'])){
        $_SESSION['user']=$user;

        if($user['role']=="admin"){
            header("Location: admin/dashboard.php");
        } else {
            header("Location: user/dashboard.php");
        }
        exit();
    } else {
        $error = "Invalid login!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<link rel="stylesheet" href="assets/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<!-- ✅ IMPORTANT -->
<body class="login-page">

<div class="container">

    <div class="flex">

        <!-- ✅ ADD THIS CLASS -->
        <div class="card login-box">

            <h2>Login</h2>

            <?php if(isset($error)) echo "<p style='color:#ff6b6b;'>$error</p>"; ?>

            <form method="POST">
                <input type="email" name="email" required placeholder="Email">
                <input type="password" name="password" required placeholder="Password">
                <button name="login">Login</button>
            </form>

            <p style="margin-top:10px;">
                Don't have an account? 
                <a href="register.php" style="color:white;">Register</a>
            </p>

        </div>

    </div>

</div>

</body>
</html>