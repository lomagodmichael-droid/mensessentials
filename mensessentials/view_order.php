<?php
// view_order.php
$order_id = $_GET['id'] ?? null; // Get order ID from URL

if (!$order_id) {
    echo "Invalid order ID.";
    exit;
}

echo "<h1>Order Details</h1>";
echo "<p>Order ID: " . htmlspecialchars($order_id) . "</p>";

// TODO:  Fetch order details from the database and display them here.
?>