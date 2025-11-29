<?php
// order_success.php
session_start();

require_once 'config.php'; // database connection ($pdo should be available)

// Get order details from URL (sanitize inputs)
$order_id = isset($_GET['order_id']) && is_numeric($_GET['order_id']) ? (int) $_GET['order_id'] : null;
$payment_method = isset($_GET['payment_method']) ? htmlspecialchars($_GET['payment_method']) : 'Unknown';

// Basic validation
if (!$order_id) {
    header('Location: index.php'); // Redirect to homepage if no valid order ID
    exit();
}

// Default values
$order_total = 0;
$customer_name = "Valued Customer";

try {
    $stmt = $pdo->prepare("SELECT total_amount, name FROM orders WHERE id = :order_id LIMIT 1");
    $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
    $stmt->execute();
    $order_data = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($order_data) {
        $order_total = (float) $order_data['total_amount'];
        $customer_name = htmlspecialchars($order_data['name'] ?: 'Valued Customer');
    }
} catch (PDOException $e) {
    error_log("Error fetching order details for success page: " . $e->getMessage());
    // still continue with defaults
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>🎉 Order Successful! 🎉</title>
<style>
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f0f8ff;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        text-align: center;
        color: #333;
    }
    .success-container {
        background-color: white;
        padding: 40px 60px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        max-width: 600px;
        width: 90%;
    }
    .success-icon {
        font-size: 80px;
        color: #28a745;
        margin-bottom: 20px;
    }
    h1 { color: #2c3e50; font-size: 2.5em; margin-bottom: 15px; }
    .thank-you { font-size: 1.2em; color: #495057; margin-bottom: 30px; }
    .order-details {
        background-color: #f8f9fa;
        padding: 25px;
        border-radius: 10px;
        margin-bottom: 30px;
        text-align: left;
        display: inline-block;
        width: 100%;
        box-sizing: border-box;
    }
    .order-details p { margin: 10px 0; font-size: 1.1em; }
    .order-details strong { color: #2c3e50; min-width: 120px; display: inline-block; }
    /* Highlighted values (bigger / more visible) */
    .highlight-value {
        font-size: 1.6em;
        font-weight: 700;
        color: #1e3d8f;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.12);
    }
    .logout-btn {
        display: inline-block;
        padding: 12px 28px;
        background: linear-gradient(135deg, #007bff, #0056b3);
        color: white;
        text-decoration: none;
        border-radius: 50px;
        font-size: 1.1em;
        font-weight: 600;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
    .logout-btn:hover {
        background: linear-gradient(135deg, #0056b3, #003f7f);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.25);
    }
    .note { margin-top: 20px; font-size: 0.9em; color: #6c757d; line-height: 1.5; }
</style>
</head>
<body>
    <div class="success-container">
        <div class="success-icon">&#10004;</div>
        <h1>Order Successful!</h1>
        <p class="thank-you">Thank you, <?php echo $customer_name; ?>! Your order has been placed.</p>

        <div class="order-details">
            <p><strong>Order ID:</strong>
                <span class="highlight-value"><?php echo $order_id; ?></span>
            </p>

            <p><strong>Payment Method:</strong>
                <span class="highlight-value"><?php echo ucwords($payment_method); ?></span>
            </p>

            <?php
            // show total amount only when available
            if ($order_total > 0) {
                $formatted = number_format($order_total, 2, '.', ',');
                echo '<p><strong>Total Amount:</strong> <span class="highlight-value">₱' . $formatted . '</span></p>';
            }
            ?>

            <p><strong>Status:</strong> <span style="color: #28a745; font-weight: bold;">Completed</span></p>
        </div>

        <p>We've sent a confirmation email to your inbox.</p>
        <a href="logout.php" class="logout-btn">Log Out</a>

        <p class="note">For any questions, please contact our customer support.</p>
    </div>
</body>
</html>
