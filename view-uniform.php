<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Uniform - Uniform Hub</title>
    <link rel="stylesheet" href="home.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        
        <aside class="sidebar">
            <nav class="main-nav">
                <p class="nav-heading">MAIN</p>
                <a href="home-page.php" class="nav-item">
                    <i class="fas fa-home"></i> Home Page
                </a>
                <a href="view-uniform.php" class="nav-item active">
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
            <h2 class="page-header">Available Uniforms</h2>

            <div class="uniform-grid">
                <?php
                include "db_conn.php";
                $sql = "SELECT * FROM products";
                $result = mysqli_query($conn, $sql);

                while($row = mysqli_fetch_assoc($result)) {
                    $img_src = (file_exists('uploads/' . $row['image_path'])) ? 'uploads/' . $row['image_path'] : $row['image_path'];
                ?>
                <div class="uniform-card">
                    <img src="<?php echo $img_src; ?>" alt="<?php echo $row['name']; ?>" class="item-image">
                    <p class="item-title"><?php echo $row['name']; ?></p>
                    <p class="item-description"><?php echo $row['category']; ?></p>
                    <p class="item-price">₱<?php echo number_format($row['price'], 2); ?></p>
        
                    <a href="product_details.php?id=<?php echo $row['product_id']; ?>" class="order-button-link">ORDER NOW</a>
                </div>
                <?php } ?>
            </div>
        </main>
    </div>
</body>
</html>