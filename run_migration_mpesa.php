<?php
// M-Pesa Migration Runner
require_once 'config.php';

echo "<h2>Running M-Pesa Database Migration</h2>";
echo "<hr>";

$conn = getDBConnection();

// Disable foreign key checks temporarily
$conn->query("SET FOREIGN_KEY_CHECKS=0");

echo "<h3>1. Updating bookings table payment_method enum...</h3>";
$result = $conn->query("ALTER TABLE bookings MODIFY COLUMN payment_method ENUM('cash', 'credit_card', 'mpesa') DEFAULT 'cash'");
if ($result) {
    echo "<p style='color: green;'>✅ Successfully updated payment_method enum</p>";
} else {
    echo "<p style='color: red;'>❌ Error: " . htmlspecialchars($conn->error) . "</p>";
}

echo "<h3>2. Creating mpesa_transactions table...</h3>";
$sql = "CREATE TABLE IF NOT EXISTS mpesa_transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    checkout_request_id VARCHAR(100) UNIQUE NOT NULL,
    merchant_request_id VARCHAR(100) NOT NULL,
    phone_number VARCHAR(20) NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    booking_ids TEXT NOT NULL,
    status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    mpesa_receipt VARCHAR(50),
    transaction_date VARCHAR(20),
    result_desc TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_checkout_request (checkout_request_id),
    INDEX idx_status (status)
)";

$result = $conn->query($sql);
if ($result) {
    echo "<p style='color: green;'>✅ Successfully created mpesa_transactions table</p>";
} else {
    if (strpos($conn->error, 'already exists') !== false) {
        echo "<p style='color: orange;'>⚠️ Table already exists (skipped)</p>";
    } else {
        echo "<p style='color: red;'>❌ Error: " . htmlspecialchars($conn->error) . "</p>";
    }
}

// Re-enable foreign key checks
$conn->query("SET FOREIGN_KEY_CHECKS=1");

echo "<hr>";
echo "<h3>Migration Complete!</h3>";
echo "<p><a href='check_database.php' style='padding: 10px 20px; background: #2563eb; color: white; text-decoration: none; border-radius: 5px; display: inline-block;'>Verify Database</a></p>";
echo "<p><a href='checkout.php' style='padding: 10px 20px; background: #10b981; color: white; text-decoration: none; border-radius: 5px; display: inline-block;'>Go to Checkout</a></p>";

$conn->close();
?>
