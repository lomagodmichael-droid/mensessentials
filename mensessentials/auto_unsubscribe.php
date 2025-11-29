<?php
require_once 'config.php'; // Database connection

try {
    // Mark expired subscribers as "expired"
    $stmt = $pdo->prepare("
        UPDATE subscribers
        SET status = 'expired'
        WHERE subscription_end < CURDATE()
        AND status = 'active'
    ");
    $stmt->execute();

    echo "✅ Auto unsubscribe check completed successfully at " . date('Y-m-d H:i:s');
} catch (PDOException $e) {
    error_log("Auto unsubscribe error: " . $e->getMessage());
    echo "❌ Error: " . $e->getMessage();
}
?>
