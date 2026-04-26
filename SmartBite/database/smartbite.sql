DROP DATABASE IF EXISTS smartbite;
CREATE DATABASE smartbite CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smartbite;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    address TEXT NULL,
    city VARCHAR(100) NULL,
    postal_code VARCHAR(20) NULL,
    referral_code VARCHAR(20) NOT NULL UNIQUE,
    referred_by INT NULL,
    loyalty_points INT NOT NULL DEFAULT 0,
    status ENUM('Active', 'Blocked') NOT NULL DEFAULT 'Active',
    email_verified_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_users_referrer FOREIGN KEY (referred_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(120) NOT NULL,
    role ENUM('Super Admin', 'Operations Manager') NOT NULL DEFAULT 'Super Admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE restaurants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    cuisine_type VARCHAR(120) NOT NULL,
    location VARCHAR(180) NOT NULL,
    delivery_time VARCHAR(40) NOT NULL,
    rating DECIMAL(3,2) NOT NULL DEFAULT 4.50,
    image VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    icon VARCHAR(60) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    restaurant_id INT NOT NULL,
    category_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) NOT NULL,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    is_available TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_menu_restaurant FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE,
    CONSTRAINT fk_menu_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
);

CREATE TABLE coupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(30) NOT NULL UNIQUE,
    title VARCHAR(120) NOT NULL,
    description VARCHAR(255) NOT NULL,
    discount_type ENUM('percentage', 'flat') NOT NULL,
    discount_value DECIMAL(10,2) NOT NULL,
    min_order_value DECIMAL(10,2) NOT NULL DEFAULT 0,
    valid_from DATETIME NOT NULL,
    valid_to DATETIME NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT uq_cart UNIQUE (user_id, menu_item_id),
    CONSTRAINT fk_cart_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_cart_item FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE CASCADE
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    restaurant_id INT NOT NULL,
    coupon_id INT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    discount_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    tax_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    delivery_fee DECIMAL(10,2) NOT NULL DEFAULT 0,
    total_amount DECIMAL(10,2) NOT NULL,
    delivery_address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    postal_code VARCHAR(20) NOT NULL,
    order_status ENUM('Pending', 'Preparing', 'Cooking', 'Out for Delivery', 'Delivered', 'Cancelled') NOT NULL DEFAULT 'Pending',
    payment_status ENUM('Pending', 'Paid', 'Failed', 'Refunded') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_orders_restaurant FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE RESTRICT,
    CONSTRAINT fk_orders_coupon FOREIGN KEY (coupon_id) REFERENCES coupons(id) ON DELETE SET NULL
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    quantity INT NOT NULL CHECK (quantity > 0),
    unit_price DECIMAL(10,2) NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    CONSTRAINT fk_order_items_menu FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE RESTRICT
);

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    payment_method ENUM('Cash on Delivery', 'UPI', 'Card') NOT NULL,
    transaction_reference VARCHAR(80) NOT NULL UNIQUE,
    payment_status ENUM('Pending', 'Paid', 'Failed', 'Refunded') NOT NULL DEFAULT 'Pending',
    amount DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_payments_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

CREATE TABLE delivery_tracking (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    status ENUM('Pending', 'Preparing', 'Cooking', 'Out for Delivery', 'Delivered', 'Cancelled') NOT NULL,
    current_location VARCHAR(180) NOT NULL,
    updated_by VARCHAR(100) NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_delivery_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    restaurant_id INT NOT NULL,
    menu_item_id INT NULL,
    rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_reviews_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_reviews_restaurant FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE,
    CONSTRAINT fk_reviews_item FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE SET NULL
);

CREATE TABLE wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_wishlist UNIQUE (user_id, menu_item_id),
    CONSTRAINT fk_wishlist_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_wishlist_item FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE CASCADE
);

CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(140) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_notifications_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT INTO admin (username, email, password, full_name, role) VALUES
('admin', 'admin@smartbite.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'SmartBite Super Admin', 'Super Admin');

INSERT INTO users (full_name, email, phone, password, address, city, postal_code, referral_code, loyalty_points, status, email_verified_at) VALUES
('Akansh Pandey', 'student1@smartbite.local', '9876543210', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Hostel Block A, Room 214', 'Lucknow', '226010', 'AKANSH01', 180, 'Active', NOW()),
('Riya Sharma', 'student2@smartbite.local', '9123456780', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Faculty Housing 3B', 'Lucknow', '226010', 'RIYA2024', 220, 'Active', NOW()),
('Kabir Joshi', 'student3@smartbite.local', '9988776655', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'City Center Apartments', 'Lucknow', '226011', 'KABIR999', 90, 'Active', NULL);

UPDATE users SET referred_by = 1 WHERE id = 2;

INSERT INTO categories (name, icon) VALUES
('Pizza', 'bi bi-pie-chart-fill'),
('Burgers', 'bi bi-egg-fried'),
('Biryani', 'bi bi-fire'),
('Asian', 'bi bi-cup-hot-fill'),
('Desserts', 'bi bi-cake2-fill'),
('Beverages', 'bi bi-cup-straw');

INSERT INTO restaurants (name, cuisine_type, location, delivery_time, rating, image, description, is_featured, is_active) VALUES
('Urban Crust Kitchen', 'Italian, Pizza', 'Hazratganj', '20-25', 4.80, 'https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&w=1200&q=80', 'Premium wood-fired pizzas, artisan sides, and quick delivery for student cravings.', 1, 1),
('Spice Circuit', 'Indian, Biryani', 'Gomti Nagar', '25-30', 4.70, 'https://images.unsplash.com/photo-1631515243349-e0cb75fb8d3a?auto=format&fit=crop&w=1200&q=80', 'Rich biryanis, tandoori platters, and comfort meals with bold regional flavors.', 1, 1),
('Bowl Theory', 'Asian Fusion', 'Aliganj', '18-24', 4.60, 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1200&q=80', 'Healthy bowls, sushi-style rice plates, noodles, and fresh drinks for modern diners.', 1, 1);

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image, is_featured, is_available) VALUES
(1, 1, 'Truffle Volcano Pizza', 'Thin crust pizza topped with truffle cream, mushrooms, mozzarella, and chili oil.', 349.00, 'https://images.unsplash.com/photo-1541745537411-b8046dc6d66c?auto=format&fit=crop&w=1200&q=80', 1, 1),
(1, 2, 'Smoked Paneer Burger', 'Smoked paneer patty, chipotle sauce, pickled onions, and crispy lettuce.', 229.00, 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=1200&q=80', 1, 1),
(1, 6, 'Sparkling Citrus Cooler', 'Fresh lemon, orange zest, basil, and soda served chilled.', 109.00, 'https://images.unsplash.com/photo-1544145945-f90425340c7e?auto=format&fit=crop&w=1200&q=80', 0, 1),
(2, 3, 'Royal Chicken Biryani', 'Long-grain basmati layered with saffron chicken, caramelized onions, and mint.', 289.00, 'https://images.unsplash.com/photo-1701579231349-d7459c40968a?auto=format&fit=crop&w=1200&q=80', 1, 1),
(2, 3, 'Awadhi Veg Biryani', 'Dum-cooked vegetables, fragrant rice, and signature house masala.', 239.00, 'https://images.unsplash.com/photo-1645177628172-a94c1f96e6db?auto=format&fit=crop&w=1200&q=80', 0, 1),
(2, 5, 'Gulab Jamun Cheesecake', 'Fusion dessert with baked cheesecake, cardamom syrup, and warm jamun crumble.', 179.00, 'https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=1200&q=80', 1, 1),
(3, 4, 'Teriyaki Tofu Bowl', 'Protein-rich bowl with tofu, sticky rice, greens, and sesame teriyaki sauce.', 259.00, 'https://images.unsplash.com/photo-1512058564366-18510be2db19?auto=format&fit=crop&w=1200&q=80', 1, 1),
(3, 4, 'Chilli Garlic Noodles', 'Wok-tossed noodles with peppers, garlic, spring onions, and soy glaze.', 219.00, 'https://images.unsplash.com/photo-1612929633738-8fe44f7ec841?auto=format&fit=crop&w=1200&q=80', 1, 1),
(3, 6, 'Matcha Mint Fizz', 'Refreshing sparkling green tea drink with mint and citrus.', 129.00, 'https://images.unsplash.com/photo-1497534446932-c925b458314e?auto=format&fit=crop&w=1200&q=80', 0, 1);

INSERT INTO coupons (code, title, description, discount_type, discount_value, min_order_value, valid_from, valid_to, is_active) VALUES
('SMART50', 'Flat 50 Off', 'Get Rs. 50 off on orders above Rs. 299.', 'flat', 50.00, 299.00, '2026-01-01 00:00:00', '2027-12-31 23:59:59', 1),
('CAMPUS10', 'Campus 10% Offer', 'Get 10% off on your campus orders.', 'percentage', 10.00, 199.00, '2026-01-01 00:00:00', '2027-12-31 23:59:59', 1);

INSERT INTO cart (user_id, menu_item_id, quantity) VALUES
(1, 1, 1),
(1, 2, 2);

INSERT INTO orders (user_id, restaurant_id, coupon_id, subtotal, discount_amount, tax_amount, delivery_fee, total_amount, delivery_address, city, postal_code, order_status, payment_status, created_at) VALUES
(1, 1, 1, 578.00, 50.00, 26.40, 49.00, 603.40, 'Hostel Block A, Room 214', 'Lucknow', '226010', 'Out for Delivery', 'Paid', '2026-04-24 12:30:00'),
(2, 2, NULL, 468.00, 0.00, 23.40, 49.00, 540.40, 'Faculty Housing 3B', 'Lucknow', '226010', 'Delivered', 'Paid', '2026-04-23 18:45:00'),
(3, 3, 2, 388.00, 38.80, 17.46, 49.00, 415.66, 'City Center Apartments', 'Lucknow', '226011', 'Preparing', 'Pending', '2026-04-25 14:20:00');

INSERT INTO order_items (order_id, menu_item_id, quantity, unit_price, total_price) VALUES
(1, 1, 1, 349.00, 349.00),
(1, 2, 1, 229.00, 229.00),
(2, 4, 1, 289.00, 289.00),
(2, 6, 1, 179.00, 179.00),
(3, 7, 1, 259.00, 259.00),
(3, 9, 1, 129.00, 129.00);

INSERT INTO payments (order_id, payment_method, transaction_reference, payment_status, amount, created_at) VALUES
(1, 'UPI', 'TXN000001', 'Paid', 603.40, '2026-04-24 12:32:00'),
(2, 'Card', 'TXN000002', 'Paid', 540.40, '2026-04-23 18:46:00'),
(3, 'Cash on Delivery', 'TXN000003', 'Pending', 415.66, '2026-04-25 14:22:00');

INSERT INTO delivery_tracking (order_id, status, current_location, updated_by, updated_at) VALUES
(1, 'Preparing', 'Kitchen Queue', 'System', '2026-04-24 12:31:00'),
(1, 'Cooking', 'Main Kitchen', 'Chef Desk', '2026-04-24 12:40:00'),
(1, 'Out for Delivery', 'Near University Gate', 'Delivery Rider', '2026-04-24 13:05:00'),
(2, 'Preparing', 'Kitchen Queue', 'System', '2026-04-23 18:46:00'),
(2, 'Cooking', 'Main Kitchen', 'Chef Desk', '2026-04-23 18:58:00'),
(2, 'Out for Delivery', 'Residential Block Road', 'Delivery Rider', '2026-04-23 19:12:00'),
(2, 'Delivered', 'Faculty Housing 3B', 'Delivery Rider', '2026-04-23 19:26:00'),
(3, 'Preparing', 'Kitchen Queue', 'System', '2026-04-25 14:22:00');

INSERT INTO reviews (user_id, restaurant_id, menu_item_id, rating, comment, created_at) VALUES
(1, 1, 1, 5, 'Perfect crust, premium ingredients, and excellent packaging.', '2026-04-22 11:00:00'),
(2, 2, 4, 5, 'The biryani aroma and spice balance were outstanding.', '2026-04-23 21:00:00'),
(3, 3, 7, 4, 'Fresh and light, would order again during exam week.', '2026-04-21 14:30:00');

INSERT INTO wishlist (user_id, menu_item_id) VALUES
(1, 4),
(1, 8),
(2, 1);

INSERT INTO notifications (user_id, title, message, is_read, created_at) VALUES
(1, 'Welcome to SmartBite', 'Your account is active and 100 loyalty points have been added.', 1, '2026-04-20 10:00:00'),
(1, 'Order Update', 'Order #1 is out for delivery and should arrive soon.', 0, '2026-04-24 13:05:00'),
(2, 'Loyalty Boost', 'You earned loyalty points for completing your last order.', 0, '2026-04-23 19:30:00');

DELIMITER $$

CREATE PROCEDURE sp_apply_coupon(IN p_code VARCHAR(30), IN p_subtotal DECIMAL(10,2))
BEGIN
    SELECT
        code,
        title,
        discount_type,
        discount_value,
        CASE
            WHEN discount_type = 'percentage' THEN ROUND(p_subtotal * (discount_value / 100), 2)
            ELSE discount_value
        END AS calculated_discount
    FROM coupons
    WHERE code = p_code
      AND is_active = 1
      AND NOW() BETWEEN valid_from AND valid_to
      AND p_subtotal >= min_order_value;
END$$

CREATE TRIGGER trg_payment_insert_status
AFTER INSERT ON payments
FOR EACH ROW
BEGIN
    UPDATE orders
    SET payment_status = NEW.payment_status
    WHERE id = NEW.order_id;
END$$

CREATE TRIGGER trg_payment_update_status
AFTER UPDATE ON payments
FOR EACH ROW
BEGIN
    UPDATE orders
    SET payment_status = NEW.payment_status
    WHERE id = NEW.order_id;
END$$

DELIMITER ;

CREATE OR REPLACE VIEW vw_restaurant_revenue AS
SELECT
    r.id AS restaurant_id,
    r.name AS restaurant_name,
    COUNT(o.id) AS total_orders,
    COALESCE(SUM(o.total_amount), 0) AS total_revenue
FROM restaurants r
LEFT JOIN orders o ON o.restaurant_id = r.id AND o.order_status <> 'Cancelled'
GROUP BY r.id, r.name;

CREATE OR REPLACE VIEW vw_top_food_analysis AS
SELECT
    m.id AS menu_item_id,
    m.name AS food_name,
    r.name AS restaurant_name,
    COALESCE(SUM(oi.quantity), 0) AS times_ordered
FROM menu_items m
INNER JOIN restaurants r ON r.id = m.restaurant_id
LEFT JOIN order_items oi ON oi.menu_item_id = m.id
GROUP BY m.id, m.name, r.name
ORDER BY times_ordered DESC;

CREATE OR REPLACE VIEW vw_order_summary AS
SELECT
    o.id AS order_id,
    u.full_name AS customer_name,
    r.name AS restaurant_name,
    o.order_status,
    o.payment_status,
    o.total_amount,
    o.created_at
FROM orders o
INNER JOIN users u ON u.id = o.user_id
INNER JOIN restaurants r ON r.id = o.restaurant_id;
