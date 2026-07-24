<?php
session_start();
$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Cart - Cafe Delight</title>
    <link rel="stylesheet" href="assets/css/cart.css">
</head>
<body>

<div class="navbar">
    <h2>Cafe Delight</h2>
    <div>
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
    </div>
</div>

<div class="hero" style="padding:40px; text-align:center;">
    <h1>Your Cart</h1>
    <a href="menu.php" class="btn">Back to Menu</a>
</div>

<div class="cart-container">
<?php if (!empty($_SESSION['cart'])) { ?>

<table class="cart-table">
<tr>
    <th>Name</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Total</th>
</tr>

<?php foreach ($_SESSION['cart'] as $item) {
    $item_total = $item['price'] * $item['quantity'];
    $total += $item_total;
?>

<tr>
    <td><?php echo $item['name']; ?></td>
    <td>₹<?php echo $item['price']; ?></td>
    <td><?php echo $item['quantity']; ?></td>
    <td>₹<?php echo $item_total; ?></td>
</tr>

<?php } ?>

</table>

<h3 class="total-amount">Total Amount: ₹<?php echo $total; ?></h3>

<a href="checkout.php" class="btn">Place Order</a>

<?php } else { ?>

<p class="empty-cart">Your cart is empty.</p>

<?php } ?>
</div>

</body>
</html>