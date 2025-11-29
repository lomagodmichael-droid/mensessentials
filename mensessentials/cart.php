<?php
session_start();

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// Add to cart
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'add') {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];
    $quantity = 1;

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity']++;
    } else {
        $_SESSION['cart'][$product_id] = array(
            'id' => $product_id,
            'name' => $product_name,
            'price' => $product_price,
            'image' => $product_image,
            'quantity' => $quantity
        );
    }

    header("Location: shop.php?message=Product added to cart successfully!");
    exit();
}

// Remove item
if (isset($_GET['action']) && $_GET['action'] == 'remove' && isset($_GET['id'])) {
    unset($_SESSION['cart'][$_GET['id']]);
    header("Location: cart.php");
    exit();
}

// Update quantities
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'update') {
    foreach ($_POST['quantity'] as $product_id => $quantity) {
        $quantity = intval($quantity);
        if ($quantity > 0 && isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] = $quantity;
        } elseif ($quantity == 0 && isset($_SESSION['cart'][$product_id])) {
            unset($_SESSION['cart'][$product_id]);
        }
    }
    header("Location: cart.php");
    exit();
}

// Calculate total
$total = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Playfair+Display:wght@500&display=swap');

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fdfcfb, #e2d1c3);
            background-attachment: fixed;
            color: #333;
        }

        main {
            max-width: 1100px;
            margin: 60px auto;
            background: #ffffffc9;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }

        h2 {
            text-align: center;
            font-family: 'Playfair Display', serif;
            font-size: 2.3em;
            color: #2f2f2f;
            letter-spacing: 0.5px;
            margin-bottom: 30px;
        }

        .success-message {
            background: #e8f8f2;
            color: #2b7a58;
            border: 1px solid #b8e3ce;
            padding: 12px;
            text-align: center;
            border-radius: 8px;
            margin-bottom: 25px;
            font-size: 1em;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        th {
            background: #fafafa;
            text-transform: uppercase;
            font-size: 0.85em;
            letter-spacing: 0.5px;
            padding: 15px;
            color: #666;
            border-bottom: 2px solid #eee;
        }

        td {
            padding: 18px;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
        }

        td img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
            margin-right: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        td input[type="number"] {
            width: 70px;
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
            text-align: center;
            transition: 0.3s;
        }

        td input[type="number"]:focus {
            border-color: #7eb693;
            outline: none;
        }

        .remove-btn {
            color: #d9534f;
            font-weight: bold;
            border: none;
            background: none;
            cursor: pointer;
            font-size: 1em;
            transition: 0.3s;
        }

        .remove-btn:hover {
            color: #c9302c;
        }

        .update-btn {
            background: #7eb693;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
            font-size: 1em;
            float: right;
            margin-top: 15px;
            cursor: pointer;
            transition: 0.3s;
        }

        .update-btn:hover {
            background: #659c7e;
        }

        .cart-total {
            text-align: right;
            margin-top: 40px;
            font-size: 1.3em;
            font-weight: 500;
        }

        .cart-total h3 {
            display: inline-block;
            margin: 0 15px 0 0;
            font-weight: 600;
            color: #333;
        }

        .checkout-btn, .continue-btn {
            background-color: #88c399;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1em;
            margin: 10px 5px;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .checkout-btn:hover {
            background-color: #6eb386;
        }

        .continue-btn {
            background-color: #d4a373;
        }

        .continue-btn:hover {
            background-color: #b8875c;
        }

        .empty-cart {
            text-align: center;
            font-size: 1.2em;
            color: #777;
            padding: 40px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            main {
                padding: 20px;
            }

            table, th, td {
                font-size: 0.9em;
            }

            td img {
                width: 55px;
                height: 55px;
            }

            .cart-total {
                text-align: center;
            }

            .update-btn {
                float: none;
                display: block;
                margin: 20px auto;
            }
        }
    </style>
</head>
<body>
    <main>
        <h2>Your Shopping Cart</h2>

        <?php if (isset($_GET['message'])): ?>
            <div class="success-message"><?php echo $_GET['message']; ?></div>
        <?php endif; ?>

        <?php if (empty($_SESSION['cart'])): ?>
            <p class="empty-cart">Your cart is currently empty.</p>
            <div style="text-align:center;">
                <a href="shop.php" class="continue-btn">Continue Shopping</a>
            </div>
        <?php else: ?>
            <form method="post" action="cart.php">
                <input type="hidden" name="action" value="update">
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th>Remove</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['cart'] as $product_id => $item): ?>
                            <tr>
                                <td>
                                    <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                                    <?php echo htmlspecialchars($item['name']); ?>
                                </td>
                                <td>₱<?php echo number_format($item['price'], 2); ?></td>
                                <td>
                                    <input type="number" name="quantity[<?php echo $product_id; ?>]" value="<?php echo $item['quantity']; ?>" min="1">
                                </td>
                                <td>₱<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                <td><a href="cart.php?action=remove&id=<?php echo $product_id; ?>" class="remove-btn">×</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <button type="submit" class="update-btn">Update Cart</button>
            </form>

            <div class="cart-total">
                <h3>Total: ₱<?php echo number_format($total, 2); ?></h3>
                <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
                <a href="shop.php" class="continue-btn">Continue Shopping</a>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
