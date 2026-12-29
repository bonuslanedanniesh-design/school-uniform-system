<?php
session_start();
include "db_conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['product_id'];
    $stock = $_POST['stock'];
    $price = $_POST['price'];

    $sql = "UPDATE products SET stock = '$stock', price = '$price' WHERE product_id = '$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: admin-inventory.php?msg=Update Successful");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>