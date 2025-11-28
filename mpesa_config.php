<?php
/**
 * M-Pesa Configuration File
 * 
 * IMPORTANT: Get your credentials from https://developer.safaricom.co.ke/
 * 
 * For Sandbox (Testing):
 * - Consumer Key and Consumer Secret from your app
 * - Business Short Code: 174379 (Sandbox test number)
 * - Passkey: Provided in sandbox documentation
 * 
 * For Production:
 * - Use your actual Till Number or Paybill
 * - Get production credentials from Safaricom
 */

// Environment: 'sandbox' or 'production'
define('MPESA_ENV', 'sandbox');

// Sandbox Credentials (for testing)
define('MPESA_CONSUMER_KEY', 'rbjoUMF1bTEszOyk3ISGh1nYDwbxSE3uzfFSbq620Pb0JHuQ');
define('MPESA_CONSUMER_SECRET', 'x1419B8WVFLgJ1xOh9KV9h3auX66j7Nn9Iku4eHAPA8gBzvA2GAjPpg9jPx2xiGX');
define('MPESA_SHORTCODE', '174379'); // Sandbox shortcode
define('MPESA_PASSKEY', 'bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919'); // Sandbox passkey
define('MPESA_CALLBACK_URL', 'https://yourdomain.com/testing/api/mpesa_callback.php'); // Update this!

// Production Credentials (uncomment when going live)
// define('MPESA_CONSUMER_KEY', 'YOUR_PRODUCTION_CONSUMER_KEY');
// define('MPESA_CONSUMER_SECRET', 'YOUR_PRODUCTION_CONSUMER_SECRET');
// define('MPESA_SHORTCODE', 'YOUR_TILL_OR_PAYBILL_NUMBER');
// define('MPESA_PASSKEY', 'YOUR_PRODUCTION_PASSKEY');
// define('MPESA_CALLBACK_URL', 'https://yourdomain.com/testing/api/mpesa_callback.php');

// API URLs
if (MPESA_ENV === 'sandbox') {
    define('MPESA_BASE_URL', 'https://sandbox.safaricom.co.ke');
} else {
    define('MPESA_BASE_URL', 'https://api.safaricom.co.ke');
}

define('MPESA_AUTH_URL', MPESA_BASE_URL . '/oauth/v1/generate?grant_type=client_credentials');
define('MPESA_STK_PUSH_URL', MPESA_BASE_URL . '/mpesa/stkpush/v1/processrequest');
define('MPESA_STK_QUERY_URL', MPESA_BASE_URL . '/mpesa/stkpushquery/v1/query');

/**
 * Get M-Pesa Access Token
 */
function getMpesaAccessToken() {
    $credentials = base64_encode(MPESA_CONSUMER_KEY . ':' . MPESA_CONSUMER_SECRET);
    
    $curl = curl_init(MPESA_AUTH_URL);
    curl_setopt($curl, CURLOPT_HTTPHEADER, ['Authorization: Basic ' . $credentials]);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($curl);
    $error = curl_error($curl);
    curl_close($curl);
    
    if ($error) {
        error_log('M-Pesa Auth Error: ' . $error);
        return false;
    }
    
    $result = json_decode($response);
    return $result->access_token ?? false;
}

/**
 * Generate M-Pesa Password
 */
function generateMpesaPassword() {
    $timestamp = date('YmdHis');
    $password = base64_encode(MPESA_SHORTCODE . MPESA_PASSKEY . $timestamp);
    return ['password' => $password, 'timestamp' => $timestamp];
}

/**
 * Format phone number for M-Pesa (254XXXXXXXXX)
 */
function formatMpesaPhone($phone) {
    // Remove spaces, dashes, parentheses
    $phone = preg_replace('/[\s\-\(\)]/', '', $phone);
    
    // Remove leading + or 00
    $phone = preg_replace('/^(\+|00)/', '', $phone);
    
    // If starts with 0, replace with 254
    if (substr($phone, 0, 1) === '0') {
        $phone = '254' . substr($phone, 1);
    }
    
    // If doesn't start with 254, add it
    if (substr($phone, 0, 3) !== '254') {
        $phone = '254' . $phone;
    }
    
    return $phone;
}
?>
