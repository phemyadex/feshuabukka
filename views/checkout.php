<?php include 'views/templates/header.php'; ?>
<div class="container mt-5">
    <h2>Checkout</h2>
    <p>Total Amount: ₦<?= number_format($total) ?></p>

    <form method="POST" action="<?= BASE_URL ?>index.php?page=pay">
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Pay with Paystack</button>
    </form>

    <h3 class="mt-4">Cart Items</h3>
    <ul class="list-group">
        <?php foreach ($cartItems as $item): ?>
            <li class="list-group-item">
                <?= $item['name'] ?> - ₦<?= number_format($item['price']) ?> x <?= $item['quantity'] ?>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
<?php include 'views/templates/footer.php'; ?>
