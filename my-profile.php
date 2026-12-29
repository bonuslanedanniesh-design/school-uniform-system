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

$sql = "SELECT * FROM users WHERE user_id = '$user_id'";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "User account not found.";
    exit();
}

$order_sql = "SELECT COUNT(*) as total FROM orders WHERE user_id = '$user_id' AND status = 'Completed'";
$order_result = $conn->query($order_sql);
$order_count = ($order_result) ? $order_result->fetch_assoc()['total'] : 0;
?>

<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Uniform Hub</title>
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
            <h2 class="page-header">My Profile (<?php echo ucfirst($user['role']); ?>)</h2>

            <div class="profile-layout">
                <div class="profile-card personal-details-panel">
                    <div class="profile-header">
                        <i class="fas fa-user-circle profile-icon"></i>
                        <h3><?php echo htmlspecialchars($user['full_name']); ?></h3>
                        <p class="student-id">ID: <?php echo htmlspecialchars($user['student_id'] ?? 'N/A'); ?></p>
                    </div>

                    <div class="details-section">
                        <h4>Contact Information</h4>
                        <div class="detail-row">
                            <span class="detail-label">Email:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($user['email']); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Phone:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($user['contact_no'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Address:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($user['address'] ?? 'N/A'); ?></span>
                        </div>
                    </div>
                    <a href="edit_profile.php" class="edit-profile-button">EDIT PROFILE</a>
                </div>

                <div class="profile-card course-details-panel">
                    <h3>Academic & Uniform Details</h3>
                    <div class="details-section">
                        <div class="detail-row">
                            <span class="detail-label">Program/Course:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($user['program'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Year Level:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($user['year_level'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Uniform:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($user['registered_uniform'] ?? 'Not Registered'); ?></span>
                        </div>
                    </div>

                    <div class="details-section">
                        <h4>Order Summary</h4>
                        <p>You have **<?php echo $order_count; ?>** completed orders.</p>
                        <a href="order_history.php" class="view-history-link">View History</a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>