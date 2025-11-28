<?php
/**
 * M-Pesa Connection Test Script
 * 
 * This script tests your M-Pesa API credentials and connection.
 * Run this to verify your Consumer Key and Consumer Secret are working.
 */

require_once 'mpesa_config.php';

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>M-Pesa Connection Test</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            border-bottom: 3px solid #4CAF50;
            padding-bottom: 10px;
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #28a745;
            margin: 20px 0;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #dc3545;
            margin: 20px 0;
        }
        .info {
            background: #d1ecf1;
            color: #0c5460;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #17a2b8;
            margin: 20px 0;
        }
        .config-item {
            padding: 10px;
            margin: 10px 0;
            background: #f8f9fa;
            border-radius: 5px;
        }
        .config-label {
            font-weight: bold;
            color: #666;
        }
        .config-value {
            color: #333;
            font-family: monospace;
        }
        .token {
            word-break: break-all;
            background: #e9ecef;
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
            font-size: 12px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
        .btn:hover {
            background: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔌 M-Pesa Connection Test</h1>
        
        <div class="info">
            <strong>ℹ️ About This Test</strong><br>
            This script verifies that your M-Pesa API credentials are configured correctly and can successfully authenticate with Safaricom's servers.
        </div>

        <h2>📋 Current Configuration</h2>
        
        <div class="config-item">
            <span class="config-label">Environment:</span>
            <span class="config-value"><?php echo MPESA_ENV; ?></span>
        </div>
        
        <div class="config-item">
            <span class="config-label">Consumer Key:</span>
            <span class="config-value"><?php echo substr(MPESA_CONSUMER_KEY, 0, 20) . '...'; ?></span>
        </div>
        
        <div class="config-item">
            <span class="config-label">Consumer Secret:</span>
            <span class="config-value"><?php echo substr(MPESA_CONSUMER_SECRET, 0, 20) . '...'; ?></span>
        </div>
        
        <div class="config-item">
            <span class="config-label">Shortcode:</span>
            <span class="config-value"><?php echo MPESA_SHORTCODE; ?></span>
        </div>
        
        <div class="config-item">
            <span class="config-label">Callback URL:</span>
            <span class="config-value"><?php echo MPESA_CALLBACK_URL; ?></span>
        </div>
        
        <div class="config-item">
            <span class="config-label">API Base URL:</span>
            <span class="config-value"><?php echo MPESA_BASE_URL; ?></span>
        </div>

        <h2>🧪 Connection Test</h2>
        
        <?php
        // Test the connection
        echo "<p>Attempting to get access token from M-Pesa API...</p>";
        
        $access_token = getMpesaAccessToken();
        
        if ($access_token) {
            echo '<div class="success">';
            echo '<strong>✅ SUCCESS!</strong><br>';
            echo 'M-Pesa API connection is working correctly.<br>';
            echo 'Access token received successfully.';
            echo '</div>';
            
            echo '<h3>Access Token:</h3>';
            echo '<div class="token">' . htmlspecialchars($access_token) . '</div>';
            
            echo '<div class="info" style="margin-top: 20px;">';
            echo '<strong>✅ What This Means:</strong><br>';
            echo '• Your Consumer Key and Consumer Secret are correct<br>';
            echo '• Your server can communicate with Safaricom\'s API<br>';
            echo '• You can proceed with M-Pesa integration testing<br>';
            echo '</div>';
            
        } else {
            echo '<div class="error">';
            echo '<strong>❌ FAILED!</strong><br>';
            echo 'Could not get access token from M-Pesa API.<br><br>';
            echo '<strong>Possible Issues:</strong><br>';
            echo '• Consumer Key or Consumer Secret is incorrect<br>';
            echo '• Internet connection problem<br>';
            echo '• Safaricom API is down (rare)<br>';
            echo '• PHP cURL is not enabled<br>';
            echo '</div>';
            
            echo '<div class="info">';
            echo '<strong>🔧 Troubleshooting Steps:</strong><br>';
            echo '1. Double-check your credentials in mpesa_config.php<br>';
            echo '2. Verify your internet connection<br>';
            echo '3. Check if cURL is enabled in PHP (php.ini)<br>';
            echo '4. Try again in a few minutes<br>';
            echo '</div>';
        }
        ?>

        <h2>📊 PHP Environment Check</h2>
        
        <div class="config-item">
            <span class="config-label">PHP Version:</span>
            <span class="config-value"><?php echo phpversion(); ?></span>
            <?php if (version_compare(phpversion(), '7.0.0', '>=')): ?>
                <span style="color: green;">✅ OK</span>
            <?php else: ?>
                <span style="color: red;">❌ PHP 7.0+ recommended</span>
            <?php endif; ?>
        </div>
        
        <div class="config-item">
            <span class="config-label">cURL Extension:</span>
            <span class="config-value">
                <?php if (function_exists('curl_version')): ?>
                    ✅ Enabled
                <?php else: ?>
                    ❌ Not enabled (Required for M-Pesa!)
                <?php endif; ?>
            </span>
        </div>
        
        <div class="config-item">
            <span class="config-label">OpenSSL:</span>
            <span class="config-value">
                <?php if (extension_loaded('openssl')): ?>
                    ✅ Enabled
                <?php else: ?>
                    ❌ Not enabled (Required for M-Pesa!)
                <?php endif; ?>
            </span>
        </div>

        <div style="margin-top: 30px;">
            <a href="test_mpesa_payment.php" class="btn">Next: Test STK Push →</a>
            <a href="index.php" class="btn" style="background: #6c757d;">← Back to Home</a>
        </div>
    </div>
</body>
</html>
