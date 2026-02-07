E-commerce Shopping Cart - Final Implementation Plan
Browse products, add to cart, pay with user balance. Low stock notifications + daily sales reports.

Database Schema
Table	Key Columns
users	+ role (user/admin), + balance decimal (default: 100.00)
products	name, description, price (decimal), stock_quantity (int), is_active
carts	user_id
cart_items	cart_id, product_id, quantity
orders	user_id, status (pending/completed/cancelled), total_amount
order_items	order_id, product_id, quantity, unit_price
settings	key, value (low_stock_threshold)
Environment Variables (
.env.example
)
env
# Admin seeding
ADMIN_NAME=Admin
ADMIN_EMAIL=admin@example.com
ADMIN_PASSWORD=password
# Feature toggles
APP_DEBUG=true
# E2E Testing
E2E_BROWSERS=chrome
E2E_DEVICES=desktop
E2E_INTERACTION_SPEED=fast
Backend Structure
app/
├── Enums/          # UserRole, OrderStatus
├── Http/Controllers/  # Auth, Product, Cart, Order, Admin/*
├── Http/Requests/  # Validation
├── Http/Resources/ # JSON (camelCase)
├── Jobs/           # LowStockJob, DailySalesJob
├── Mail/           # LowStockMail, DailySalesMail
├── Models/         # User, Product, Cart, CartItem, Order, OrderItem, Setting
├── Repos/          # ProductRepo, CartRepo, OrderRepo, SettingRepo
└── Services/       # CartService, OrderService, ProductService
API Routes:

Public: GET /products, POST /auth/register, POST /auth/login
Auth: cart, checkout, orders, user profile
Admin: products CRUD, settings, dashboard
Frontend Structure
resources/js/
├── components/     # Navbar, ProductCard, CartItem, Toast
├── layouts/        # AppLayout
├── pages/          # Home, Products, Cart, Login, Register, Orders, Admin/*
├── stores/         # auth, cart, products (Pinia)
├── services/       # api.ts
├── types/          # interfaces
├── locales/        # en.json, de.json
└── router/         # index.ts
i18n: Plain English keys, collector script, EN + DE languages

UI/UX: Dark mode, mobile-first (iPhone SE), accessibility, test IDs

Checkout Flow
User clicks "Pay" → validate balance ≥ total, stock available
Deduct balance, decrement stock, create order
Clear cart, dispatch LowStockJob if threshold crossed
Seeders
AdminSeeder: Create admin from ADMIN_* env vars
ProductSeeder: 5 products, prices ~$10-30 each
UserSeeder: Test user with $100 balance (can buy 3+ items)
SettingSeeder: low_stock_threshold = 5
Workflow (per 
docs/plan.txt
)
Implementation → 2. Your QA → 3. i18n → 4. E2E → 5. Curl tests → 6. Swagger → 7. Unit/Feature → 8. Types → 9. Lint → 10. CI/CD → 11. Docs