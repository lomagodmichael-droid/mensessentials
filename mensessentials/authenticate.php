<?php
session_start();

// Database connection details
$host = 'localhost';
$dbname = 'inventory_db';
$username = 'root';
$password = 'lomagod123@098#';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Get username and password from the form
$username = $_POST['username'];
$password = $_POST['password'];

// Prepare and execute the SQL query
$stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();

// Verify the password and username
if ($user && password_verify($password, $user['password'])) {
    // Authentication successful
    $_SESSION['user_id'] = $user['id']; // Store user ID in session
    header("Location: index.php"); // Redirect to the home page
    exit();
} else {
    // Authentication failed
    $_SESSION['error'] = "Invalid username or password.";
    header("Location: login.php"); // Redirect back to the login page
    exit();
}
?>