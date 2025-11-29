<?php
// update_totals.php
include 'config.php'; // Includes $pdo

try {
    // 1. Fetch all order IDs
    $sql_orders = "SELECT id FROM orders";
    $stmt_orders = $pdo->query($sql_orders);
    $orders = $stmt_orders->fetchAll(PDO::FETCH_COLUMN);

    // 2. Loop through each order
    foreach ($orders as $order_id) {
        // 3. Fetch order items
        $sql_items = "SELECT quantity, price FROM order_items WHERE order_id = :order_id";
        $stmt_items = $pdo->prepare($sql_items);
        $stmt_items->bindParam(':order_id', $order_id, PDO::PARAM_INT);
        $stmt_items->execute();
        $order_items = $stmt_items->fetchAll(PDO::FETCH_ASSOC);

        // 4. Calculate total amount
        $total_amount = 0;
        foreach ($order_items as $item) {
            $total_amount += $item['price'] * $item['quantity'];
        }

        // 5. Update orders table
        $sql_update = "UPDATE orders SET total_amount = :total_amount WHERE id = :order_id";
        $stmt_update = $pdo->prepare($sql_update);
        $stmt_update->bindParam(':total_amount', $total_amount);
        $stmt_update->bindParam(':order_id', $order_id, PDO::PARAM_INT);
        $stmt_update->execute();

        echo "Updated order ID: $order_id, Total Amount: ₱" . number_format($total_amount, 2, '.', ',') . "<br>";
    }

    echo "All orders updated successfully!";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
