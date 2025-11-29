<?php
require_once 'config.php';

// Get Order ID
$order_id = $_GET['id'] ?? null;

if (!$order_id || !is_numeric($order_id)) {
    echo "Invalid order ID.";
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = :order_id");
    $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
    $stmt->execute();
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        echo "Order not found.";
        exit;
    }
} catch (PDOException $e) {
    echo "Error fetching order: " . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Order</title>
<style>
    /* Background Styling */
    body {
        font-family: 'Poppins', sans-serif;
        background: url('https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1600&q=80') 
            no-repeat center center fixed;
        background-size: cover;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
    }

    /* Frosted Glass Container */
    .container {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(10px);
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        width: 90%;
        max-width: 600px;
        animation: fadeIn 0.8s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    h1 {
        text-align: center;
        color: #222;
        font-size: 2em;
        margin-bottom: 25px;
        letter-spacing: 0.5px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    label {
        display: block;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }

    input[type="text"],
    input[type="number"],
    input[type="date"] {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 1em;
        box-sizing: border-box;
        transition: all 0.3s ease;
    }

    input:focus {
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.2);
        outline: none;
    }

    .button-group {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        margin-top: 25px;
    }

    .update-btn, .delete-btn {
        flex: 1;
        padding: 12px 0;
        border: none;
        border-radius: 8px;
        color: white;
        font-size: 1.05em;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s ease, transform 0.2s ease;
    }

    .update-btn {
        background: linear-gradient(135deg, #007bff, #00b4d8);
    }

    .delete-btn {
        background: linear-gradient(135deg, #dc3545, #b02a37);
    }

    .update-btn:hover { transform: scale(1.03); background: linear-gradient(135deg, #0069d9, #0096c7); }
    .delete-btn:hover { transform: scale(1.03); background: linear-gradient(135deg, #c82333, #9c1f2b); }

    /* Mobile Responsive */
    @media (max-width: 600px) {
        .button-group {
            flex-direction: column;
        }
    }
</style>
</head>
<body>
    <div class="container">
        <h1>Edit Order #<?php echo htmlspecialchars($order['id']); ?></h1>

        <form action="update_order.php" method="POST">
            <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order['id']); ?>">

            <div class="form-group">
                <label for="order_date">Order Date:</label>
                <input type="date" name="order_date" id="order_date" 
                    value="<?php echo htmlspecialchars(date('Y-m-d', strtotime($order['order_date']))); ?>">
            </div>

            <div class="form-group">
                <label for="total_amount">Total Amount:</label>
                <input type="number" name="total_amount" id="total_amount" step="0.01" 
                    value="<?php echo htmlspecialchars($order['total_amount']); ?>">
            </div>

            <div class="form-group">
                <label for="shipping_address">Shipping Address:</label>
                <input type="text" name="shipping_address" id="shipping_address" 
                    value="<?php echo htmlspecialchars($order['shipping_address']); ?>">
            </div>

            <div class="form-group">
    <label for="status">Status:</label>
    <select name="status" id="status">
        <option value="Pending" <?php if ($order['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
        <option value="Processing" <?php if ($order['status'] == 'Processing') echo 'selected'; ?>>Processing</option>
        <option value="Shipped" <?php if ($order['status'] == 'Shipped') echo 'selected'; ?>>Shipped</option>
        <option value="Delivered" <?php if ($order['status'] == 'Delivered') echo 'selected'; ?>>Delivered</option>
        <option value="Cancelled" <?php if ($order['status'] == 'Cancelled') echo 'selected'; ?>>Cancelled</option>
    </select>
</div>

            <div class="button-group">
                <input type="submit" value="Update Order" class="update-btn">
            </div>
        </form>

        <form action="delete_order.php" method="POST" 
            onsubmit="return confirm('Are you sure you want to delete this order? This action cannot be undone.');">
            <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order['id']); ?>">
            <div class="button-group">
                <input type="submit" value="Delete Order" class="delete-btn">
            </div>
        </form>
    </div>
</body>
</html>
