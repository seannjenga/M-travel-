@echo off
echo ========================================
echo M-Pesa Integration Setup Helper
echo ========================================
echo.

echo Step 1: Download ngrok
echo -----------------------
echo Please download ngrok from: https://ngrok.com/download
echo Extract ngrok.exe to: C:\ngrok\
echo.
pause

echo.
echo Step 2: Start ngrok
echo -------------------
echo Opening Command Prompt for ngrok...
echo.
echo Run this command in the new window:
echo    cd C:\ngrok
echo    ngrok http 80
echo.
echo (Or use your XAMPP port, e.g., ngrok http 8080)
echo.
start cmd /k "echo Run: cd C:\ngrok && echo Then run: ngrok http 80 && echo. && echo Keep this window open!"

pause

echo.
echo Step 3: Update Callback URL
echo ---------------------------
echo 1. Copy the HTTPS URL from ngrok (e.g., https://abc123.ngrok.io)
echo 2. Open: mpesa_config.php
echo 3. Update line 25 with your ngrok URL
echo 4. Save the file
echo.
pause

echo.
echo Step 4: Test M-Pesa Connection
echo ------------------------------
echo Opening browser to test M-Pesa connection...
start http://localhost/testing/test_mpesa_connection.php

echo.
echo ========================================
echo Setup Complete!
echo ========================================
echo.
echo Next steps:
echo 1. Check the browser for connection test results
echo 2. If successful, test STK Push payment
echo 3. Test full booking flow on your website
echo.
pause
