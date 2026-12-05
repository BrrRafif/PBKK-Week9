# PasakRimba – Sewa Alat Camping & Pendakian

A web application for renting camping and hiking equipment, customers browse the catalog, check availability for specific dates, build a cart, place a rental order, and upload proof of payment. The admin manages equipment, verifies payments, and updates rental status.

## Features

| Role | Features |
|---|---|
| Guest | Catalog with search and category filter, availability check by date range, item details |
| Customer (penyewa) | Register and log in, cart (session-based), checkout with date range, upload payment proof (JPG/PNG/PDF, max 2 MB), order history, cancel before payment |
| Admin | Dashboard (equipment count, active rentals, pending verifications, revenue), manage equipment with photos, view and verify orders, change order status |

## Requirements

- PHP 8.1 or newer, with the `intl` and `mbstring` extensions enabled
- Composer
- MySQL

## Installation

**1. Create the CodeIgniter 4 base.** In an empty folder:

```
composer create-project codeigniter4/appstarter pasakrimba
cd pasakrimba
```

**2. Create the database, tables, and sample data.**

```
php spark db:create db_pasakrimba
php spark migrate
php spark db:seed DataAwalSeeder
```

**3. Run the application.**

```
php spark serve --port 8081
```