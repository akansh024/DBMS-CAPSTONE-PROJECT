<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

function base_url(string $path = ''): string
{
    return APP_URL . ($path ? '/' . ltrim($path, '/') : '');
}

function asset_url(string $path): string
{
    return base_url('assets/' . ltrim($path, '/'));
}

function redirect_to(string $path): void
{
    header('Location: ' . base_url($path));
    exit;
}

function h(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }

    if (!isset($_SESSION['flash'][$key])) {
        return null;
    }

    $message = $_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);
    return $message;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    if (!is_post()) {
        return;
    }

    $token = $_POST['csrf_token'] ?? '';
    if (!$token || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        die('Invalid request token.');
    }
}

function current_user(): ?array
{
    global $mysqli;

    if (empty($_SESSION['user_id'])) {
        return null;
    }

    static $user;
    if ($user !== null) {
        return $user;
    }

    $stmt = $mysqli->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc() ?: null;
    $stmt->close();

    return $user;
}

function current_admin(): ?array
{
    global $mysqli;

    if (empty($_SESSION['admin_id'])) {
        return null;
    }

    static $admin;
    if ($admin !== null) {
        return $admin;
    }

    $stmt = $mysqli->prepare('SELECT * FROM admin WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $_SESSION['admin_id']);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc() ?: null;
    $stmt->close();

    return $admin;
}

function require_login(): void
{
    if (!current_user()) {
        flash('error', 'Please login to continue.');
        redirect_to('auth/login.php');
    }
}

function require_admin(): void
{
    if (!current_admin()) {
        flash('error', 'Please login as admin.');
        redirect_to('admin/login.php');
    }
}

function fetch_all(string $sql, string $types = '', array $params = []): array
{
    global $mysqli;

    $stmt = $mysqli->prepare($sql);
    if ($types !== '' && $params) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $result;
}

function fetch_one(string $sql, string $types = '', array $params = []): ?array
{
    $rows = fetch_all($sql, $types, $params);
    return $rows[0] ?? null;
}

function execute_query(string $sql, string $types = '', array $params = []): bool
{
    global $mysqli;

    $stmt = $mysqli->prepare($sql);
    if ($types !== '' && $params) {
        $stmt->bind_param($types, ...$params);
    }
    $success = $stmt->execute();
    $stmt->close();
    return $success;
}

function money(float $amount): string
{
    return CURRENCY_SYMBOL . ' ' . number_format($amount, 2);
}

function app_setting_counts(): array
{
    $restaurantCount = fetch_one('SELECT COUNT(*) AS total FROM restaurants WHERE is_active = 1');
    $menuCount = fetch_one('SELECT COUNT(*) AS total FROM menu_items WHERE is_available = 1');
    $orderCount = fetch_one('SELECT COUNT(*) AS total FROM orders');
    return [
        'restaurants' => (int) ($restaurantCount['total'] ?? 0),
        'menu_items' => (int) ($menuCount['total'] ?? 0),
        'orders' => (int) ($orderCount['total'] ?? 0),
    ];
}

function get_categories(): array
{
    return fetch_all('SELECT * FROM categories ORDER BY name');
}

function get_restaurants(?string $search = null, ?int $categoryId = null): array
{
    $sql = 'SELECT r.*,
                COALESCE(AVG(rv.rating), 0) AS avg_rating,
                COUNT(DISTINCT mi.id) AS menu_count
            FROM restaurants r
            LEFT JOIN menu_items mi ON mi.restaurant_id = r.id
            LEFT JOIN reviews rv ON rv.restaurant_id = r.id
            WHERE r.is_active = 1';
    $params = [];
    $types = '';

    if ($search) {
        $sql .= ' AND (r.name LIKE ? OR r.cuisine_type LIKE ? OR r.location LIKE ?)';
        $searchTerm = '%' . $search . '%';
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $types .= 'sss';
    }

    if ($categoryId) {
        $sql .= ' AND EXISTS (SELECT 1 FROM menu_items mx WHERE mx.restaurant_id = r.id AND mx.category_id = ?)';
        $params[] = $categoryId;
        $types .= 'i';
    }

    $sql .= ' GROUP BY r.id ORDER BY r.is_featured DESC, avg_rating DESC, r.name ASC';
    return fetch_all($sql, $types, $params);
}

function get_menu_items(int $restaurantId, ?int $categoryId = null, ?float $maxPrice = null): array
{
    $sql = 'SELECT m.*, c.name AS category_name,
                COALESCE(AVG(rv.rating), 0) AS avg_rating,
                COUNT(DISTINCT rv.id) AS review_count
            FROM menu_items m
            INNER JOIN categories c ON c.id = m.category_id
            LEFT JOIN reviews rv ON rv.menu_item_id = m.id
            WHERE m.restaurant_id = ? AND m.is_available = 1';
    $params = [$restaurantId];
    $types = 'i';

    if ($categoryId) {
        $sql .= ' AND m.category_id = ?';
        $params[] = $categoryId;
        $types .= 'i';
    }

    if ($maxPrice) {
        $sql .= ' AND m.price <= ?';
        $params[] = $maxPrice;
        $types .= 'd';
    }

    $sql .= ' GROUP BY m.id ORDER BY m.is_featured DESC, m.name ASC';
    return fetch_all($sql, $types, $params);
}

function get_cart_items(int $userId): array
{
    return fetch_all(
        'SELECT c.*, m.name, m.image, m.price, r.name AS restaurant_name
         FROM cart c
         INNER JOIN menu_items m ON m.id = c.menu_item_id
         INNER JOIN restaurants r ON r.id = m.restaurant_id
         WHERE c.user_id = ?
         ORDER BY c.updated_at DESC',
        'i',
        [$userId]
    );
}

function cart_totals(int $userId, ?array $coupon = null): array
{
    $items = get_cart_items($userId);
    $subtotal = 0.0;

    foreach ($items as $item) {
        $subtotal += (float) $item['price'] * (int) $item['quantity'];
    }

    $discount = 0.0;
    if ($coupon) {
        $discount = $coupon['discount_type'] === 'percentage'
            ? ($subtotal * ((float) $coupon['discount_value'] / 100))
            : (float) $coupon['discount_value'];
        $discount = min($discount, $subtotal);
    }

    $taxable = max(0, $subtotal - $discount);
    $tax = $taxable * TAX_RATE;
    $delivery = $subtotal > 0 ? DELIVERY_FEE : 0.0;
    $total = $taxable + $tax + $delivery;

    return compact('items', 'subtotal', 'discount', 'tax', 'delivery', 'total');
}

function find_coupon(string $code): ?array
{
    return fetch_one(
        'SELECT * FROM coupons WHERE code = ? AND is_active = 1 AND NOW() BETWEEN valid_from AND valid_to LIMIT 1',
        's',
        [strtoupper(trim($code))]
    );
}

function add_notification(int $userId, string $title, string $message): void
{
    execute_query(
        'INSERT INTO notifications (user_id, title, message) VALUES (?, ?, ?)',
        'iss',
        [$userId, $title, $message]
    );
}

function order_progress(string $status): int
{
    $map = ['Pending' => 10, 'Preparing' => 30, 'Cooking' => 55, 'Out for Delivery' => 80, 'Delivered' => 100, 'Cancelled' => 100];
    return $map[$status] ?? 0;
}

function status_class(string $status): string
{
    return preg_replace('/[^a-z0-9]+/i', '-', trim($status)) ?: 'status-default';
}
