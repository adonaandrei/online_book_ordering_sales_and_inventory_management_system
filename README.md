# Online Book Ordering, Sales and Inventory Management System

**2025 · Database design, SQL, and sales reporting**

A PHP and MySQL/MariaDB application that tracks book inventory, customer orders, deliveries, and returns. The sales report shows how many orders were placed and their total value for a selected period and payment method.

## Data model and diagrams

Designed a five-entity relational database for **Books, Customers, Employees, Orders, and Returns**.

[![Original entity-relationship diagram showing the bookstore's five entities and their relationships](docs/bookstore-erd.jpg)](docs/bookstore-erd.jpg)

The diagram above is from page 7 of the original project report. The SQL export contains the implemented table definitions and foreign keys. [MySQL schema and sample catalog](database/bookstore.sql) · [Order assignment query](frontend/assign_orders.php)

| Original diagram | Project report page |
| --- | --- |
| Entity-relationship diagram (ERD) | [7](docs/BSIT2-A_BOOKSTORE_ADONA.pdf#page=7) |
| Data flow diagram (DFD) | [5](docs/BSIT2-A_BOOKSTORE_ADONA.pdf#page=5) |
| Use case diagram | [6](docs/BSIT2-A_BOOKSTORE_ADONA.pdf#page=6) |
| Context diagram | [4](docs/BSIT2-A_BOOKSTORE_ADONA.pdf#page=4) |
| System schematic | [8](docs/BSIT2-A_BOOKSTORE_ADONA.pdf#page=8) |

## SQL and reporting

- **SQL and data validation.** Implemented catalog CRUD, joins for order and return views, a parameterized subquery to exclude orders with existing return requests, and stock validation before creating an order. These features support customer, staff, delivery rider, and administrator workflows. [Catalog management](frontend/admin_manage_books.php) · [CRUD handlers](backend/book_manipulation.php) · [Order status query](frontend/order_status.php) · [Order validation](backend/process_order.php)
- **Sales reporting.** Built a PHP JSON API that filters orders by date range and optional payment method. It returns the order count, the sum of matching order amounts, and the underlying order records. [Sales report page](frontend/sales_report.php) · [JSON endpoint](backend/get_sales_data.php)

## Run locally with XAMPP

1. Copy or clone the project into XAMPP's `htdocs` directory as `bookstore`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. For a fresh installation, open [phpMyAdmin](http://localhost/phpmyadmin/), create a database named `bookstore`, select it, and import [database/bookstore.sql](database/bookstore.sql). If you already have a working bookstore database, keep using it.
4. If your database settings differ from the local XAMPP defaults, update [backend/config.php](backend/config.php). The defaults are host `localhost`, user `root`, an empty password, and database `bookstore`.
5. Open [http://localhost/bookstore/](http://localhost/bookstore/). Choose **Register here** to create a customer account, then sign in as a customer.

The SQL export creates the tables and adds sample books. Staff and delivery riders need employee accounts, which can be created from the admin dashboard's **Create Employee** page. The current admin dashboard is accessed directly at `frontend/admin_home.php` and has no admin sign-in. Use this setup locally.

To show a merchant GCash QR code at checkout, place your own image at `frontend/images/gcash.jpg`. The page shows a setup notice until the image is present.

## Project layout

| Path | Contents |
| --- | --- |
| `index.php` | Sends visitors from the project root to the login page |
| `frontend/` | Login, registration, and pages for customers, staff, riders, and administrators |
| `frontend/css/` and `frontend/images/` | Styles and images |
| `backend/` | Form handlers, application actions, and database configuration |
| `database/bookstore.sql` | Database schema and sample book catalog |
| `docs/` | [Project report](docs/BSIT2-A_BOOKSTORE_ADONA.pdf) |
