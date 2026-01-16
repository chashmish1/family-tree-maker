# Local Development Setup Guide

## Option 1: XAMPP (Recommended for Windows)

### Step 1: Download and Install XAMPP
1. Download XAMPP from: https://www.apachefriends.org/
2. Install XAMPP (default location: `C:\xampp`)
3. During installation, select:
   - Apache
   - MySQL
   - PHP
   - phpMyAdmin

### Step 2: Move Project to XAMPP
1. Copy your entire `family tree maker` folder
2. Paste it into: `C:\xampp\htdocs\`
3. Rename folder to `family-tree` (no spaces) for cleaner URLs

### Step 3: Start Services
1. Open **XAMPP Control Panel**
2. Click **Start** for Apache
3. Click **Start** for MySQL
4. Both should show green "Running" status

### Step 4: Create Database
1. Open browser and go to: `http://localhost/phpmyadmin`
2. Click **New** in left sidebar
3. Database name: `family_tree_db`
4. Collation: `utf8mb4_unicode_ci`
5. Click **Create**
6. Click **Import** tab
7. Choose file: `C:\xampp\htdocs\family-tree\database.sql`
8. Click **Go**

### Step 5: Configure Database Connection
1. Open: `C:\xampp\htdocs\family-tree\includes\db.php`
2. Update credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');           // Default XAMPP user
   define('DB_PASS', '');               // Default XAMPP has no password
   define('DB_NAME', 'family_tree_db');
   ```
3. Save the file

### Step 6: Access Your Application
1. Open browser
2. Go to: `http://localhost/family-tree/`
3. You should see the landing page
4. Click "Get Started" to register

---

## Option 2: WAMP (Alternative for Windows)

### Installation
1. Download WAMP from: https://www.wampserver.com/
2. Install WAMP
3. Follow similar steps as XAMPP above
4. Project location: `C:\wamp64\www\family-tree\`
5. Access at: `http://localhost/family-tree/`

---

## Option 3: Laragon (Lightweight Alternative)

### Installation
1. Download Laragon from: https://laragon.org/
2. Install Laragon
3. Project location: `C:\laragon\www\family-tree\`
4. Right-click Laragon tray icon → Start All
5. Access at: `http://family-tree.test` (auto-configured)

---

## Testing Checklist

Once your local server is running:

### 1. Registration
- [ ] Go to `http://localhost/family-tree/auth/register.php`
- [ ] Create account: username `testuser`, email `test@example.com`, password `test123`
- [ ] Should redirect to login

### 2. Login
- [ ] Login with credentials
- [ ] Should redirect to dashboard

### 3. Create Tree
- [ ] Click "Create New Tree"
- [ ] Name: "Test Family"
- [ ] Should appear in dashboard

### 4. Add Members
- [ ] Click "Open Tree"
- [ ] Add member: "John Doe", Male, Birth: 1950-01-01
- [ ] Add member: "Jane Doe", Female, Birth: 1975-01-01
- [ ] Link Jane as child of John

### 5. View & Edit
- [ ] Click "View" on a member
- [ ] Check relationships display
- [ ] Click "Edit" and update info
- [ ] Click "Print Tree"

---

## Troubleshooting

### "Connection failed" Error
**Problem**: Can't connect to database

**Solutions**:
1. Ensure MySQL is running in XAMPP Control Panel
2. Check credentials in `includes/db.php`
3. Verify database `family_tree_db` exists in phpMyAdmin

### Blank White Page
**Problem**: PHP errors not showing

**Solution**:
1. Open `includes/db.php`
2. Add at top after `<?php`:
   ```php
   error_reporting(E_ALL);
   ini_set('display_errors', 1);
   ```
3. Refresh page to see actual error

### "404 Not Found" on Dashboard
**Problem**: URL rewriting not working

**Solution**:
1. Open XAMPP Control Panel
2. Click Apache **Config** → **httpd.conf**
3. Find line: `#LoadModule rewrite_module modules/mod_rewrite.so`
4. Remove the `#` to uncomment it
5. Save and restart Apache

### Session Errors
**Problem**: "Headers already sent"

**Solution**:
1. Ensure no spaces/text before `<?php` in any file
2. Save all PHP files as UTF-8 without BOM

---

## Quick Start Commands

### Start XAMPP via Command Line
```cmd
cd C:\xampp
xampp-control.exe
```

### Check if Apache is Running
Open browser: `http://localhost`
Should see XAMPP dashboard

### Check if MySQL is Running
Open browser: `http://localhost/phpmyadmin`
Should see phpMyAdmin login

---

## Development Tips

1. **Browser Cache**: Clear cache or use Incognito mode when testing
2. **Error Logs**: Check `C:\xampp\apache\logs\error.log` for PHP errors
3. **Database**: Use phpMyAdmin to view/edit data directly
4. **Code Changes**: No need to restart Apache for PHP changes (just refresh browser)

---

## Next Steps After Local Testing

Once everything works locally:
1. ✅ Test all features thoroughly
2. ✅ Fix any bugs found
3. ✅ Commit changes to Git
4. ✅ Deploy to live hosting (see DEPLOYMENT.md)

---

**Your Local URL**: `http://localhost/family-tree/`
