# ONLINE BOOK ORDERING, SALES AND INVENTORY MANAGEMENT SYSTEM

A PHP and MySQL bookstore application for managing a book catalog, customer orders, returns, sales reporting, and staff/rider workflows.

## Requirements

- XAMPP with Apache, MySQL/MariaDB, and PHP
- A web browser

## Local setup

1. Copy or clone the project into XAMPP's `htdocs` directory.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. In phpMyAdmin, create a database named `bookstore` and import [`bookstore.sql`](./bookstore.sql).
4. If your local MySQL settings differ from the defaults, update the connection values in [`backend/config.php`](./backend/config.php).
5. Open `http://localhost/bookstore/frontend/login.html`.
6. Register a customer from the registration page to create a customer account.

The SQL file creates the application tables and adds the sample book catalog. It intentionally does not include customer or employee accounts, orders, returns, password hashes, or personal account data.

The merchant GCash QR image is intentionally excluded from Git. Add your own `frontend/images/gcash.jpg` locally; the payment page displays a setup notice when that file is absent.

## Project layout

- `backend/` — database connection and request handlers
- `frontend/` — login, registration, and customer/staff/rider/admin pages
- `frontend/images/` — application images
- `bookstore.sql` — database schema and sample book catalog
