<?php
require_once 'config.php';
requireLogin();

// Get booking details from URL
$booking_ids_param = $_GET['booking_ids'] ?? '';
$bus_id = $_GET['bus_id'] ?? 0;
$travel_date = $_GET['travel_date'] ?? '';

if (empty($booking_ids_param) || empty($bus_id) || empty($travel_date)) {
    header('Location: index.php');
    exit();
}

// Convert booking_ids from comma-separated string to array
$booking_ids = explode(',', $booking_ids_param);
$booking_ids = array_filter(array_map('intval', $booking_ids));

if (empty($booking_ids)) {
    header('Location: index.php');
    exit();
}

$conn = getDBConnection();
$user_id = $_SESSION['user_id'];

// Get user details including phone
$stmt = $conn->prepare("SELECT full_name, email, phone_number FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_result = $stmt->get_result();
$user = $user_result->fetch_assoc();
$stmt->close();

// Get bus details
$stmt = $conn->prepare("SELECT * FROM buses WHERE id = ?");
$stmt->bind_param("i", $bus_id);
$stmt->execute();
$bus_result = $stmt->get_result();
$bus = $bus_result->fetch_assoc();
$stmt->close();

// Get booking details
$placeholders = implode(',', array_fill(0, count($booking_ids), '?'));
$stmt = $conn->prepare("SELECT b.*, u.full_name, u.email FROM bookings b 
                       JOIN users u ON b.user_id = u.id 
                       WHERE b.id IN ($placeholders) AND b.user_id = ? 
                       ORDER BY b.seat_number");
$types = str_repeat('i', count($booking_ids));
$booking_ids_int = array_map('intval', $booking_ids);
$params = array_merge($booking_ids_int, [$user_id]);
$stmt->bind_param($types . "i", ...$params);
$stmt->execute();
$bookings_result = $stmt->get_result();
$bookings = [];
while ($row = $bookings_result->fetch_assoc()) {
    $bookings[] = $row;
}
$stmt->close();

if (empty($bookings)) {
    $conn->close();
    header('Location: index.php');
    exit();
}

// Calculate total
$total_price = count($bookings) * $bus['price'];
$seats = array_column($bookings, 'seat_number');
sort($seats);

// Handle payment submission
$payment_error = '';
$payment_success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $payment_method = $_POST['payment_method'] ?? 'cash';
    
    if ($payment_method == 'credit_card') {
        $card_number = preg_replace('/\s+/', '', $_POST['card_number'] ?? '');
        $card_name = trim($_POST['card_name'] ?? '');
        $card_expiry = trim($_POST['card_expiry'] ?? '');
        $card_cvv = trim($_POST['card_cvv'] ?? '');
        
        // Validate credit card details
        if (empty($card_number) || empty($card_name) || empty($card_expiry) || empty($card_cvv)) {
            $payment_error = 'Please fill in all credit card details.';
        } elseif (!preg_match('/^[0-9]{13,19}$/', $card_number)) {
            $payment_error = 'Invalid card number.';
        } elseif (!preg_match('/^(0[1-9]|1[0-2])\/([0-9]{2})$/', $card_expiry)) {
            $payment_error = 'Invalid expiry date. Use MM/YY format.';
        } elseif (!preg_match('/^[0-9]{3,4}$/', $card_cvv)) {
            $payment_error = 'Invalid CVV.';
        } else {
            // Process credit card payment (simulated)
            $card_last_four = substr($card_number, -4);
            $transaction_id = 'TXN' . strtoupper(uniqid());
            
            // Update bookings with payment info
            $stmt = $conn->prepare("UPDATE bookings SET payment_method = 'credit_card', card_last_four = ?, transaction_id = ? WHERE id = ?");
            foreach ($booking_ids as $booking_id) {
                $stmt->bind_param("ssi", $card_last_four, $transaction_id, $booking_id);
                $stmt->execute();
            }
            $stmt->close();
            $payment_success = true;
        }
    } else {
        // Cash payment
        $transaction_id = 'CASH' . strtoupper(uniqid());
        $stmt = $conn->prepare("UPDATE bookings SET payment_method = 'cash', transaction_id = ? WHERE id = ?");
        foreach ($booking_ids as $booking_id) {
            $stmt->bind_param("si", $transaction_id, $booking_id);
            $stmt->execute();
        }
        $stmt->close();
        $payment_success = true;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Checkout - M-Travel Bus and Travel</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .checkout-container {
            max-width: 1000px;
            margin: 0 auto;
        }
        .checkout-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-top: 24px;
        }
        .booking-summary, .payment-section {
            background: white;
            padding: 32px;
            border-radius: 16px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
        }
        .section-title {
            background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 24px;
            font-size: 24px;
            font-weight: 700;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .summary-row:last-child {
            border-bottom: none;
        }
        .summary-label {
            font-weight: 600;
            color: #6b7280;
            font-size: 14px;
        }
        .summary-value {
            color: #1f2937;
            font-weight: 500;
        }
        .seats-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 8px;
        }
        .seat-badge {
            background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 13px;
        }
        .total-row {
            background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
            color: white;
            padding: 20px;
            border-radius: 12px;
            margin-top: 20px;
            font-size: 24px;
            font-weight: 700;
            text-align: center;
        }
        .payment-methods {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }
        .mpesa-form {
            display: none;
        }
        .mpesa-form.active {
            display: block;
        }
        .mpesa-logo {
            width: 80px;
            height: auto;
            margin: 8px auto;
        }
        .payment-status {
            padding: 20px;
            border-radius: 12px;
            margin: 20px 0;
            text-align: center;
            font-weight: 600;
        }
        .payment-status.pending {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            color: #92400e;
            border: 2px solid #f59e0b;
        }
        .payment-status.success {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #065f46;
            border: 2px solid #10b981;
        }
        .payment-status.failed {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #991b1b;
            border: 2px solid #ef4444;
        }
        .spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #f59e0b;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 20px auto;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .payment-method {
            flex: 1;
            padding: 20px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
        }
        .payment-method:hover {
            border-color: #2563eb;
            background: #eff6ff;
        }
        .payment-method.active {
            border-color: #2563eb;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        }
        .payment-method input[type="radio"] {
            display: none;
        }
        .payment-method-icon {
            font-size: 32px;
            margin-bottom: 8px;
        }
        .payment-method-name {
            font-weight: 600;
            color: #1f2937;
        }
        .credit-card-form {
            display: none;
        }
        .credit-card-form.active {
            display: block;
        }
        .card-input-group {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 16px;
        }
        .success-message {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #065f46;
            padding: 24px;
            border-radius: 12px;
            margin-bottom: 24px;
            text-align: center;
            font-size: 18px;
            font-weight: 700;
            border: 2px solid #10b981;
        }
        .action-buttons {
            display: flex;
            gap: 16px;
            justify-content: center;
            margin-top: 24px;
        }
        @media (max-width: 768px) {
            .checkout-grid {
                grid-template-columns: 1fr;
            }
            .payment-methods {
                flex-direction: column;
            }
            .card-input-group {
                grid-template-columns: 1fr;
            }
        }
        @media print {
            .navbar, .payment-section, .action-buttons {
                display: none;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h2>M-Travel Bus and Travel</h2>
            <div class="nav-links">
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</span>
                <a href="index.php" class="btn btn-secondary">Home</a>
                <a href="logout.php" class="btn btn-secondary">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="checkout-container">
            <h1 style="text-align: center; margin-bottom: 32px;">
                <?php echo $payment_success ? 'Booking Confirmed!' : 'Complete Your Booking'; ?>
            </h1>

            <?php if ($payment_success): ?>
                <div class="success-message">
                    ✓ Payment Successful! Your booking is confirmed.
                </div>
            <?php endif; ?>

            <?php if ($payment_error): ?>
                <div class="error-message"><?php echo htmlspecialchars($payment_error); ?></div>
            <?php endif; ?>

            <div class="checkout-grid">
                <!-- Booking Summary -->
                <div class="booking-summary">
                    <h2 class="section-title">Booking Summary</h2>
                    
                    <div class="summary-row">
                        <span class="summary-label">Passenger Name:</span>
                        <span class="summary-value"><?php echo htmlspecialchars($user['full_name']); ?></span>
                    </div>

                    <div class="summary-row">
                        <span class="summary-label">Email:</span>
                        <span class="summary-value"><?php echo htmlspecialchars($user['email']); ?></span>
                    </div>

                    <?php if (!empty($user['phone_number'])): ?>
                    <div class="summary-row">
                        <span class="summary-label">Phone:</span>
                        <span class="summary-value"><?php echo htmlspecialchars($user['phone_number']); ?></span>
                    </div>
                    <?php endif; ?>

                    <div class="summary-row">
                        <span class="summary-label">Bus:</span>
                        <span class="summary-value"><?php echo htmlspecialchars($bus['bus_name']); ?> (<?php echo htmlspecialchars($bus['bus_number']); ?>)</span>
                    </div>

                    <div class="summary-row">
                        <span class="summary-label">Route:</span>
                        <span class="summary-value">
                            <?php echo htmlspecialchars($bus['route_from']); ?> → <?php echo htmlspecialchars($bus['route_to']); ?>
                        </span>
                    </div>

                    <div class="summary-row">
                        <span class="summary-label">Travel Date:</span>
                        <span class="summary-value"><?php echo date('F d, Y', strtotime($travel_date)); ?></span>
                    </div>

                    <div class="summary-row">
                        <span class="summary-label">Departure:</span>
                        <span class="summary-value"><?php echo date('h:i A', strtotime($bus['departure_time'])); ?></span>
                    </div>

                    <div class="summary-row">
                        <span class="summary-label">Seats:</span>
                        <span class="summary-value">
                            <div class="seats-list">
                                <?php foreach ($seats as $seat): ?>
                                    <span class="seat-badge">Seat <?php echo $seat; ?></span>
                                <?php endforeach; ?>
                            </div>
                        </span>
                    </div>

                    <div class="summary-row">
                        <span class="summary-label">Number of Seats:</span>
                        <span class="summary-value"><?php echo count($seats); ?> seat(s)</span>
                    </div>

                    <div class="summary-row">
                        <span class="summary-label">Price per Seat:</span>
                        <span class="summary-value">KES <?php echo number_format($bus['price'], 2); ?></span>
                    </div>

                    <div class="total-row">
                        Total: KES <?php echo number_format($total_price, 2); ?>
                    </div>
                </div>

                <!-- Payment Section -->
                <?php if (!$payment_success): ?>
                <div class="payment-section">
                    <h2 class="section-title">Payment Method</h2>
                    
                    <form method="POST" action="" id="payment-form">
                        <div class="payment-methods">
                            <label class="payment-method active" data-method="cash">
                                <input type="radio" name="payment_method" value="cash" checked>
                                <div class="payment-method-icon">💵</div>
                                <div class="payment-method-name">Pay with Cash</div>
                                <div style="font-size: 12px; color: #6b7280; margin-top: 4px;">Pay at the station</div>
                            </label>
                            
                            <label class="payment-method" data-method="mpesa">
                                <input type="radio" name="payment_method" value="mpesa">
                                <div class="payment-method-icon">📱</div>
                                <div class="payment-method-name">M-Pesa</div>
                                <div style="font-size: 12px; color: #6b7280; margin-top: 4px;">Pay via phone</div>
                            </label>
                            
                            <label class="payment-method" data-method="credit_card">
                                <input type="radio" name="payment_method" value="credit_card">
                                <div class="payment-method-icon">💳</div>
                                <div class="payment-method-name">Credit Card</div>
                                <div style="font-size: 12px; color: #6b7280; margin-top: 4px;">Pay now securely</div>
                            </label>
                        </div>

                        <div class="mpesa-form" id="mpesa-form">
                            <div class="form-group">
                                <label for="mpesa_phone">M-Pesa Phone Number</label>
                                <input type="tel" id="mpesa_phone" name="mpesa_phone" 
                                       value="<?php echo htmlspecialchars($user['phone_number'] ?? ''); ?>" 
                                       placeholder="0712345678 or 254712345678" 
                                       pattern="[0-9+]{10,13}">
                                <small style="color: #6b7280; font-size: 12px;">Enter the phone number registered with M-Pesa</small>
                            </div>
                            <div id="mpesa-status"></div>
                        </div>

                        <div class="credit-card-form" id="credit-card-form">
                            <div class="form-group">
                                <label for="card_number">Card Number</label>
                                <input type="text" id="card_number" name="card_number" placeholder="1234 5678 9012 3456" maxlength="19">
                            </div>
                            
                            <div class="form-group">
                                <label for="card_name">Cardholder Name</label>
                                <input type="text" id="card_name" name="card_name" placeholder="JOHN DOE">
                            </div>
                            
                            <div class="card-input-group">
                                <div class="form-group">
                                    <label for="card_expiry">Expiry Date</label>
                                    <input type="text" id="card_expiry" name="card_expiry" placeholder="MM/YY" maxlength="5">
                                </div>
                                
                                <div class="form-group">
                                    <label for="card_cvv">CVV</label>
                                    <input type="text" id="card_cvv" name="card_cvv" placeholder="123" maxlength="4">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-large" id="submit-payment" style="width: 100%; margin-top: 24px;">
                            Complete Booking
                        </button>
                        <button type="button" class="btn btn-primary btn-large" id="mpesa-pay-btn" style="width: 100%; margin-top: 24px; display: none;">
                            Pay with M-Pesa
                        </button>
                    </form>
                </div>
                <?php else: ?>
                <div class="payment-section">
                    <h2 class="section-title">Payment Confirmed</h2>
                    <p style="text-align: center; color: #065f46; font-weight: 600; margin: 20px 0;">
                        Your payment has been processed successfully!
                    </p>
                    <div class="action-buttons">
                        <button onclick="window.print()" class="btn btn-primary">Print Ticket</button>
                        <a href="index.php" class="btn btn-secondary">Book Another Trip</a>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        let checkoutRequestId = null;
        let statusCheckInterval = null;

        // Payment method selection
        document.querySelectorAll('.payment-method').forEach(method => {
            method.addEventListener('click', function() {
                document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('active'));
                this.classList.add('active');
                
                const selectedMethod = this.dataset.method;
                const creditCardForm = document.getElementById('credit-card-form');
                const mpesaForm = document.getElementById('mpesa-form');
                const submitBtn = document.getElementById('submit-payment');
                const mpesaBtn = document.getElementById('mpesa-pay-btn');
                
                // Hide all forms first
                creditCardForm.classList.remove('active');
                mpesaForm.classList.remove('active');
                
                // Reset required fields
                document.getElementById('card_number').required = false;
                document.getElementById('card_name').required = false;
                document.getElementById('card_expiry').required = false;
                document.getElementById('card_cvv').required = false;
                document.getElementById('mpesa_phone').required = false;
                
                if (selectedMethod === 'credit_card') {
                    creditCardForm.classList.add('active');
                    submitBtn.style.display = 'block';
                    mpesaBtn.style.display = 'none';
                    document.getElementById('card_number').required = true;
                    document.getElementById('card_name').required = true;
                    document.getElementById('card_expiry').required = true;
                    document.getElementById('card_cvv').required = true;
                } else if (selectedMethod === 'mpesa') {
                    mpesaForm.classList.add('active');
                    submitBtn.style.display = 'none';
                    mpesaBtn.style.display = 'block';
                    document.getElementById('mpesa_phone').required = true;
                } else {
                    submitBtn.style.display = 'block';
                    mpesaBtn.style.display = 'none';
                }
            });
        });

        // M-Pesa Payment Handler
        document.getElementById('mpesa-pay-btn')?.addEventListener('click', function() {
            const phoneNumber = document.getElementById('mpesa_phone').value.trim();
            const bookingIds = <?php echo json_encode($booking_ids); ?>;
            const amount = <?php echo $total_price; ?>;
            
            if (!phoneNumber) {
                alert('Please enter your M-Pesa phone number');
                return;
            }
            
            // Show pending status
            const statusDiv = document.getElementById('mpesa-status');
            statusDiv.innerHTML = '<div class="payment-status pending"><div class="spinner"></div><p>Initiating M-Pesa payment...</p></div>';
            this.disabled = true;
            
            // Send STK Push request
            fetch('api/mpesa_stk_push.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({
                    booking_ids: bookingIds,
                    phone_number: phoneNumber,
                    amount: amount
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    checkoutRequestId = data.checkout_request_id;
                    statusDiv.innerHTML = '<div class="payment-status pending"><div class="spinner"></div><p><strong>Check your phone!</strong><br>Enter your M-Pesa PIN to complete payment</p></div>';
                    
                    // Start polling for payment status
                    startStatusCheck();
                } else {
                    statusDiv.innerHTML = '<div class="payment-status failed"><p>❌ ' + data.message + '</p></div>';
                    document.getElementById('mpesa-pay-btn').disabled = false;
                }
            })
            .catch(error => {
                statusDiv.innerHTML = '<div class="payment-status failed"><p>❌ Error initiating payment. Please try again.</p></div>';
                document.getElementById('mpesa-pay-btn').disabled = false;
            });
        });

        // Check payment status
        let timeoutCounter = 0;
        const MAX_WAIT_TIME = 10; // 10 seconds before showing cancel option
        
        function startStatusCheck() {
            timeoutCounter = 0;
            statusCheckInterval = setInterval(checkPaymentStatus, 1000); // Check every 1 second
        }

        function checkPaymentStatus() {
            if (!checkoutRequestId) return;
            
            timeoutCounter++;
            
            // After 10 seconds, show cancel option
            if (timeoutCounter >= MAX_WAIT_TIME) {
                const statusDiv = document.getElementById('mpesa-status');
                statusDiv.innerHTML = `
                    <div class="payment-status pending">
                        <p><strong>⏱️ Still waiting for payment...</strong><br>
                        Haven't received the M-Pesa prompt?</p>
                        <button onclick="cancelPayment()" class="btn btn-secondary" style="margin-top: 10px;">Cancel & Retry</button>
                        <button onclick="continueWaiting()" class="btn btn-primary" style="margin-top: 10px;">Keep Waiting</button>
                    </div>
                `;
                clearInterval(statusCheckInterval);
                return;
            }
            
            // Check status from server
            fetch('api/mpesa_check_status.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({checkout_request_id: checkoutRequestId})
            })
            .then(response => response.json())
            .then(data => {
                const statusDiv = document.getElementById('mpesa-status');
                
                if (data.status === 'completed') {
                    clearInterval(statusCheckInterval);
                    statusDiv.innerHTML = '<div class="payment-status success"><p>✅ Payment Successful!<br>Receipt: ' + data.mpesa_receipt + '</p></div>';
                    
                    // Redirect to success page
                    setTimeout(() => {
                        const bookingIds = data.booking_ids.join(',');
                        window.location.href = 'checkout.php?booking_ids=' + bookingIds + '&bus_id=<?php echo $bus_id; ?>&travel_date=<?php echo $travel_date; ?>&payment=success';
                    }, 2000);
                } else if (data.status === 'failed') {
                    clearInterval(statusCheckInterval);
                    statusDiv.innerHTML = '<div class="payment-status failed"><p>❌ Payment Failed<br>' + data.message + '</p></div>';
                    document.getElementById('mpesa-pay-btn').disabled = false;
                }
                // If pending, keep checking
            })
            .catch(error => {
                console.error('Status check error:', error);
            });
        }
        
        // Cancel payment and allow retry
        function cancelPayment() {
            clearInterval(statusCheckInterval);
            checkoutRequestId = null;
            timeoutCounter = 0;
            const statusDiv = document.getElementById('mpesa-status');
            statusDiv.innerHTML = '<div class="payment-status failed"><p>⚠️ Payment cancelled. Click "Pay with M-Pesa" to try again.</p></div>';
            document.getElementById('mpesa-pay-btn').disabled = false;
        }
        
        // Continue waiting for payment
        function continueWaiting() {
            timeoutCounter = 0;
            const statusDiv = document.getElementById('mpesa-status');
            statusDiv.innerHTML = '<div class="payment-status pending"><div class="spinner"></div><p><strong>Checking payment status...</strong><br>Please complete the payment on your phone</p></div>';
            startStatusCheck();
        }

        // Format card number
        document.getElementById('card_number')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s/g, '');
            let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
            e.target.value = formattedValue;
        });

        // Format expiry date
        document.getElementById('card_expiry')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            e.target.value = value;
        });

        // Only allow numbers in CVV
        document.getElementById('card_cvv')?.addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/\D/g, '');
        });
    </script>
</body>
</html>
