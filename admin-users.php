<?php
session_start();
include "db_conn.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: admin-login.php");
    exit();
}

$sql = "SELECT * FROM users WHERE role = 'student' ORDER BY date_created DESC";
$result = mysqli_query($conn, $sql);
?>

<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Admin</title>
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
                    <a href="admin-orders.php" class="nav-link">
                        <i class="fas fa-file-invoice"></i> Manage Orders
                    </a>
                    <a href="admin-inventory.php" class="nav-link">
                        <i class="fas fa-boxes"></i> Inventory
                    </a>
                    <a href="admin-users.php" class="nav-link active">
                        <i class="fas fa-users"></i> User Management
                    </a>
                </div>
                <div class="nav-section">
                    <p class="section-label">ACCOUNT</p>
                    <a href="admin-profile.php" class="nav-link">
                        <i class="fas fa-user-circle"></i> <?php echo $_SESSION['full_name'] ?? 'Admin'; ?>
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
                <h1>Student Accounts</h1>
                <p>Monitor and manage all registered students in the system.</p>
            </header>

            <div class="orders-management-container">
                <div class="table-actions-header">
                    <p class="pending-count"><strong><?php echo mysqli_num_rows($result); ?></strong> Students Registered</p>
                    <div class="filter-controls">
                        <div class="search-wrapper">
                            <i class="fas fa-search"></i>
                            <input type="text" id="userSearch" onkeyup="searchUsers()" placeholder="Search by name or ID..." class="admin-input-search">
                        </div>
                    </div>
                </div>

                <div class="order-table-responsive">
                    <table class="admin-orders-table" id="userTable">
                        <thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Full Name</th>
                                <th>Program/Course</th>
                                <th>Email Address</th>
                                <th>Joined Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($result)) { ?>
                            <tr>
                                <td style="color: #8f0000; font-weight: 600;"><?php echo $row['student_id']; ?></td>
                                <td><strong><?php echo $row['full_name']; ?></strong></td>
                                <td><?php echo $row['program']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td><?php echo date("M d, Y", strtotime($row['date_created'])); ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script>
        function searchUsers() {
            let input = document.getElementById("userSearch");
            let filter = input.value.toUpperCase();
            let table = document.getElementById("userTable");
            let tr = table.getElementsByTagName("tr");

            for (let i = 1; i < tr.length; i++) {
                let idCol = tr[i].getElementsByTagName("td")[0];
                let nameCol = tr[i].getElementsByTagName("td")[1];
                
                if (idCol || nameCol) {
                    let idText = idCol.textContent || idCol.innerText;
                    let nameText = nameCol.textContent || nameCol.innerText;
                    
                    if (idText.toUpperCase().indexOf(filter) > -1 || nameText.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }
        }
    </script>
</body>
</html>