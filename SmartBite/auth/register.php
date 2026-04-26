<?php
require_once __DIR__ . '/../includes/functions.php';

if (current_user()) {
    redirect_to('index.php');
}

if (is_post()) {
    verify_csrf();

    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $referral = trim($_POST['referral_code'] ?? '');

    if (!$name || !$email || !$phone || !$password) {
        flash('error', 'Please fill all required fields.');
    } elseif (fetch_one('SELECT id FROM users WHERE email = ? LIMIT 1', 's', [$email])) {
        flash('error', 'Email already registered.');
    } else {
        $referrerId = null;
        if ($referral) {
            $refUser = fetch_one('SELECT id FROM users WHERE referral_code = ? LIMIT 1', 's', [$referral]);
            $referrerId = $refUser['id'] ?? null;
        }

        $referralCode = strtoupper(substr(md5($email . microtime()), 0, 8));
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        execute_query(
            'INSERT INTO users (full_name, email, phone, password, referral_code, referred_by, loyalty_points) VALUES (?, ?, ?, ?, ?, ?, 100)',
            'sssssi',
            [$name, $email, $phone, $passwordHash, $referralCode, $referrerId]
        );

        $newUser = fetch_one('SELECT id FROM users WHERE email = ? LIMIT 1', 's', [$email]);
        if ($newUser) {
            add_notification((int) $newUser['id'], 'Welcome to SmartBite', 'Your account has been created successfully. You have received 100 loyalty points.');
            if ($referrerId) {
                execute_query('UPDATE users SET loyalty_points = loyalty_points + 75 WHERE id = ?', 'i', [(int) $referrerId]);
                add_notification((int) $referrerId, 'Referral Reward Unlocked', $name . ' joined SmartBite using your referral code. 75 bonus points added.');
            }
        }

        flash('success', 'Registration successful. Please login.');
        redirect_to('auth/login.php');
    }
}

$pageTitle = 'Register';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="section-space">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-xl-6">
                <div class="auth-card p-4 p-lg-5">
                    <span class="badge-soft mb-3 d-inline-block">Create Account</span>
                    <h2 class="section-title mb-2">Join the SmartBite ecosystem</h2>
                    <p class="text-secondary">Secure registration with referral rewards, loyalty points, and personalized order tracking.</p>
                    <form method="post" class="row g-3">
                        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Referral Code</label>
                            <input type="text" name="referral_code" class="form-control" placeholder="Optional">
                        </div>
                        <div class="col-12 d-grid">
                            <button class="btn btn-brand btn-lg">Create My Account</button>
                        </div>
                    </form>
                    <p class="mt-3 mb-0">Already have an account? <a href="<?= h(base_url('auth/login.php')) ?>" class="text-decoration-underline">Login here</a></p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

