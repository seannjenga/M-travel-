# Complete M-Pesa Testing Checklist

## 📋 Full Booking Flow Test Guide

This guide walks you through testing the complete bus booking system with M-Pesa payment integration.

---

## Prerequisites

Before starting, ensure:
- ✅ XAMPP is running (Apache + MySQL)
- ✅ M-Pesa credentials configured in `mpesa_config.php`
- ✅ Test files copied to XAMPP directory
- ✅ Browser open

---

## Test 1: M-Pesa Connection (2 minutes)

### Steps:

1. **Open connection test:**
   - URL: http://localhost/testing/test_mpesa_connection.php

2. **Check results:**
   - ✅ Green success message = Credentials working
   - ✅ Access token displayed
   - ✅ PHP environment check passes

3. **Expected output:**
   ```
   ✅ SUCCESS!
   M-Pesa API connection is working correctly.
   Access token received successfully.
   ```

### If Failed:
- Check internet connection
- Verify credentials in mpesa_config.php
- Check cURL is enabled in PHP

---

## Test 2: STK Push Payment (5 minutes)

### Steps:

1. **Open payment test:**
   - URL: http://localhost/testing/test_mpesa_payment.php

2. **Fill form:**
   - Phone: `254708374149`
   - Amount: `10`

3. **Click "Send STK Push"**

4. **Check response:**
   - ✅ Success message
   - ✅ Merchant Request ID shown
   - ✅ Checkout Request ID shown

5. **Expected output:**
   ```
   ✅ STK Push Sent Successfully!
   Check your phone for the M-Pesa payment prompt.
   Merchant Request ID: 29115-34620561-1
   Checkout Request ID: ws_CO_191220191020363925
   ```

### Note:
- In sandbox mode, you won't receive actual phone prompt
- The API will simulate the transaction
- This tests that your server can communicate with Safaricom

---

## Test 3: Full Booking Flow (15 minutes)

### Step 1: Login

1. **Visit homepage:**
   - URL: http://localhost/testing/

2. **You'll be redirected to login**
   - URL: http://localhost/testing/login.php

3. **Login with test account:**
   - Username: `sean`
   - Password: `password123`

4. **Click "Login"**

5. **Expected:**
   - Redirected to homepage
   - See "Welcome, Sean Njenga!"
   - See list of 4 buses

---

### Step 2: Select Bus

1. **Choose a bus:**
   - Example: "Express Line 1: Nairobi → Mombasa"
   - Price: KES 2,500

2. **Click "Book Now"**

3. **Expected:**
   - Redirected to reservation page
   - See bus details
   - See seat layout (40 seats)

---

### Step 3: Select Seats

1. **Choose travel date:**
   - Select tomorrow's date
   - Click "Change Date"

2. **Select seats:**
   - Click on available seats (white)
   - They turn blue when selected
   - Select 2-3 seats

3. **Check booking summary:**
   - Selected Seats: 2
   - Total Price: KES 5,000 (for 2 seats)

4. **Click "Proceed to Checkout"**

5. **Expected:**
   - Redirected to checkout page
   - See booking summary
   - See selected seats and total price

---

### Step 4: Make M-Pesa Payment

1. **On checkout page:**
   - See booking details
   - See payment options

2. **Enter phone number:**
   - Phone: `254708374149` (or your actual M-Pesa number)

3. **Click "Pay with M-Pesa"**

4. **Expected:**
   - STK Push sent
   - See "Processing payment..." message
   - (In sandbox: simulated payment)
   - (With real number: receive M-Pesa prompt on phone)

---

### Step 5: Verify Booking

1. **Check database:**
   - Open phpMyAdmin
   - Database: `bus_reservation_system_db`

2. **Check `bookings` table:**
   ```sql
   SELECT * FROM bookings ORDER BY booking_date DESC LIMIT 5;
   ```
   - Should see your new bookings
   - Status: "pending" (without ngrok) or "confirmed" (with ngrok + successful payment)

3. **Check `mpesa_transactions` table:**
   ```sql
   SELECT * FROM mpesa_transactions ORDER BY created_at DESC LIMIT 5;
   ```
   - Should see transaction record
   - Status: "pending" (waiting for callback)
   - Checkout Request ID stored

---

## Test 4: ngrok Setup (Optional - 15 minutes)

### Only needed for:
- Receiving M-Pesa callbacks
- Auto-confirming bookings after payment
- Full end-to-end testing

### Steps:

1. **Download ngrok:**
   - Visit: https://ngrok.com/download
   - Extract to: `C:\ngrok\`

2. **Run ngrok:**
   ```cmd
   cd C:\ngrok
   ngrok http 80
   ```

3. **Copy HTTPS URL:**
   - Example: `https://abc123.ngrok.io`

4. **Update callback URL:**
   - Open: `mpesa_config.php`
   - Line 25: Update with ngrok URL
   ```php
   define('MPESA_CALLBACK_URL', 'https://abc123.ngrok.io/testing/api/mpesa_callback.php');
   ```

5. **Copy to XAMPP:**
   ```cmd
   xcopy "C:\Users\HomePC\Desktop\testing\mpesa_config.php" "C:\xampp2\htdocs\testing\" /Y
   ```

6. **Test again:**
   - Repeat booking flow
   - Check ngrok dashboard: http://localhost:4040
   - Should see callback requests
   - Bookings should auto-confirm

---

## Test 5: Verify Complete Flow (5 minutes)

