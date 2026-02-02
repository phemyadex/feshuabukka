<?php include 'views/templates/header.php'; ?>

<div class="container mt-4">
    <h2>Manage Foods</h2>
    <a href="#" class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addFoodModal">Add Food</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Category</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>

        <?php if (!empty($foods)): ?>
            <?php foreach ($foods as $food): ?>
                <tr>
                    <td><?= $food['id'] ?></td>
                    <td><?= htmlspecialchars($food['name']) ?></td>
                    <td><?= number_format($food['price'], 2) ?></td>
                    <td><?= htmlspecialchars(isset($food['category_name']) ? $food['category_name'] : '') ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>index.php?page=edit_food&id=<?= $food['id'] ?>"
                        class="btn btn-primary btn-sm">
                            Edit
                        </a>

                        <a href="<?= BASE_URL ?>index.php?page=delete_food&id=<?= $food['id'] ?>"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Are you sure?')">
                            Delete
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" class="text-center">No foods found</td>
            </tr>
        <?php endif; ?>

        </tbody>
    </table>

                </div>
<!-- Add Food Modal -->
<div class="modal fade" id="addFoodModal" tabindex="-1">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header"><h5>Add Food</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
<form method="POST" action="<?=BASE_URL?>index.php?page=add_food" enctype="multipart/form-data">
<div class="modal-body">
<div class="mb-3"><label>Name</label><input type="text" name="name" class="form-control" required></div>
<div class="mb-3"><label>Price</label><input type="number" name="price" class="form-control" step="0.01" required></div>
<div class="mb-3"><label>Category</label>
<select name="category_id" class="form-select" required>
    <option value="">Select Category</option>
    <?php foreach ($categories as $c): ?>
        <option value="<?= $c['id'] ?>">
            <?= htmlspecialchars($c['name']) ?>
        </option>
    <?php endforeach; ?>
</select>

</div>
<div class="mb-3"><label>Image</label><input type="file" name="image" class="form-control" required></div>
</div>
<div class="modal-footer"><button class="btn btn-success">Save</button></div>
</form>
</div>
</div>
</div>

<?php include 'views/templates/footer.php'; ?>
