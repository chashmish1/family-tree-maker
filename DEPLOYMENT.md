# Family Tree Builder - Deployment Guide

## Prerequisites
- Web hosting with PHP 7.0+ and MySQL 5.6+
- cPanel or FTP access
- phpMyAdmin or MySQL command-line access

## Step 1: Upload Files
1. Connect to your hosting via FTP or cPanel File Manager
2. Upload all project files to your web root directory (usually `public_html` or `www`)
3. Ensure the folder structure is preserved:
   ```
   /auth
   /includes
   /trees
   /members
   /assets/css
   /assets/js
   /export
   ```

## Step 2: Create Database
1. Log in to cPanel and open phpMyAdmin
2. Create a new database (e.g., `family_tree_db`)
3. Create a database user with a strong password
4. Grant ALL privileges to the user on the database
5. Import the `database.sql` file to create tables

## Step 3: Configure Database Connection
1. Open `includes/db.php`
2. Update the following constants with your actual database credentials:
   ```php
   define('DB_HOST', 'localhost');        // Usually 'localhost'
   define('DB_USER', 'your_username');    // Your database username
   define('DB_PASS', 'your_password');    // Your database password
   define('DB_NAME', 'family_tree_db');   // Your database name
   ```

## Step 4: Set File Permissions
Ensure proper permissions (via FTP or cPanel):
- Directories: 755
- PHP files: 644
- .htaccess: 644

## Step 5: Test the Application
1. Visit your domain in a web browser
2. You should see the landing page
3. Click "Get Started" to register a new account
4. Test the complete workflow:
   - Register → Login → Create Tree → Add Members → View Relationships

## Step 6: Security Checklist
- [ ] Change all default database credentials
- [ ] Ensure `display_errors` is OFF in production
- [ ] Enable HTTPS (SSL certificate)
- [ ] Uncomment HTTPS redirect in `.htaccess` after SSL is configured
- [ ] Set up regular database backups

## Troubleshooting

### "Connection failed" error
- Verify database credentials in `includes/db.php`
- Ensure MySQL service is running
- Check if database user has proper privileges

### "404 Not Found" errors
- Verify `.htaccess` is uploaded and mod_rewrite is enabled
- Check file permissions

### Session issues
- Ensure PHP sessions are enabled on your hosting
- Check that `/tmp` directory is writable

### Blank pages
- Enable error reporting temporarily to see PHP errors
- Check PHP error logs in cPanel

## Post-Deployment

### Regular Maintenance
1. **Backups**: Set up automated daily database backups
2. **Updates**: Keep PHP and MySQL updated
3. **Monitoring**: Monitor error logs regularly
4. **Security**: Review user accounts periodically

### Optional Enhancements
- Add email verification for registration
- Implement password reset functionality
- Add photo upload for family members
- Create PDF export option
- Add family tree visualization with D3.js or similar

## Support
For issues or questions, refer to:
- PHP documentation: https://www.php.net/docs.php
- MySQL documentation: https://dev.mysql.com/doc/
- cPanel documentation: https://docs.cpanel.net/

---

**Congratulations!** Your Family Tree Builder application is now live.
