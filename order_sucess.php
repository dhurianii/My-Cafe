<?php
$order_id = $_GET['order_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Success</title>
</head>
<body>

<h2>Order Placed Successfully 🎉</h2>
<p>Your Order ID: <?php echo $order_id; ?></p>

<a href="index.php">Back to Menu</a>

</body>
</html>