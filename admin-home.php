<?php
session_start();
include "db_conn.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: admin-login.php");
    exit();
}

$sales_query = mysqli_query($conn, "SELECT SUM(total_price) as total FROM orders WHERE status != 'Cancelled'");
$sales_data = mysqli_fetch_assoc($sales_query);
$total_sales = $sales_data['total'];

$pending_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE status = 'Pending Payment'");
$pending_data = mysqli_fetch_assoc($pending_query);
$pending_count = $pending_data['count'];

$low_stock_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM products WHERE stock <= 10");

if ($low_stock_query) {
    $low_stock_data = mysqli_fetch_assoc($low_stock_query);
    $low_stock = $low_stock_data['count'];
} else {
        echo "Query Error: " . mysqli_error($conn);
    $low_stock = 0; 
}
?>

<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Uniform Hub</title>
    <link rel="stylesheet" href="admin-home.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="dashboard-wrapper">
        <aside class="sidebar">
            <div class="nav-container">
                <div class="nav-section">
                    <p class="section-label">ADMIN</p>
                    <a href="admin-home.php" class="nav-link active">
                        <i class="fas fa-chart-line"></i> Dashboard
                    </a>
                    <a href="admin-orders.php" class="nav-link">
                        <i class="fas fa-file-invoice"></i> Manage Orders
                    </a>
                    <a href="admin-inventory.php" class="nav-link">
                        <i class="fas fa-boxes"></i> Inventory
                    </a>
                    <a href="admin-users.php" class="nav-link">
                        <i class="fas fa-users"></i> User Management
                    </a>
                </div>

                <div class="nav-section">
                    <p class="section-label">ACCOUNT</p>
                    <a href="admin-profile.php" class="nav-link">
                        <i class="fas fa-user-circle"></i> <?php echo $_SESSION['full_name']; ?>
                    </a>
                </div>
            </div>

            <div class="logout-section">
                <a href="logout.php" class="nav-link logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </aside>

        <main class="content-area">
            <header class="content-header">
                <h1>System Overview</h1>
                <p>Real-time insights for Uniform Hub. <span><?php echo date("F j, Y"); ?></span></p>
            </header>

            <div class="metrics-grid">
                
                <div class="metric-card orange-bg">
                    <div class="card-head">
                        <i class="far fa-file-alt"></i>
                        <span class="status-badge"><i class="fas fa-bell"></i> LIVE</span>
                    </div>
                    <div class="card-body">
                        <h2>₱<?php echo number_format($total_sales, 2); ?></h2>
                        <p>Total Sales</p>
                    </div>
                    <div class="card-footer">
                        Revenue Calculated <i class="far fa-check-circle"></i>
                    </div>
                </div>

                <div class="metric-card blue-bg">
                    <div class="card-head">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="card-body">
                        <h2><?php echo $pending_count; ?></h2>
                        <p>Pending Orders</p>
                    </div>
                    <div class="card-footer">
                        Action Required <i class="far fa-arrow-alt-circle-right"></i>
                    </div>
                </div>

                <div class="metric-card green-bg">
                    <div class="card-head">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="card-body">
                        <h2><?php echo $low_stock; ?></h2>
                        <p>Low Stock Items</p>
                    </div>
                </div>
            </div>

            <section class="activity-section">
                <h3 class="section-title">Recent Order Activity</h3>
                <div class="activity-list">
                    <?php
                    // Fetch the last 3 recent orders
                    $recent = mysqli_query($conn, "SELECT * FROM orders ORDER BY order_date DESC LIMIT 3");
                    while($row = mysqli_fetch_assoc($recent)) {
                    ?>
                    <div class="activity-item">
                        <i class="fas fa-shopping-bag info"></i>
                        <div class="activity-text">
                            <p>
                                <strong>Order #<?php echo $row['tracking_number']; ?></strong> 
                                - <?php echo $row['item_name']; ?> (<?php echo $row['quantity']; ?>x)
                            </p>
                            <span class="timestamp"><?php echo date("M d, Y - h:i A", strtotime($row['order_date'])); ?></span>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </section>
        </main>
    </div>
</body>
</html>