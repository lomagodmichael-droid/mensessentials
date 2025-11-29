<?php
session_start(); // Start the session if you're using sessions

// Database credentials (replace with your actual values)
$servername = "localhost";
$dbusername = "root";
$dbpassword = "lomagod123@098#";
$dbname = "inventory_db.orders";  // Correct database name from the image

// Create connection
$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to process the order and record it in the database
function processOrder($conn, $user_id, $cart_items, $shipping_address) {
    // Calculate total amount
    $total_amount = calculateTotal($cart_items);

    // 2.  Basic validation (add more as needed)
    if (empty($user_id) || empty($total_amount) || empty($shipping_address)) {
        return "Missing required fields.";
    }

    // 3. Prepare and execute the SQL INSERT statement (use prepared statements to prevent SQL injection)
    $sql = "INSERT INTO orders (user_id, order_date, total_amount, status, shipping_address)
            VALUES (?, NOW(), ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    // Default status (e.g., "pending")
    $status = "pending";

    // Bind parameters (s = string, i = integer, d = double)
    $stmt->bind_param("idsis", $user_id, $total_amount, $status, $shipping_address);

    // Execute the statement
    if ($stmt->execute()) {
        $order_id = $stmt->insert_id;  // Get the ID of the newly inserted order
        return "Order created successfully! Order ID: " . $order_id;

        // Optionally, redirect the user to an order confirmation page
        // header("Location: order_confirmation.php?order_id=" . $order_id);
        // exit();

    } else {
        return "Error: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
}

// Function to calculate the total amount based on cart items
function calculateTotal($cart_items) {
    $total = 0;
    // Assuming $cart_items is an array of items with 'price' and 'quantity' keys
    foreach ($cart_items as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

// Example usage (assuming you have a cart and user session)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get data from the checkout form and session
    $user_id = $_SESSION['user_id']; // Assuming you store the user ID in a session
    $cart_items = $_SESSION['cart']; // Assuming you have a cart stored in the session
    $shipping_address = $_POST['shipping_address']; // Shipping address from the form

    // Process the order
    $result = processOrder($conn, $user_id, $cart_items, $shipping_address);

    // Output the result (you can also redirect to a confirmation page)
    echo $result;
}

// Close the connection
$conn->close();

?>