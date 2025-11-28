# ngrok Setup Guide - Step by Step

## What is ngrok?

ngrok creates a secure tunnel from the internet to your localhost. This allows Safaricom's M-Pesa API to send payment confirmations (callbacks) to your local development server.

**Without ngrok:** STK Push works, but callbacks don't reach your server  
**With ngrok:** Full M-Pesa flow works, including payment confirmations

---

## Step 1: Download ngrok (2 minutes)

1. **Visit ngrok website:**
   - Go to: https://ngrok.com/download
   
2. **Download for Windows:**
   - Click "Download for Windows"
   - Save the ZIP file to your Downloads folder

3. **Extract ngrok:**
   - Right-click the downloaded ZIP file
   - Select "Extract All..."
   - Extract to: `C:\ngrok\`
   - You should have: `C:\ngrok\ngrok.exe`

---

## Step 2: Sign Up for ngrok Account (Optional but Recommended)

**Why sign up?**
- Free account removes 2-hour session limit
- Get more concurrent tunnels
- Access to dashboard

**How to sign up:**

1. Visit: https://dashboard.ngrok.com/signup
2. Sign up with email or Google/GitHub
3. Verify your email
4. Login to dashboard

---

## Step 3: Get Your Auth Token (Optional)

1. **Login to ngrok dashboard:**
   - Go to: https://dashboard.ngrok.com
   
2. **Copy your authtoken:**
   - You'll see: "Your Authtoken"
   - Click "Copy" button
   - Save it somewhere (you'll need it once)

---

## Step 4: Run ngrok

### Method 1: Without Authentication (Quick Start)

1. **Open Command Prompt:**
   - Press `Win + R`
   - Type: `cmd`
   - Press Enter

2. **Navigate to ngrok folder:**
   ```cmd
   cd C:\ngrok
   ```

3. **Start ngrok:**
   ```cmd
   ngrok http 80
   ```
   
   If XAMPP uses port 8080:
   ```cmd
   ngrok http 8080
   ```

4. **Keep this window open!**
   - Don't close the Command Prompt
   - ngrok must stay running

---

### Method 2: With Authentication (Recommended)

1. **Open Command Prompt:**
   ```cmd
   cd C:\ngrok
   ```

2. **Authenticate (one-time only):**
   ```cmd
   ngrok authtoken YOUR_AUTH_TOKEN_HERE
   ```
   Replace `YOUR_AUTH_TOKEN_HERE` with your actual token from dashboard

3. **Start ngrok:**
   ```cmd
   ngrok http 80
   ```

---

## Step 5: Copy Your ngrok URL

When ngrok starts, you'll see output like this:

```
ngrok by @inconshreveable

Session Status                online
Account                       Your Name (Plan: Free)
Version                       3.x.x
Region                        United States (us)
Forwarding                    http://abc123def456.ngrok.io -> http://localhost:80
Forwarding                    https://abc123def456.ngrok.io -> http://localhost:80

Connections                   ttl     opn     rt1     rt5     p50     p90
                              0       0       0.00    0.00    0.00    0.00
