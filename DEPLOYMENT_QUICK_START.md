# M-Travel Bus & Travel - Quick Deployment Guide

## 🚀 Quick Start (30 Minutes)

### Step 1: Create Hosting Account (5 min)
1. Go to **https://infinityfree.net**
2. Click "Sign Up Now"
3. Create account and verify email
4. Create new website:
   - Choose subdomain: `yourname-mtravel.infinityfreeapp.com`
5. Wait for activation (2-5 minutes)

### Step 2: Get Database Credentials (2 min)
1. Login to InfinityFree
2. Go to Control Panel
3. Write down:
   ```
   MySQL Hostname: ________________
   MySQL Username: ________________
   MySQL Password: ________________
   Database Name:  ________________
   ```

### Step 3: Create & Import Database (5 min)
1. In Control Panel → MySQL Databases → Create database
2. Open phpMyAdmin
3. Select your database
4. Import these files IN ORDER:
   - ✅ `database/schema.sql`
   - ✅ `database/migration_add_phone_payment.sql`
   - ✅ `database/migration_add_mpesa.sql`

### Step 4: Update Configuration (3 min)
1. Open `config_production_template.php`
2. Replace placeholders with your database credentials from Step 2
3. Save as `config.php` (this will replace your local config)
4. **OR** keep local config and create separate production file

### Step 5: Upload Files (10 min)
1. In Control Panel → File Manager
2. Go to `htdocs` folder
3. Delete default files
4. Upload these files/folders:

**Core Files:**
- ✅ index.php
- ✅ login.php
- ✅ register.php
- ✅ registration.php
- ✅ reservation.php
- ✅ checkout.php
- ✅ logout.php
- ✅ config.php (your updated production config)
- ✅ mpesa_config.php

**Folders:**
- ✅ api/ (all 4 files)
- ✅ css/ (style.css)

### Step 6: Test Website (5 min)
1. Visit: `https://yourname-mtravel.infinityfreeapp.com`
2. Test login with:
   - Username: `sean`
   - Password: `password123`
3. Try booking a seat
4. ⚠️ M-Pesa won't work (free hosting limitation)

---

## 📋 Files to Upload Checklist

### ✅ Must Upload
```
Root Directory:
├── index.php
├── login.php
├── register.php
├── registration.php
├── reservation.php
├── checkout.php
├── logout.php
├── config.php (UPDATED with hosting credentials!)
├── mpesa_config.php
├── api/
│   ├── book.php
│   ├── mpesa_stk_push.php
│   ├── mpesa_callback.php
│   └── mpesa_check_status.php
└── css/
    └── style.css
```

### ❌ Do NOT Upload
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
- safaricom_api.json
- database/ folder (already imported)

---

## ⚠️ Important Notes

### M-Pesa Limitation
Free hosting (InfinityFree, 000webhost) **does not support M-Pesa** because:
- No cURL support
- Callback URLs don't work reliably

**Solutions:**
1. **For demo**: Disable M-Pesa, show "Coming Soon" message
2. **For production**: Use paid hosting (HostPinnacle KES 200/month, Hostinger $2/month)

### Database Credentials
Your hosting database details are DIFFERENT from localhost:
- ❌ NOT: `localhost`, `root`, `(empty password)`
- ✅ USE: Credentials from hosting control panel

### File Permissions
Usually automatic, but if issues:
- Files: 644
- Folders: 755

---

## 🔧 Troubleshooting

### "Database connection failed"
→ Check `config.php` has correct hosting credentials

### "Page not found"
→ Ensure files are in `htdocs` folder, not a subfolder

### "M-Pesa not working"
→ Expected on free hosting. Upgrade to paid hosting.

### "Can't login"
→ Check database was imported correctly in phpMyAdmin

---

## 🎯 Your Live URL

After deployment, your website will be at:
```
https://yourname-mtravel.infinityfreeapp.com
```

Share this URL with anyone to access your bus booking system!

---

## 📞 Need Help?

- InfinityFree Support: https://forum.infinityfree.net
- Check deployment guide for detailed instructions
- Test locally first to ensure everything works

---

## ⏱️ Time Estimate
- First-time deployment: 30-45 minutes
- Subsequent updates: 5-10 minutes

Good luck with your deployment! 🚀
