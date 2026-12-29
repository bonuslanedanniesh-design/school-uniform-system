<?php
session_start();
include "db_conn.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: admin-login.php");
    exit();
}

if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['new_status'];
    
    $update_sql = "UPDATE orders SET status='$new_status' WHERE order_id='$order_id'";
    mysqli_query($conn, $update_sql);
}


$sql = "SELECT orders.*, users.full_name, users.student_id 
        FROM orders 
        JOIN users ON orders.user_id = users.user_id 
        ORDER BY orders.order_date DESC";
$result = mysqli_query($conn, $sql);
?>


<html>
<head>
    <meta charset="UTF-8">
    <title>Manage Orders - Admin</title>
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
                    <a href="admin-home.php" class="nav-link">
                        <i class="fas fa-chart-line"></i> Dashboard
                    </a>
                    <a href="admin-orders.php" class="nav-link active">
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
                <h1>Manage Student Orders</h1>
                <p>Track and fulfill orders.</p>
            </header>
            
            <div class="orders-management-container">
                <div class="table-actions-header">
                    <p class="pending-count"><strong><?php echo mysqli_num_rows($result); ?></strong> Total Orders</p>
                </div>

                <div class="order-table-responsive">
                    <table class="admin-orders-table">
                        <thead>
                            <tr>
                                <th>Tracking #</th>
                                <th>Student Info</th>
                                <th>Item Details</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($result)) { ?>
                            <tr>
                                <td>#<?php echo $row['tracking_number']; ?></td>
                                
                                <td>
                                    <strong><?php echo $row['full_name']; ?></strong><br>
                                    <small><?php echo $row['student_id']; ?></small>
                                </td>
                                
                                <td>
                                    <?php echo $row['item_name']; ?><br>
                                    <small>Size: <?php echo $row['size']; ?> | Qty: <?php echo $row['quantity']; ?></small>
                                </td>
                                
                                <td>₱<?php echo number_format($row['total_price'], 2); ?></td>
                                
                                <td>
                                    <?php 
                                        $statusClass = 'status-pending';
                                        if($row['status'] == 'Paid') $statusClass = 'status-paid';
                                        if($row['status'] == 'Ready for Pickup') $statusClass = 'status-ready';
                                    ?>
                                    <span class="status-badge <?php echo $statusClass; ?>">
                                        <?php echo $row['status']; ?>
                                    </span>
                                </td>
                                
                                <td>
                                    <form method="POST" action="admin-orders.php">
                                        <input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>">
                                        
                                        <?php if($row['status'] == 'Pending Payment') { ?>
                                            <button type="submit" name="new_status" value="Paid" class="action-btn fulfill-btn">
                                                Mark Paid
                                            </button>
                                        <?php } elseif($row['status'] == 'Paid') { ?>
                                            <button type="submit" name="new_status" value="Ready for Pickup" class="action-btn">
                                                Mark Ready
                                            </button>
                                        <?php } elseif($row['status'] == 'Ready for Pickup') { ?>
                                            <button type="submit" name="new_status" value="Completed" class="action-btn" style="background:#e8f5e9; color:green;">
                                                Complete
                                            </button>
                                        <?php } else { ?>
                                            <span style="color:green;"><i class="fas fa-check"></i> Done</span>
                                        <?php } ?>
                                        
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>