# PawNest

PawNest is a PHP and MySQL marketplace for pets and pet supplies. The application source is in [`final/`](./final/); it includes a product catalog, shopping cart and order flow, seller listings, an admin dashboard, and rider delivery pages.

## Repository folders

- [`mid/`](./mid/) contains the midterm, front-end-only prototype with dummy data. See its [README](./mid/README.md) for pages, features, and setup details.
- [`final/`](./final/) contains the final PHP/MySQL application documented below.

## Features

- Browse pets and supplies by category, price, age, and search term.
- Use a guest or customer cart and place orders with home delivery or shop pickup.
- Submit seller listings for admin approval.
- Manage listings, users, categories, orders, and rider assignments through the admin dashboard.
- View assigned deliveries, update delivery status, and manage a rider profile.
- Upload product images from the seller dashboard.

## Requirements

- Apache, PHP 8.0 or later, and MySQL/MariaDB.
- PHP `mysqli` support.
- XAMPP/LAMPP includes the services and PHP extensions used by this project.

## Run locally with LAMPP on Linux

1. Place the repository under the XAMPP document root so the app is at `/opt/lampp/htdocs/pawnest/final`.
2. Start Apache and MySQL:

   ```bash
   sudo /opt/lampp/lampp start
   ```

3. Import the sample database using phpMyAdmin, or from the repository root run:

   ```bash
   /opt/lampp/bin/mysql -u root < final/pawnest.sql
   ```

   **Warning:** `pawnest.sql` drops and recreates the project tables. Importing it again will erase existing data in those tables.

4. Check the connection settings in [`final/db.php`](./final/db.php). The defaults are database `pawnest`, user `root`, and an empty password. Update them if your local MySQL credentials differ.
5. Open the application:

   - Store: <http://localhost/pawnest/final/>
   - Login: <http://localhost/pawnest/final/login.php>

## Demo accounts

The sample accounts in `final/pawnest.sql` all use the password **`PawNest123`**.

| Role | Email |
|---|---|
| Admin | `admin@pawnest.com` |
| Seller | `tanvir@example.com` |
| Customer | `ayesha@example.com` |
| Rider | `sakib@email.com` |

These are demo credentials only. Change or remove them before deploying the application anywhere public.

## Final application layout

```text
final/
├── controllers/       Request handlers for shop, cart, admin, and rider pages
├── models/            MySQL-backed product, cart, user, category, and order logic
├── views/             Page templates
├── css/               Page styles
├── js/                Browser-side interactions
├── PawNest_Assets/    Images, icons, and logos
├── db.php             MySQL connection
├── helpers.php        Sessions, CSRF, rendering, and shared helpers
├── index.php          Front controller and page routes
├── login.php          Login form
├── sellerDashboard.php Seller dashboard
└── pawnest.sql        Database schema and sample data
```

The database contains users, categories, products, cart items, orders, order items, and password reset records.

## Troubleshooting

- Confirm Apache and MySQL are running in the LAMPP manager or with `/opt/lampp/lampp status`.
- If the app returns HTTP 500, inspect `/opt/lampp/logs/php_error_log`.
- If the app reports that the `pawnest` database is missing, import `final/pawnest.sql` and confirm the credentials in `final/db.php`.
- Linux paths are case-sensitive; use the exact filename casing shown in the project.

## PHP syntax check

From the repository root:

```bash
find final -type f -name '*.php' -print0 | xargs -0 -n1 /opt/lampp/bin/php -l
```
