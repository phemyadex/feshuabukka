<?php include 'views/templates/header.php'; ?>
<div class="container">
    <h2>Manage Categories</h2>

    <?php if(!empty($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <?php if(!empty($_SESSION['error'])): ?>
    <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <a href="#" class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addCategoryModal">Add Category</a>

    <table class="table table-bordered">
    <thead>
    <tr><th>ID</th><th>Name</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php foreach($categories as $c): ?>
    <tr>
        <td><?= htmlspecialchars($c['id']) ?></td>
        <td><?= htmlspecialchars($c['name']) ?></td>
        <td>
            <a href="<?= BASE_URL ?>index.php?page=edit_category&id=<?= $c['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
            <a href="<?= BASE_URL ?>index.php?page=delete_category&id=<?= $c['id'] ?>" 
            class="btn btn-sm btn-danger" 
            onclick="return confirm('Are you sure you want to delete this category?');">
            Delete
            </a>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
    </table>
    </div>
<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h5>Add Category</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>
<form method="POST" action="<?= BASE_URL ?>index.php?page=add_category">
<!-- 
<form method="POST" action="<?= BASE_URL ?>index.php?page=admin_categories"> -->
<div class="modal-body">
<div class="mb-3">
<label>Name</label>
<input type="text" name="name" class="form-control" required>
</div>
</div>
<div class="modal-footer">
<button class="btn btn-success">Save</button>
</div>
</form>
</div>
</div>
</div>

<?php include 'views/templates/footer.php'; ?>
