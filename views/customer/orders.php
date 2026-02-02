<?php include BASE_PATH . '/views/templates/header.php'; ?>
<div class="container">
    <h2>Your Orders</h2>

    <?php if (empty($orders)): ?>
        <p>No orders yet.</p>
    <?php else: ?>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Status</th>
                <th>Payment</th>
                <th>Total</th>
                <th>Date</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $row): ?>
                <?php $order = $row['order']; ?>
                <tr>
                    <td>#<?= (int)$order['id'] ?></td>
                    <td><?= ucfirst($order['status']) ?></td>
                    <td>
                        <span class="badge bg-<?= $order['payment_status'] === 'paid' ? 'success' : 'warning' ?>">
                            <?= ucfirst($order['payment_status']) ?>
                        </span>
                    </td>
                    <td>₦<?= number_format($row['total'], 2) ?></td>
                    <td><?= date('d M Y', strtotime($order['created_at'])) ?></td>
                    <td>
                        <a href="index.php?page=view_order&id=<?= (int)$order['id'] ?>"
                        class="btn btn-sm btn-primary">
                            View
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>
<?php include BASE_PATH . '/views/templates/footer.php'; ?>
