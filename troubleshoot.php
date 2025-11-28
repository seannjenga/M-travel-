<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Troubleshooting Guide - M-Travel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        h1 {
            color: #2563eb;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 10px;
        }
        h2 {
            color: #1f2937;
            margin-top: 30px;
        }
        .step {
            background: #eff6ff;
            padding: 15px;
            border-left: 4px solid #2563eb;
            margin: 15px 0;
        }
        .step h3 {
            margin-top: 0;
            color: #2563eb;
        }
        .button {
            display: inline-block;
            padding: 12px 24px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin: 5px;
            font-weight: 600;
        }
        .button:hover {
            background: #1d4ed8;
        }
        .button.success {
            background: #10b981;
        }
        .button.success:hover {
            background: #059669;
        }
        .warning {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 15px;
            margin: 15px 0;
        }
        .success {
            background: #d1fae5;
            border-left: 4px solid #10b981;
            padding: 15px;
            margin: 15px 0;
        }
        code {
            background: #f3f4f6;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: monospace;
        }
        .checklist {
            list-style: none;
            padding-left: 0;
        }
        .checklist li {
            padding: 8px 0;
            padding-left: 30px;
            position: relative;
        }
        .checklist li:before {
            content: "☐";
            position: absolute;
            left: 0;
            font-size: 20px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>🔧 Troubleshooting Guide</h1>
        <p>If you can't see the phone number field or credit card payment options, follow these steps:</p>

        <div class="step">
            <h3>Step 1: Check Database Structure</h3>
            <p>First, verify that your database has the required columns.</p>
            <a href="check_database.php" class="button">Run Database Check</a>
        </div>

        <div class="step">
            <h3>Step 2: Run Migration (if needed)</h3>
            <p>If the database check shows missing columns, run the migration:</p>
            <a href="run_migration.php" class="button success">Run Migration Now</a>
        </div>

        <div class="step">
            <h3>Step 3: Clear Browser Cache</h3>
            <p>Your browser might be showing an old version of the page:</p>
            <ul>
                <li><strong>Chrome/Edge:</strong> Press <code>Ctrl + Shift + Delete</code> → Clear cache</li>
                <li><strong>Firefox:</strong> Press <code>Ctrl + Shift + Delete</code> → Clear cache</li>
                <li><strong>Quick fix:</strong> Press <code>Ctrl + F5</code> to hard refresh</li>
                <li><strong>Or:</strong> Open in Incognito/Private mode</li>
            </ul>
        </div>

        <div class="step">
            <h3>Step 4: Test the Forms</h3>
            <p>After completing steps 1-3, test the updated forms:</p>
            <a href="registration.php" class="button">Test Registration Form</a>
            <a href="login.php" class="button">Go to Login</a>
        </div>

        <h2>What Should You See?</h2>
        
        <div class="success">
            <h3>✅ Registration Form Should Have:</h3>
            <ol>
                <li>Full Name field</li>
                <li>Username field</li>
                <li>Email Address field</li>
                <li><strong>Phone Number field (Optional)</strong> ← NEW!</li>
                <li>Password field</li>
                <li>Confirm Password field</li>
            </ol>
        </div>

        <div class="success">
            <h3>✅ Checkout Page Should Have:</h3>
            <ol>
                <li>Booking Summary (left side)</li>
                <li>Payment Method section (right side) with:
                    <ul>
                        <li><strong>💵 Pay with Cash</strong> option</li>
                        <li><strong>💳 Credit Card</strong> option ← NEW!</li>
                    </ul>
                </li>
                <li>When you select Credit Card, a form appears with:
                    <ul>
                        <li>Card Number field</li>
                        <li>Cardholder Name field</li>
                        <li>Expiry Date field</li>
                        <li>CVV field</li>
                    </ul>
                </li>
            </ol>
        </div>

        <h2>Common Issues & Solutions</h2>

        <div class="warning">
            <h3>⚠️ Issue: "Phone number field not showing"</h3>
            <p><strong>Solution:</strong></p>
            <ul class="checklist">
                <li>Run the database migration</li>
                <li>Clear browser cache (Ctrl + F5)</li>
                <li>Make sure you're on <code>registration.php</code> not <code>signup.php</code></li>
                <li>Check that <code>register.php</code> exists and is updated</li>
            </ul>
        </div>

        <div class="warning">
            <h3>⚠️ Issue: "Credit card option not showing"</h3>
            <p><strong>Solution:</strong></p>
            <ul class="checklist">
                <li>Make sure you've made a booking first (select seats)</li>
                <li>The checkout page only shows after booking seats</li>
                <li>Clear browser cache</li>
                <li>Verify <code>checkout.php</code> was updated correctly</li>
            </ul>
        </div>

        <div class="warning">
            <h3>⚠️ Issue: "Database errors when registering"</h3>
            <p><strong>Solution:</strong></p>
            <ul class="checklist">
                <li>Run the migration script to add the phone_number column</li>
                <li>Check database connection in <code>config.php</code></li>
                <li>Verify database name is correct: <code>bus_reservation_system_db</code></li>
            </ul>
        </div>

        <h2>Quick Test Checklist</h2>
        <ol>
            <li>✅ Run <a href="check_database.php">database check</a></li>
            <li>✅ Run <a href="run_migration.php">migration</a> if needed</li>
            <li>✅ Clear browser cache (Ctrl + F5)</li>
            <li>✅ Visit <a href="registration.php">registration page</a></li>
            <li>✅ Look for "Phone Number (Optional)" field</li>
            <li>✅ Create a test account</li>
            <li>✅ Login and book seats</li>
            <li>✅ Check checkout page for payment options</li>
        </ol>

        <h2>Need More Help?</h2>
        <p>If you're still having issues after following all steps above:</p>
        <ol>
            <li>Check browser console for JavaScript errors (F12 → Console tab)</li>
            <li>Verify all files were saved correctly</li>
            <li>Make sure XAMPP/server is running</li>
            <li>Check PHP error logs</li>
        </ol>

        <div style="margin-top: 40px; text-align: center;">
            <a href="index.php" class="button">← Back to Home</a>
        </div>
    </div>
</body>
</html>
