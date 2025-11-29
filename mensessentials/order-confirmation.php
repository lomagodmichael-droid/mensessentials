<?php
session_start();
require_once 'config.php'; // Your database connection file (should provide $pdo)

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Redirect if cart is empty
if (empty($_SESSION['cart'])) {
    header('Location: cart.php?error=empty_cart');
    exit;
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Validate customer input
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $payment_method = $_POST['payment_method'] ?? ''; // Assuming a form field for payment method

    if (empty($name) || empty($email) || empty($address) || empty($payment_method)) {
        // Redirect back to checkout with an error message
        header('Location: checkout.php?error=Please fill all required fields.');
        exit;
    }

    // Basic email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: checkout.php?error=Invalid email format.');
        exit;
    }

    // Ensure payment method is COD
    if ($payment_method !== 'cod') {
        // If you have other payment methods, handle them here.
        // For now, we'll assume only COD is allowed or redirect if not COD.
        header('Location: checkout.php?error=Invalid payment method selected.');
        exit;
    }

    // 2. Calculate total amount from the cart
    $total_amount = 0;
    foreach ($_SESSION['cart'] as $item) {
        // Ensure quantity and price are numeric
        $quantity = (int)($item['quantity'] ?? 1); // Default to 1 if not set
        $price = (float)($item['price'] ?? 0.00); // Default to 0.00 if not set
        $total_amount += $quantity * $price;
    }

    // Get user_id from session (assuming user is logged in)
    // If not logged in, you might create a guest user or handle differently.
    $user_id = $_SESSION['user_id'] ?? null; // Assuming user_id is stored in session

    // Start a database transaction to ensure atomicity
    $pdo->beginTransaction();

    try {
        // 3. Insert into orders table
        $sql_order = "INSERT INTO orders (user_id, order_date, total_amount, status, shipping_address, payment_method, payment_status, email, name)
                      VALUES (:user_id, NOW(), :total_amount, :status, :shipping_address, :payment_method, :payment_status, :email, :name)";
        $stmt_order = $pdo->prepare($sql_order);

        $order_status = 'pending'; // Initial status for COD orders
        $payment_status = 'pending'; // Payment is pending for COD

        $stmt_order->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt_order->bindParam(':total_amount', $total_amount);
        $stmt_order->bindParam(':status', $order_status);
        $stmt_order->bindParam(':shipping_address', $address);
        $stmt_order->bindParam(':payment_method', $payment_method);
        $stmt_order->bindParam(':payment_status', $payment_status);
        $stmt_order->bindParam(':email', $email);
        $stmt_order->bindParam(':name', $name);

        $stmt_order->execute();
        $order_id = $pdo->lastInsertId(); // Get the ID of the newly inserted order

        // 4. Insert into order_items table for each item in the cart
        $sql_order_item = "INSERT INTO order_items (order_id, product_id, quantity, price)
                           VALUES (:order_id, :product_id, :quantity, :price)";
        $stmt_order_item = $pdo->prepare($sql_order_item);

        foreach ($_SESSION['cart'] as $item) {
            $product_id = $item['product_id'];
            $quantity = (int)($item['quantity'] ?? 1);
            $price = (float)($item['price'] ?? 0.00);

            $stmt_order_item->bindParam(':order_id', $order_id, PDO::PARAM_INT);
            $stmt_order_item->bindParam(':product_id', $product_id, PDO::PARAM_INT);
            $stmt_order_item->bindParam(':quantity', $quantity, PDO::PARAM_INT);
            $stmt_order_item->bindParam(':price', $price);
            $stmt_order_item->execute();
        }

        // If all inserts are successful, commit the transaction
        $pdo->commit();

        // Clear the cart after successful order
        unset($_SESSION['cart']);

        // Redirect to a success page
        header('Location: order_success.php?order_id=' . $order_id);
        exit;

    } catch (PDOException $e) {
        // If any error occurs, rollback the transaction
        $pdo->rollBack();
        error_log("Order processing failed: " . $e->getMessage()); // Log the error
        header('Location: checkout.php?error=Order processing failed. Please try again later.');
        exit;
    }

} else {
    // If not a POST request, redirect to checkout page
    header('Location: checkout.php');
    exit;
}
?>