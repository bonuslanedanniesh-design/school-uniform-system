<?php
session_start();
include "db_conn.php";

$user_id = $_SESSION['user_id'];

$tracking = rand(10000000, 99999999);


$sql_cart = "SELECT * FROM cart WHERE user_id = '$user_id'";
$result = mysqli_query($conn, $sql_cart);

if (mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        $item = $row['item_name'];
        $size = $row['size'];
        $gender = $row['gender'];
        $qty = $row['quantity'];
        $price = $row['price']; 
        $total = $price * $qty;


        $insert = "INSERT INTO orders (tracking_number, user_id, item_name, size, quantity, total_price, gender) 
                   VALUES ('$tracking', '$user_id', '$item', '$size', '$qty', '$total', '$gender')"; // Note: Make sure orders table has 'gender' column
        mysqli_query($conn, $insert);
    }


    mysqli_query($conn, "DELETE FROM cart WHERE user_id = '$user_id'");


    header("Location: receipt.php?tid=$tracking");
} else {
    header("Location: cart.php?error=Cart is empty");
}
?>