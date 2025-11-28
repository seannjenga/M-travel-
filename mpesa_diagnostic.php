<?php
// M-Pesa Diagnostic Tool
require_once 'config.php';

echo "<style>
body { font-family: Arial, sans-serif; max-width: 900px; margin: 40px auto; padding: 20px; }
.card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
h1 { color: #2563eb; }
.success { color: #10b981; font-weight: bold; }
.error { color: #ef4444; font-weight: bold; }
.warning { color: #f59e0b; font-weight: bold; }
table { width: 100%; border-collapse: collapse; margin: 10px 0; }
th, td { padding: 8px; text-align: left; border-bottom: 1px solid #e5e7eb; }
th { background: #f3f4f6; }
</style>";

echo "<h1>🔍 M-Pesa Diagnostic Tool</h1>";

$conn = getDBConnection();
$issues = [];
$warnings = [];

// Check 1: M-Pesa Config File
echo "<div class='card'>";
echo "<h2>1. Configuration File</h2>";
if (file_exists('mpesa_config.php')) {
    echo "<p class='success'>✅ mpesa_config.php exists</p>";
    require_once 'mpesa_config.php';
    
    // Check credentials
    if (MPESA_CONSUMER_KEY === 'YOUR_CONSUMER_KEY_HERE') {
        echo "<p class='error'>❌ Consumer Key not configured</p>";
        $issues[] = "Update MPESA_CONSUMER_KEY in mpesa_config.php";
    } else {
        echo "<p class='success'>✅ Consumer Key configured</p>";
    }
    
    if (MPESA_CONSUMER_SECRET === 'YOUR_CONSUMER_SECRET_HERE') {
        echo "<p class='error'>❌ Consumer Secret not configured</p>";
        $issues[] = "Update MPESA_CONSUMER_SECRET in mpesa_config.php";
    } else {
        echo "<p class='success'>✅ Consumer Secret configured</p>";
    }
    
    echo "<p>Environment: <strong>" . MPESA_ENV . "</strong></p>";
    echo "<p>Shortcode: <strong>" . MPESA_SHORTCODE . "</strong></p>";
    echo "<p>Callback URL: <strong>" . MPESA_CALLBACK_URL . "</strong></p>";
    
    if (strpos(MPESA_CALLBACK_URL, 'yourdomain.com') !== false) {
        echo "<p class='warning'>⚠️ Callback URL not updated</p>";
        $warnings[] = "Update MPESA_CALLBACK_URL to your actual domain or ngrok URL";
    }
} else {
    echo "<p class='error'>❌ mpesa_config.php not found</p>";
    $issues[] = "Create mpesa_config.php file";
}
echo "</div>";

// Check 2: API Files
echo "<div class='card'>";
echo "<h2>2. API Files</h2>";
$api_files = [
    'api/mpesa_stk_push.php' => 'STK Push API',
    'api/mpesa_callback.php' => 'Callback Handler',
    'api/mpesa_check_status.php' => 'Status Checker'
];

foreach ($api_files as $file => $name) {
    if (file_exists($file)) {
        echo "<p class='success'>✅ $name exists</p>";
    } else {
        echo "<p class='error'>❌ $name missing</p>";
        $issues[] = "Create $file";
    }
}
echo "</div>";

// Check 3: Database Tables
echo "<div class='card'>";
echo "<h2>3. Database Tables</h2>";

// Check mpesa_transactions table
$result = $conn->query("SHOW TABLES LIKE 'mpesa_transactions'");
if ($result->num_rows > 0) {
    echo "<p class='success'>✅ mpesa_transactions table exists</p>";
    
    // Check table structure
    $result = $conn->query("DESCRIBE mpesa_transactions");
    echo "<table><tr><th>Column</th><th>Type</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['Field']}</td><td>{$row['Type']}</td></tr>";
    }
    echo "</table>";
} else {
    echo "<p class='error'>❌ mpesa_transactions table missing</p>";
    $issues[] = "Run M-Pesa migration: <a href='run_migration_mpesa.php'>Click here</a>";
}

// Check payment_method enum
$result = $conn->query("SHOW COLUMNS FROM bookings LIKE 'payment_method'");
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if (strpos($row['Type'], 'mpesa') !== false) {
        echo "<p class='success'>✅ payment_method includes 'mpesa'</p>";
    } else {
        echo "<p class='error'>❌ payment_method doesn't include 'mpesa'</p>";
        echo "<p>Current: {$row['Type']}</p>";
        $issues[] = "Run M-Pesa migration to update payment_method enum";
    }
}
echo "</div>";

// Check 4: Checkout Page
echo "<div class='card'>";
echo "<h2>4. Checkout Page</h2>";
if (file_exists('checkout.php')) {
    $checkout_content = file_get_contents('checkout.php');
    
    if (strpos($checkout_content, 'mpesa') !== false) {
        echo "<p class='success'>✅ Checkout page has M-Pesa code</p>";
    } else {
        echo "<p class='error'>❌ Checkout page missing M-Pesa integration</p>";
        $issues[] = "Update checkout.php with M-Pesa payment option";
    }
    
    if (strpos($checkout_content, 'mpesa-pay-btn') !== false) {
        echo "<p class='success'>✅ M-Pesa pay button exists</p>";
    } else {
        echo "<p class='error'>❌ M-Pesa pay button missing</p>";
    }
    
    if (strpos($checkout_content, 'api/mpesa_stk_push.php') !== false) {
        echo "<p class='success'>✅ STK Push API call exists</p>";
    } else {
        echo "<p class='error'>❌ STK Push API call missing</p>";
    }
} else {
    echo "<p class='error'>❌ checkout.php not found</p>";
}
echo "</div>";

// Summary
echo "<div class='card'>";
echo "<h2>📋 Summary</h2>";

if (empty($issues)) {
    echo "<p class='success'>✅ No critical issues found!</p>";
    if (!empty($warnings)) {
        echo "<h3>Warnings:</h3><ul>";
        foreach ($warnings as $warning) {
            echo "<li class='warning'>$warning</li>";
        }
        echo "</ul>";
    }
    echo "<p>If M-Pesa still doesn't work:</p>";
    echo "<ol>";
    echo "<li>Make sure you've added your Daraja API credentials</li>";
    echo "<li>Check browser console for JavaScript errors (F12)</li>";
    echo "<li>Try booking seats and check if M-Pesa option appears</li>";
    echo "<li>Check PHP error logs for API errors</li>";
    echo "</ol>";
} else {
    echo "<p class='error'>❌ Issues found:</p>";
    echo "<ol>";
    foreach ($issues as $issue) {
        echo "<li>$issue</li>";
    }
    echo "</ol>";
}
echo "</div>";

echo "<div class='card'>";
echo "<h2>🔗 Quick Links</h2>";
echo "<p><a href='run_migration_mpesa.php' style='padding: 10px 20px; background: #f59e0b; color: white; text-decoration: none; border-radius: 5px; display: inline-block; margin: 5px;'>Run M-Pesa Migration</a></p>";
echo "<p><a href='registration.php' style='padding: 10px 20px; background: #10b981; color: white; text-decoration: none; border-radius: 5px; display: inline-block; margin: 5px;'>Test Registration</a></p>";
echo "<p><a href='index.php' style='padding: 10px 20px; background: #2563eb; color: white; text-decoration: none; border-radius: 5px; display: inline-block; margin: 5px;'>Book Seats</a></p>";
echo "</div>";

$conn->close();
?>
