<?php include __DIR__ . '/../templates/header.php'; ?>

<div class="container mt-4">
    <h2>Edit Food</h2>
    <form method="POST" action="" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($food['name']) ?>" required>
        </div>

        <div class="mb-3">
            <label>Price</label>
            <input type="number" name="price" class="form-control" step="0.01" value="<?= $food['price'] ?>" required>
        </div>

        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" class="form-control" required>
                <?php foreach($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= $food['category_id']==$cat['id'] ? 'selected' : '' ?>>
                    <?= $cat['name'] ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class="form-control">
            <?php if($food['image']): ?>
                <img src="public/<?= $food['image'] ?>" width="80" class="mt-2">
            <?php endif; ?>
        </div>

        <button class="btn btn-primary">Update Food</button>
        <a href="index.php?page=admin_foods" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>
