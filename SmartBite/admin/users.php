<?php
require_once __DIR__ . '/includes.php';

if (is_post()) {
    verify_csrf();
    execute_query('UPDATE users SET status = ? WHERE id = ?', 'si', [$_POST['status'] ?? 'Active', (int) ($_POST['user_id'] ?? 0)]);
    flash('success', 'User status updated.');
    redirect_to('admin/users.php');
}

$users = fetch_all('SELECT * FROM users ORDER BY created_at DESC');
admin_header('Manage Users', 'users');
?>
<h1 class="section-title mb-4">Manage Users</h1>
<div class="table-card p-4">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Loyalty</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= h($user['full_name']) ?></td>
                    <td><?= h($user['email']) ?></td>
                    <td><?= h($user['phone']) ?></td>
                    <td><?= (int) $user['loyalty_points'] ?></td>
                    <td><?= h($user['status']) ?></td>
                    <td>
                        <form method="post" class="d-flex gap-2">
                            <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                            <input type="hidden" name="user_id" value="<?= (int) $user['id'] ?>">
                            <select name="status" class="form-select form-select-sm">
                                <option <?= $user['status'] === 'Active' ? 'selected' : '' ?>>Active</option>
                                <option <?= $user['status'] === 'Blocked' ? 'selected' : '' ?>>Blocked</option>
                            </select>
                            <button class="btn btn-brand btn-sm">Save</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php admin_footer(); ?>

