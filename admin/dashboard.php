<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$total_products = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
$total_orders = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];
$total_revenue = $conn->query("SELECT SUM(total_amount) as total FROM orders")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/adminlog.css">
</head>

<body>

<div class="dashboard-wrapper">

    <div class="dashboard-header">
        <h2>Welcome, <?php echo $_SESSION['admin']; ?> ☕</h2>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="dashboard-cards">
        <div class="card-box">
            <h3>Total Products</h3>
            <p><?php echo $total_products; ?></p>
        </div>

        <div class="card-box">
            <h3>Total Orders</h3>
            <p><?php echo $total_orders; ?></p>
        </div>

        <div class="card-box">
            <h3>Total Revenue</h3>
            <p>₹<?php echo $total_revenue ? $total_revenue : 0; ?></p>
        </div>
    </div>

    <div class="dashboard-links">
        <a href="manage_products.php">Manage Products</a>
        <a href="manage_orders.php">Manage Orders</a>
    </div>

</div>

</body>
</html>