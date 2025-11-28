<?php
// Database diagnostic script
require_once 'config.php';

echo "<h2>Database Diagnostic Report</h2>";
echo "<hr>";

$conn = getDBConnection();

// Check if phone_number column exists in users table
echo "<h3>1. Checking users table structure:</h3>";
$result = $conn->query("DESCRIBE users");
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
$has_phone = false;
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['Field']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Type']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Null']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Key']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Default'] ?? 'NULL') . "</td>";
    echo "</tr>";
    if ($row['Field'] == 'phone_number') {
        $has_phone = true;
    }
}
echo "</table>";
echo "<p><strong>Phone number column exists:</strong> " . ($has_phone ? "✅ YES" : "❌ NO") . "</p>";

// Check if payment columns exist in bookings table
echo "<h3>2. Checking bookings table structure:</h3>";
$result = $conn->query("DESCRIBE bookings");
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
$has_payment_method = false;
$has_card_last_four = false;
$has_transaction_id = false;
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['Field']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Type']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Null']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Key']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Default'] ?? 'NULL') . "</td>";
    echo "</tr>";
    if ($row['Field'] == 'payment_method') $has_payment_method = true;
    if ($row['Field'] == 'card_last_four') $has_card_last_four = true;
    if ($row['Field'] == 'transaction_id') $has_transaction_id = true;
}
echo "</table>";
echo "<p><strong>Payment method column exists:</strong> " . ($has_payment_method ? "✅ YES" : "❌ NO") . "</p>";
echo "<p><strong>Card last four column exists:</strong> " . ($has_card_last_four ? "✅ YES" : "❌ NO") . "</p>";
echo "<p><strong>Transaction ID column exists:</strong> " . ($has_transaction_id ? "✅ YES" : "❌ NO") . "</p>";

echo "<hr>";
echo "<h3>3. Action Required:</h3>";
if (!$has_phone || !$has_payment_method || !$has_card_last_four || !$has_transaction_id) {
    echo "<p style='color: red; font-weight: bold;'>⚠️ Database columns are missing! You need to run the migration script.</p>";
    echo "<p>Run this command in your terminal (or use phpMyAdmin):</p>";
    echo "<pre style='background: #f0f0f0; padding: 10px;'>mysql -u root -p bus_reservation_system_db < database/migration_add_phone_payment.sql</pre>";
    echo "<p>Or click the button below to run the migration automatically:</p>";
    echo "<form method='POST' action='run_migration.php'>";
    echo "<button type='submit' style='padding: 10px 20px; background: #2563eb; color: white; border: none; border-radius: 5px; cursor: pointer;'>Run Migration Now</button>";
    echo "</form>";
} else {
    echo "<p style='color: green; font-weight: bold;'>✅ All database columns are present!</p>";
    echo "<p>The issue might be with browser cache. Try:</p>";
    echo "<ul>";
    echo "<li>Hard refresh the page (Ctrl + F5)</li>";
    echo "<li>Clear browser cache</li>";
    echo "<li>Open in incognito/private mode</li>";
    echo "</ul>";
}

$conn->close();
?>
