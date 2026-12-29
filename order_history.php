<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "uniform_hub_db"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}

$user_id = $_SESSION['user_id'];


$user_sql = "SELECT full_name FROM users WHERE user_id = '$user_id'";
$user_result = $conn->query($user_sql);
$user_data = $user_result->fetch_assoc();


$sql = "SELECT * FROM orders WHERE user_id = '$user_id' ORDER BY order_date DESC";
$result = $conn->query($sql);
?>


<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History - Uniform Hub</title>
    <link rel="stylesheet" href="home.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .status-completed { background: #d4edda; color: #155724; }
        .status-pending { background: #fff3cd; color: #856404; } /* For 'Pending Payment' */
        .status-cancelled { background: #f8d7da; color: #721c24; }
        
        .order-history-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .order-history-table th, .order-history-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        .order-history-table th { background: #800000; color: white; }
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
                <a href="my-profile.php" class="nav-item active">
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
            <h2 class="page-header">Detailed Order History</h2>

            <div class="history-container">
                <div class="history-filter">
                    <p>Welcome back, <strong><?php echo htmlspecialchars($user_data['full_name']); ?></strong>.</p>
                </div>
                
                <div class="order-table-responsive">
                    <table class="order-history-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Date Placed</th>
                                <th>Item Ordered</th>
                                <th>Size</th>
                                <th>Quantity</th>
                                <th>Total Price</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result && $result->num_rows > 0): ?>
                                <?php while($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td>#<?php echo htmlspecialchars($row['order_id']); ?></td>
                                        <td><?php echo date('Y-m-d', strtotime($row['order_date'])); ?></td>
                                        <td><?php echo htmlspecialchars($row['item_name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['size']); ?></td>
                                        <td><?php echo htmlspecialchars($row['quantity']); ?></td>
                                        <td>₱<?php echo number_format($row['total_price'], 2); ?></td>
                                        <td>
                                            <?php 
                                                $status = strtolower($row['status']);
                                                $class = 'status-pending';
                                                if($status == 'completed') $class = 'status-completed';
                                                if($status == 'cancelled') $class = 'status-cancelled';
                                            ?>
                                            <span class="status-badge <?php echo $class; ?>">
                                                <?php echo htmlspecialchars($row['status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 30px;">You haven't placed any orders yet.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>