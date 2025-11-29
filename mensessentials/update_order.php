<?php
// update_order.php

// 1. Database Connection
require_once 'config.php';

// 2. Get Order ID and Other Data from POST
$order_id = $_POST['order_id'] ?? null;
$status = $_POST['status'] ?? '';  // Get the new status from the form

// 3. Validate Data (Very Important!)
if (!$order_id || !is_numeric($order_id)) {
    echo "Invalid order ID.";
    exit;
}

// 4. Update the Database
try {
    $sql = "UPDATE orders SET status = :status WHERE id = :order_id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':status', $status);
    $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
    $stmt->execute();

    // Redirect back to the admin dashboard or a confirmation page
    header("Location: admin_dashboard.php");  // Or a success page
    exit;

} catch (PDOException $e) {
    echo "Error updating order: " . $e->getMessage();
}