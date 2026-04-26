<?php
require_once __DIR__ . '/../includes/header.php';
?>
<section class="section-space">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="auth-card p-4 p-lg-5">
                    <span class="badge-soft mb-3 d-inline-block">Password Recovery</span>
                    <h2 class="section-title mb-2">Forgot your password?</h2>
                    <p class="text-secondary">This project includes a password recovery UI. In a production deployment, connect this screen to SMTP or a mail API for reset links or OTP workflows.</p>
                    <form class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Registered Email</label>
                            <input type="email" class="form-control" placeholder="name@example.com">
                        </div>
                        <div class="col-12 d-grid">
                            <button type="button" class="btn btn-brand btn-lg">Send Reset Link</button>
                        </div>
                    </form>
                    <div class="alert alert-info mt-4 mb-0">Demo note: For college presentation, this UI showcases the flow while keeping the core project offline-friendly for localhost.</div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

