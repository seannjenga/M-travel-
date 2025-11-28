<?php
// Automatic database migration script
require_once 'config.php';

echo "<h2>Running Database Migration</h2>";
echo "<hr>";

$conn = getDBConnection();

// Disable foreign key checks temporarily
$conn->query("SET FOREIGN_KEY_CHECKS=0");

echo "<h3>1. Checking phone_number column in users table...</h3>";

// Check if column exists
$result = $conn->query("SHOW COLUMNS FROM users LIKE 'phone_number'");
if ($result->num_rows > 0) {
    echo "<p style='color: orange;'>⚠️ Column already exists, checking for UNIQUE constraint...</p>";
    
    // Check if UNIQUE constraint exists
    $result2 = $conn->query("SHOW KEYS FROM users WHERE Column_name='phone_number' AND Key_name='phone_number'");
    if ($result2->num_rows > 0) {
        echo "<p style='color: green;'>✅ UNIQUE constraint already exists</p>";
    } else {
        // Add UNIQUE constraint
        $result3 = $conn->query("ALTER TABLE users ADD UNIQUE KEY phone_number (phone_number)");
        if ($result3) {
            echo "<p style='color: green;'>✅ Successfully added UNIQUE constraint to phone_number</p>";
        } else {
            echo "<p style='color: red;'>❌ Error adding UNIQUE constraint: " . htmlspecialchars($conn->error) . "</p>";
        }
    }
} else {
    // Add column with UNIQUE constraint
    $result = $conn->query("ALTER TABLE users ADD COLUMN phone_number VARCHAR(20) UNIQUE AFTER full_name");
    if ($result) {
        echo "<p style='color: green;'>✅ Successfully added phone_number column with UNIQUE constraint</p>";
    } else {
        echo "<p style='color: red;'>❌ Error: " . htmlspecialchars($conn->error) . "</p>";
    }
}

echo "<h3>2. Updating payment_method column in bookings table...</h3>";
// Check if column exists
$result = $conn->query("SHOW COLUMNS FROM bookings LIKE 'payment_method'");
if ($result->num_rows > 0) {
    // Update enum to include mpesa
    $result2 = $conn->query("ALTER TABLE bookings MODIFY COLUMN payment_method ENUM('cash', 'credit_card', 'mpesa') DEFAULT 'cash'");
    if ($result2) {
        echo "<p style='color: green;'>✅ Successfully updated payment_method to include 'mpesa'</p>";
    } else {
        echo "<p style='color: orange;'>⚠️ Column already up to date or error: " . htmlspecialchars($conn->error) . "</p>";
    }
} else {
    $result = $conn->query("ALTER TABLE bookings ADD COLUMN payment_method ENUM('cash', 'credit_card', 'mpesa') DEFAULT 'cash' AFTER booking_status");
    if ($result) {
        echo "<p style='color: green;'>✅ Successfully added payment_method column</p>";
    } else {
        echo "<p style='color: red;'>❌ Error: " . htmlspecialchars($conn->error) . "</p>";
    }
}

echo "<h3>3. Checking card_last_four column in bookings table...</h3>";
$result = $conn->query("SHOW COLUMNS FROM bookings LIKE 'card_last_four'");
if ($result->num_rows > 0) {
    echo "<p style='color: orange;'>⚠️ Column already exists (skipped)</p>";
} else {
    $result = $conn->query("ALTER TABLE bookings ADD COLUMN card_last_four VARCHAR(4) AFTER payment_method");
    if ($result) {
        echo "<p style='color: green;'>✅ Successfully added card_last_four column</p>";
    } else {
        echo "<p style='color: red;'>❌ Error: " . htmlspecialchars($conn->error) . "</p>";
    }
}

echo "<h3>4. Checking transaction_id column in bookings table...</h3>";
$result = $conn->query("SHOW COLUMNS FROM bookings LIKE 'transaction_id'");
if ($result->num_rows > 0) {
    echo "<p style='color: orange;'>⚠️ Column already exists (skipped)</p>";
} else {
    $result = $conn->query("ALTER TABLE bookings ADD COLUMN transaction_id VARCHAR(100) AFTER card_last_four");
    if ($result) {
        echo "<p style='color: green;'>✅ Successfully added transaction_id column</p>";
    } else {
        echo "<p style='color: red;'>❌ Error: " . htmlspecialchars($conn->error) . "</p>";
    }
}

// Re-enable foreign key checks
$conn->query("SET FOREIGN_KEY_CHECKS=1");

echo "<hr>";
echo "<h3>✅ Migration Complete!</h3>";
echo "<p><a href='check_database.php' style='padding: 10px 20px; background: #2563eb; color: white; text-decoration: none; border-radius: 5px; display: inline-block; margin: 5px;'>Verify Database</a></p>";
echo "<p><a href='registration.php' style='padding: 10px 20px; background: #10b981; color: white; text-decoration: none; border-radius: 5px; display: inline-block; margin: 5px;'>Test Registration Form</a></p>";
echo "<p><a href='run_migration_mpesa.php' style='padding: 10px 20px; background: #f59e0b; color: white; text-decoration: none; border-radius: 5px; display: inline-block; margin: 5px;'>Run M-Pesa Migration</a></p>";

$conn->close();
?>
