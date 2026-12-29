<?php
session_start();
include "db_conn.php";

if (!isset($_GET['tid'])) {
    header("Location: order_history.php");
    exit();
}

$tracking = mysqli_real_escape_string($conn, $_GET['tid']);

$sql = "SELECT * FROM orders WHERE tracking_number = '$tracking'";
$result = mysqli_query($conn, $sql);
?>


<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - <?php echo $tracking; ?></title>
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
                <a href="view-uniform.php" class="nav-item"><i class="fas fa-tshirt"></i> View Uniform</a>
                <a href="contact.php" class="nav-item"><i class="fas fa-address-book"></i> Contact</a>
            </nav>
            <div class="logout-section">
                <a href="logout.php" class="nav-item logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </aside>

        <main class="main-content">
            <div class="receipt-card">
                <div class="receipt-header-success" style="text-align: center; margin-bottom: 20px;">
                    <i class="fas fa-check-circle" style="font-size: 3rem; color: #28a745;"></i>
                    <h3 style="margin-top: 10px;">Order Placed Successfully!</h3>
                    <p>Tracking ID: <strong style="color: #ff9800; font-size: 1.2em;"><?php echo $tracking; ?></strong></p>
                </div>

                <div class="receipt-details-section">
                    <table class="order-history-table">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Details</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $grand_total = 0;
                            while($row = mysqli_fetch_assoc($result)) { 
                                $grand_total += $row['total_price'];
                            ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($row['item_name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($row['size']) . " (" . htmlspecialchars($row['gender']) . ")"; ?></td>
                                <td><?php echo $row['quantity']; ?></td>
                                <td>₱<?php echo number_format($row['total_price'], 2); ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                    
                    <div class="receipt-total-line" style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px; padding: 15px; background: #f9f9f9; border-radius: 8px;">
                        <span class="detail-label" style="font-weight: bold; color: #800000;">GRAND TOTAL:</span>
                        <span class="detail-value" style="font-size: 1.5rem; font-weight: bold;">₱<?php echo number_format($grand_total, 2); ?></span>
                    </div>
                </div>

                <div style="margin-top: 30px; display: flex; gap: 10px;">
                    <button class="edit-profile-button" onclick="window.print()" style="flex: 1; cursor: pointer;">
                        <i class="fas fa-print"></i> PRINT RECEIPT
                    </button>
                    <a href="home-page.php" class="edit-profile-button" style="flex: 1; background: #666; text-decoration: none;">
                        BACK TO HOME
                    </a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>