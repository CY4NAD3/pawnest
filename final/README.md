# PawNest (final term version)

PawNest is a pet shop website: customers buy pets and supplies, sellers list them, an admin approves listings and assigns riders, and riders deliver.
This version is written in plain PHP with the **MVC** pattern, a **MySQL** database (mysqli), and **AJAX with JSON** between the pages and `api.php`.

## How to run (XAMPP)

1. Copy this folder to `htdocs/pawnest` (so the path is `/opt/lampp/htdocs/pawnest` on Linux, `C:\xampp\htdocs\pawnest` on Windows).
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`, go to the **SQL** tab, and paste or import `database/pawnest.sql`. It creates the `pawnest` database, the tables and sample data. You can run it again at any time to reset the data.
4. Open `http://localhost/pawnest/`. Never double-click the files: they must be opened through `localhost`.

If `db.php` needs a different MySQL user or password, change it there. It is the only place. (`execute_query` needs PHP 8.2 or newer, which current XAMPP includes.)

## Demo accounts (all use the password `PawNest123`)

| Role | Email | Lands on |
|---|---|---|
| Admin | admin@pawnest.com | admin dashboard |
| Seller | tanvir@example.com, pethouse@example.com | seller dashboard |
| Customer | ayesha@example.com, nusrat@example.com | home page |
| Rider | sakib@email.com, rafi@example.com | rider deliveries |

Delete these accounts (or change the password) before the site is put on a real server.

## Folder structure (same idea as the Week 8 and Week 9 MVC notes)

```
pawnest/
├── index.php            front controller for PAGES (the $routes table: GET reads, POST changes)
├── api.php              front controller for the JSON API (prints data only)
├── db.php               the one mysqli connection file (same template as DBBasic `config.php`)
├── helpers.php          e(), url(), render(), CSRF token, role guards, JSON helpers, safe image upload
├── controllers/         thin: read the request, ask the model, choose the view
│   ├── ShopController.php    home, shop, dogs, cats, supplies + products API
│   ├── AuthController.php    login, register, logout, forgot / reset password
│   ├── CartController.php    cart, checkout, my orders + cart API
│   ├── SellerController.php  seller dashboard + listings / orders API
│   ├── AdminController.php   admin dashboard + admin API
│   └── RiderController.php   rider pages + deliveries / profile API
├── models/              data and rules: all SQL is here, nothing is printed
│   ├── User.php  Category.php  Product.php  Cart.php  GuestCart.php  Order.php
├── views/               HTML only (escaped with e()), one file per page + partials/
├── js/                  api.js (shared AJAX helper) + one file per page
├── css/                 your original CSS files (a few lines added at the end of some)
├── database/pawnest.sql schema + sample data
├── uploads/             seller pictures (PHP files can never run here: .htaccess)
├── PawNest_Assets/  PawNest_Design/
```

## What changed from the mid project

| Mid (HTML + JS only) | Final |
|---|---|
| `*.html` pages | `index.php?action=...` pages built by controllers and views |
| Products written inside the HTML / JS arrays | `products` table. The shop asks `api.php?action=products` (AJAX, JSON) with the filters; MySQL filters, sorts and pages |
| Cart in `localStorage` | `cart_items` table for a customer, the session for a guest (login is needed only at checkout). The cart stores only product id and quantity; **prices always come from the database** |
| Fake login (password `PawNest123` written in the JS) | Real login: `password_hash` / `password_verify`, session, role from the database, 3 wrong tries lock the form for 1 minute |
| Role chosen on the login page | The role is read from the database (nobody can pick "admin"). Register offers customer or seller only |
| Seller / admin / rider data in JS arrays | Loaded and saved through the JSON API |
| Seller picked the listing status | New and edited listings are always `pending`. Only the admin approves |
| Forgot password changed nothing | Reset link with a random token (stored hashed, valid 30 minutes) |

New pages: checkout and "My orders" (the mid cart had no checkout), and the reset-password page.

## How it matches the notes

