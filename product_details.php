<?php
session_start();
include "db_conn.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if(isset($_GET['id'])) {
    $prod_id = $_GET['id'];
    $query = mysqli_query($conn, "SELECT * FROM products WHERE product_id = '$prod_id'");
    $product = mysqli_fetch_assoc($query);

    if($product) {
        $item_name = $product['name'];
        $price = $product['price'];
        $img = (file_exists('uploads/' . $product['image_path'])) ? 'uploads/' . $product['image_path'] : $product['image_path'];
    } else {
        echo "Product not found.";
        exit();
    }
} else {
    header("Location: view-uniform.php");
    exit();
}
?>

<html>
<head>
    <meta charset="UTF-8">
    <title>Order Details</title>
    <link rel="stylesheet" href="home.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        
        <aside class="sidebar">
            <nav class="main-nav">
                <p class="nav-heading">MAIN</p>
                <a href="home-page.php" class="nav-item"><i class="fas fa-home"></i> Home Page</a>
                <a href="view-uniform.php" class="nav-item active"><i class="fas fa-tshirt"></i> View Uniform</a>
                <a href="contact.html" class="nav-item"><i class="fas fa-address-book"></i> Contact</a>
                <a href="cart.php" class="nav-item"><i class="fas fa-shopping-cart"></i> My Cart</a>
            </nav>
            <div class="logout-section">
                <a href="logout.php" class="nav-item logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </aside>

        <main class="main-content">
            <h2 class="page-header">Order Details</h2>

            <form action="add_to_cart.php" method="POST" class="order-layout">
                
                <div class="item-summary-card">
                    <img src="<?php echo $img; ?>" class="order-item-image">
                    <h3 class="order-item-title"><?php echo $item_name; ?></h3>
                    <p class="order-base-price">Base Price: ₱<?php echo number_format($price, 2); ?></p>
                    
                    <input type="hidden" name="item_name" value="<?php echo $item_name; ?>">
                    <input type="hidden" name="price" value="<?php echo $price; ?>">
                    <input type="hidden" name="item_img" value="<?php echo $img; ?>">
                </div>

                <div class="order-options-panel">
                    
                    <div class="form-group">
                        <label>Select Gender Cut</label>
                        <select name="gender" required style="width:100%; padding:12px; border:1px solid #ccc; border-radius:5px;">
                            <option value="" disabled selected>Choose Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Select Size</label>
                        <select name="size" required style="width:100%; padding:12px; border:1px solid #ccc; border-radius:5px;">
                            <option value="" disabled selected>Choose Size</option>
                            <option value="XS">Extra Small</option>
                            <option value="S">Small</option>
                            <option value="M">Medium</option>
                            <option value="L">Large</option>
                            <option value="XL">Extra Large</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Quantity</label>
                        <input type="number" name="quantity" value="1" min="1" max="10" style="width:100%; padding:12px; border:1px solid #ccc; border-radius:5px;">
                    </div>
                    
                    <button type="submit" class="confirm-order-button">ADD TO CART</button>
                </div>
            </form>
        </main>
    </div>
</body>
</html>