<?php include __DIR__ . '/../templates/header.php'; ?>

<div class="container mt-4">
    <h2>Edit User</h2>

    <form method="POST" action="<?= BASE_URL ?>index.php?page=edit_user&id=<?= (int)$user['id'] ?>">

        <!-- 🔑 REQUIRED -->
        <input type="hidden" name="id" value="<?= (int)$user['id'] ?>">

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input
                type="text"
                name="name"
                class="form-control"
                value="<?= htmlspecialchars($user['name']) ?>"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input
                type="email"
                name="email"
                class="form-control"
                value="<?= htmlspecialchars($user['email']) ?>"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input
                type="text"
                name="phone"
                class="form-control"
                value="<?= htmlspecialchars($user['phone']) ?>"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" class="form-select">
                <option value="customer" <?= $user['role']==='customer'?'selected':'' ?>>Customer</option>
                <option value="staff" <?= $user['role']==='staff'?'selected':'' ?>>Staff</option>
                <option value="manager" <?= $user['role']==='manager'?'selected':'' ?>>Manager</option>
                <option value="admin" <?= $user['role']==='admin'?'selected':'' ?>>Admin</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Update User
        </button>

        <a href="<?= BASE_URL ?>index.php?page=admin_users" class="btn btn-secondary">
            Cancel
        </a>
    </form>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>
