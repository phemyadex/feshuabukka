<?php include 'views/templates/header.php'; ?>
<h2>Your Cart</h2>
<?php if(count($cart)==0): ?>
<p>No items in cart. <a href="<?=BASE_URL?>index.php?page=menu">Browse Menu</a></p>
<?php else: ?>
<table class="table table-bordered">
<tr><th>Food</th><th>Qty</th><th>Price</th><th>Total</th></tr>
<?php $total=0; foreach($cart as $item): 
$subtotal=$item['quantity']*$item['price']; $total+=$subtotal; ?>
<tr>
<td><?=$item['name']?></td>
<td>
    <input 
        type="number" 
        name="quantity[<?= $item['id'] ?>]" 
        value="<?= max(1, (int)$item['quantity']) ?>" 
        min="1" 
        step="1"
        required
    >
</td>


<td>₦<?=$item['price']?></td>
<td>₦<?=$subtotal?></td>

</tr>
<?php endforeach; ?>
<tr><td colspan="3"><strong>Total</strong></td><td><strong>₦<?=$total?></strong></td></tr>
</table>
<form method="POST" action="<?=BASE_URL?>index.php?page=checkout">
<button class="btn btn-success">Proceed to Checkout</button>
</form>
<?php endif; ?>
<?php include 'views/templates/footer.php'; ?>
