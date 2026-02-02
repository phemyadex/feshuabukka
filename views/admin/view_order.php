<?php include __DIR__ . '/../templates/header.php'; ?>

<div class="container mt-4">
    <h2>Order #<?= $order['id'] ?></h2>

    <div class="card mb-3">
        <div class="card-body">
            <p><strong>Customer:</strong> <?= htmlspecialchars($order['name'] ?? '') ?></p>
            <p><strong>Total:</strong> ₦<?= number_format($order['total'],2) ?></p>
            <p><strong>Status:</strong> <?= ucfirst($order['status']) ?></p>
            <p><strong>Payment Ref:</strong> <?= $order['payment_ref'] ?? '-' ?></p>
        </div>
    </div>

    <h4>Items</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Food</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($items as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td><?= $item['quantity'] ?></td>
                <td><?= number_format($item['price'],2) ?></td>
                <td><?= number_format($item['price']*$item['quantity'],2) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <form method="POST" action="index.php?page=update_order&id=<?= $order['id'] ?>" class="mt-3">
        <div class="row">
            <div class="col-md-4">
                <select name="status" class="form-control">
                    <option value="pending" <?= $order['status']=='pending'?'selected':'' ?>>Pending</option>
                    <option value="paid" <?= $order['status']=='paid'?'selected':'' ?>>Paid</option>
                    <option value="completed" <?= $order['status']=='completed'?'selected':'' ?>>Completed</option>
                    <option value="cancelled" <?= $order['status']=='cancelled'?'selected':'' ?>>Cancelled</option>
                </select>
            </div>
            <div class="col-md-4">
                <button class="btn btn-primary">Update Status</button>
                <a href="index.php?page=admin_orders" class="btn btn-secondary">Back</a>
            </div>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>
