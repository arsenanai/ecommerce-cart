# E-commerce Shopping Cart

A full-stack e-commerce shopping cart application built with Laravel REST API and Vue 3 SPA.

## Features

- User authentication (register/login)
- Product catalog browsing
- Shopping cart management
- Balance-based checkout
- Order history
- Admin dashboard with stats
- Admin product management (CRUD)
- Configurable low stock threshold
- Low stock email notifications
- Daily sales report emails
- Dark mode support
- Mobile responsive
- i18n support (English, German)

## Tech Stack

**Backend:**
- Laravel 12
- PHP 8.3
- MySQL
- Laravel Sanctum (API authentication)
- Queue/Jobs for emails
- Scheduled tasks

**Frontend:**
- Vue 3 (Composition API)
- TypeScript
- Pinia (state management)
- Vue Router
- vue-i18n (internationalization)
- Tailwind CSS 4
- Heroicons
- Axios

## Installation

### Prerequisites
- PHP 8.3+
- Composer
- Node.js 18+
- MySQL

### Setup

1. **Clone and install dependencies:**
```bash
composer install
npm install
```

2. **Environment configuration:**
```bash
cp .env.example .env
php artisan key:generate
```

3. **Configure database in `.env`:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce_cart
DB_USERNAME=root
DB_PASSWORD=
```

4. **Create database:**
```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS ecommerce_cart"
```

5. **Run migrations and seeders:**
```bash
php artisan migrate:fresh --seed
```

6. **Build frontend:**
```bash
npm run build
```

## Development

Run the development servers:

```bash
# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Queue worker
php artisan queue:listen

# Terminal 3: Vite dev server
npm run dev
```

Or use the combined command:
```bash
composer dev
```

## Default Credentials

**Admin:**
- Email: admin@example.com
- Password: password

**Test User:**
- Email: john@example.com
- Password: password
- Balance: $100.00

## API Endpoints

### Public
- `POST /api/auth/register` - Register new user
- `POST /api/auth/login` - Login
- `GET /api/products` - List products
- `GET /api/products/{id}` - Get product

### Authenticated
- `POST /api/auth/logout` - Logout
- `GET /api/auth/user` - Get current user
- `GET /api/cart` - Get cart
- `POST /api/cart` - Add to cart
- `PUT /api/cart/{itemId}` - Update cart item
- `DELETE /api/cart/{itemId}` - Remove from cart
- `POST /api/checkout` - Checkout
- `GET /api/orders` - List orders
- `GET /api/orders/{id}` - Get order

### Admin
- `GET /api/admin/dashboard` - Dashboard stats
- `GET /api/admin/products` - List all products
- `POST /api/admin/products` - Create product
- `PUT /api/admin/products/{id}` - Update product
- `DELETE /api/admin/products/{id}` - Delete product
- `GET /api/admin/settings` - List settings
- `PUT /api/admin/settings/{key}` - Update setting

## Scheduled Tasks

The application includes a scheduled job that runs daily at 23:00 to send sales reports:

```bash
# Test the scheduler
php artisan schedule:test

# Run scheduler in production
php artisan schedule:work
```

## Testing

Tests will be added in Phase 6 after QA.

## Documentation

See `docs/` folder for:
- `diary.md` - Implementation diary
- `implementation plan.md` - Project plan
- `task.txt` - Original task requirements
- `plan.txt` - Development workflow

## License

MIT
