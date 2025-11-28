<?php
/**
 * M-Pesa STK Push Test Script
 * 
 * This script allows you to test M-Pesa STK Push (payment prompt) functionality.
 * Use Safaricom sandbox test phone numbers for testing.
 */

require_once 'mpesa_config.php';

$result = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $phone = $_POST['phone'] ?? '';
    $amount = $_POST['amount'] ?? '';
    
    // Validate inputs
    if (empty($phone) || empty($amount)) {
        $error = 'Please provide both phone number and amount.';
    } elseif (!is_numeric($amount) || $amount < 1) {
        $error = 'Amount must be a valid number (minimum 1).';
    } else {
        // Format phone number
        $phone = formatMpesaPhone($phone);
        
        // Get access token
        $access_token = getMpesaAccessToken();
        
        if (!$access_token) {
            $error = 'Failed to get M-Pesa access token. Check your credentials.';
        } else {
            // Generate password and timestamp
            $password_data = generateMpesaPassword();
            
            // Prepare STK Push request
            $timestamp = $password_data['timestamp'];
            $password = $password_data['password'];
            
            $curl_post_data = [
                'BusinessShortCode' => MPESA_SHORTCODE,
                'Password' => $password,
                'Timestamp' => $timestamp,
                'TransactionType' => 'CustomerPayBillOnline',
                'Amount' => $amount,
                'PartyA' => $phone,
                'PartyB' => MPESA_SHORTCODE,
                'PhoneNumber' => $phone,
                'CallBackURL' => MPESA_CALLBACK_URL,
                'AccountReference' => 'TEST' . time(),
                'TransactionDesc' => 'M-Pesa Test Payment'
            ];
            
            // Make API request
            $curl = curl_init(MPESA_STK_PUSH_URL);
            curl_setopt($curl, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $access_token,
                'Content-Type: application/json'
            ]);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($curl_post_data));
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            
            $response = curl_exec($curl);
            $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            $curl_error = curl_error($curl);
            curl_close($curl);
            
            if ($curl_error) {
                $error = 'cURL Error: ' . $curl_error;
            } else {
                $result = json_decode($response, true);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>M-Pesa STK Push Test</title>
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
        .form-group {
            margin: 20px 0;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #555;
        }
        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box;
        }
        input:focus {
            outline: none;
            border-color: #4CAF50;
        }
        .btn {
            background: #4CAF50;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
            margin-top: 10px;
        }
        .btn:hover {
            background: #45a049;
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
        .result-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            font-family: monospace;
            font-size: 14px;
            overflow-x: auto;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #4CAF50;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📱 M-Pesa STK Push Test</h1>
        
        <div class="info">
            <strong>ℹ️ About This Test</strong><br>
            This script sends an STK Push request to a phone number. The user will receive a payment prompt on their phone.<br><br>
            <strong>Sandbox Test Numbers:</strong> 254708374149, 254708374150, 254708374151<br>
            <strong>Sandbox PIN:</strong> 1234
        </div>

        <?php if ($error): ?>
            <div class="error">
                <strong>❌ Error:</strong><br>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($result): ?>
            <?php if (isset($result['ResponseCode']) && $result['ResponseCode'] == '0'): ?>
                <div class="success">
                    <strong>✅ STK Push Sent Successfully!</strong><br>
                    Check your phone for the M-Pesa payment prompt.<br><br>
                    <strong>Merchant Request ID:</strong> <?php echo htmlspecialchars($result['MerchantRequestID'] ?? 'N/A'); ?><br>
                    <strong>Checkout Request ID:</strong> <?php echo htmlspecialchars($result['CheckoutRequestID'] ?? 'N/A'); ?>
                </div>
                
                <div class="info">
                    <strong>📱 Next Steps:</strong><br>
                    1. Check your phone for M-Pesa payment prompt<br>
                    2. Enter PIN: <strong>1234</strong> (sandbox default)<br>
                    3. Callback will be sent to: <?php echo htmlspecialchars(MPESA_CALLBACK_URL); ?><br>
                    4. Check database table <code>mpesa_transactions</code> for results
                </div>
            <?php else: ?>
                <div class="error">
                    <strong>❌ STK Push Failed</strong><br>
                    <?php echo htmlspecialchars($result['errorMessage'] ?? $result['ResponseDescription'] ?? 'Unknown error'); ?>
                </div>
            <?php endif; ?>
            
            <h3>Full Response:</h3>
            <div class="result-box">
                <?php echo htmlspecialchars(json_encode($result, JSON_PRETTY_PRINT)); ?>
            </div>
        <?php endif; ?>

        <h2>Send Test Payment</h2>
        
        <form method="POST">
            <div class="form-group">
                <label for="phone">Phone Number:</label>
                <input type="text" id="phone" name="phone" placeholder="254708374149" value="254708374149" required>
                <small style="color: #666;">Format: 254XXXXXXXXX (Kenyan number)</small>
            </div>
            
            <div class="form-group">
                <label for="amount">Amount (KES):</label>
                <input type="number" id="amount" name="amount" placeholder="10" value="10" min="1" required>
                <small style="color: #666;">Minimum: KES 1</small>
            </div>
            
            <button type="submit" class="btn">📤 Send STK Push</button>
        </form>

        <div style="margin-top: 30px;">
            <a href="test_mpesa_connection.php" class="back-link">← Back to Connection Test</a> | 
            <a href="index.php" class="back-link">Home</a>
        </div>
    </div>
</body>
</html>
