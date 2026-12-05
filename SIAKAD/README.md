# SIAKAD FTEIC – CodeIgniter 4 + SB Admin 2

An academic information system with all data scoped by FTEIC department.

## Features

| Role | Features |
|---|---|
| All | Login, role-based dashboard, profile, photo upload (JPG/PNG, max 2 MB), change password, single-file color theme (`public/css/siakad.css`) |
| Admin | Manage students (auto-generated NRP), lecturers (auto-generated NIDN), and courses with schedules; filter by department; login accounts are created automatically |
| Lecturer | View assigned courses, enter grades (automatically converted to letter grades), update email and phone number |
| Student | Course registration / KRS (own department only, max 24 credits, no schedule clashes), course transcript and GPA |

## Requirements

- PHP 8.1 or newer (PHP 8.0 also works, with CodeIgniter 4.4) with the `intl` and `mbstring` extensions enabled
- Composer
- MySQL / MariaDB (e.g. via XAMPP)
- Internet connection (SB Admin 2 and DataTables are loaded from a CDN)

## Installation

**1. Install dependencies.** In the project folder, run:

```
composer install
```

**2. Create the database.** Start MySQL, then run:

```
php spark db:create db_siakad
```

**3. Create the tables and sample data.**

```
php spark migrate
php spark db:seed DataAwalSeeder
```

**4. Run the app.**

```
php spark serve
```

Open http://localhost:8080. If port 8080 is already in use, run `php spark serve --port 8081` and change `app.baseURL` accordingly.