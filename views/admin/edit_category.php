<?php include __DIR__ . '/../templates/header.php'; ?>

<div class="container mt-4">
    <h2>Edit Category</h2>

    <form method="POST" action="<?= BASE_URL ?>index.php?page=update_category">

        <!-- 🔑 REQUIRED: Hidden ID -->
        <input type="hidden" name="id" value="<?= (int)$category['id'] ?>">

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input
                type="text"
                name="name"
                class="form-control"
                value="<?= htmlspecialchars($category['name']) ?>"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Update Category
        </button>

        <a href="<?= BASE_URL ?>index.php?page=admin_categories" class="btn btn-secondary">
            Cancel
        </a>
    </form>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>
