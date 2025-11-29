<?php
// process_checkout.php
session_start();
require_once 'config.php'; // Includes $pdo

// Enable error reporting for debugging during development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get payment method and order_id from GET request
$payment_method = $_GET['payment_method'] ?? null;
$order_id = $_GET['order_id'] ?? null;

// --- Basic Validation ---
if (!$payment_method || !$order_id || !is_numeric($order_id)) {
    header('Location: checkout.php?error=Invalid payment method or order ID.');
    exit;
}

// Validate payment method
$allowed_payment_methods = ['gcash', 'paypal', 'cod'];
if (!in_array(strtolower($payment_method), $allowed_payment_methods)) {
    header('Location: checkout.php?error=Invalid payment method selected.');
    exit;
}

// Validate order_id against session to prevent tampering
if (!isset($_SESSION['order_id_for_payment']) || $_SESSION['order_id_for_payment'] != $order_id) {
    header('Location: checkout.php?error=Invalid order ID for this session.');
    exit;
}

// --- Update Order in Database ---
try {
    $pdo->beginTransaction(); // Start transaction for safety

    // Update the order status and payment method
    $sql = "UPDATE orders 
            SET payment_method = :payment_method, 
                payment_status = 'completed', 
                status = 'completed' 
            WHERE id = :order_id";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':payment_method', $payment_method);
    $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
    $stmt->execute();

    if ($stmt->rowCount() === 0) {
        // No rows were updated, which means the order_id might not exist
        throw new Exception("Order with ID $order_id not found or already updated.");
    }

    $pdo->commit(); // Commit transaction if successful

    // Clear session data related to this order
    unset($_SESSION['order_id_for_payment']);
     unset($_SESSION['cart']);
    // (Your cart should already be cleared in checkout.php)

    // Redirect to success page
    header("Location: order_success.php?order_id=$order_id&payment_method=$payment_method");
    exit();

} catch (PDOException $e) {
    $pdo->rollBack(); // Rollback on database error
    error_log("Database error in process_checkout.php: " . $e->getMessage());
    header("Location: checkout.php?error=Database error: " . urlencode($e->getMessage()));
    exit();
} catch (Exception $e) { // Catch other general errors
    error_log("Error in process_checkout.php: " . $e->getMessage());
    header("Location: checkout.php?error=Error: " . urlencode($e->getMessage()));
    exit();
}
?>