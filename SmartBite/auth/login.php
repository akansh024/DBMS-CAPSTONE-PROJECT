<?php
require_once __DIR__ . '/../includes/functions.php';

if (current_user()) {
    redirect_to('index.php');
}

if (is_post()) {
    verify_csrf();

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $user = fetch_one('SELECT * FROM users WHERE email = ? LIMIT 1', 's', [$email]);

    if (!$user || !password_verify($password, $user['password'])) {
        flash('error', 'Invalid email or password.');
    } else {
        $_SESSION['user_id'] = (int) $user['id'];
        add_notification((int) $user['id'], 'Login Alert', 'You have logged into SmartBite successfully.');
        flash('success', 'Welcome back, ' . $user['full_name'] . '!');
        redirect_to('index.php');
    }
}

$pageTitle = 'Login';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="section-space">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="auth-card p-4 p-lg-5">
                    <span class="badge-soft mb-3 d-inline-block">Secure Access</span>
                    <h2 class="section-title mb-2">Login to continue ordering</h2>
                    <p class="text-secondary">Access your cart, profile, order tracking, and rewards dashboard.</p>
                    <form method="post" class="row g-3">
                        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                        <div class="col-12">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="col-12 d-flex justify-content-between align-items-center">
                            <a href="<?= h(base_url('auth/forgot_password.php')) ?>" class="text-decoration-underline">Forgot password?</a>
                            <button class="btn btn-brand px-4">Login</button>
                        </div>
                    </form>
                    <p class="mt-3 mb-0">New here? <a href="<?= h(base_url('auth/register.php')) ?>" class="text-decoration-underline">Create an account</a></p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

