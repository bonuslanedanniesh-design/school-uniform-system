<?php
session_start();
include "db_conn.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: admin-login.php");
    exit();
}

$sql = "SELECT * FROM products ORDER BY name ASC";
$result = mysqli_query($conn, $sql);
?>

<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management - Uniform Hub Admin</title>
    <link rel="stylesheet" href="admin-home.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        #editModal {
            display: none; 
            position: fixed; 
            z-index: 9999; 
            left: 0; 
            top: 0;
            width: 100%; 
            height: 100%; 
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(3px);
        }
        .modal-content {
            background: white; 
            margin: 10% auto; 
            padding: 30px; 
            border-radius: 12px; 
            width: 400px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            animation: slideDown 0.3s ease-out;
        }
        @keyframes slideDown {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .modal-form-group { margin-bottom: 15px; }
        .modal-form-group label { display: block; font-weight: 600; margin-bottom: 5px; color: #333; }
        .modal-form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; }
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
                <div class="nav-section">
                    <p class="section-label">ACCOUNT</p>
                    <a href="#" class="nav-link">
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
                <h1>Baste Uniform Inventory</h1>
                <p>Manage stock levels and pricing for all student uniforms.</p>
            </header>
            
            <div class="orders-management-container">
                <div class="table-actions-header">
                    <p class="pending-count"><strong><?php echo mysqli_num_rows($result); ?></strong> Uniform Types Registered</p>
                    <div class="filter-controls">
                        <a href="admin-add-item.php" class="action-btn fulfill-btn" style="text-decoration: none; display: inline-block; margin-right: 10px;">
                            <i class="fas fa-plus"></i> Add New Item
                        </a>
                        <div class="search-wrapper">
                            <i class="fas fa-search"></i>
                            <input type="text" id="inventorySearch" onkeyup="searchInventory()" placeholder="Search uniform name..." class="admin-input-search">
                        </div>
                    </div>
                </div>

                <div class="order-table-responsive">
                    <table class="admin-orders-table" id="inventoryTable">
                        <thead>
                            <tr>
                                <th>Uniform Item</th>
                                <th>Category</th>
                                <th>Stock</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($u = mysqli_fetch_assoc($result)) { ?>
                            <tr>
                                <td><strong><?php echo $u['name']; ?></strong></td>
                                <td><?php echo $u['category']; ?></td>
                                <td style="<?php echo ($u['stock'] < 20) ? 'color: #e67e22; font-weight: 700;' : ''; ?>">
                                    <?php echo $u['stock']; ?>
                                </td>
                                <td>₱<?php echo number_format($u['price'], 2); ?></td>
                                <td>
                                    <?php if ($u['stock'] >= 20): ?>
                                        <span class="status-badge status-paid">In Stock</span>
                                    <?php else: ?>
                                        <span class="status-badge status-pending">Low Stock</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button class="action-btn view-details-btn" 
                                            onclick="openEditModal('<?php echo $u['product_id']; ?>', '<?php echo $u['name']; ?>', '<?php echo $u['stock']; ?>', '<?php echo $u['price']; ?>')">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <div id="editModal">
        <div class="modal-content">
            <h3 id="modalTitle" style="color: #8f0000; margin-bottom: 20px;">Edit Uniform</h3>
            <form action="update_inventory.php" method="POST">
                <input type="hidden" name="product_id" id="editId">
                
                <div class="modal-form-group">
                    <label>Stock Count</label>
                    <input type="number" name="stock" id="editStock" required>
                </div>
                
                <div class="modal-form-group">
                    <label>Price (₱)</label>
                    <input type="number" name="price" id="editPrice" step="0.01" required>
                </div>
                
                <div style="display:flex; gap:10px; margin-top: 20px;">
                    <button type="submit" class="action-btn fulfill-btn" style="flex:1;">Save Changes</button>
                    <button type="button" onclick="closeModal()" class="action-btn" style="flex:1; background:#999; border:none; color:white; cursor:pointer;">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function searchInventory() {
            let input = document.getElementById("inventorySearch");
            let filter = input.value.toUpperCase();
            let table = document.getElementById("inventoryTable");
            let tr = table.getElementsByTagName("tr");
            for (let i = 1; i < tr.length; i++) {
                let td = tr[i].getElementsByTagName("td")[0];
                if (td) {
                    let textValue = td.textContent || td.innerText;
                    tr[i].style.display = textValue.toUpperCase().indexOf(filter) > -1 ? "" : "none";
                }
            }
        }

        function openEditModal(id, name, stock, price) {
            document.getElementById('editModal').style.display = 'block';
            document.getElementById('modalTitle').innerText = "Edit: " + name;
            document.getElementById('editId').value = id;
            document.getElementById('editStock').value = stock;
            document.getElementById('editPrice').value = price;
        }

        function closeModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        window.onclick = function(event) {
            let modal = document.getElementById('editModal');
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>