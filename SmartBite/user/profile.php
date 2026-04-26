<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();

$user = current_user();

if (is_post()) {
    verify_csrf();
    execute_query(
        'UPDATE users SET full_name = ?, phone = ?, address = ?, city = ?, postal_code = ? WHERE id = ?',
        'sssssi',
        [trim($_POST['full_name'] ?? ''), trim($_POST['phone'] ?? ''), trim($_POST['address'] ?? ''), trim($_POST['city'] ?? ''), trim($_POST['postal_code'] ?? ''), (int) $user['id']]
    );
    flash('success', 'Profile updated successfully.');
    redirect_to('user/profile.php');
}

$pageTitle = 'Profile';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="page-banner">
    <div class="container">
        <span class="badge-soft mb-2 d-inline-block">Profile</span>
        <h1 class="section-title">Manage personal details and rewards</h1>
    </div>
</section>
<section class="pb-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="profile-card p-4 h-100">
                    <div class="icon-chip mb-3"><i class="bi bi-person-circle"></i></div>
                    <h4><?= h($user['full_name']) ?></h4>
                    <p class="text-secondary mb-1"><?= h($user['email']) ?></p>
                    <p class="text-secondary"><?= h($user['phone']) ?></p>
                    <div class="glass-card p-3 mt-4">
                        <small class="text-secondary d-block">Loyalty Points</small>
                        <h2 class="mb-0"><?= (int) $user['loyalty_points'] ?></h2>
                    </div>
                <div class="glass-card p-3 mt-3">
                        <small class="text-secondary d-block">Referral Code</small>
                        <h5 class="mb-0"><?= h($user['referral_code']) ?></h5>
                    </div>
                    <div class="glass-card p-3 mt-3">
                        <small class="text-secondary d-block">Email Confirmation UI</small>
                        <div class="d-flex justify-content-between align-items-center">
                            <strong><?= !empty($user['email_verified_at']) ? 'Verified' : 'Pending Verification' ?></strong>
                            <button type="button" class="btn btn-soft btn-sm">Resend Email</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="profile-card p-4">
                    <h4 class="mb-3">Update Profile</h4>
                    <form method="post" class="row g-3">
                        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="full_name" value="<?= h($user['full_name']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" name="phone" value="<?= h($user['phone']) ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <textarea name="address" class="form-control" rows="3"><?= h($user['address']) ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">City</label>
                            <input type="text" class="form-control" name="city" value="<?= h($user['city']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Postal Code</label>
                            <input type="text" class="form-control" name="postal_code" value="<?= h($user['postal_code']) ?>">
                        </div>
                        <div class="col-12 d-grid">
                            <button class="btn btn-brand">Save Changes</button>
                        </div>
                    </form>
                    <div class="d-flex gap-2 mt-4">
                        <a href="<?= h(base_url('user/payments.php')) ?>" class="btn btn-soft">Payment History</a>
                        <a href="<?= h(base_url('user/orders.php')) ?>" class="btn btn-brand">View Orders</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
