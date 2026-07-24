<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Add Product
if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];

    $query = "INSERT INTO products (name, category, price) 
              VALUES ('$name', '$category', '$price')";
    $conn->query($query);
}

// Delete Product
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM products WHERE id=$id");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Products</title>
    <link rel="stylesheet" href="../assets/css/product.css">
</head>

<body>

<div class="products-wrapper">

    <h2>Manage Products ☕</h2>

    <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>

    <!-- Add Product Section -->
    <div class="add-product-card">
        <h3>Add Product</h3>
        <form method="POST">
            <input type="text" name="name" placeholder="Product Name" required>
            <input type="text" name="category" placeholder="Category" required>
            <input type="number" step="0.01" name="price" placeholder="Price" required>
            <button type="submit" name="add_product">Add Product</button>
        </form>
    </div>

    <!-- Product List -->
    <h3 style="color:#6f4e37; margin-bottom:15px;">Product List</h3>

    <table class="products-table">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price (₹)</th>
            <th>Action</th>
        </tr>

        <?php
        $result = $conn->query("SELECT * FROM products");
        while ($row = $result->fetch_assoc()) {
        ?>

        <tr>
            <td>#<?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['category']; ?></td>
            <td><?php echo $row['price']; ?></td>
            <td>
                <a class="delete-btn"
                   href="manage_products.php?delete=<?php echo $row['id']; ?>"
                   onclick="return confirm('Are you sure you want to delete this product?')">
                    Delete
                </a>
            </td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>