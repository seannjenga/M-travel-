# M-Pesa Callback Process Explained

## Overview

The M-Pesa callback is how Safaricom tells your system whether a payment was successful or failed. Understanding this process is crucial for implementing M-Pesa correctly.

---

## The Complete M-Pesa Payment Flow

### Step 1: User Initiates Payment

**What happens:**
- User selects seats and proceeds to checkout
- User chooses "Pay with M-Pesa"
- User enters phone number

**Your system:**
- Creates pending booking records in database
- Stores booking IDs for later confirmation

---

### Step 2: STK Push Request

**What happens:**
- Your server sends STK Push request to Safaricom
- Request includes:
  - Phone number
  - Amount
  - Callback URL (where Safaricom will send results)
  - Transaction reference

**Safaricom responds:**
- Returns Checkout Request ID
- Returns Merchant Request ID
- These IDs track the transaction

**Your system:**
- Saves transaction record in `mpesa_transactions` table
- Status: "pending"
- Stores Checkout Request ID for tracking

---

### Step 3: User Receives Payment Prompt

**What happens:**
- User's phone receives M-Pesa payment prompt
- Shows amount and business name
- User enters M-Pesa PIN

**User can:**
- ✅ Approve payment (enters correct PIN)
- ❌ Reject payment (cancels or enters wrong PIN)
- ⏱️ Ignore prompt (times out after ~60 seconds)

---

### Step 4: Safaricom Processes Payment

**If approved:**
- Safaricom deducts money from user's M-Pesa account
- Generates M-Pesa receipt number
- Prepares success callback

**If rejected/failed:**
- No money deducted
- Prepares failure callback

---

### Step 5: Callback Sent to Your Server

**What happens:**
- Safaricom sends POST request to your callback URL
- URL example: `https://yourdomain.com/testing/api/mpesa_callback.php`
- Contains payment result data

**Callback data includes:**
- Result Code (0 = success, other = failed)
- Result Description
- M-Pesa Receipt Number (if successful)
- Transaction Date
- Amount
- Phone Number
- Checkout Request ID (to match with your record)

---

### Step 6: Your System Processes Callback

**File:** `api/mpesa_callback.php`

**What it does:**

1. **Receives callback data** from Safaricom
2. **Logs the callback** (for debugging)
3. **Extracts important data:**
   - Result Code
   - M-Pesa Receipt
   - Checkout Request ID
4. **Finds matching transaction** in database
5. **Updates transaction status:**
   - Success → "completed"
   - Failed → "failed"
6. **If successful:**
   - Finds associated booking IDs
   - Updates bookings status to "confirmed"
   - Stores M-Pesa receipt number
7. **Sends response** back to Safaricom (acknowledgment)

---

### Step 7: User Sees Result

**What happens:**
- User is redirected to success/failure page
- Shows booking confirmation or error message
- Displays M-Pesa receipt number (if successful)

---

## Why Callbacks Are Important

### Without Callbacks:
- ❌ You don't know if payment succeeded
- ❌ Bookings stay "pending" forever
- ❌ Manual verification required
- ❌ Poor user experience

### With Callbacks:
- ✅ Automatic payment confirmation
- ✅ Bookings auto-confirm on successful payment
- ✅ Failed payments are tracked
- ✅ Great user experience

---

## Callback URL Requirements

### Must be:
- ✅ **Publicly accessible** (not localhost)
- ✅ **HTTPS** (secure connection required)
- ✅ **Reachable by Safaricom servers**
- ✅ **Fast** (respond within 30 seconds)

### For Local Development:
- Use **ngrok** to create public URL
- Example: `https://abc123.ngrok.io/testing/api/mpesa_callback.php`

### For Production:
- Use your actual domain
- Example: `https://mtravel.co.ke/api/mpesa_callback.php`
- Must have valid SSL certificate

---

## Callback Data Structure

### Success Callback Example:

```json
{
  "Body": {
    "stkCallback": {
      "MerchantRequestID": "29115-34620561-1",
      "CheckoutRequestID": "ws_CO_191220191020363925",
      "ResultCode": 0,
      "ResultDesc": "The service request is processed successfully.",
      "CallbackMetadata": {
        "Item": [
          {
            "Name": "Amount",
            "Value": 1.00
          },
          {
            "Name": "MpesaReceiptNumber",
            "Value": "NLJ7RT61SV"
          },
          {
            "Name": "TransactionDate",
            "Value": 20191219102115
          },
          {
            "Name": "PhoneNumber",
            "Value": 254708374149
          }
        ]
      }
    }
  }
}
```

### Failed Callback Example:

```json
{
  "Body": {
    "stkCallback": {
      "MerchantRequestID": "29115-34620561-1",
      "CheckoutRequestID": "ws_CO_191220191020363925",
      "ResultCode": 1032,
      "ResultDesc": "Request cancelled by user"
    }
  }
}
```

---

## Common Result Codes

