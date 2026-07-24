<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Update order status
if (isset($_GET['complete'])) {
    $id = $_GET['complete'];
    $conn->query("UPDATE orders SET order_status='Completed' WHERE id=$id");
}

$result = $conn->query("SELECT * FROM orders ORDER BY order_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Orders</title>
    <link rel="stylesheet" href="../assets/css/adminlog.css">
</head>

<body>

<div class="orders-wrapper">

    <h2>Manage Orders ☕</h2>

    <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>

    <table class="orders-table">
        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Total</th>
            <th>Status</th>
            <th>Date</th>
            <th>Action</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { 
            $statusClass = $row['order_status'] == 'Completed' 
                ? 'status status-completed' 
                : 'status status-pending';
        ?>

        <tr>
            <td>#<?php echo $row['id']; ?></td>
            <td><?php echo $row['customer_name']; ?></td>
            <td>₹<?php echo $row['total_amount']; ?></td>
            <td>
                <span class="<?php echo $statusClass; ?>">
                    <?php echo $row['order_status']; ?>
                </span>
            </td>
            <td><?php echo $row['order_date']; ?></td>
            <td>
                <?php if ($row['order_status'] != 'Completed') { ?>
                    <a class="complete-btn"
                       href="manage_orders.php?complete=<?php echo $row['id']; ?>">
                        Mark Completed
                    </a>
                <?php } else { ?>
                    ✔ Done
                <?php } ?>
            </td>
        </tr>

        <?php } ?>
    </table>

</div>

</body>
</html>