<?php
// gcash_callback.php
session_start();

// Include database connection
include 'config.php'; // Includes $pdo

// GCash API credentials (from GCash Developer Portal)
$client_id = 'YOUR_GCASH_CLIENT_ID';
$client_secret = 'YOUR_GCASH_CLIENT_SECRET';
$redirect_uri = 'YOUR_REDIRECT_URI'; // e.g., 'https://yourdomain.com/gcash_callback.php'

// Check if order ID is set in session
if (!isset($_SESSION['order_id'])) {
    header("Location: checkout.php?error=Order ID not found. Please fill shipping details again.");
    exit();
}

$order_id = $_SESSION['order_id'];

// Step 2: Exchange code for access token
if (isset($_GET['code'])) {
    $code = $_GET['code'];
    $token_url = "https://api-m.sandbox.gcash.com/oauth2/token";

    $post_data = [
        'grant_type' => 'authorization_code',
        'code' => $code,
        'client_id' => $client_id,
        'client_secret' => $client_secret,
        'redirect_uri' => $redirect_uri
    ];

    $ch = curl_init($token_url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post_data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);

    $token_data = json_decode($response, true);
    $access_token = $token_data['access_token'];

    // Step 3: Get user info (if needed)
    $user_info_url = "https://api-m.sandbox.gcash.com/oauth2/userinfo";

    $ch = curl_init($user_info_url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer $access_token"
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $user_info_response = curl_exec($ch);
    curl_close($ch);

    $user_info = json_decode($user_info_response, true);

    // Step 4: Update order status in database
    try {
        $sql = "UPDATE orders SET payment_method = 'gcash', payment_status = 'paid' WHERE id = :order_id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
        $stmt->execute();
        
        header("Location: order_confirmation.php?order_id=$order_id");
        exit();
    } catch (PDOException $e) {
        header("Location: payment_method.php?error=GCash payment successful but failed to update order: " . $e->getMessage());
        exit();
    }
} else {
    header("Location: payment_method.php?error=GCash authentication failed.");
    exit();
}
?>