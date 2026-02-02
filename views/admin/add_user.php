<?php include __DIR__ . '/../templates/header.php'; ?>

<div class="container mt-4">
    <h2>Add User</h2>
    <form method="POST" action="<?=BASE_URL?>index.php?page=add_food">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-control">
                <option value="customer">Customer</option>
                <option value="staff">Staff</option>
                <option value="manager">Manager</option>
                <option value="admin">Admin</option>
            </select>
        </div>

        <button class="btn btn-success">Add User</button>
        <a href="index.php?page=admin_users" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>
