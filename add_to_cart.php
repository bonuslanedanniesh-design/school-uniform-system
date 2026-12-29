<?php
session_start();
include "db_conn.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $item = $_POST['item_name'];
    $price = $_POST['price'];
    $size = $_POST['size'];
    $gender = $_POST['gender'];
    $qty = $_POST['quantity'];
    $img = $_POST['item_img'];

    $sql = "INSERT INTO cart (user_id, item_name, price, size, gender, quantity, item_img) 
            VALUES ('$user_id', '$item', '$price', '$size', '$gender', '$qty', '$img')";

    if (mysqli_query($conn, $sql)) {
        header("Location: cart.php"); 
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>