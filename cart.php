<?php
session_start();
include "db_conn.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM cart WHERE user_id = '$user_id'";
$result = mysqli_query($conn, $sql);
?>

<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cart - Uniform Hub</title>
    <link rel="stylesheet" href="home.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        .cart-summary-box {
            text-align: right;
            margin-top: 30px;
            border-top: 2px solid #8f0000;
            padding-top: 20px;
        }
        .cart-grand-total {
            font-size: 1.5em;
            font-weight: 700;
            color: #8f0000;
            margin-bottom: 20px;
        }
        .checkout-btn {
            background-color: #f39c12; /* Brand Orange */
            color: #333;
            padding: 12px 30px;
            text-decoration: none;
            font-weight: 700;
            border-radius: 5px;
            display: inline-block;
            transition: 0.3s;
        }
        .checkout-btn:hover {
            background-color: #d68910;
        }
        .remove-link {
            color: #c0392b;
            font-weight: 600;
            text-decoration: none;
            font-size: 0.9em;
        }
        .remove-link:hover { text-decoration: underline; }
        .empty-cart-msg { text-align: center; color: #777; padding: 40px; }
    </style>
</head>
<body>
    <div class="dashboard-container">
        
        <aside class="sidebar">
            <nav class="main-nav">
                <p class="nav-heading">MAIN</p>
                <a href="home-page.php" class="nav-item">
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

                <a href="cart.php" class="nav-item active">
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
            <h2 class="page-header">Shopping Cart</h2>
            
            <div class="receipt-card">
                
                <?php if (mysqli_num_rows($result) > 0) { ?>
                    
                    <div class="order-table-responsive">
                        <table class="order-history-table">
                            <thead>
                                <tr>
                                    <th>Item Info</th>
                                    <th>Specifications</th>
                                    <th>Unit Price</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $grand_total = 0;
                                while($row = mysqli_fetch_assoc($result)) { 
                                    $subtotal = $row['price'] * $row['quantity'];
                                    $grand_total += $subtotal;
                                ?>
                                <tr>
                                    <td>
                                        <strong><?php echo $row['item_name']; ?></strong>
                                    </td>
                                    
                                    <td>
                                        Size: <?php echo $row['size']; ?><br>
                                        Cut: <?php echo $row['gender']; ?>
                                    </td>
                                    
                                    <td>₱<?php echo number_format($row['price'], 2); ?></td>
                                    
                                    <td><?php echo $row['quantity']; ?></td>
                                    
                                    <td style="color: #8f0000; font-weight: 600;">
                                        ₱<?php echo number_format($subtotal, 2); ?>
                                    </td>
                                    
                                    <td>
                                        <a href="remove_item.php?id=<?php echo $row['cart_id']; ?>" class="remove-link">
                                            <i class="fas fa-trash"></i> Remove
                                        </a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="cart-summary-box">
                        <div class="cart-grand-total">
                            Grand Total: ₱<?php echo number_format($grand_total, 2); ?>
                        </div>
                        <a href="checkout.php" class="checkout-btn">
                            PROCEED TO CHECKOUT <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>

                <?php } else { ?>
                    <div class="empty-cart-msg">
                        <i class="fas fa-shopping-basket" style="font-size: 3em; color: #ccc; margin-bottom: 20px;"></i>
                        <h3>Your cart is empty.</h3>
                        <p>Go to the <a href="view-uniform.php" style="color:#8f0000;">Uniform Catalog</a> to add items.</p>
                    </div>
                <?php } ?>

            </div>
        </main>
    </div>
</body>
</html>