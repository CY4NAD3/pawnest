# PawNest: An Online Pet Shop and Marketplace

PawNest is a PHP and MySQL web application for buying and selling pets and pet supplies.
Customers shop and order, sellers list items, an admin manages the marketplace and riders deliver.
Course project for CSC 3215 Web Technologies, AIUB (Group 6, Section BB).

## Features

- Shop, Dogs, Cats and Supplies pages with filters, search, sorting and pagination (AJAX)
- Guest and customer cart, checkout with home delivery or shop pickup, order history
- Registration, login by role and password reset
- Seller dashboard with product listings and image upload
- Admin dashboard for listings, users, categories, orders and rider assignment
- Rider pages: My Deliveries, Delivered and Profile

## Built with

HTML, CSS, JavaScript (`fetch`), PHP with `mysqli`, and MySQL/MariaDB.

## Run locally (XAMPP)

1. Clone the repository into `htdocs` as `pawnest` (Linux: `/opt/lampp/htdocs/pawnest`, Windows: `C:\xampp\htdocs\pawnest`).
2. Start Apache and MySQL. PHP 8.2 or newer is required (`mysqli::execute_query`).
3. Import `final/pawnest.sql` in phpMyAdmin. **This drops and recreates the project tables.**
4. The database settings are in `final/db.php` and `final/config.php` (defaults: user `root`, empty password).
5. Open <http://localhost/pawnest/final/>. Login page: <http://localhost/pawnest/final/login.php>.

## Demo accounts

Password for all: `PawNest123`. Select the matching role on the login page.

| Role | Email |
|---|---|
| Admin | admin@pawnest.com |
| Seller | tanvir@example.com |
| Customer | ayesha@example.com |
| Rider | sakib@email.com |

## Structure

```text
final/
├── index.php             Front controller: page and AJAX routes
├── api.php               JSON API entry point
├── controllers/          Shop, Cart, Admin and Rider controllers
├── models/               Database queries and validation
├── views/                Page templates
├── login.php, register.php, forgotPassword.php   Account pages
├── sellerDashboard.php   Seller dashboard (standalone page)
├── css/  js/             Styles and browser scripts
├── PawNest_Assets/       Logos, icons and images
├── uploads/              Seller product images
└── pawnest.sql           Schema and sample data
```

The `mid/` folder holds the front-end-only midterm prototype.

## Database

`users`, `categories`, `products`, `cart_items`, `orders`, `order_items`, `password_resets`

## Team

| Member | Role |
|---|---|
| Md. Azraful Alam | Group Leader: Shop, Dogs, Cats, Supplies, Rider pages, seller logout |
| Imtiaze Hossain Nahin | Member |
| Sumaiya Binte Kamal | Member |
| Chayon Kumar Roy | Member |

## Known limitations

- The password reset does not verify that the person owns the email address. Do not deploy publicly until this is fixed.
- Payment is not online.
- Demo accounts must be removed or changed before any real use.

## License

MIT. See [LICENSE](./LICENSE).
