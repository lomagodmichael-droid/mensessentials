<?php
// delete_order.php

require_once 'config.php'; // your database connection file

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'] ?? null;

    if (!$order_id || !is_numeric($order_id)) {
        echo "Invalid order ID.";
        exit;
    }

    try {
        // Delete the order from database
        $stmt = $pdo->prepare("DELETE FROM orders WHERE id = :order_id");
        $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
        $stmt->execute();

        // Redirect or show success message
        echo "<script>
            alert('Order deleted successfully.');
            window.location.href = 'admin_dashboard.php'; // Change this to your order list page
        </script>";
        exit;
    } catch (PDOException $e) {
        echo "Error deleting order: " . $e->getMessage();
    }
} else {
    echo "Invalid request.";
}
?>