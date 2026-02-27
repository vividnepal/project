# ShopDemo – PHP E-Commerce System

A fully functional e-commerce web application built with **Core PHP**, **MySQL**, **HTML/CSS**, and **Bootstrap 5**.

---

## ✨ Features

| Feature | Description |
|---------|-------------|
| Product catalog | Browse products by category, search, view details |
| Shopping cart | Session-based cart with add / update / remove |
| Checkout | Place orders with billing info; stock is decremented automatically |
| User auth | Register, login, logout with password hashing (`password_hash`) |
| Password reset | Token-based password reset flow with email link |
| My Orders | Logged-in users can view order history and details |
| 4+ Automations | See below |

---

## 🤖 Automations (4+)

| # | Automation | Trigger |
|---|-----------|---------|
| 1 | **Order confirmation email** | Sent to customer and admin on every order |
| 2 | **Low-stock alert email** | Sent to admin when any product falls below threshold (after order + daily cron) |
| 3 | **Welcome email on registration** | Sent to new user upon successful sign-up |
| 4 | **Password-reset email** | Sent when user requests a password reset |
| 5 | **Daily sales report email** | Cron script sends last-24-hour revenue summary to admin |

---

## 🛠️ Setup Instructions

### Prerequisites
- PHP 7.4+ (with `pdo_mysql` extension)
- MySQL 5.7+ / MariaDB
- A mail transport (PHP `mail()` or configure an SMTP relay)

### 1. Clone / copy the project

```
e-commerce/
├── back-end/
│   ├── config.php          ← DB & email settings
│   ├── db.php              ← PDO helper
│   ├── functions.php       ← Business logic & automations
│   ├── auth.php            ← Register, login, session
│   ├── init_db.sql         ← Database schema + seed data
│   ├── cron_daily_report.php
│   └── cron_low_stock.php
└── front-end/
    ├── assets/css/style.css
    ├── header.php / footer.php
    ├── index.php           ← Product listing
    ├── product.php         ← Product detail
    ├── cart.php / cart_actions.php
    ├── checkout.php
    ├── register.php / login.php / logout.php
    ├── forgot_password.php / password_reset.php
    ├── orders.php / order_detail.php
    └── ...
```

### 2. Import the database

```bash
mysql -u root -p < back-end/init_db.sql
```

This creates the `ecommerce` database, all tables, and seeds 12 sample products + 1 demo user.

### 3. Configure settings

Edit `back-end/config.php`:

```php
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'ecommerce');
define('DB_USER', 'root');
define('DB_PASS', '');      // your MySQL password
define('ADMIN_EMAIL', 'admin@example.com');
define('BASE_URL', 'http://localhost:8000');
```

### 4. Start the PHP built-in server

```bash
cd /path/to/e-commerce
php -S localhost:8000
```

Then open **http://localhost:8000/front-end/index.php** in your browser.

### 5. (Optional) Set up cron jobs

```bash
# Daily sales report at 8 AM
0 8 * * * php /path/to/e-commerce/back-end/cron_daily_report.php

# Low-stock check at 9 AM
0 9 * * * php /path/to/e-commerce/back-end/cron_low_stock.php
```

---

## 👤 Demo User

| Email | Password |
|-------|----------|
| admin@example.com | admin123 |

*(The hashed password in the seed SQL uses bcrypt. You can register new users from the UI.)*

---

## 📧 Email Notes

- The app uses PHP's built-in `mail()` function.
- For local development you can use [Mailpit](https://github.com/axllent/mailpit) or [MailHog](https://github.com/mailhog/MailHog) to catch outgoing emails.
- For production, configure an SMTP relay (e.g., via PHPMailer).

---

## 🧰 Tech Stack

- **PHP** (core, no framework)
- **MySQL** (via PDO)
- **HTML5 / CSS3**
- **Bootstrap 5.3**
- **Bootstrap Icons**

---

## License

MIT – Free to use and modify.
