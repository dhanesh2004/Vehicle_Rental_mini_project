# Installation Guide — Vehicle Rental Management System

Complete step-by-step guide for setting up on **XAMPP** (Windows) or **WAMP**.

---

## Step 1: Install XAMPP

1. Download XAMPP from [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. Install with **Apache**, **MySQL**, and **PHP** components
3. Start **Apache** and **MySQL** from XAMPP Control Panel

---

## Step 2: Deploy Project Files

1. Copy the entire `VehicleRental` folder to:
   - **XAMPP:** `C:\xampp\htdocs\VehicleRental`
   - **WAMP:** `C:\wamp64\www\VehicleRental`

2. Verify the folder structure exists with `index.php` at the root.

---

## Step 3: Create Database

### Option A: phpMyAdmin (Recommended)

1. Open browser → `http://localhost/phpmyadmin`
2. Click **Import** tab
3. Choose file: `database/vehicle_rental.sql`
4. Click **Go** / **Import**
5. Verify `vehicle_rental` database appears with 11 tables

### Option B: MySQL Command Line

```bash
cd C:\xampp\mysql\bin
mysql -u root -p < C:\xampp\htdocs\VehicleRental\database\vehicle_rental.sql
```

---

## Step 4: Configure Application

### Database Connection

Edit `config/database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'vehicle_rental');
define('DB_USER', 'root');
define('DB_PASS', '');        // Default XAMPP password is empty
```

### Application URL

Edit `config/config.php`:

```php
define('APP_URL', 'http://localhost/VehicleRental');
```

> Change this if your folder name or port differs (e.g., `http://localhost:8080/VehicleRental`).

---

## Step 5: Run Setup Script

1. Open browser: `http://localhost/VehicleRental/install/setup.php`
2. You should see "Setup Complete!" with default credentials
3. This script:
   - Sets admin password to `Admin@123`
   - Sets demo user password to `User@123`
   - Creates upload directories (`uploads/vehicles/`, `uploads/profiles/`)
   - Creates logs directory

4. **Delete the `install/` folder after setup** (security)

---

## Step 6: Verify Installation

| URL | Expected Result |
|-----|----------------|
| `http://localhost/VehicleRental` | Homepage with featured vehicles |
| `http://localhost/VehicleRental/vehicles.php` | Vehicle listing with filters |
| `http://localhost/VehicleRental/login.php` | Login page |
| `http://localhost/VehicleRental/admin/login.php` | Admin login page |

### Test Login

**Admin:** username `admin`, password `Admin@123`
**User:** email `user@example.com`, password `User@123`

---

## Step 7: Google OAuth (Optional)

1. Visit [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project
3. Navigate to **APIs & Services → Credentials**
4. Click **Create Credentials → OAuth client ID**
5. Application type: **Web application**
6. Add Authorized redirect URI:
   ```
   http://localhost/VehicleRental/auth/google-callback.php
   ```
7. Copy **Client ID** and **Client Secret**
8. Edit `config/google_oauth.php`:

```php
define('GOOGLE_CLIENT_ID', 'your-client-id.apps.googleusercontent.com');
define('GOOGLE_CLIENT_SECRET', 'your-client-secret');
```

9. Enable **Google+ API** or **Google Identity** in API Library

---

## Step 8: Email Configuration (Optional)

### Install PHPMailer

```bash
cd C:\xampp\htdocs\VehicleRental
composer install
```

### Configure SMTP (Gmail example)

1. Enable 2-Factor Authentication on Gmail
2. Generate an **App Password**
3. Edit `config/mail.php`:

```php
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', 'your-email@gmail.com');
define('MAIL_PASSWORD', 'your-16-char-app-password');
define('MAIL_FROM_EMAIL', 'your-email@gmail.com');
define('MAIL_ENABLED', true);
```

> Without email setup, notifications are saved to `logs/emails.log`.

---

## Step 9: File Permissions

Ensure these directories are writable by Apache:

```
uploads/vehicles/
uploads/profiles/
logs/
```

On Windows/XAMPP this is usually automatic. On Linux:

```bash
chmod -R 755 uploads/
chmod -R 755 logs/
```

---

## Troubleshooting

| Issue | Solution |
|-------|----------|
| "Database connection failed" | Check MySQL is running; verify `config/database.php` credentials |
| Blank page / 500 error | Enable errors in `config/config.php`; check Apache error log |
| Images not uploading | Verify `uploads/` folders exist and are writable; check `php.ini` `upload_max_filesize` |
| Google login fails | Verify redirect URI matches exactly; check Client ID/Secret |
| CSS/JS not loading | Verify `APP_URL` in `config/config.php` is correct |
| Session timeout too fast | Adjust `SESSION_TIMEOUT` in `config/config.php` (default: 3600 seconds) |
| CSRF token error | Clear browser cookies; ensure sessions are enabled in PHP |

### Apache Error Log Location
- XAMPP: `C:\xampp\apache\logs\error.log`
- WAMP: `C:\wamp64\logs\apache_error.log`

### PHP Error Log
- XAMPP: `C:\xampp\php\logs\php_error_log`

---

## Production Deployment Notes

Before deploying to a live server:

1. Set `error_reporting(0)` and `ini_set('display_errors', 0)` in `config/config.php`
2. Delete the `install/` directory
3. Use strong admin credentials
4. Enable HTTPS
5. Set `MAIL_ENABLED` to `true` with production SMTP
6. Restrict `config/` directory access via `.htaccess`
7. Regular database backups

---

## Default Sample Data

The SQL file includes:
- 1 admin account
- 1 demo user account
- 8 sample vehicles (Bike, Scooter, Hatchback, Sedan, SUV, Luxury Car, etc.)

You can add more vehicles through the Admin Panel after login.
