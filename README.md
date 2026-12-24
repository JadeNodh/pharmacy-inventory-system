# Pharmacy & Inventory Control System

A Laravel web app for a pharmacy to track its medicines and stock, and see what is expiring or running low.

![Medicines](docs/medicines.png)

## Features

- Staff login
- Add, edit and delete medicines and inventory items
- Reports, ready to print:
  - All medicines
  - Expired medicines, and those expiring in the next 30 days
  - Low stock: medicines with fewer than 10 left, and items at or below their reorder level
  - Inventory stock
  - Search by name, batch number or item code
- Checks on every form, such as no negative stock and no repeated item codes

![Low stock report](docs/low-stock.png)

## Run it

You need PHP 8.2 or newer and Composer.

```
composer setup
php artisan db:seed
php artisan serve
```

Open http://localhost:8000 and log in as `staff@pharmacy.test` with the password `demo-pharmacy`. The demo data is made up.

For real use, skip `db:seed` and add your own account with `php artisan staff:add`.

**Database:** it uses SQLite, which needs no setup. To use MySQL, create an empty database, copy `.env.example` to `.env`, fill in the `DB_` lines, then run `composer setup`.

## Tests

```
php artisan test
```

## Built with

Laravel 12, Bootstrap 5, and SQLite or MySQL.

## Author

Pasindu Janodh
