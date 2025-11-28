# M-Pesa Integration Setup Guide

## ✅ Step 1: Install and Setup ngrok

### What is ngrok?
ngrok creates a secure tunnel from the internet to your localhost, allowing Safaricom's M-Pesa API to send callbacks to your local development server.

### Installation Steps:

1. **Download ngrok**
   - Visit: https://ngrok.com/download
   - Choose Windows version
   - Download the ZIP file

2. **Extract ngrok**
   - Extract `ngrok.exe` to a folder (e.g., `C:\ngrok\`)
   - Or extract to your project folder: `C:\Users\HomePC\Desktop\testing\`

3. **Sign up for ngrok (Optional but recommended)**
   - Go to: https://dashboard.ngrok.com/signup
   - Sign up for free account
   - Get your authtoken from dashboard

4. **Authenticate ngrok (Optional)**
   - Open Command Prompt
   - Navigate to ngrok folder: `cd C:\ngrok`
   - Run: `ngrok authtoken YOUR_AUTH_TOKEN`
   - This removes the 2-hour session limit

### Running ngrok:

1. **Open Command Prompt**
   - Press `Win + R`
   - Type `cmd` and press Enter

2. **Navigate to ngrok folder**
   ```cmd
   cd C:\ngrok
   ```
   (Or wherever you extracted ngrok.exe)

3. **Start ngrok tunnel**
   ```cmd
   ngrok http 80
   ```
   
   If XAMPP uses a different port (e.g., 8080):
   ```cmd
   ngrok http 8080
   ```

4. **Copy the HTTPS URL**
   - You'll see output like:
   ```
   Forwarding    https://abc123def456.ngrok.io -> http://localhost:80
   ```
   - Copy the HTTPS URL: `https://abc123def456.ngrok.io`
   - **IMPORTANT:** Keep this Command Prompt window open!

5. **Update mpesa_config.php**
   - Replace line 25 with your ngrok URL:
   ```php
   define('MPESA_CALLBACK_URL', 'https://abc123def456.ngrok.io/testing/api/mpesa_callback.php');
   ```

### Important Notes:
- ⚠️ **Keep ngrok running** while testing M-Pesa
- ⚠️ **URL changes** every time you restart ngrok (free version)
- ⚠️ **Update callback URL** in mpesa_config.php each time ngrok restarts
- ✅ **Paid version** ($8/month) gives you a permanent URL

---

## ✅ Step 2: Test M-Pesa Connection

### Test 1: Verify Credentials

I've created a test script for you. Run it to verify your M-Pesa credentials are working.

**File:** `test_mpesa_connection.php`

**How to use:**
1. Open browser
2. Go to: `http://localhost/testing/test_mpesa_connection.php`
3. Check if you get an access token

**Expected Result:**
```
✅ M-Pesa Connection Successful!
Access Token: eyJ0eXAiOiJKV1QiLCJhbGc...
```

**If you see errors:**
- ❌ Invalid credentials: Double-check Consumer Key and Secret
- ❌ Connection timeout: Check your internet connection
- ❌ SSL error: Update your PHP SSL certificates

### Test 2: Test STK Push (Payment Prompt)

**File:** `test_mpesa_payment.php`

**How to use:**
1. Open browser
2. Go to: `http://localhost/testing/test_mpesa_payment.php`
3. Enter a test phone number: `254708374149`
4. Enter amount: `10`
5. Click "Send STK Push"

**Expected Result:**
- You should see a success message
- Check your phone for M-Pesa payment prompt
- In sandbox, you can approve or reject the payment

### Test 3: Test Callback Reception

**How to verify callbacks are working:**
1. Make sure ngrok is running
2. Initiate a payment using test_mpesa_payment.php
3. Check the file: `api/mpesa_callback.php`
4. Look for callback logs in your database: `mpesa_transactions` table

---

## ✅ Step 3: Deploy to Live Hosting

### Option A: Quick Deploy to InfinityFree (Free, No M-Pesa)

**For demonstration purposes only** (M-Pesa won't work):

1. Follow the deployment guide: `DEPLOYMENT_QUICK_START.md`
2. Your site will be live in 30 minutes
3. URL: `https://yourname-mtravel.infinityfreeapp.com`

### Option B: Deploy to HostPinnacle (Paid, Full M-Pesa Support)

**Recommended for production with M-Pesa:**

**Step 1: Sign Up**
- Visit: https://hostpinnacle.co.ke
- Choose a hosting plan (KES 200-500/month)
- Complete registration and payment

**Step 2: Setup Hosting**
- Access cPanel
- Create MySQL database
- Note database credentials

**Step 3: Upload Files**
- Use File Manager or FTP
- Upload all 14 files (see FILES_TO_UPLOAD.md)
- Update config.php with hosting database credentials

**Step 4: Update M-Pesa Callback**
- Update mpesa_config.php line 25:
```php
define('MPESA_CALLBACK_URL', 'https://yourdomain.com/api/mpesa_callback.php');
```

**Step 5: Test**
- Visit your live URL
- Test booking and M-Pesa payment
- Use real phone numbers (sandbox or production)

---

## 🧪 Sandbox Testing Phone Numbers

Safaricom provides test phone numbers for sandbox:

**Test Numbers:**
- `254708374149`
- `254708374150`
- `254708374151`

**How to test:**
1. Use any of these numbers in the payment form
2. You'll receive a simulated STK push
3. Enter PIN: `1234` (sandbox default)
4. Payment will be processed in sandbox environment

**Note:** No real money is charged in sandbox mode!

---

## 🔄 Complete Testing Workflow

### Local Testing with ngrok:

1. **Start XAMPP**
   - Start Apache and MySQL

2. **Start ngrok**
   ```cmd
   cd C:\ngrok
   ngrok http 80
   ```

3. **Update callback URL**
   - Copy ngrok HTTPS URL
   - Update mpesa_config.php line 25

4. **Test connection**
   - Visit: `http://localhost/testing/test_mpesa_connection.php`
   - Verify credentials work

5. **Test payment**
   - Visit: `http://localhost/testing/test_mpesa_payment.php`
   - Use test phone: `254708374149`
   - Check for STK push

6. **Test full booking flow**
   - Login to website
   - Select a bus and seats
   - Proceed to checkout
   - Choose M-Pesa payment
   - Complete payment

7. **Verify in database**
   - Check `bookings` table for new bookings
   - Check `mpesa_transactions` table for payment records

---

## 🚀 Production Deployment Checklist

### Before Going Live:

- [ ] Test all features locally with ngrok
- [ ] Verify M-Pesa payments work end-to-end
- [ ] Sign up for paid hosting (HostPinnacle/Hostinger)
- [ ] Upload all files to hosting
- [ ] Update config.php with production database
- [ ] Update mpesa_config.php with live callback URL
- [ ] Test on live server
- [ ] Switch to production M-Pesa credentials (when ready)

### Switching to Production M-Pesa:

When ready to accept real payments:

1. **Get Production Credentials**
   - Apply for M-Pesa Paybill/Till Number from Safaricom
   - Get production Consumer Key and Secret
   - Get production Passkey

2. **Update mpesa_config.php**
   ```php
   define('MPESA_ENV', 'production');
   define('MPESA_CONSUMER_KEY', 'your_production_key');
   define('MPESA_CONSUMER_SECRET', 'your_production_secret');
   define('MPESA_SHORTCODE', 'your_paybill_number');
   define('MPESA_PASSKEY', 'your_production_passkey');
   ```

3. **Test thoroughly** with small amounts first!

---

## 📞 Troubleshooting

### ngrok Issues:

**Problem:** "command not found"
- **Solution:** Make sure you're in the correct directory where ngrok.exe is located

**Problem:** "Tunnel not found"
- **Solution:** Sign up for free ngrok account and authenticate

**Problem:** "Session expired"
- **Solution:** Restart ngrok (free version has 2-hour limit)

### M-Pesa Issues:

**Problem:** "Invalid access token"
- **Solution:** Check Consumer Key and Secret are correct

**Problem:** "Callback not received"
- **Solution:** 
  - Verify ngrok is running
  - Check callback URL is correct
  - Ensure callback URL is publicly accessible

**Problem:** "STK push failed"
- **Solution:**
  - Use valid Kenyan phone number (254...)
  - Check phone has M-Pesa registered
  - Verify amount is valid (minimum KES 1)

---

## 📊 Next Steps

1. **Install ngrok** (5 minutes)
2. **Run ngrok** and get your URL
3. **Update callback URL** in mpesa_config.php
4. **Test M-Pesa connection** using test scripts
5. **Test full booking flow** on your local site
6. **Deploy to live hosting** when ready

---

## 🎯 Quick Command Reference

```cmd
# Start ngrok
cd C:\ngrok
ngrok http 80

# Or with specific port
ngrok http 8080

# Authenticate ngrok (one-time)
ngrok authtoken YOUR_AUTH_TOKEN
```

---

**You're all set! Let's proceed with the setup.** 🚀
