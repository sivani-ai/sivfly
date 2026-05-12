# 🛂 Passport Seva — Application Tracker Portal

A complete, production-ready Passport Application Tracker built with PHP, MySQL, Bootstrap 5, and vanilla JavaScript. Designed for XAMPP and government-portal aesthetics.

---

## 📁 File Structure

```
/passport-tracker
├── index.php            → Landing page (hero, features, CTA)
├── register.php         → User registration
├── login.php            → User login
├── logout.php           → Destroy user session
├── dashboard.php        → User dashboard (apply + view applications)
├── track.php            → Public tracking page (no login needed)
├── admin_login.php      → Admin login
├── admin_dashboard.php  → Full admin panel
├── admin_logout.php     → Destroy admin session
├── navbar.php           → Reusable navigation bar
├── footer.php           → Reusable footer
├── db.php               → MySQL database connection
├── style.css            → All custom CSS (government theme)
├── script.js            → All custom JavaScript
├── passport_db.sql      → Complete database schema + seed data
└── README.md            → This file
```

---

## ⚙️ XAMPP Setup Guide (Step-by-Step)

### Step 1 — Install XAMPP
- Download from: https://www.apachefriends.org/
- Install with default settings
- Make sure Apache and MySQL are selected during install

### Step 2 — Start XAMPP Services
- Open **XAMPP Control Panel**
- Click **Start** next to **Apache**
- Click **Start** next to **MySQL**
- Both should show green status

### Step 3 — Copy Project Files
- Navigate to your XAMPP installation folder
  - Windows: `C:\xampp\htdocs\`
  - macOS: `/Applications/XAMPP/htdocs/`
  - Linux: `/opt/lampp/htdocs/`
- Create a folder named `passport-tracker` inside `htdocs`
- Copy **all project files** into that folder

### Step 4 — Import the Database
1. Open your browser and go to: `http://localhost/phpmyadmin`
2. Click **"New"** in the left sidebar
3. Type database name: `passport_tracker`
4. Click **Create**
5. Click on the `passport_tracker` database (now shown in left sidebar)
6. Click the **Import** tab at the top
7. Click **Choose File** → Select `passport_db.sql`
8. Scroll down and click **Go** / **Import**
9. You should see a success message

### Step 5 — Run the Application
- Open your browser and go to:
  ```
  http://localhost/passport-tracker/
  ```
- You should see the landing page ✅

---

## 🔐 Login Credentials

### Admin Panel
| Field    | Value     |
|----------|-----------|
| Username | `admin`   |
| Password | `admin123`|
| URL      | `http://localhost/passport-tracker/admin_login.php` |

### User Account
- Register a new account at: `http://localhost/passport-tracker/register.php`
- Or use any email/password you register with

---

## 📖 Application Pages & URLs

| Page              | URL                                           | Access      |
|-------------------|-----------------------------------------------|-------------|
| Home              | `/passport-tracker/`                          | Public      |
| Register          | `/passport-tracker/register.php`              | Public      |
| Login             | `/passport-tracker/login.php`                 | Public      |
| Track Application | `/passport-tracker/track.php`                 | Public      |
| User Dashboard    | `/passport-tracker/dashboard.php`             | User login  |
| Admin Login       | `/passport-tracker/admin_login.php`           | Public      |
| Admin Dashboard   | `/passport-tracker/admin_dashboard.php`       | Admin login |

---

## 🔧 Configuration

### Database Settings (`db.php`)

```php
define('DB_HOST', 'localhost');  // Usually 'localhost' for XAMPP
define('DB_USER', 'root');       // Default XAMPP user
define('DB_PASS', '');           // Default XAMPP password is empty
define('DB_NAME', 'passport_tracker');
```

If you set a MySQL password in XAMPP, update `DB_PASS` accordingly.

---

## ✨ Features Summary

### User Features
- ✅ Register with email + password (hashed)
- ✅ Login / Logout with session management
- ✅ Submit passport applications (Normal or Tatkal)
- ✅ Auto-generated unique application number (e.g. `PSP-2025-A3F8C1`)
- ✅ View all submitted applications with status
- ✅ One-click link to track any application
- ✅ Personal dashboard with stats

### Public Features
- ✅ Track any application by application number (no login needed)
- ✅ Visual progress steps indicator
- ✅ Application status card with all details

### Admin Features
- ✅ Secure admin login
- ✅ Dashboard with full statistics (6 status cards + distribution bars)
- ✅ View all applications with pagination
- ✅ Search by name, email, application number
- ✅ Filter by status
- ✅ Update application status via modal
- ✅ View full application details via modal
- ✅ Delete applications
- ✅ View all registered users + their application counts

---

## 📊 Application Statuses

| Status              | Meaning                              |
|---------------------|--------------------------------------|
| Submitted           | Application received by system       |
| Under Verification  | Documents being checked by officers  |
| Approved            | Application approved                 |
| Passport Dispatched | Passport dispatched via courier      |
| Rejected            | Application rejected (contact PSK)   |

---

## 🔒 Security Features

- **Password Hashing**: `password_hash()` with `PASSWORD_DEFAULT` (bcrypt)
- **SQL Injection Prevention**: All inputs sanitized with `mysqli_real_escape_string()`
- **Session Management**: PHP sessions for auth, destroyed on logout
- **Form Validation**: Both client-side (Bootstrap) and server-side (PHP)
- **Admin/User separation**: Separate session keys and auth guards on every protected page

---

## 🐛 Troubleshooting

### "Database Connection Failed"
- Ensure MySQL is running in XAMPP
- Verify you imported `passport_db.sql` correctly
- Check `db.php` credentials match your XAMPP setup

### "Page Not Found" (404)
- Confirm all files are in `htdocs/passport-tracker/`
- Ensure Apache is running in XAMPP
- URL should be exactly `http://localhost/passport-tracker/`

### Admin login fails
- The default admin password is stored as a bcrypt hash in the SQL file
- If needed, run this in phpMyAdmin to reset it:
  ```sql
  UPDATE admin SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE username = 'admin';
  ```
  This sets the password to `admin123`.

### Blank page or PHP errors
- Enable error display: add `ini_set('display_errors', 1);` at top of affected file
- Check XAMPP's `error_log` in the Apache module

---

## 💻 Tech Stack

| Technology    | Version | Purpose                  |
|---------------|---------|--------------------------|
| PHP           | 7.4+    | Backend logic            |
| MySQL         | 5.7+    | Database                 |
| Bootstrap     | 5.3.2   | UI components & grid     |
| HTML5 + CSS3  | —       | Structure & styling      |
| JavaScript    | ES6+    | Interactivity            |
| Google Fonts  | —       | Rajdhani + Hind typefaces|

---

## 📝 Notes

- All pages use `mysqli` (not PDO) as required
- No frameworks (no Laravel, Symfony, etc.) — pure PHP
- Google Fonts are loaded via CDN — requires internet connection for fonts to render
- Bootstrap is loaded via CDN — requires internet for UI styles
- For offline use, download Bootstrap and Google Fonts locally and update the `<link>` tags
