# DesaPreneur

A web platform that showcases village micro-businesses (UMKM) and their products, so buyers can discover local sellers by category, village (desa), or district (kecamatan).

## Features

**Visitors**
- Browse products by category and UMKMs by village
- Search for products and stores
- View UMKM store pages and product details
- Product recommendations section

**Registered users**
- Like products (likes are counted per product)
- Personal dashboard with the same browsing tools

**UMKM managers (Pengurus)**
- Register a new UMKM with dependent district → village selection
- Manage the store profile and upload products with multiple images
- Statistics page with charts (Chart.js)

**Admin**
- Review UMKM registrations: approve, reject, or delete
- Manage master data for districts and villages

**Security**
- Authentication with Laravel Jetstream, including optional two-factor authentication
- Role-based access with custom middleware (Admin, Pengurus, User)

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 12, PHP 8.2 |
| Auth | Laravel Jetstream, Sanctum |
| Frontend | Blade, Livewire 3, Tailwind CSS, DaisyUI, Chart.js, SweetAlert2 |
| Database | SQLite (MySQL also works) |
| Build | Vite |

## Getting Started

```bash
git clone https://github.com/ilmi2809/DesaPreneur.git
cd DesaPreneur
composer install
npm install
cp .env.example .env
php artisan key:generate
```

The app uses SQLite by default. Create the empty database file, then set up the tables and sample data:

```bash
php -r "touch('database/database.sqlite');"
php artisan migrate --seed
php artisan storage:link
npm run dev
php artisan serve
```

Open http://127.0.0.1:8000.

The seeders create sample districts, villages, categories, UMKMs, products, and an admin account (`admin@123.su`). Seeded accounts get random passwords; the admin and `yuwandi@gmail.com` passwords are printed in the terminal when you run the seeders.

## Author

**Ilmi Syahbana Hasanudin**: [GitHub](https://github.com/ilmi2809)
