<?php
session_start();

// Check if session data exists
if (empty($_SESSION['cart']) || empty($_SESSION['shipping_details']) || !isset($_POST['payment_method'])) {
    header("Location: checkout.php?error=Invalid payment request");
    exit();
}

// Get data from session and form
$shipping = $_SESSION['shipping_details'];
$payment_method = $_POST['payment_method'];
$total = $shipping['total'];

// --- Save Order to Database (Example) ---
// $conn = new mysqli('localhost', 'username', 'password', 'database');
// $sql = "INSERT INTO orders (name, email, address, total, payment_method, status) 
//         VALUES (?, ?, ?, ?, ?, 'pending')";
// $stmt = $conn->prepare($sql);
// $stmt->bind_param("sssds", $shipping['name'], $shipping['email'], $shipping['address'], $total, $payment_method);
// $stmt->execute();
// $order_id = $stmt->insert_id;

// --- Save Order Items (Example) ---
// foreach ($_SESSION['cart'] as $item) {
//     $sql = "INSERT INTO order_items (order_id, product_id, name, price, quantity) 
//             VALUES (?, ?, ?, ?, ?)";
//     $stmt = $conn->prepare($sql);
//     $stmt->bind_param("iisdi", $order_id, $item['id'], $item['name'], $item['price'], $item['quantity']);
//     $stmt->execute();
// }

// 1. Clear cart and shipping details
unset($_SESSION['cart']);
unset($_SESSION['shipping_details']);

// 2. Auto-logout
if (isset($_SESSION['username'])) {
    unset($_SESSION['username']);
}

// 3. Redirect to success page
header("Location: order_success.php?method=" . urlencode['payment_method']);
exit();
?>