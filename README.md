# Car Lease Management System

A Laravel-based RESTful API for managing vehicle leasing operations.

## Features

- 🚗 Vehicle Management (CRUD)
- 💼 Lease Offers & Quotes
- 📝 Contract Management
- 🔐 Role-Based Access (Admin, Sales, Customer)
- 🔑 API Authentication (Sanctum)

## Tech Stack

- Laravel 12.x | PHP 8.2+ | MySQL | Redis | Sanctum

## Quick Start

```bash
# 1. Install dependencies
composer install
npm install

# 2. Setup environment
copy .env.example .env
php artisan key:generate

# 3. Configure database in .env
DB_DATABASE=car_lease_task
DB_USERNAME=root
DB_PASSWORD=your_password

# 4. Run migrations and seed
php artisan migrate --seed

# 5. Start server
php artisan serve
```

Visit: `http://localhost:8000`

## Seeder Data

Default test accounts created:

| Role     | Email                 | Password |
|----------|-----------------------|----------|
| Admin    | admin@example.com     | password |
| Sales    | sales@example.com     | password |
| Customer | (5 auto-generated)    | password |

**Sample Data**: 1 Admin, 1 Sales, 5 Customers, 15 Vehicles, 15-30 Lease Offers

```bash
# Reset and reseed database
php artisan migrate:fresh --seed
```

## API Documentation

See [API_DOCUMENTATION.md](API_DOCUMENTATION.md) for complete endpoint details.

**Base URL**: `http://localhost:8000/api`

## User Roles

- **Admin**: Full system access, manage vehicles
- **Sales**: Create/view offers and vehicles
- **Customer**: View offers, create quotes

## Development

```bash
# Run tests
php artisan test

# Clear cache
php artisan optimize:clear

# Code style
./vendor/bin/pint

## License

MIT License
