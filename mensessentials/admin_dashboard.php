<?php
session_start();

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if user is logged in as admin
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || !isset($_SESSION["role"]) || $_SESSION["role"] !== 'admin') {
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

// Fetch all orders
$orders = [];
$sql_orders = "SELECT o.id, u.username, o.order_date, o.total_amount, o.status, o.shipping_address
               FROM orders o
               JOIN users u ON o.user_id = u.id
               ORDER BY o.order_date DESC";
$result_orders = $conn->query($sql_orders);
if ($result_orders && $result_orders->num_rows > 0) {
    while ($row = $result_orders->fetch_assoc()) {
        $orders[] = $row;
    }
}

// Fetch all subscribers
$subscribers = [];
$sql_subscribers = "SELECT * FROM subscribers ORDER BY subscription_date DESC";
$result_subscribers = $conn->query($sql_subscribers);
if ($result_subscribers && $result_subscribers->num_rows > 0) {
    while ($row = $result_subscribers->fetch_assoc()) {
        $subscribers[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        /* =============================
           BACKGROUND & LAYOUT
        ============================== */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to bottom right, rgba(0,0,0,0.6), rgba(50,50,50,0.8)),
                        url('https://images.unsplash.com/photo-1606813902912-113b11cad7a9?auto=format&fit=crop&w=1600&q=80')
                        no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        /* =============================
           CONTAINER (GLASS EFFECT)
        ============================== */
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 50px auto;
            padding: 40px 50px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
            backdrop-filter: blur(10px);
            animation: fadeIn 0.8s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* =============================
           HEADER BAR
        ============================== */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(90deg, #007bff, #0056b3);
            padding: 15px 25px;
            border-radius: 12px;
            color: white;
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }

        .welcome-box {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255,255,255,0.15);
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 1.05em;
            font-weight: 500;
            letter-spacing: 0.4px;
            box-shadow: inset 0 0 6px rgba(255,255,255,0.2);
        }

        .welcome-box span {
            font-weight: 700;
            color: #fff;
        }

        .logout-btn {
            background-color: #e63946;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background-color: #c82333;
            transform: scale(1.05);
        }

        /* =============================
           TABS
        ============================== */
        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
            border-bottom: 2px solid #eee;
        }

        .tab-btn {
            background: #f1f3f5;
            color: #333;
            padding: 12px 25px;
            border: none;
            border-radius: 8px 8px 0 0;
            cursor: pointer;
            font-weight: 500;
            transition: background 0.3s;
        }

        .tab-btn.active {
            background: #007bff;
            color: white;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        /* =============================
           MAIN CONTENT
        ============================== */
        main {
            margin-top: 35px;
        }

        main h3 {
            font-size: 1.7em;
            color: #1f2937;
            margin-bottom: 25px;
            border-left: 6px solid #007bff;
            padding-left: 12px;
        }

        /* =============================
           TABLE STYLING
        ============================== */
        .table-responsive {
            overflow-x: auto;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background-color: #fff;
            border-radius: 12px;
            overflow: hidden;
        }

        th, td {
            padding: 15px 18px;
            text-align: left;
            font-size: 0.95em;
        }

        th {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            text-transform: uppercase;
            font-size: 0.85em;
        }

        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        tbody tr:hover {
            background-color: #eaf3ff;
        }

        td {
            border-bottom: 1px solid #eee;
        }

        /* =============================
           BUTTONS
        ============================== */
        .edit-btn, .delete-btn, .update-btn {
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            transition: background-color 0.3s, transform 0.2s;
            margin-right: 5px;
        }

        .edit-btn {
            background-color: #007bff;
            color: white;
        }

        .edit-btn:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
        }

        .delete-btn {
            background-color: #dc3545;
            color: white;
        }

        .delete-btn:hover {
            background-color: #c82333;
            transform: translateY(-2px);
        }

        .update-btn {
            background-color: #28a745;
            color: white;
        }

        .update-btn:hover {
            background-color: #218838;
            transform: translateY(-2px);
        }

        /* =============================
           FOOTER
        ============================== */
        footer {
            text-align: center;
            margin-top: 35px;
            padding-top: 15px;
            border-top: 1px solid rgba(0,0,0,0.1);
            color: #444;
            font-size: 0.9em;
        }

        /* =============================
           RESPONSIVE
        ============================== */
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                gap: 10px;
            }
            .welcome-box {
                font-size: 0.95em;
                padding: 6px 15px;
            }
            .tabs {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="welcome-box">
                👋 Welcome, <span>Admin <?php echo htmlspecialchars($_SESSION["username"]); ?></span>
            </div>
            <a href="admin_logout.php" class="logout-btn">Sign Out</a>
        </header>

        <!-- Tabs for Orders and Subscribers -->
        <div class="tabs">
            <button class="tab-btn active" onclick="openTab('orders-tab')">Customer Orders</button>
            <button class="tab-btn" onclick="openTab('subscribers-tab')">Subscribers</button>
        </div>

        <main>
            <!-- Orders Tab -->
            <div id="orders-tab" class="tab-content active">
                <h3>Customer Orders</h3>
                <?php if (count($orders) > 0): ?>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Order Date</th>
                                    <th>Total Amount</th>
                                    <th>Status</th>
                                    <th>Shipping Address</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($order['id']); ?></td>
                                        <td><?php echo htmlspecialchars($order['username']); ?></td>
                                        <td><?php echo htmlspecialchars($order['order_date']); ?></td>
                                        <td>₱<?php echo number_format($order['total_amount'], 2); ?></td>
                                        <td><?php echo htmlspecialchars($order['status']); ?></td>
                                        <td><?php echo htmlspecialchars($order['shipping_address']); ?></td>
                                        <td>
                                            <a href="edit_order.php?id=<?php echo $order['id']; ?>" class="edit-btn">Edit</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p>No orders found.</p>
                <?php endif; ?>
            </div>

            <!-- Subscribers Tab -->
            <div id="subscribers-tab" class="tab-content">
                <h3> Subscribers</h3>
                <?php if (count($subscribers) > 0): ?>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Email</th>
                                    <th>Subscription Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($subscribers as $subscriber): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($subscriber['id']); ?></td>
                                        <td><?php echo htmlspecialchars($subscriber['email']); ?></td>
                                        <td><?php echo htmlspecialchars($subscriber['subscription_date']); ?></td>
                                        <td><?php echo htmlspecialchars($subscriber['status']); ?></td>
                                        <td>
                                            <!-- Update Status Form (Inline) -->
                                            <form method="POST" action="update_subscriber.php" style="display: inline;">
                                                <input type="hidden" name="id" value="<?php echo $subscriber['id']; ?>">
                                                <select name="status" onchange="this.form.submit()">
                                                    <option value="active" <?php echo ($subscriber['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                                                    <option value="unsubscribed" <?php echo ($subscriber['status'] == 'unsubscribed') ? 'selected' : ''; ?>>Unsubscribed</option>
                                                </select>
                                            </form>
                                            <!-- Delete Button -->
                                            <a href="delete_subscriber.php?id=<?php echo $subscriber['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this subscriber?')">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p>No subscribers found.</p>
                <?php endif; ?>
            </div>
        </main>

        <footer>
            <p>&copy; <?php echo date("Y"); ?> MensEssentials. All rights reserved.</p>
        </footer>
    </div>

    <script>
        // Tab Switching Functionality
        function openTab(tabName) {
            const tabButtons = document.getElementsByClassName("tab-btn");
            const tabContents = document.getElementsByClassName("tab-content");

            // Hide all tabs
            for (let i = 0; i < tabContents.length; i++) {
                tabContents[i].classList.remove("active");
                tabButtons[i].classList.remove("active");
            }

            // Show selected tab
            document.getElementById(tabName).classList.add("active");
            event.currentTarget.classList.add("active");
        }
    </script>
</body>
</html>