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
$user = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name  = mysqli_real_escape_string($conn, $_POST['full_name']);
    $program    = mysqli_real_escape_string($conn, $_POST['program']);
    $contact_no = mysqli_real_escape_string($conn, $_POST['contact_no']);
    $address    = mysqli_real_escape_string($conn, $_POST['address']);

    $update_sql = "UPDATE users SET 
                    full_name = '$full_name', 
                    program = '$program', 
                    contact_no = '$contact_no', 
                    address = '$address' 
                  WHERE user_id = '$user_id'";
    
    if ($conn->query($update_sql) === TRUE) {
        header("Location: my-profile.php?updated=true");
        exit();
    } else {
        $error = "Update failed: " . $conn->error;
    }
}
?>

<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Profile - Uniform Hub</title>
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .edit-container {
            max-width: 800px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .form-group { margin-bottom: 20px; }
        .full-width { grid-column: span 2; }
        label { display: block; font-weight: 600; margin-bottom: 8px; color: #444; }
        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-family: inherit;
        }
        .btn-group { margin-top: 20px; border-top: 1px solid #eee; padding-top: 20px; }
        .save-btn { background: #800000; color: #fff; border: none; padding: 12px 30px; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .cancel-btn { color: #666; margin-left: 15px; text-decoration: none; }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <main class="main-content">
            <h2 class="page-header">Update Profile Information</h2>

            <div class="edit-container">
                <?php if(isset($error)): ?>
                    <p style="color: red; background: #ffe6e6; padding: 10px; border-radius: 5px;"><?php echo $error; ?></p>
                <?php endif; ?>

                <form action="edit_profile.php" method="POST">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Program / Course</label>
                            <input type="text" name="program" value="<?php echo htmlspecialchars($user['program']); ?>">
                        </div>

                        <div class="form-group">
                            <label>Contact Number</label>
                            <input type="text" name="contact_no" value="<?php echo htmlspecialchars($user['contact_no'] ?? ''); ?>">
                        </div>

                        <div class="form-group">
                            <label>Email Address (Read-only)</label>
                            <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                        </div>

                        <div class="form-group full-width">
                            <label>Residential Address</label>
                            <textarea name="address" rows="3"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                        </div>
                    </div>

                    <div class="btn-group">
                        <button type="submit" class="save-btn">Save Changes</button>
                        <a href="my-profile.php" class="cancel-btn">Go Back</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>