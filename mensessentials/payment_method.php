<?php
session_start();
require_once 'config.php';

$order_id = $_GET['order_id'] ?? null;
if (!$order_id || !is_numeric($order_id)) {
    header('Location: checkout.php?error=Invalid order ID for payment.');
    exit;
}

$_SESSION['order_id_for_payment'] = $order_id;

$order_total = 0;
try {
    $stmt = $pdo->prepare("SELECT total_amount FROM orders WHERE id = :order_id");
    $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
    $stmt->execute();
    $order_data = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($order_data) {
        $order_total = $order_data['total_amount'];
    }
} catch (PDOException $e) {
    error_log("Error fetching order total: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Method | Men's Essentials Hub</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background: linear-gradient(135deg, #f4f4f4 0%, #eaeaea 50%, #f4f4f4 100%);
            color: #333;
        }

        header {
            background-color: #1a1f36;
            color: white;
            text-align: center;
            padding: 20px 0;
            font-size: 1.5em;
            font-weight: 600;
            letter-spacing: 1px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }

        .container {
            max-width: 900px;
            margin: 60px auto;
            background: #fff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            text-align: center;
        }

        h2 {
            color: #1a1f36;
            font-size: 28px;
            margin-bottom: 25px;
            font-weight: 600;
        }

        .order-summary {
            background: #fafafa;
            border: 1px solid #ddd;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: inset 0 0 5px rgba(0,0,0,0.05);
        }

        .order-summary p {
            font-size: 1.1em;
            color: #444;
            margin: 10px 0;
        }

        .payment-options {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 25px;
            margin-top: 30px;
        }

        .payment-option {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 180px;
            height: 180px;
            background: white;
            border: 2px solid transparent;
            border-radius: 15px;
            text-decoration: none;
            color: #1a1f36;
            font-weight: 600;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .payment-option:hover {
            border-color: #f4c542;
            box-shadow: 0 8px 20px rgba(244,197,66,0.3);
            transform: translateY(-5px);
        }

        .payment-option.selected {
            border-color: #f4c542;
            background: #fff8e1;
            box-shadow: 0 0 20px rgba(244,197,66,0.4);
        }

        .payment-option img {
            max-width: 80px;
            max-height: 80px;
            margin-bottom: 12px;
            object-fit: contain;
        }

        .proceed-btn {
            display: inline-block;
            margin-top: 40px;
            padding: 15px 30px;
            background-color: #1a1f36;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .proceed-btn:hover {
            background-color: #f4c542;
            color: #1a1f36;
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            color: #007bff;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        footer {
            text-align: center;
            padding: 25px 0;
            color: #555;
            background-color: #fff;
            margin-top: 60px;
            border-top: 1px solid #eee;
        }
    </style>
</head>
<body>

<header>Men’s Essentials Hub</header>

<div class="container">
    <h2>Select Payment Method</h2>

    <div class="order-summary">
        <p>Order ID: <strong><?php echo htmlspecialchars($order_id); ?></strong></p>
        <p>Total Amount: <strong>₱<?php echo number_format($order_total, 2, '.', ','); ?></strong></p>
        <p>Please choose your preferred payment method below:</p>
    </div>

    <form id="paymentForm" action="process_checkout.php" method="GET">
        <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order_id); ?>">
        <input type="hidden" name="payment_method" id="selectedMethod" value="">

        <div class="payment-options">
            <div class="payment-option" data-method="gcash">
                <img src="image/gcash.png" alt="GCash">
                <p>GCash</p>
            </div>

            <div class="payment-option" data-method="paypal">
                <img src="image/logo-paypal-black.png" alt="PayPal">
                <p>PayPal</p>
            </div>

            <div class="payment-option" data-method="cod">
                <img src="image/COD.png" alt="Cash on Delivery">
                <p>Cash on Delivery</p>
            </div>
        </div>

        <button type="submit" class="proceed-btn">Proceed to Payment</button>
    </form>

    <a href="cart.php" class="back-link">← Back to Shopping Cart</a>
</div>

<footer>© 2025 Men’s Essentials Hub — All Rights Reserved</footer>

<script>
    const options = document.querySelectorAll('.payment-option');
    const selectedMethod = document.getElementById('selectedMethod');
    const form = document.getElementById('paymentForm');

    options.forEach(option => {
        option.addEventListener('click', () => {
            options.forEach(o => o.classList.remove('selected'));
            option.classList.add('selected');
            selectedMethod.value = option.dataset.method;
        });
    });

    form.addEventListener('submit', e => {
        if (!selectedMethod.value) {
            e.preventDefault();
            alert('Please select a payment method before proceeding.');
        }
    });
</script>

</body>
</html>
