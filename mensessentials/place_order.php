<?php
session_start();

// Check if cart is empty
if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

// Get form data
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$address = $_POST['address'] ?? '';

// Basic validation
if (empty($name) || empty($email) || empty($address)) {
    header("Location: payment.php?error=Please fill all required fields");
    exit();
}

// Here you would typically:
// 1. Save the order to your database
// 2. Process payment (e.g., Stripe, PayPal)
// 3. Send a confirmation email to the customer

// For this example, we'll just clear the cart and show success
unset($_SESSION['cart']);

// Redirect to checkout with success message
header("Location: payment.php?success=true");
exit();
?>