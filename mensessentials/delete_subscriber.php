<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'admin') {
    header("location: admin_login.php");
    exit;
}

// Database connection
$db_host = "localhost";
$db_user = "root";
$db_password = "lomagod123@098#";
$db_name = "inventory_db";

$conn = new mysqli($db_host, $db_user, $db_password, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET["id"]) && !empty(trim($_GET["id"]))) {
    $id = trim($_GET["id"]);

    // Delete subscriber
    $sql = "DELETE FROM subscribers WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("location: admin_dashboard.php#subscribers-tab"); // Redirect back to subscribers tab
        exit;
    } else {
        echo "Error deleting subscriber: " . $conn->error;
    }

    $stmt->close();
}

$conn->close();
?>