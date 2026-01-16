# Family Tree Builder

A simple, user-friendly web application for building and managing family trees.

## Features
- ✅ User registration and authentication
- ✅ Create multiple family trees
- ✅ Add family members with detailed information
- ✅ Define relationships (parent, child, spouse)
- ✅ View family member profiles
- ✅ Print/export family trees
- ✅ Responsive design for mobile and desktop
- ✅ Secure with prepared statements and CSRF protection

## Tech Stack
- **Backend**: PHP (procedural)
- **Database**: MySQL with MySQLi
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Hosting**: Compatible with shared hosting (cPanel)

## Quick Start

### Requirements
- PHP 7.0 or higher
- MySQL 5.6 or higher
- Apache with mod_rewrite enabled

### Installation
1. Upload all files to your web server
2. Create a MySQL database
3. Import `database.sql`
4. Configure database credentials in `includes/db.php`
5. Visit your domain and register

See `DEPLOYMENT.md` for detailed instructions.

## Project Structure
```
/auth               - Authentication (login, register, logout)
/includes           - Core files (database, helpers, auth check)
/trees              - Tree management (create, edit, delete)
/members            - Member management (add, edit, view, delete)
/assets/css         - Stylesheets
/assets/js          - JavaScript
/export             - Print/export functionality
database.sql        - Database schema
index.php           - Landing page
dashboard.php       - User dashboard
.htaccess           - Apache configuration
```

## Security Features
- Password hashing with bcrypt
- Prepared statements for SQL injection prevention
- CSRF token protection
- XSS prevention with input sanitization
- Session security with regeneration
- Ownership verification for all operations

## Browser Support
- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers

## License
This project is provided as-is for personal and educational use.

## Credits
Built with modern web development best practices for simplicity and security.
