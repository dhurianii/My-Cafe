<?php
session_start();
include("config/db.php");

if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

if (isset($_POST['place_order'])) {

    $customer_name = $_POST['customer_name'];
    $total = 0;

    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    // Insert into orders table
    $conn->query("INSERT INTO orders (customer_name, total_amount) 
                  VALUES ('$customer_name', '$total')");

    $order_id = $conn->insert_id;

    // Insert order items
    foreach ($_SESSION['cart'] as $item) {
        $product_id = $item['id'];
        $quantity = $item['quantity'];
        $price = $item['price'];

        $conn->query("INSERT INTO order_items (order_id, product_id, quantity, price)
                      VALUES ('$order_id', '$product_id', '$quantity', '$price')");
    }

    unset($_SESSION['cart']);

    header("Location: order_success.php?order_id=" . $order_id);
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
     <link rel="stylesheet" href="assets/css/check.css">
</head>
<body>

<h2>Checkout</h2>

<form method="POST">
    <input type="text" name="customer_name" placeholder="Enter Your Name" required><br><br>
    <button type="submit" name="place_order">Confirm Order</button>
</form>

</body>
</html>