### Checklist:

- [ ] User can login
- [ ] Homepage shows buses
- [ ] User can select bus
- [ ] Reservation page shows seats
- [ ] User can select multiple seats
- [ ] Price calculates correctly
- [ ] Checkout page shows summary
- [ ] M-Pesa STK Push works
- [ ] Transaction recorded in database
- [ ] Bookings created in database
- [ ] (With ngrok) Callbacks received
- [ ] (With ngrok) Bookings confirmed

---

## Database Verification

### Check Users:

```sql
SELECT id, username, full_name, email, phone_number FROM users;
```

Expected: At least 2 users (sean, john)

---

### Check Buses:

```sql
SELECT id, bus_name, route_from, route_to, price, total_seats FROM buses;
```

Expected: 4 buses

---

### Check Bookings:

```sql
SELECT 
    b.id,
    u.username,
    bus.bus_name,
    b.travel_date,
    b.seat_number,
    b.booking_status,
    b.payment_method,
    b.transaction_id
FROM bookings b
JOIN users u ON b.user_id = u.id
JOIN buses bus ON b.bus_id = bus.id
ORDER BY b.booking_date DESC
LIMIT 10;
```

Expected: Your test bookings

---

### Check M-Pesa Transactions:

```sql
SELECT 
    id,
    checkout_request_id,
    phone_number,
    amount,
    status,
    mpesa_receipt,
    created_at
FROM mpesa_transactions
ORDER BY created_at DESC
LIMIT 10;
```

Expected: Your test transactions

---

## Common Issues & Solutions

### Issue: Login fails

**Solution:**
- Check username/password
- Verify users table has data
- Try: sean / password123

---

### Issue: No buses shown

**Solution:**
- Check buses table has data
- Run: `SELECT * FROM buses;`
- Should have 4 buses

---

### Issue: Can't select seats

**Solution:**
- Check JavaScript console for errors
- Ensure seats are "available" (white)
- Booked seats (red) can't be selected

---

### Issue: STK Push fails

**Solution:**
- Check M-Pesa credentials
- Verify internet connection
- Check test_mpesa_connection.php first

---

### Issue: Callback not received

**Solution:**
- Ensure ngrok is running
- Check callback URL is correct
- Verify ngrok URL hasn't changed
- Check ngrok dashboard: http://localhost:4040

---

### Issue: Bookings stay "pending"

**Solution:**
- Without ngrok: Expected (manual confirmation needed)
- With ngrok: Check callback was received
- Verify callback handler processed correctly

---

## Testing Scenarios

### Scenario 1: Single Seat Booking

1. Login
2. Select bus
3. Select 1 seat
4. Checkout
5. Pay with M-Pesa
6. Verify booking created

**Expected:**
- 1 booking record
- 1 transaction record
- Total: KES 2,500 (or bus price)

---

### Scenario 2: Multiple Seats Booking

1. Login
2. Select bus
3. Select 3 seats
4. Checkout
5. Pay with M-Pesa
6. Verify bookings created

**Expected:**
- 3 booking records (one per seat)
- 1 transaction record
- Total: KES 7,500 (3 × 2,500)

---

### Scenario 3: Different Dates

1. Login
2. Select bus
3. Change travel date
4. Select seats
5. Verify seat availability updates

**Expected:**
- Seats available for different dates
- Same seat can be booked on different dates

---

### Scenario 4: Already Booked Seats

1. Login as user 1
2. Book seat #1
3. Logout
4. Login as user 2
5. Try to book seat #1 (same bus, same date)

**Expected:**
- Seat #1 shows as "booked" (red)
- Cannot be selected
- Other seats still available

---

## Performance Checklist

- [ ] Pages load quickly (< 2 seconds)
- [ ] Seat selection is responsive
- [ ] M-Pesa API responds (< 5 seconds)
- [ ] Database queries are fast
- [ ] No JavaScript errors in console
- [ ] No PHP errors in logs

---

## Security Checklist

- [ ] Passwords are hashed in database
- [ ] SQL injection prevented (prepared statements)
- [ ] XSS prevented (htmlspecialchars)
- [ ] Login required for booking
- [ ] Users can only see their own bookings
- [ ] M-Pesa credentials not exposed in client

---

## Ready for Production?

Before deploying to live hosting:

- [ ] All tests pass
- [ ] No errors in logs
- [ ] Database schema is correct
- [ ] M-Pesa credentials verified
- [ ] Callback handler tested
- [ ] Security measures in place
- [ ] Backup strategy planned
- [ ] Monitoring setup
- [ ] Documentation complete

---

## Next Steps

1. **Complete all tests** above
2. **Fix any issues** found
3. **Setup ngrok** for full callback testing
4. **Test with real phone number** (if available)
5. **Review deployment guides**
6. **Choose hosting platform**
7. **Deploy to production**
8. **Test on live server**
9. **Switch to production M-Pesa** (when ready)
10. **Launch!** 🚀

---

## Support Resources

- **M-Pesa Setup Guide:** MPESA_SETUP_GUIDE.md
- **ngrok Setup Guide:** NGROK_SETUP_GUIDE.md
- **Callback Explanation:** MPESA_CALLBACK_EXPLAINED.md
- **Deployment Guide:** DEPLOYMENT_QUICK_START.md
- **Files Checklist:** FILES_TO_UPLOAD.md

---

**Happy Testing!** 🧪✨
