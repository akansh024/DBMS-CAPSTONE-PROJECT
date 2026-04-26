# SmartBite - Advanced Food Ordering & Delivery System

SmartBite is a DBMS capstone-ready food ordering web application built with Core PHP, MySQL, Bootstrap 5, HTML5, CSS3, and JavaScript. It includes a premium responsive storefront, full customer ordering flow, admin dashboard, normalized relational database design, analytics views, triggers, sample data, and localhost-friendly setup for XAMPP.

## Features

- User registration, login, logout, password hashing, sessions, profile management, forgot password UI
- Professional landing page with hero section, featured food, restaurant discovery, category search, offers-style highlights, testimonials, and contact footer
- Dynamic restaurant and menu pages powered by MySQL
- Cart persistence in database with quantity updates, coupon application, and dynamic totals
- Checkout with address capture, tax and delivery fee calculation, payment method selection, and order placement
- Payment records with COD, UPI UI, card UI, and payment history
- Order management with live tracking timeline, cancellation, invoice-style printable receipt, and history
- Delivery tracking states: Preparing, Cooking, Out for Delivery, Delivered
- Admin dashboard with secure admin login, user management, restaurant and menu management, order and payment operations, delivery monitoring, and analytics reports
- Extra premium features: dark mode, wishlist, reviews, notifications, loyalty points, referral system, email confirmation UI

## Project Structure

```text
SmartBite/
|-- admin/
|-- assets/
|   |-- css/
|   `-- js/
|-- auth/
|-- config/
|-- database/
|   `-- smartbite.sql
|-- includes/
|-- user/
|-- cart.php
|-- checkout.php
|-- index.php
|-- menu.php
|-- restaurants.php
`-- README.md
```

## XAMPP Setup

1. Copy the `SmartBite` folder into your XAMPP `htdocs` directory.
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open `phpMyAdmin`.
4. Import [`database/smartbite.sql`](./database/smartbite.sql).
5. Open [`config/app.php`](./config/app.php) and make sure `APP_URL` matches your localhost path.
   Example: `define('APP_URL', '/SmartBite');`
6. Open [`config/database.php`](./config/database.php) if you want to change MySQL credentials.
7. Launch the project in browser:
   `http://localhost/SmartBite`

## Demo Credentials

- Admin Login
  Username: `admin`
  Password: `password`

- Sample User Login
  Email: `student1@smartbite.local`
  Password: `password`

You can also create new users from the registration page.

## Database Design Highlights

- Fully normalized tables for users, restaurants, menu items, orders, order items, payments, delivery tracking, reviews, wishlist, coupons, and notifications
- Primary keys, foreign keys, unique constraints, and relational integrity
- Views for revenue summary, top food analysis, and order summary
- Stored procedure `sp_apply_coupon` for coupon evaluation
- Payment triggers keep `orders.payment_status` synchronized automatically

## Presentation Notes

- Use the homepage and restaurant pages to demonstrate UI/UX quality
- Use checkout plus order details to demonstrate transactional workflow
- Use admin dashboard, reports, and delivery modules for DBMS viva explanation
- Use the SQL file to discuss relationships, normalization, views, triggers, and stored procedures

## Important Note

I could not run an actual `php -l` syntax validation in this workspace because the current environment does not have a PHP binary installed. The project is structured for XAMPP/PHP runtime, and the main code issues found during manual review were fixed directly before delivery.
