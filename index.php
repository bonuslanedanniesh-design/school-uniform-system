<?php
session_start();

if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'student') {
    header("Location: home-page.php");
    exit();
}
if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'admin') {
    header("Location: admin-home.php");
    exit();
}
?>

<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SSCR-DC Uniform Website</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <header class="header">
            SSCR-DC Uniform Website
        </header>

        <main class="content">
            <h1 class="title">Welcome to the SSC-DC Uniform Hub</h1>
            <p class="subtitle">
                The Centralized and Organised Website exclusively for<br>
                <strong>San Sebastian College - Recoletos de Cavite.</strong>
            </p>

            <a href="login.php" class="login-button">LOG IN (For Students)</a>

            <div class="links-row">
                <div class="link-item">
                    <span class="icon">📄</span>
                    <a href="register.php">REGISTER</a>
                    <span class="role">(For New Users)</span>
                </div>
                <div class="link-item">
                    <span class="icon">👨‍💼</span>
                    <a href="admin-login.php">ADMIN</a>
                    <span class="role">(For School Officials)</span>
                </div>
            </div>
        </main>
    </div>
</body>
</html>