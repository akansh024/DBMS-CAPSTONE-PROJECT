        </main>
        <footer class="footer-section mt-5">
            <div class="container py-5">
                <div class="row g-4">
                    <div class="col-lg-4">
                        <h4><?= APP_NAME ?></h4>
                        <p>Advanced food ordering and delivery platform for premium restaurant discovery, secure ordering, live tracking, and smart customer retention.</p>
                    </div>
                    <div class="col-md-4 col-lg-2">
                        <h6>Platform</h6>
                        <a href="<?= h(base_url('restaurants.php')) ?>">Explore</a>
                        <a href="<?= h(base_url('cart.php')) ?>">Cart</a>
                        <a href="<?= h(base_url('user/orders.php')) ?>">Orders</a>
                    </div>
                    <div class="col-md-4 col-lg-3">
                        <h6>Support</h6>
                        <a href="<?= h(base_url('auth/forgot_password.php')) ?>">Forgot Password</a>
                        <a href="<?= h(base_url('user/profile.php')) ?>">My Profile</a>
                        <a href="<?= h(base_url('admin/login.php')) ?>">Admin Portal</a>
                    </div>
                    <div class="col-md-4 col-lg-3">
                        <h6>Contact</h6>
                        <p class="mb-1">support@smartbite.local</p>
                        <p class="mb-1">+91 98765 43210</p>
                        <p class="mb-0">Open daily, 9 AM to 11 PM</p>
                    </div>
                </div>
            </div>
        </footer>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= h(asset_url('js/app.js')) ?>"></script>
</body>
</html>
