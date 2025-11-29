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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $status = $_POST["status"];

    // Update subscriber status
    $sql = "UPDATE subscribers SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $status, $id);

    if ($stmt->execute()) {
        header("location: admin_dashboard.php#subscribers-tab"); // Redirect back to subscribers tab
        exit;
    } else {
        echo "Error updating status: " . $conn->error;
    }

    $stmt->close();
}

$conn->close();
?>