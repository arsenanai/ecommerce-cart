# Manual QA Testing Guide

This document outlines the manual testing scenarios to verify the E-commerce Shopping Cart application, including recent refactoring and enhancements.

## 🛠 Prerequisites

1.  **Start Backend Server**:
    ```bash
    php artisan serve
    ```
    *(Runs at http://127.0.0.1:8000)*

2.  **Start Frontend Server**:
    ```bash
    npm run dev
    ```
    *(Runs at http://localhost:5173)*

3.  **Ensure Database is Seeded**:
    ```bash
    php artisan migrate:fresh --seed
    ```
    *Creates Admin (admin@example.com / password) and User (john@example.com / password).*

---

## 🧪 Test Scenarios

### 1. Authentication & Navigation

| Step | Action | Expected Result | Refactoring Check |
|------|--------|-----------------|-------------------|
| 1.1 | Go to `/register` | Registration form appears. | Labels are clear. |
| 1.2 | Register new user | Redirects to home/products. Balance is $100. | API uses camelCase `password_confirmation`. |
| 1.3 | Logout | Redirects to Login. | - |
| 1.4 | Login as Admin | Redirects to Admin Dashboard. | - |
| 1.5 | Check Navbar | "Admin" link visible only for Admin. | Icon buttons have `aria-label`. |

### 2. Product Management (Admin)

*Login as `admin@example.com`*

| Step | Action | Expected Result | Refactoring Check |
|------|--------|-----------------|-------------------|
| 2.1 | Go to Admin > Products | List of products appears. | `ProductController` standard inheritance. |
| 2.2 | Click "Create Product" | Form modal opens. | - |
| 2.3 | Create "Test Prod", Price 50, Stock 10 | Product added to list. | - |
| 2.4 | Edit "Test Prod" name to "Updated Prod" | Name updates in list. | `aria-label="Edit product"` on button. |
| 2.5 | Delete "Updated Prod" | Product removed from list. | `aria-label="Delete product"` on button. |

### 3. Shopping Cart & Stock Validation

*Login as `john@example.com` (User)*

| Step | Action | Expected Result | Refactoring Check |
|------|--------|-----------------|-------------------|
| 3.1 | Go to Product List | Products displayed grid style. | - |
| 3.2 | Find a product with Stock=10 (e.g. from seed) | - | - |
| 3.3 | Add 5 items to cart | "Item added" success message. | Cart badge updates. |
| 3.4 | Try to add 6 **more** of same item (Total 11) | **Error: "Insufficient stock"**. | **Stock Validation Logic Verified.** |
| 3.5 | Go to Cart Page | Shows item with Qty 5. | - |
| 3.6 | Update Qty to 11 | **Error: "Insufficient stock"**. | - |
| 3.7 | Update Qty to 2 | specific item total updates. | - |
| 3.8 | Remove item | Item disappears. | `aria-label="Remove item"` on button. |

### 4. Checkout & Orders

*Ensure Cart has items (Total < $100)*

| Step | Action | Expected Result | Refactoring Check |
|------|--------|-----------------|-------------------|
| 4.1 | Click "Pay" in Cart | "Order placed successfully". Redirects to Orders. | `OrderController` logs success. |
| 4.2 | Check `laravel.log` | Should see no errors. | Logging verification. |
| 4.3 | Add items to cart > $100 (User balance limit) | - | - |
| 4.4 | Click "Pay" | **Error: "Insufficient balance"**. | Exception caught & returned as JSON. |
| 4.5 | Check Order Details | Order shows correct items/prices. | `OrderRepo` query clean (no inline). |

### 5. Backend & Technical verifications

| Feature | How to Check | Verification |
|---------|--------------|--------------|
| **Logging** | Trigger an error (e.g. DB disconnect) or check logs after flows. | Check `storage/logs/laravel.log` for explicit `Log::error` entries if failures occurred. |
| **Translations** | Check email templates (e.g. via Mailtrap or `log` driver). | Subject line "Low Stock Alert" (from `lang/en.json`). Keys are plain English. |
| **Emails** | Trigger low stock (buy until stock < threshold). | Check `storage/logs/laravel.log`. Email content \u0026 Subject translated. |
| **Code Quality** | Run linters. | `npm run lint` (ESLint), `vendor/bin/pint` (PHP). |
| **i18n Keys** | Run collection script. | `npm run collect:i18n` -> updates `lang/en.json`, `resources/js/locales/en.json`. |

### 6. Accessibility Checks

| Component | Check |
|-----------|-------|
| **Navbar** | Cart icon button has `aria-label`. |
| **Cart Page** | Remove (trash) button has `aria-label`. |
| **Product Admin** | Edit/Delete icon buttons have `aria-label`. |

---

## 🐞 Reporting Issues

If any test fails, please log:
1.  The scenario step number.
2.  The error message displayed (frontend).
3.  Any relevant logs from `storage/logs/laravel.log`.
