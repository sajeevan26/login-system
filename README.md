# SecurePortal — PHP MySQL Login System

## 📁 File Structure

```
login-system/
├── config.php           # DB config, session helpers, utility functions
├── database.sql         # Database & table setup script
├── index.php            # Login page
├── register.php         # Registration page
├── dashboard.php        # User dashboard (role: user)
├── admin_dashboard.php  # Admin dashboard with user management
├── logout.php           # Session destroy + redirect
└── style.css            # Full design system stylesheet
```

---

## ⚡ Quick Setup

### 1. Database Setup
```sql
-- In phpMyAdmin or MySQL CLI:
SOURCE /path/to/database.sql;
```

### 2. Configure DB Credentials
Edit `config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Your MySQL username
define('DB_PASS', '');           // Your MySQL password
define('DB_NAME', 'login_system');
```

### 3. Generate Secure Password Hashes
Run once in PHP to regenerate passwords:
```php
echo password_hash('Admin@123', PASSWORD_BCRYPT, ['cost' => 12]);
echo password_hash('User@123',  PASSWORD_BCRYPT, ['cost' => 12]);
```
Then update the `database.sql` INSERT statements with the new hashes.

### 4. Place Files
Copy all files into your web server root:
- **XAMPP**: `C:/xampp/htdocs/login-system/`
- **WAMP**:  `C:/wamp64/www/login-system/`
- **Linux**: `/var/www/html/login-system/`

### 5. Access
Open: `http://localhost/login-system/`

---

## 🔑 Default Credentials

| Role  | Username   | Password   |
|-------|------------|------------|
| Admin | `admin`    | `Admin@123`|
| User  | `john_doe` | `User@123` |

---

## ✨ Features

- **Dual role system**: Admin & User with separate dashboards
- **Secure passwords**: bcrypt hashing (cost=12)
- **Session security**: regeneration on login, timeout after 30 min, HttpOnly cookies
- **Registration**: with input validation & duplicate detection
- **Admin panel**: view all users, activate/deactivate, delete users, search/filter
- **Responsive design**: works on mobile, tablet, desktop
- **SQL injection protection**: prepared statements throughout
- **XSS protection**: `htmlspecialchars()` on all output

---

## 🛡️ Security Notes

1. **HTTPS in production**: Set `session.cookie_secure = 1` in `config.php`
2. **Change DB credentials** before deployment
3. **Add CSRF tokens** to all POST forms (structure is ready in `index.php`)
4. **Rate limiting**: Consider adding login attempt throttling for production
5. **Environment variables**: Move DB credentials to `.env` for production
