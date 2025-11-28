# Files to Upload to Hosting

## ✅ REQUIRED FILES (Upload these)

### Root Directory Files
1. index.php
2. login.php
3. register.php
4. registration.php
5. reservation.php
6. checkout.php
7. logout.php
8. config.php (UPDATE database credentials first!)
9. mpesa_config.php

### api/ Folder
10. api/book.php
11. api/mpesa_stk_push.php
12. api/mpesa_callback.php
13. api/mpesa_check_status.php

### css/ Folder
14. css/style.css

---

## ❌ DO NOT UPLOAD (Development/Testing files)

- deploy_to_xampp.bat
- check_database.php
- check_files.php
- mpesa_diagnostic.php
- troubleshoot.php
- test_changes.php
- run_migration.php
- run_migration_mpesa.php
- setup_password.php
- update_passwords.php
- verify_location.php
- verify_location - Copy.php
- safaricom_api.json
- registration.html
- signup.php (duplicate of register.php)
- database/ folder (SQL files - import via phpMyAdmin instead)

---

## 📝 BEFORE UPLOADING

### 1. Update config.php
Replace these lines with your hosting credentials:
```php
define('DB_HOST', 'your_hosting_mysql_hostname');
define('DB_USER', 'your_hosting_mysql_username');
define('DB_PASS', 'your_hosting_mysql_password');
define('DB_NAME', 'your_hosting_database_name');
```

### 2. Update mpesa_config.php (Line 25)
```php
define('MPESA_CALLBACK_URL', 'https://yourdomain.infinityfreeapp.com/api/mpesa_callback.php');
```
Replace `yourdomain` with your actual subdomain.

---

## 📊 Total Files to Upload: 14 files + 2 folders

**Estimated upload time:** 5-10 minutes (depending on internet speed)
