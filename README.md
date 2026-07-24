# My Cafe — Cafe Delight

A simple PHP + MySQL cafe ordering system. Customers browse the menu, add to cart, and check out; admins manage products and orders.

## Stack
- PHP 7.4+ (works on PHP 8.x)
- MySQL / MariaDB
- No frameworks, no build step

## Project layout
```
.
├── index.php              # landing page
├── menu.php               # product catalog
├── cart.php               # cart view
├── checkout.php           # order placement
├── order_success.php      # post-checkout confirmation
├── config/db.php          # DB connection (reads env vars, falls back to local XAMPP)
├── admin/                 # admin area (login, dashboard, manage products/orders)
├── assets/                # CSS + product images
└── database.sql           # schema + seed data
```

## Local setup (XAMPP / WAMP)
1. Start Apache and MySQL.
2. Import `database.sql` in phpMyAdmin (creates DB, tables, sample products, default admin).
3. Visit `http://localhost/cafe-management/`.
4. Admin login: `admin` / `admin123` (change after first login).

## Free hosting on InfinityFree

InfinityFree is a free PHP/MySQL host. This project was prepped for it. The
DB credentials are read from environment variables so you don't have to edit
`config/db.php` on the server.

### 1. Create an account
1. Go to https://infinityfree.com and sign up.
2. Verify the email they send you.
3. In the client area, click **Create Account** (a "hosting account", not the user account).
4. Pick a free subdomain — something like `mycafe.epizy.com`.
5. Wait ~1 minute for the account to provision.

### 2. Create the database
1. Open the **VistaPanel** (control panel) for your new account.
2. Go to **MySQL Databases**.
3. Create a new database — InfinityFree names it like `epiz_XXXXXXXXX_cafe`. Note the full name.
4. Create a database user and set a password.
5. Add the user to the database with **All Privileges**.
6. Click **phpMyAdmin** for that database.
7. Import `database.sql` (the file in this repo). The script creates tables and seeds sample products.

### 3. Set environment variables
InfinityFree lets you set env vars per account:

1. In VistaPanel → **Advanced** → **Environment Variables** (or under the File Manager, look for the **Define environment variables** link).
2. Add these four:
   - `DB_HOST` = the MySQL host shown in VistaPanel (usually `sqlXXX.infinityfree.com`)
   - `DB_NAME` = the full database name from step 2
   - `DB_USER` = the database user from step 2
   - `DB_PASS` = the password you set for that user
3. Save.

### 4. Upload files
1. In VistaPanel → **File Manager** (or use FTP — creds in VistaPanel).
2. Open the `htdocs/` folder. **This is the only folder served to the web** — every file for the site must live in here.
3. Upload the **contents** of this project (not the project folder itself) into `htdocs/`. After upload, the structure inside `htdocs/` should be:
   ```
   htdocs/
   ├── index.php
   ├── menu.php
   ├── cart.php
   ├── checkout.php
   ├── order_success.php
   ├── config/db.php
   ├── admin/...
   └── assets/...
   ```

### 5. Visit your site
Open `https://mycafe.epizy.com` (or whatever subdomain you picked).

### Default admin login
- Username: `admin`
- Password: `admin123`

**Change this immediately** — `admin/login.php` currently stores and compares passwords in plain text, which is fine for a college demo but not for anything real. Recommended fix:

```php
// when creating an admin
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $hash);

// when checking login
$hash = ''; // fetch from DB
if (password_verify($password, $hash)) { /* logged in */ }
```

## Known issues / things to fix later
- **SQL injection:** `admin/manage_products.php`, `checkout.php`, and `admin/manage_orders.php` build queries with string interpolation. Switch to prepared statements (`$stmt = $conn->prepare(...)` with `?` placeholders) before going public.
- **Plaintext passwords:** see above.
- **No CSRF protection on admin forms.**
- **`config/db.php` was changed to use env vars.** The previous version is in git history. The first commit (`70b0fac`) leaked a local root password — there's nothing sensitive in it (XAMPP default), but it's a good reminder to use env vars going forward.

## License
College project — do whatever you want with it.
