# SmartBite - Advanced Food Ordering & Delivery System

**Made by:**
Akansh Pandey – 2401830006
Aditya Chouhan – 2401830001
Mayank Rawat – 2401830005
Kiruthika – 2401830004
Kritika Gupta
Hrishit Kaushal – 2501722016

---

## Project Overview

SmartBite is a DBMS capstone-ready food ordering web application built with **Core PHP, MySQL, Bootstrap 5, HTML5, CSS3, and JavaScript**.

It includes:

* Premium responsive storefront
* Full customer ordering flow
* Admin dashboard
* Normalized relational database design
* Analytics views
* Triggers
* Sample data
* Localhost-friendly setup for XAMPP

---

## Features

### User Features

* User registration, login, and logout
* Password hashing and secure sessions
* Profile management
* Forgot password UI

### Frontend Experience

* Professional landing page with hero section
* Featured food section
* Restaurant discovery
* Category search
* Offers-style highlights
* Testimonials
* Contact footer

### Ordering System

* Dynamic restaurant and menu pages powered by MySQL
* Cart persistence in database
* Quantity updates
* Coupon application
* Dynamic totals

### Checkout & Payments

* Address capture during checkout
* Tax and delivery fee calculation
* Payment method selection
* Order placement

### Payment Records

* Cash on Delivery (COD)
* UPI payment UI
* Card payment UI
* Payment history

### Order Management

* Live tracking timeline
* Order cancellation
* Invoice-style printable receipt
* Order history

### Delivery Tracking

Order states include:

* Preparing
* Cooking
* Out for Delivery
* Delivered

### Admin Dashboard

* Secure admin login
* User management
* Restaurant management
* Menu management
* Order operations
* Payment operations
* Delivery monitoring
* Analytics reports

### Extra Premium Features

* Dark mode
* Wishlist
* Reviews
* Notifications
* Loyalty points
* Referral system
* Email confirmation UI

---

## Project Structure

```text
SmartBite/
│
├── admin/
├── assets/
│   ├── css/
│   └── js/
├── auth/
├── config/
├── database/
│   └── smartbite.sql
├── includes/
├── user/
├── cart.php
├── checkout.php
├── index.php
├── menu.php
├── restaurants.php
└── README.md
```

---

## XAMPP Setup

### Step 1: Copy Project Folder

Copy the `SmartBite` folder into your XAMPP `htdocs` directory.

### Step 2: Start Services

Start:

* Apache
* MySQL

from the XAMPP Control Panel.

### Step 3: Open phpMyAdmin

Launch phpMyAdmin in your browser.

### Step 4: Import Database

Import the file:

```sql
database/smartbite.sql
```

### Step 5: Configure App URL

Open:

```php
config/app.php
```

Make sure `APP_URL` matches your localhost path.

Example:

```php
define('APP_URL', '/SmartBite');
```

### Step 6: Configure Database Credentials (Optional)

Open:

```php
config/database.php
```

Update MySQL credentials if needed.

### Step 7: Launch Project

Open in browser:

```text
http://localhost/SmartBite
```

---

## Demo Credentials

### Admin Login

**Username:** admin
**Password:** password

---

### Sample User Login

**Email:** [student1@smartbite.local](mailto:student1@smartbite.local)
**Password:** password

You can also create new users from the registration page.

---

## Database Design Highlights

### Normalized Tables

Fully normalized tables for:

* Users
* Restaurants
* Menu Items
* Orders
* Order Items
* Payments
* Delivery Tracking
* Reviews
* Wishlist
* Coupons
* Notifications

### Database Integrity

Includes:

* Primary Keys
* Foreign Keys
* Unique Constraints
* Relational Integrity

### Views

* Revenue Summary
* Top Food Analysis
* Order Summary

### Stored Procedure

```sql
sp_apply_coupon
```

Used for coupon evaluation.

### Triggers

Payment triggers automatically keep:

```text
orders.payment_status
```

synchronized.

---

## Presentation Notes

### For UI/UX Demonstration

Use:

* Homepage
* Restaurant pages

### For Transactional Workflow

Use:

* Checkout
* Order details page

### For DBMS Viva Explanation

Use:

* Admin dashboard
* Reports
* Delivery modules

### For Database Concepts

Use the SQL file to explain:

* Relationships
* Normalization
* Views
* Triggers
* Stored Procedures

---

## Important Note

Actual `php -l` syntax validation could not be executed in the current workspace because the environment does not include a PHP binary.

However, the project is fully structured for XAMPP/PHP runtime, and the major code issues found during manual review were fixed before delivery.

---
