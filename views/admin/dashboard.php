<?php 
require_once __DIR__ . '/../../config/config.php'; 
include __DIR__ . '/../templates/header.php';
?>
<div class="container">
    <h2>Admin Dashboard</h2>
    <div class="row">
    <div class="col-md-3"><div class="card text-center"><div class="card-body"><h5>Total Foods</h5><p>
        <?php if(!empty($foods) && is_array($foods)): ?>
        <?php foreach($foods as $food): ?>
            <p><?= $food['name'] ?> - <?= $food['price'] ?></p>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No foods available.</p>
    <?php endif; ?>
    </p></div></div></div>
    <div class="col-md-3"><div class="card text-center"><div class="card-body"><h5>Total Categories</h5><p>
        <?php if(!empty($categories) && is_array($categories)): ?>
        <?php foreach($categories as $category): ?>
            <p><?= $category['name'] ?></p>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No categories found.</p>
    <?php endif; ?>
    </p></div></div></div>
    <div class="col-md-3"><div class="card text-center"><div class="card-body"><h5>Total Orders</h5><p>
        <?php if(!empty($orders) && is_array($orders)): ?>
        <?php foreach($orders as $order): ?>
            <p><?= $order['id'] ?> - <?= $order['status'] ?></p>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No Order found.</p>
    <?php endif; ?>
    </p></div></div></div>
    <div class="col-md-3"><div class="card text-center"><div class="card-body"><h5>Total Customers</h5><p> 
    <?php if(!empty($users) && is_array($users)): ?>
        <?php foreach($users as $user): ?>
            <p><?= $user['name'] ?> - <?= $user['email'] ?></p>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No Customers found.</p>
    <?php endif; ?>

    </p></div></div></div>
    </div>
</div>
<?php include __DIR__ . '/../templates/footer.php'; ?>
