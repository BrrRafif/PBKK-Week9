# PasakRimba – Sewa Alat Camping & Pendakian

A web application for renting camping and hiking equipment, built with **CodeIgniter 4**. The storefront uses Bootstrap 5, and the admin panel uses the **SB Admin 2** template (Bootstrap 4). Customers browse the catalog, check availability for specific dates, build a cart, place a rental order, and upload proof of payment. The admin manages equipment, verifies payments, and updates rental status.

## Features

| Role | Features |
|---|---|
| Guest | Catalog with search and category filter, availability check by date range, item details |
| Customer (penyewa) | Register and log in, cart (session-based), checkout with date range, upload payment proof (JPG/PNG/PDF, max 2 MB), order history, cancel before payment |
| Admin | Dashboard (equipment count, active rentals, pending verifications, revenue), manage equipment with photos, view and verify orders, change order status |

Key logic:
- **Date-based stock.** Available units = total stock minus units already booked on overlapping dates by active orders.
- **Race-safe checkout.** Equipment rows are locked (`SELECT … FOR UPDATE`) inside a database transaction while an order is created, so two customers cannot book the same last unit.
- **Snapshot prices.** Each order item stores the daily price at the time of booking.
- **Maximum rental length** and **maximum quantity per item** are set in `app/Config/PasakRimba.php`.

## Requirements

- PHP 8.1 or newer, with the `intl` and `mbstring` extensions enabled
- Composer
- MySQL / MariaDB (for example via XAMPP)

## Installation

This project is delivered as an overlay on a fresh CodeIgniter 4 application.

**1. Create the CodeIgniter 4 base.** In an empty folder:

```
composer create-project codeigniter4/appstarter pasakrimba
cd pasakrimba
```

**2. Copy the PasakRimba files.** Extract `pasakrimba.zip` and copy its `app/`, `public/` folders into the project, overwriting when asked. Keep the rest of the framework files as they are.

**3. Configure the environment.** Copy `env` to `.env` and set:

```
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'

database.default.hostname = localhost
database.default.database = db_pasakrimba
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

**4. Create the database, tables, and sample data.**

```
php spark db:create db_pasakrimba
php spark migrate
php spark db:seed DataAwalSeeder
```

**5. Run the application.**

```
php spark serve
```

Open http://localhost:8080. If port 8080 is busy, use `php spark serve --port 8081` and update `app.baseURL` to match.

## Background photo

The mountain background is loaded by hotlink, so the app stays light. To set it, open `app/Config/PasakRimba.php` and put a direct image address in `$bgGunung`, for example:

```php
public string $bgGunung = 'https://images.unsplash.com/photo-XXXXXXXX?w=1920&q=80';
```

Leave it empty to use the built-in green gradient. Photos from Unsplash are free to use under the Unsplash License.

## Sample accounts

| Role | Email | Password |
|---|---|---|
| Admin | admin@pasakrimba.test | admin123 |
| Customer | budi@pasakrimba.test | penyewa123 |

## Quick test scenarios

1. Log in as the customer, open the catalog, and set a date range. Add a tent to the cart.
2. Open the cart, go to checkout, and enter dates. Place the order.
3. On the order page, upload a JPG as payment proof. The status changes to "Menunggu verifikasi".
4. Log in as admin, open **Pesanan**, and set the order to "Verifikasi & mulai sewa".
5. Go back to the catalog with the same dates: the stock shown is reduced.
6. Try to order more units than are available for the same dates: the order is rejected.

## Project structure

| Part | Location |
|---|---|
| Routes | `app/Config/Routes.php` |
| Settings (rental limits, background, bank account) | `app/Config/PasakRimba.php` |
| Access filter | `app/Filters/AuthFilter.php` |
| Controllers | `app/Controllers/` (`Home`, `Auth`, `Keranjang`, `Sewa`) and `Admin/` |
| Models | `app/Models/` (availability logic in `AlatModel::ketersediaan()`) |
| Views | `app/Views/` (storefront layout in `layout/main.php`, SB Admin 2 admin layout in `layout/admin.php`) |
| Migrations and seeder | `app/Database/` |
| Theme colors | `public/css/pasakrimba.css` (all colors in `:root`; the admin section recolors SB Admin 2) |
| Uploads | `public/uploads/alat/` (equipment photos), `public/uploads/bukti/` (payment proof) |

## Notes

- Equipment codes (`kode`) must be unique and are stored in uppercase.
- Equipment that has ever been rented cannot be deleted; set its stock to 0 instead.
- Orders can be cancelled by the customer only before payment, and admins can change status only while an order is not yet completed or cancelled.
