<?php
session_start();
include "db_conn.php";


if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: admin-login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $stock = $_POST['stock'];
    $price = $_POST['price'];


    $target_dir = "uploads/"; 
    if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
    
    $file_name = basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $sql = "INSERT INTO products (name, category, stock, price, image_path) 
                VALUES ('$name', '$category', '$stock', '$price', '$file_name')";
        
        if (mysqli_query($conn, $sql)) {
            header("Location: admin-inventory.php?msg=Item added successfully");
            exit();
        }
    }
}
?>

<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Item - Admin</title>
    <link rel="stylesheet" href="admin-home.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .form-container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            max-width: 700px;
            margin: 20px auto;
        }
        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }
        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
        }
        .file-input-wrapper {
            border: 2px dashed #ddd;
            padding: 20px;
            text-align: center;
            border-radius: 8px;
            background: #f9f9f9;
        }
    </style>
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
                    <a href="admin-orders.php" class="nav-link">
                        <i class="fas fa-file-invoice"></i> Manage Orders
                    </a>
                    <a href="admin-inventory.php" class="nav-link active">
                        <i class="fas fa-boxes"></i> Inventory
                    </a>
                    <a href="admin-users.php" class="nav-link">
                        <i class="fas fa-users"></i> User Management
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
                <h1>Add New Uniform</h1>
                <p>Fill in the details below to add a new item to the student catalog.</p>
            </header>

            <div class="form-container">
                <form action="admin-add-item.php" method="POST" enctype="multipart/form-data">
                    
                    <div class="form-group">
                        <label>Uniform Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Nursing Type A (Female)" required>
                    </div>

                    <div class="form-group">
                        <label>Department / Category</label>
                        <select name="category" class="form-control" required>
                            <option value="">Select Category</option>
                            <option value="Nursing">Nursing</option>
                            <option value="Criminology">Criminology</option>
                            <option value="Psychology">Psychology</option>
                            <option value="Tourism/HM">Tourism/HM</option>
                            <option value="Type B">Type B</option>
                            <option value="General">General</option>
                        </select>
                    </div>

                    <div style="display:flex; gap:20px;">
                        <div class="form-group" style="flex:1;">
                            <label>Initial Stock</label>
                            <input type="number" name="stock" class="form-control" placeholder="0" required>
                        </div>
                        <div class="form-group" style="flex:1;">
                            <label>Price (₱)</label>
                            <input type="number" name="price" class="form-control" placeholder="0.00" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Upload Product Image</label>
                        <div class="file-input-wrapper">
                            <input type="file" name="image" accept="image/*" required>
                            <p style="font-size: 0.8em; color: #777; margin-top: 10px;">Supported: JPG, PNG (Max 2MB)</p>
                        </div>
                    </div>

                    <div style="display: flex; gap: 15px; margin-top: 30px;">
                        <button type="submit" class="action-btn fulfill-btn" style="flex: 2; padding: 15px;">
                            <i class="fas fa-cloud-upload-alt"></i> UPLOAD TO CATALOG
                        </button>
                        <a href="admin-inventory.php" class="action-btn" style="flex: 1; text-align: center; background: #eee; text-decoration: none; color: #333; padding: 15px;">
                            CANCEL
                        </a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>