<?php
require_once 'config.php'; // Database connection

$message = '';
$messageType = '';
$isSubscribed = false; // To check if user already subscribed

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = '❌ Invalid email address.';
        $messageType = 'error';
    } else {
        try {
            // Check if email already exists
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM subscribers WHERE email = ?");
            $stmt->execute([$email]);
            $count = $stmt->fetchColumn();

            if ($count > 0) {
                $isSubscribed = true;
                $message = '🎉 You’re already subscribed!';
                $messageType = 'success';
            } else {
                // Insert into database
               $subscription_end = date('Y-m-d', strtotime('+30 days')); // subscription lasts 30 days

$stmt = $pdo->prepare("INSERT INTO subscribers (email, subscription_date, discount_percent, subscription_end, status) VALUES (?, NOW(), ?, 'active')");
$stmt->execute([$email, $discount_percent, $subscription_end]);

                
                $isSubscribed = true;
                $message = '✅ You’ve successfully subscribed!';
                $messageType = 'success';
            }
        } catch (PDOException $e) {
            error_log("Subscription error: " . $e->getMessage());
            $message = '❌ Something went wrong. Please try again later.';
            $messageType = 'error';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Subscribe | Men’s Essentials</title>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Montserrat', sans-serif;
      background: linear-gradient(135deg, #1f1f1f, #2c2c2c);
      color: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .subscribe-container {
      background: #ffffff10;
      backdrop-filter: blur(12px);
      border-radius: 20px;
      padding: 45px 50px;
      text-align: center;
      max-width: 420px;
      width: 90%;
      box-shadow: 0 4px 25px rgba(0,0,0,0.5);
      animation: fadeIn 0.8s ease-in-out;
    }

    h2 {
      color: #d4af37;
      margin-bottom: 15px;
      letter-spacing: 1px;
    }

    p {
      color: #ccc;
      font-size: 0.95em;
      margin-bottom: 25px;
    }

    input[type="email"] {
      width: 90%;
      padding: 12px 15px;
      border: none;
      border-radius: 25px;
      font-size: 1em;
      outline: none;
      margin-bottom: 15px;
      background: #fff;
      color: #333;
    }

    button {
      background: #d4af37;
      border: none;
      color: #fff;
      padding: 12px 30px;
      border-radius: 25px;
      cursor: pointer;
      font-size: 1em;
      transition: background 0.3s ease;
    }

    button:hover {
      background: #c19a2e;
    }

    .message {
      padding: 15px 20px;
      border-radius: 12px;
      margin-bottom: 25px;
      font-weight: 600;
      display: inline-block;
      width: 100%;
      text-align: center;
      animation: fadeIn 0.6s ease-in-out;
    }

    .success {
      background-color: rgba(76, 175, 80, 0.2);
      color: #4caf50;
      border: 1px solid #4caf50;
    }

    .error {
      background-color: rgba(244, 67, 54, 0.2);
      color: #f44336;
      border: 1px solid #f44336;
    }

    a.back-home {
      display: inline-block;
      margin-top: 15px;
      color: #d4af37;
      text-decoration: none;
      font-weight: 600;
      transition: color 0.3s ease;
    }

    a.back-home:hover {
      color: #fff;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

  <div class="subscribe-container">
    <h2>Men’s Essentials Newsletter</h2>

    <?php if (!empty($message)): ?>
      <div class="message <?= htmlspecialchars($messageType) ?>">
        <?= htmlspecialchars($message) ?>
      </div>
    <?php endif; ?>

    <?php if (!$isSubscribed): ?>
      <p>Get exclusive offers, style tips, and subscriber-only discounts.</p>
      <form action="" method="POST">
        <input type="email" name="email" placeholder="Enter your email..." required>
        <br>
        <button type="submit">Subscribe</button>
      </form>
    <?php else: ?>
      <p style="color:#d4af37; font-weight:600; font-size:1.1em;">🎉 You’re Subscribed to Men’s Essentials!</p>
      <p>Stay tuned for new arrivals and exclusive offers.</p>
    <?php endif; ?>

    <a href="index.php" class="back-home">← Back to Home</a>
  </div>

</body>
</html>
