<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Arrivals | Men’s Essentials</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Arial', sans-serif; }
        body { background: #f5f5f5; color: #333; }

        /* Navbar */
        nav { background: #222; padding: 1rem 5%; display: flex; justify-content: space-between; align-items: center; }
        nav a { color: white; text-decoration: none; margin: 0 1rem; }

        /* New Arrivals Page Styles */
        .new-arrivals-container { padding: 2rem 5%; }

        /* Products */
        .products-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; }
        .product-card { background: white; padding: 1rem; border-radius: 8px; text-align: center; }
        .product-card img { width: 100%; height: 150px; object-fit: cover; border-radius: 4px; margin-bottom: 0.5rem; }
        .product-card .add-to-cart { background: #222; color: white; border: none; padding: 0.4rem 0.8rem; cursor: pointer; margin-top: 0.5rem; }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav>
        <div>Men’s Essentials</div>
        <div>
            <a href="index.php">Home</a>
            <a href="shop.php">Shop</a>
            <a href="cart.php">Cart</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>

    <div class="new-arrivals-container">
        <h2>New Arrivals</h2>
        <div class="products-grid">
            <?php
            include 'config.php';
            $sql = "SELECT * FROM products ORDER BY id DESC LIMIT 20";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while ($product = $result->fetch_assoc()) {
                    echo "
                    <div class='product-card'>
                        <img src='{$product['image_url']}' alt='{$product['name']}'>
                        <h3>{$product['name']}</h3>
                        <p>₱{$product['price']}</p>
                            <button class='add-to-cart' data-id='{$product['id']}'>Add to Cart</button>
                        </div>
                        ";
                    }
                } else {
                    echo "<p>No products found.</p>";
                }
                $conn->close();
                ?>
            </div>
        </div>
    </div>

</body>
</html>