| Code | Meaning |
|------|---------|
| 0 | Success |
| 1 | Insufficient funds |
| 1032 | Cancelled by user |
| 1037 | Timeout (user didn't respond) |
| 2001 | Wrong PIN |
| 1 | General error |

---

## How Your Callback Handler Works

**File:** `api/mpesa_callback.php`

```php
<?php
// 1. Receive callback from Safaricom
$callback_data = file_get_contents('php://input');

// 2. Decode JSON data
$data = json_decode($callback_data, true);

// 3. Extract result
$result_code = $data['Body']['stkCallback']['ResultCode'];
$checkout_request_id = $data['Body']['stkCallback']['CheckoutRequestID'];

// 4. Find transaction in database
$stmt = $conn->prepare("SELECT * FROM mpesa_transactions WHERE checkout_request_id = ?");
$stmt->bind_param("s", $checkout_request_id);
$stmt->execute();
$transaction = $stmt->get_result()->fetch_assoc();

// 5. If payment successful
if ($result_code == 0) {
    // Extract M-Pesa receipt
    $mpesa_receipt = $data['Body']['stkCallback']['CallbackMetadata']['Item'][1]['Value'];
    
    // Update transaction status
    $stmt = $conn->prepare("UPDATE mpesa_transactions SET status = 'completed', mpesa_receipt = ? WHERE checkout_request_id = ?");
    $stmt->bind_param("ss", $mpesa_receipt, $checkout_request_id);
    $stmt->execute();
    
    // Update bookings to confirmed
    $booking_ids = explode(',', $transaction['booking_ids']);
    foreach ($booking_ids as $booking_id) {
        $stmt = $conn->prepare("UPDATE bookings SET booking_status = 'confirmed', transaction_id = ? WHERE id = ?");
        $stmt->bind_param("si", $mpesa_receipt, $booking_id);
        $stmt->execute();
    }
}
// 6. If payment failed
else {
    // Update transaction status
    $stmt = $conn->prepare("UPDATE mpesa_transactions SET status = 'failed', result_desc = ? WHERE checkout_request_id = ?");
    $stmt->bind_param("ss", $result_desc, $checkout_request_id);
    $stmt->execute();
}

// 7. Send acknowledgment to Safaricom
echo json_encode(['ResultCode' => 0, 'ResultDesc' => 'Success']);
?>
```

---

## Testing Callbacks

### With ngrok:

1. **Start ngrok:**
   ```cmd
   ngrok http 80
   ```

2. **Copy HTTPS URL:**
   ```
   https://abc123.ngrok.io
   ```

3. **Update callback URL:**
   ```php
   define('MPESA_CALLBACK_URL', 'https://abc123.ngrok.io/testing/api/mpesa_callback.php');
   ```

4. **Test payment:**
   - Send STK Push
   - Check ngrok dashboard: http://localhost:4040
   - See callback request in real-time

5. **Verify database:**
   - Check `mpesa_transactions` table
   - Status should update from "pending" to "completed"
   - Check `bookings` table
   - Status should update to "confirmed"

---

## Debugging Callbacks

### Check ngrok Dashboard:

1. **Open:** http://localhost:4040
2. **Look for POST requests** to `/testing/api/mpesa_callback.php`
3. **Inspect request body** - see what Safaricom sent
4. **Check response** - see what your server replied

### Check Logs:

Add logging to your callback handler:

```php
// Log callback data
file_put_contents('callback_log.txt', date('Y-m-d H:i:s') . "\n" . $callback_data . "\n\n", FILE_APPEND);
```

### Check Database:

```sql
-- Check transaction status
SELECT * FROM mpesa_transactions ORDER BY created_at DESC LIMIT 10;

-- Check booking status
SELECT * FROM bookings WHERE booking_status = 'confirmed' ORDER BY booking_date DESC LIMIT 10;
```

---

## Common Callback Issues

### Issue: Callback not received

**Possible causes:**
- ngrok not running
- Callback URL incorrect
- Callback URL not publicly accessible
- Firewall blocking requests

**Solution:**
- Verify ngrok is running
- Check callback URL in mpesa_config.php
- Test ngrok URL in browser
- Check ngrok dashboard for requests

---

### Issue: Callback received but not processed

**Possible causes:**
- PHP errors in callback handler
- Database connection issues
- Incorrect data parsing

**Solution:**
- Check PHP error logs
- Add error logging to callback handler
- Verify database connection
- Test callback handler with sample data

---

### Issue: Bookings not confirming

**Possible causes:**
- Booking IDs not stored correctly
- Transaction not linked to bookings
- Database update query failing

**Solution:**
- Check `mpesa_transactions.booking_ids` field
- Verify booking IDs are comma-separated
- Check database for errors
- Add logging to booking update code

---

## Production Considerations

### Security:

1. **Validate callback source:**
   - Check IP address (Safaricom IPs only)
   - Verify request signature

2. **Sanitize input:**
   - Validate all callback data
   - Prevent SQL injection

3. **Rate limiting:**
   - Prevent callback flooding
   - Limit requests per minute

### Performance:

1. **Fast response:**
   - Process callback quickly
   - Respond within 30 seconds
   - Use background jobs for heavy processing

2. **Database optimization:**
   - Index checkout_request_id column
   - Optimize update queries

### Monitoring:

1. **Log all callbacks:**
   - Success and failures
   - Track callback frequency
   - Monitor for issues

2. **Alert on failures:**
   - Email notifications
   - SMS alerts
   - Dashboard monitoring

---

## Summary

### The Callback Flow:

1. User initiates payment
2. Your server sends STK Push
3. User approves/rejects on phone
4. Safaricom processes payment
5. **Safaricom sends callback to your server**
6. **Your server updates database**
7. User sees confirmation

### Key Points:

- ✅ Callbacks are essential for M-Pesa
- ✅ Must be publicly accessible (use ngrok for local)
- ✅ Must respond quickly (< 30 seconds)
- ✅ Must update database correctly
- ✅ Must handle both success and failure

### For Testing:

- Use ngrok for local development
- Monitor ngrok dashboard
- Check database after each test
- Log all callback data

### For Production:

- Deploy to real hosting
- Use actual domain with SSL
- Implement security measures
- Monitor and log everything

---

**Now you understand how M-Pesa callbacks work!** 🎓
