<?php
// gcash_payment.php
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
$total_amount = $_SESSION['total_amount'];

// Step 1: Redirect user to GCash login
$auth_url = "https://api-m.sandbox.gcash.com/oauth2/auth" .
    "?response_type=code" .
    "&client_id=$client_id" .
    "&redirect_uri=$redirect_uri" .
    "&scope=openid profile email"; // Adjust scope as needed

header("Location: $auth_url");
exit();