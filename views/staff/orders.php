<?php include 'views/templates/header.php'; ?>
<h2>Staff Orders</h2>
<table class="table table-bordered">
<tr><th>ID</th><th>Customer</th><th>Total</th><th>Status</th><th>Payment</th><th>Update</th></tr>
<?php foreach($orders as $o): ?>
<tr>
<td><?=$o['id']?></td>
<td><?=$o['customer_name']?></td>
<td>₦<?=$o['total']?></td>
<td><?=$o['status']?></td>
<td><?=$o['payment_status']?></td>
<td>
<form method="POST" action="<?=BASE_URL?>index.php?page=staff_update_status">
<input type="hidden" name="order_id" value="<?=$o['id']?>">
<select name="status" class="form-select mb-1">
<option <?=$o['status']=='Pending'?'selected':''?>>Pending</option>
<option <?=$o['status']=='Processing'?'selected':''?>>Processing</option>
<option <?=$o['status']=='Delivered'?'selected':''?>>Delivered</option>
<option <?=$o['status']=='Cancelled'?'selected':''?>>Cancelled</option>
</select>
<button class="btn btn-primary btn-sm">Update</button>
</form>
</td>
</tr>
<?php endforeach; ?>
</table>
<?php include 'views/templates/footer.php'; ?>