| Week | Where you can show it |
|---|---|
| 8 PHP + MVC | `models/`, `controllers/`, `views/`, `index.php` router, `require_once __DIR__`, typed methods, `<?= ?>` in views |
| 9 Forms and validation | register / login / checkout / reset: clean, required, `preg_match`, `filter_var`, whitelist (`in_array`), sticky form, errors beside fields, Post / Redirect / Get, `$_FILES` upload checks |
| 10 Sessions and cookies | login session, `session_regenerate_id(true)` at login, guard at the top of every protected page (`needRole`), logout = `session_unset` + `session_destroy`, cookie flags HttpOnly + SameSite |
| 11 MySQL | mysqli `$conn` in `db.php`, prepared statements (`execute_query`) for every query with input, `affected_rows`, `insert_id`, models hold all SQL |
| 12 AJAX + JSON | `fetch` with `async` / `await`, `response.ok` / status checks, `json_encode`, `php://input`, `header('Content-Type: application/json')`, DOM built with `createElement` + `textContent`, live email check on register |
| 13 Security + API | prepared statements, `htmlspecialchars` on output, CSRF token (forms and AJAX header), SameSite cookie, `password_hash`, 401 / 403 / 400 / 404 / 405 / 201 status codes, authorisation checks (a seller can only change his own listing, a rider only his own orders), one message for wrong email or password, `display_errors` off, errors only in the log |

## Things used that are NOT in your notes (keep this list for the viva)

1. SQL `JOIN`, plus `GROUP_CONCAT`, `SUM`, `COUNT`: the ER diagram has related tables, so one query reads from several.
2. mysqli transaction (`begin_transaction`, `commit`, `rollback`) in `Order::create`: an order is saved completely or not at all.
3. `FormData` in `seller.js`: sends the listing text and the picture together.
4. `encodeURIComponent` when building the URL for the shop filters.
5. `hash('sha256', ...)` for the reset token (`random_bytes` and `hash_equals` are in the Week 13 slides).
6. `session_set_cookie_params` (the cookie flags are in Week 13, this is the session version).
7. Small: `.htaccess` in `uploads/`, `setTimeout` to wait while typing in the search box, the CSRF token in the `X-CSRF-Token` header.

## Changes to make in the ER diagram

`users`: add `gender`, `status`, `delivery_area`, `vehicle`. `categories`: add `type` (pet / supply). `products`: age is stored as `age_months`, `type` is read from the category, status also has `removed`. `orders`: add `delivery_type`, `delivery_address`, `rider_id`, `delivered_at`, more statuses. New table `password_resets`.

## Sessions, cookies, AJAX and JSON in the Admin and Cart sections

| Topic | Admin | Cart |
|---|---|---|
| Session | `admin_last_active`: logged out after 15 idle minutes. `admin_last_visit`: the text in the top bar | `guest_cart`: a visitor's cart, moved to `cart_items` after login. `cart_notice`: a message shown once |
| Cookie | `pn_admin_tab`: the last open tab (30 days, written in JS, read in PHP). `pn_admin_visit`: time of the last visit | `pn_delivery`: the last delivery type, chosen again at the next checkout (30 days) |
| AJAX + JSON | `admin-data` and all `admin-...` calls | `cart`, `cart-count`, `cart-add`, `cart-update`, `cart-remove`, `checkout` |
| Database | `User`, `Product`, `Category`, `Order` models | `Cart`, `GuestCart` (prices and stock), `Order::create` (transaction) |

Cookies never hold a price, a role or a password, and their values are checked against a list or a pattern before use.

## Known gaps (not done yet)

- E-mail is not sent. In "demo mode" the reset link is shown on the page. A real server would e-mail it.
- Riders and admins cannot sign up: they are created in the database (or add an "Add rider" form to the admin page).
- If one order has items from two sellers, "Mark ready" by either seller marks the whole order.
- Only the rider has a profile page. Customer and seller profile, profile picture, delete account, ratings and customer order cancel are not built.
- The login lock is stored in the session (clearing cookies resets it). A real site would store it in the database.
- Payment is cash on delivery only. Set `"secure" => true` in `helpers.php` when the site uses HTTPS.

## Old mid files to delete from the repo

`index.html shop.html dogs.html cats.html supplies.html cart.html Login.html register.html forgotPassword.html sellerDashboard.html admin.html rider.html rider-delivered.html rider-profile.html`, the old files in `js/` that are not listed above (`script.js`, `sellerDashboard.js`), `README-INTEGRATION.txt`, `SHOP-JS-INTEGRATION.txt`.
