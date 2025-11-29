<?php
// paypal_payment.php
session_start();

// PayPal API credentials
$clientId = 'YOUR_PAYPAL_CLIENT_ID';
$clientSecret = 'YOUR_PAYPAL_CLIENT_SECRET';

// PayPal API endpoint
$apiUrl = 'https://api-m.sandbox.paypal.com/v2/checkout/orders'; // Sandbox URL