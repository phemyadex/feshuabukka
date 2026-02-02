<?php include 'views/templates/header.php'; ?>
<div class="container">
    <h2>Welcome, Customer</h2>
    <div class="row">
    <div class="col-md-4"><div class="card text-center"><div class="card-body"><h5>Total Orders</h5><p><?=$total_orders?></p></div></div></div>
    <div class="col-md-4"><div class="card text-center"><div class="card-body"><h5>Total Amount</h5><p>₦<?=$total_sales?></p></div></div></div>
    <div class="col-md-4"><div class="card text-center"><div class="card-body"><h5>Menu</h5><a href="<?=BASE_URL?>index.php?page=menu" class="btn btn-primary">Browse Foods</a></div></div></div>
    </div>
</div>
<?php include 'views/templates/footer.php'; ?>
