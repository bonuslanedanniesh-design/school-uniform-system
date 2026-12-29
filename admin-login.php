<?php
session_start();
include "db_conn.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password' AND role='admin'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $row['user_id'];
        $_SESSION['full_name'] = $row['full_name'];
        $_SESSION['role'] = 'admin';
        
        header("Location: admin-home.php");
        exit();
    } else {
        $error = "Access Denied: Invalid Admin Credentials";
    }
}
?>

<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - SSC-DC</title>
    <link rel="stylesheet" href="admin-styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="split-container">
        
        <div class="login-panel">
            <h1 class="page-title">
                ADMIN<br>
                LOGIN
            </h1>
            <p class="greeting">Hello Sir Glen! Please enter your credentials.</p>

            <?php if(isset($error)) { echo "<p style='color:red; font-weight:bold;'>$error</p>"; } ?>

            <form action="admin-login.php" method="POST" class="login-form">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="email" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="password" required>

                <div class="options-row">
                    <div class="remember-me">
                        <input type="checkbox" id="remember">
                        <label for="remember">Remember me</label>
                    </div>
                </div>

                <button type="submit" class="sign-in-button">Sign in</button>
            </form>

            <div class="support-contact">
                Need support? Contact <a href="#">ICT Department</a>
            </div>
        </div>

        <div class="image-panel">
            <img src="Admin.png" alt="San Sebastian College" class="school-image">
            <div class="image-overlay"></div>
        </div>

    </div>
</body>
</html>