```

**Important:** Copy the **HTTPS** URL:
```
https://abc123def456.ngrok.io
```

**Note:** This URL changes every time you restart ngrok (free version)

---

## Step 6: Update M-Pesa Callback URL

1. **Open mpesa_config.php:**
   - Location: `C:\xampp2\htdocs\testing\mpesa_config.php`
   - Or: `C:\Users\HomePC\Desktop\testing\mpesa_config.php`

2. **Find line 25:**
   ```php
   define('MPESA_CALLBACK_URL', 'https://yourdomain.com/testing/api/mpesa_callback.php');
   ```

3. **Replace with your ngrok URL:**
   ```php
   define('MPESA_CALLBACK_URL', 'https://abc123def456.ngrok.io/testing/api/mpesa_callback.php');
   ```
   
   **Important:** Replace `abc123def456.ngrok.io` with YOUR actual ngrok URL!

4. **Save the file**

5. **Copy to XAMPP (if needed):**
   ```cmd
   xcopy "C:\Users\HomePC\Desktop\testing\mpesa_config.php" "C:\xampp2\htdocs\testing\" /Y
   ```

---

## Step 7: Test ngrok Connection

1. **Visit your ngrok URL in browser:**
   ```
   https://abc123def456.ngrok.io/testing/
   ```
   (Replace with your actual URL)

2. **You should see your website!**
   - If you see your bus booking site = ngrok is working!
   - If you see an error = check ngrok is running

---

## Step 8: Test M-Pesa with ngrok

1. **Visit payment test page:**
   ```
   http://localhost/testing/test_mpesa_payment.php
   ```

2. **Send STK Push:**
   - Phone: `254708374149`
   - Amount: `10`
   - Click "Send STK Push"

3. **Check ngrok window:**
   - You should see incoming requests
   - Look for POST requests to `/testing/api/mpesa_callback.php`

4. **Check database:**
   - Open phpMyAdmin
   - Check `mpesa_transactions` table
   - Should see new transaction record

---

## Troubleshooting

### Issue: "command not found"

**Solution:**
```cmd
cd C:\ngrok
ngrok http 80
```
Make sure you're in the correct directory!

---

### Issue: "Tunnel not found"

**Solution:**
- Sign up for free ngrok account
- Get your authtoken
- Run: `ngrok authtoken YOUR_TOKEN`

---

### Issue: "Session expired"

**Solution:**
- Free ngrok sessions expire after 2 hours
- Just restart ngrok
- Update callback URL with new ngrok URL

---

### Issue: "Callback not received"

**Checklist:**
- ✅ ngrok is running
- ✅ Callback URL updated in mpesa_config.php
- ✅ File copied to XAMPP directory
- ✅ ngrok URL is correct (HTTPS, not HTTP)
- ✅ Path includes `/testing/api/mpesa_callback.php`

---

## ngrok Commands Reference

```cmd
# Navigate to ngrok folder
cd C:\ngrok

# Authenticate (one-time)
ngrok authtoken YOUR_TOKEN

# Start tunnel on port 80
ngrok http 80

# Start tunnel on port 8080
ngrok http 8080

# Start with custom subdomain (paid plan)
ngrok http 80 --subdomain=myapp

# View web interface
# Open browser: http://localhost:4040
```

---

## ngrok Dashboard (Web Interface)

While ngrok is running, you can view requests:

1. **Open browser**
2. **Visit:** http://localhost:4040
3. **See all requests** to your local server
4. **Inspect request/response** details
5. **Replay requests** for testing

This is very useful for debugging M-Pesa callbacks!

---

## Important Notes

### Free Plan Limitations:
- ⚠️ URL changes on every restart
- ⚠️ 2-hour session limit (without auth)
- ⚠️ Random subdomain
- ⚠️ Limited connections

### Paid Plan Benefits ($8/month):
- ✅ Permanent custom subdomain
- ✅ No session limits
- ✅ More connections
- ✅ Better performance

### For Production:
- ❌ Don't use ngrok in production
- ✅ Deploy to real hosting (HostPinnacle, Hostinger)
- ✅ Use actual domain name
- ✅ Get SSL certificate

---

## Quick Start Checklist

- [ ] Download ngrok
- [ ] Extract to C:\ngrok\
- [ ] Open Command Prompt
- [ ] Navigate to C:\ngrok
- [ ] Run: `ngrok http 80`
- [ ] Copy HTTPS URL
- [ ] Update mpesa_config.php line 25
- [ ] Save and copy to XAMPP
- [ ] Test ngrok URL in browser
- [ ] Test M-Pesa payment
- [ ] Check ngrok dashboard (localhost:4040)
- [ ] Verify callback received

---

## Next Steps

Once ngrok is running:

1. ✅ Test STK Push payment
2. ✅ Check ngrok dashboard for callbacks
3. ✅ Test full booking flow
4. ✅ Verify database updates
5. ✅ Deploy to production when ready

---

**Keep ngrok running while testing M-Pesa!** 🚀
