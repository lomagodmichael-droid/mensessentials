<?php
// cod_payment.php
session_start();

// Include database connection
include 'config.php'; // Includes $pdo

// Check if order ID is set in session
if (!isset($_SESSION['order_id'])) {
    header("Location: checkout.php?error=Order ID not found. Please fill shipping details again.");
    exit();
}

$order_id = $_SESSION['order_id'];

try {
    // Update order status and payment method in orders table
    $sql = "UPDATE orders SET payment_method = 'cod', payment_status = 'pending' WHERE id = :order_id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT); // Bind the parameter as an integer
    $stmt->execute();

    // Redirect to order confirmation page
    header("Location: order_confirmation.php?order_id=$order_id");
    exit();

} catch (PDOException $e) {
    // Handle database errors
    header("Location: payment_method.php?error=COD payment failed: " . $e->getMessage());
    exit();
}
?>