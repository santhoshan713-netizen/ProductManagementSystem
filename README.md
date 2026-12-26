# Product Management System

A Laravel 11 application to manage products, with image upload and role-based access.

## Features

- Login and registration (Laravel Breeze)
- Create, view, edit and delete products
- Image upload with validation (JPG, PNG or WEBP, up to 2 MB)
- Old images are removed when a product is updated or deleted
- Admin, Editor and Viewer roles (Spatie Laravel-Permission)

## Built with

Laravel 11, Blade, Tailwind CSS, MySQL

## Setup

Requires PHP 8.2 or later, Composer, Node.js and MySQL.

```bash
composer install
npm install
npm run build
cp .env.example .env
php artisan key:generate
```

Set the database in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=product_system
DB_USERNAME=root
DB_PASSWORD=
```

Then run:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Open http://127.0.0.1:8000

You can also import `database/product_system.sql` instead of running `migrate --seed`.

## Test accounts

The password for all accounts is `password`. Use them for local testing only.

| Role | Email | Create | Read | Update | Delete |
|---|---|---|---|---|---|
| Admin | admin@example.com | Yes | Yes | Yes | Yes |
| Editor | editor@example.com | Yes | Yes | Yes | No |
| Viewer | viewer@example.com | No | Yes | No | No |

New users who register get the Viewer role.

## Note

Composer blocks Laravel 11 because of known security advisories. This project allows it in `composer.json` because the assignment requires Laravel 11. Do not deploy it to a public server.