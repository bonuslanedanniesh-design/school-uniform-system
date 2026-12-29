<?php
session_start();
include "db_conn.php";


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>


<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page - Uniform Hub</title>
    <link rel="stylesheet" href="home.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        
        <aside class="sidebar">
            <nav class="main-nav">
                <p class="nav-heading">MAIN</p>
                <a href="home-page.php" class="nav-item active">
                    <i class="fas fa-home"></i> Home Page
                </a>
                <a href="view-uniform.php" class="nav-item">
                    <i class="fas fa-tshirt"></i> View Uniform
                </a>
                <a href="contact.html" class="nav-item">
                    <i class="fas fa-address-book"></i> Contact
                </a>
            </nav>

            

            <nav class="personal-nav">
                <p class="nav-heading">PERSONAL</p>
                <a href="my-profile.php" class="nav-item">
                    <i class="fas fa-user-circle"></i> My Profile
                </a>

                <a href="cart.php" class="nav-item">
                    <i class="fas fa-shopping-cart"></i> My Cart
                </a>

            </nav>

            <div class="logout-section">
                <a href="logout.php" class="nav-item logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </aside>

        <main class="main-content">
            
            <section class="banner-section">
                <div class="banner-overlay">
                    <h1 class="college-title">SAN SEBASTIAN COLLEGE</h1>
                    <h2 class="college-subtitle">RECOLETOS DE CAVITE</h2>
                    <div class="portal-tag">Welcome, <?php echo $_SESSION['full_name']; ?>!</div>
                </div>
            </section>

            <section class="about-us-section">
                <h3 class="about-title">About Us:</h3>
                <p class="about-quote">
                    "Every change of uniform marks a new milestone in the journey of a Sebastianian.
                    Each uniform represents discipline, service, and pride in carrying the name of San Sebastian College – Recoletos de Cavite."
                </p>
            </section>

        </main>
    </div>
</body>
</html>