<?php
session_start();
include 'config.php';

// Prevent anonymous checkout
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=Please login before checking out.");
    exit();
}

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}


$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}

$error = $_GET['error'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    if (empty($name) || empty($email) || empty($address)) {
        $error = "Please fill out all required fields.";
    } else {
        try {
            $pdo->beginTransaction();

            $sql = "INSERT INTO orders (user_id, order_date, total_amount, shipping_address, payment_method, payment_status, name, email)
                    VALUES (:user_id, NOW(), :total_amount, :shipping_address, :payment_method, :payment_status, :name, :email)";
            $stmt = $pdo->prepare($sql);

            $user_id = $_SESSION['user_id'] ?? NULL; 
            $stmt->bindParam(':user_id', $user_id);
            $stmt->bindParam(':total_amount', $total);
            $stmt->bindParam(':shipping_address', $address);
            $stmt->bindValue(':payment_method', NULL);
            $stmt->bindValue(':payment_status', 'pending');
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->execute();

            $order_id = $pdo->lastInsertId();

            $sql_items = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                          VALUES (:order_id, :product_id, :quantity, :price)";
            $stmt_items = $pdo->prepare($sql_items);

            foreach ($_SESSION['cart'] as $item) {
                $product_id = $item['id'];
                $quantity = $item['quantity'];
                $price = $item['price'];

                $stmt_items->bindParam(':order_id', $order_id);
                $stmt_items->bindParam(':product_id', $product_id);
                $stmt_items->bindParam(':quantity', $quantity);
                $stmt_items->bindParam(':price', $price);
                $stmt_items->execute();
            }

            $pdo->commit();

            $_SESSION['order_id'] = $order_id;
            $_SESSION['total_amount'] = $total;
            $_SESSION['customer_name'] = $name;
            $_SESSION['customer_email'] = $email;
            $_SESSION['shipping_address'] = $address;

            header("Location: payment_method.php?order_id=$order_id");
            exit();

        } catch (PDOException $e) {
            $pdo->rollBack();
            $error = "Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lively Elegant Checkout</title>
<style>
    body {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #f8d7e0, #fef5e7, #d4fcf4);
        background-attachment: fixed;
        color: #333;
        overflow-x: hidden;
    }

    nav {
        background-color: rgba(255, 255, 255, 0.9);
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 60px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        position: sticky;
        top: 0;
        z-index: 10;
    }

    nav .logo {
        font-size: 26px;
        font-weight: 700;
        color: #2c3e50;
        letter-spacing: 1px;
    }

    nav .nav-links a {
        text-decoration: none;
        color: #2c3e50;
        font-weight: 500;
        margin-left: 20px;
        transition: color 0.3s ease;
    }

    nav .nav-links a:hover {
        color: #1abc9c;
    }

    .container {
        max-width: 750px;
        margin: 80px auto;
        padding: 0 20px;
    }

    .checkout-form {
        background: rgba(255, 255, 255, 0.95);
        padding: 40px;
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        backdrop-filter: blur(10px);
        animation: fadeIn 0.7s ease-in-out;
        border-top: 5px solid #1abc9c;
    }

    h2 {
        text-align: center;
        margin-bottom: 30px;
        color: #2c3e50;
        font-size: 30px;
        font-weight: 600;
    }

    .form-group {
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #555;
    }

    input, textarea {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 15px;
        box-sizing: border-box;
        transition: 0.3s;
        background: #fdfdfd;
    }

    input:focus, textarea:focus {
        border-color: #1abc9c;
        outline: none;
        background: #fff;
        box-shadow: 0 0 8px rgba(26,188,156,0.2);
    }

    textarea {
        height: 100px;
        resize: none;
    }

    .place-order-btn {
        width: 100%;
        padding: 15px;
        background: linear-gradient(135deg, #1abc9c, #16a085);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 17px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .place-order-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 18px rgba(26,188,156,0.4);
    }

    .error-message {
        background: #fdecea;
        color: #d93025;
        border-left: 5px solid #d93025;
        padding: 12px 16px;
        border-radius: 6px;
        margin-bottom: 20px;
        text-align: center;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    footer {
        text-align: center;
        padding: 20px;
        margin-top: 50px;
        color: #555;
        font-size: 14px;
    }
</style>
</head>
<body>

<nav>
    <div class="logo">Men’s Essentials</div>
    <div class="nav-links">
        <a href="cart.php">← Back to Cart</a>
    </div>
</nav>


<div class="container">
    <div class="checkout-form">
        <h2>✨ Checkout — Shipping Details ✨</h2>

        <?php if ($error): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="address">Shipping Address</label>
                <textarea id="address" name="address" required></textarea>
            </div>

            <button type="submit" class="place-order-btn">Proceed to Payment</button>
        </form>
    </div>
</div>


<footer>
    © <?php echo date("Y"); ?> Men’s Essentials Hub — All Rights Reserved
</footer>

</body>
</html>
