<?php
session_start();
include "db_conn.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: admin-login.php");
    exit();
}

$admin_id = $_SESSION['user_id'];
$success_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $update_sql = "UPDATE users SET full_name='$full_name', email='$email', password='$password' WHERE user_id='$admin_id'";
    
    if (mysqli_query($conn, $update_sql)) {
        $_SESSION['full_name'] = $full_name; 
        $success_msg = "Profile updated successfully!";
    }
}

$query = mysqli_query($conn, "SELECT * FROM users WHERE user_id='$admin_id'");
$admin = mysqli_fetch_assoc($query);
?>

<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile - Uniform Hub</title>
    <link rel="stylesheet" href="admin-home.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .profile-container {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 30px;
            margin-top: 20px;
        }
        .profile-card, .settings-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }
        .profile-pic-section {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
            margin-bottom: 20px;
        }
        .profile-pic-section i {
            font-size: 80px;
            color: #8f0000;
            margin-bottom: 15px;
        }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 5px; color: #555; }
        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #fdfdfd;
        }
        .success-banner {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>
    <div class="dashboard-wrapper">
        
        <aside class="sidebar">
            <div class="nav-container">
                <div class="nav-section">
                    <p class="section-label">ADMIN</p>
                    <a href="admin-home.php" class="nav-link"><i class="fas fa-chart-line"></i> Dashboard</a>
                    <a href="admin-orders.php" class="nav-link"><i class="fas fa-file-invoice"></i> Manage Orders</a>
                    <a href="admin-inventory.php" class="nav-link"><i class="fas fa-boxes"></i> Inventory</a>
                    <a href="admin-users.php" class="nav-link"><i class="fas fa-users"></i> User Management</a>
                </div>
                <div class="nav-section">
                    <p class="section-label">ACCOUNT</p>
                    <a href="admin-profile.php" class="nav-link active"><i class="fas fa-user-circle"></i> Profile Settings</a>
                </div>
            </div>
            <div class="logout-section">
                <a href="logout.php" class="nav-link logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </aside>

        <main class="content-area">
            <header class="content-header">
                <h1>My Account</h1>
                <p>Manage your administrative credentials and personal info.</p>
            </header>

            <?php if($success_msg): ?>
                <div class="success-banner"><i class="fas fa-check-circle"></i> <?php echo $success_msg; ?></div>
            <?php endif; ?>

            <div class="profile-container">
                
                <div class="profile-card">
                    <div class="profile-pic-section">
                        <i class="fas fa-user-shield"></i>
                        <h3><?php echo $admin['full_name']; ?></h3>
                        <span class="status-badge status-paid">System Administrator</span>
                    </div>
                    <div class="info-details">
                        <p style="margin-bottom:10px;"><strong>Role:</strong> Super Admin</p>
                        <p style="margin-bottom:10px;"><strong>Email:</strong> <?php echo $admin['email']; ?></p>
                        <p><strong>Member Since:</strong> <?php echo date("M Y", strtotime($admin['date_created'])); ?></p>
                    </div>
                </div>

                <div class="settings-card">
                    <h3 style="margin-bottom: 20px; color: #8f0000;">Account Settings</h3>
                    <form action="admin-profile.php" method="POST">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="full_name" class="form-control" value="<?php echo $admin['full_name']; ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="email" class="form-control" value="<?php echo $admin['email']; ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Security Password</label>
                            <input type="text" name="password" class="form-control" value="<?php echo $admin['password']; ?>" required>
                            <small style="color: #888;">Note: Changing this will change your login password.</small>
                        </div>

                        <button type="submit" class="action-btn fulfill-btn" style="width: 100%; padding: 15px; margin-top: 20px;">
                            SAVE CHANGES
                        </button>
                    </form>
                </div>

            </div>
        </main>
    </div>
</body>
</html>