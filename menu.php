<?php
session_start();
include("config/db.php");

// Add to cart logic
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];

    $found = false;
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $product_id) {
                $item['quantity']++;
                $found = true;
                break;
            }
        }
    }

    if (!$found) {
        $_SESSION['cart'][] = [
            "id" => $product_id,
            "name" => $product_name,
            "price" => $product_price,
            "quantity" => 1
        ];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Menu - Cafe Delight</title>
    <link rel="stylesheet" href="assets/css/menu.css">
    <style>
        .category-btns {
            text-align: center;
            margin: 20px 0;
        }
        .category-btns button {
            margin: 5px;
            padding: 10px 20px;
            background-color: #6f4e37;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
        .category-btns button:hover {
            background-color: #4b2e2e;
        }
        .menu-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            padding: 20px;
        }
        .card img {
            height: 150px;
            object-fit: cover;
        }
    </style>
    <script>
        function filterCategory(cat) {
            var cards = document.getElementsByClassName('card');
            for (var i = 0; i < cards.length; i++) {
                if (cat === 'All' || cards[i].getAttribute('data-category') === cat) {
                    cards[i].style.display = 'block';
                } else {
                    cards[i].style.display = 'none';
                }
            }
        }
    </script>
</head>
<body>

<div class="navbar">
    <h2>Cafe Delight</h2>
    <div>
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="cart.php">Cart</a>
    </div>
</div>

<div class="hero" style="padding:50px; text-align:center;">
    <h1>Our Delicious Menu</h1>
    <p>Explore our Beverages, Snacks & Desserts</p>
</div>

<div class="category-btns">
    <button onclick="filterCategory('All')">All</button>
    <button onclick="filterCategory('Beverages')">Beverages</button>
    <button onclick="filterCategory('Snacks')">Snacks</button>
    <button onclick="filterCategory('Dessert')">Desserts</button>
</div>

<div class="menu-container">
<?php
$result = $conn->query("SELECT * FROM products");
while ($row = $result->fetch_assoc()) {

    $img = !empty($row['image']) ? "assets/images/".$row['image'] : "assets/images/default.jpg";
?>
    <div class="card" data-category="<?php echo $row['category']; ?>">
        <img src="<?php echo $img; ?>" alt="<?php echo $row['name']; ?>">
        <h3><?php echo $row['name']; ?></h3>
        <p><?php echo $row['category']; ?></p>
        <p><strong>₹<?php echo $row['price']; ?></strong></p>
        <form method="POST">
            <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
            <input type="hidden" name="product_name" value="<?php echo $row['name']; ?>">
            <input type="hidden" name="product_price" value="<?php echo $row['price']; ?>">
            <button type="submit" name="add_to_cart">Add to Cart</button>
        </form>
    </div>
<?php } ?>
</div>

<div class="footer">
    <p>© 2026 Cafe Management System</p>
</div>

</body>
</html>