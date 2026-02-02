<?php include 'views/templates/header.php'; ?>
<h2>Your Orders</h2>
<?php if(count($orders)==0): ?><p>No orders yet.</p>
<?php else: foreach($orders as $order): ?>
<div class="card mb-3">
<div class="card-body">
<h5>Order #<?=$order['id']?> | Status: <?=$order['status']?> | Payment: <?=$order['payment_status']?></h5>
<?php

$items=$orderItemModel->getByOrder($order['id']);
?>
<table class="table">
<tr><th>Food</th><th>Qty</th><th>Price</th></tr>
<?php foreach($items as $i): ?>
<tr><td><?=$i['name']?></td><td><?=$i['quantity']?></td><td>₦<?=$i['price']?></td></tr>
<?php endforeach; ?>
</table>
</div>
</div>
<?php endforeach; endif; ?>
<?php include 'views/templates/footer.php'; ?>
