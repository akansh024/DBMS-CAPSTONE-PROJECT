<?php
require_once __DIR__ . '/../includes/functions.php';

if (current_admin()) {
    redirect_to('admin/dashboard.php');
}

if (is_post()) {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $admin = fetch_one('SELECT * FROM admin WHERE username = ? LIMIT 1', 's', [$username]);

    if (!$admin || !password_verify($password, $admin['password'])) {
        flash('error', 'Invalid admin credentials.');
    } else {
        $_SESSION['admin_id'] = (int) $admin['id'];
        flash('success', 'Admin login successful.');
        redirect_to('admin/dashboard.php');
    }
}

$pageTitle = 'Admin Login';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="section-space">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="auth-card p-4 p-lg-5">
                    <span class="badge-soft mb-3 d-inline-block">Admin Portal</span>
                    <h2 class="section-title mb-2">Operations command center</h2>
                    <p class="text-secondary">Use the seeded admin credentials from the README and SQL file to access management modules.</p>
                    <form method="post" class="row g-3">
                        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                        <div class="col-12">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" required>
                        </div>
                        <div class="col-12 d-grid">
                            <button class="btn btn-brand btn-lg">Login to Dashboard</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

