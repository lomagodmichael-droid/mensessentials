<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['product_id'])) {
    header("Location: cart.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$product_id = $_GET['product_id'];

$sql = "DELETE FROM cart WHERE user_id = ? AND product_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $user_id, $product_id);
$stmt->execute();

$stmt->close();
$conn->close();

header("Location: cart.php?message=Item removed!");
exit();
?>
