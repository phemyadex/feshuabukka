<?php include __DIR__ . '/../templates/header.php'; ?>

<div class="container mt-4">
    <h2>Add Category</h2>

    <!-- Flash Messages -->
    <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?= $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>index.php?page=admin_categories">
        <div class="mb-3">
            <label class="form-label">Category Name</label>
            <input
                type="text"
                name="name"
                class="form-control"
                required
                autofocus
            >
        </div>

        <button type="submit" class="btn btn-success">Save Category</button>
        <a href="<?= BASE_URL ?>index.php?page=admin_categories" class="btn btn-secondary">
            Cancel
        </a>
    </form>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>
