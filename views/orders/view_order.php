<?php include BASE_PATH . '/views/templates/header.php'; ?>

<script src="https://js.paystack.co/v1/inline.js"></script>
<div class="container">
    <h2 class="mb-4">Order #<?= htmlspecialchars($order['id']) ?></h2>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Status:</strong>
                <span class="badge bg-<?= $order['payment_status'] === 'paid' ? 'success' : 'warning' ?>">
                    <?= strtoupper($order['payment_status']) ?>
                </span>
            </p>

            <p><strong>Reference:</strong> <?= htmlspecialchars($order['payment_ref']) ?></p>
            <p><strong>Total:</strong> ₦<?= number_format($order['total'], 2) ?></p>
        </div>
    </div>

    <?php if (empty($orderItems)): ?>
        <div class="alert alert-warning">
            This order has no items.
        </div>
    <?php else: ?>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Food</th>
                <th>Image</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orderItems as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td>
                        <?php if (!empty($item['image'])): ?>
                            <img
                                src="<?= BASE_URL ?>uploads/<?= htmlspecialchars($item['image']) ?>"
                                alt="<?= htmlspecialchars($item['name']) ?>"
                                width="50"
                            >
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td><?= (int) $item['quantity'] ?></td>
                    <td>₦<?= number_format($item['price'], 2) ?></td>
                    <td>₦<?= number_format($item['quantity'] * $item['price'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="text-end mb-4">
        <h5>Total: ₦<?= number_format($totalAmount, 2) ?></h5>
    </div>

    <?php endif; ?>

    <!-- ✅ PAY BUTTON (ONLY IF UNPAID) -->
    <?php if ($order['payment_status'] !== 'paid'): ?>
        <!-- <button class="btn btn-success w-100 mb-3" onclick="payNow()">
            <i class="fas fa-credit-card"></i> Pay Now
        </button> -->
    <?php else: ?>
        <div class="alert alert-success">
            Payment completed successfully 🎉
        </div>
    <?php endif; ?>

    <a href="<?= BASE_URL ?>index.php?page=dashboard" class="btn btn-secondary">
        Back to Dashboard
    </a>
</div>
<script>
function payNow() {
    let handler = PaystackPop.setup({
        key: "<?= PAYSTACK_PUBLIC_KEY ?>",
        email: "<?= htmlspecialchars($_SESSION['email']) ?>",
        amount: <?= (int) ($order['total'] * 100) ?>,
        currency: "NGN",
        //ref: "<?= htmlspecialchars(isset($_SESSION['paystack_order_ref']) ? $_SESSION['paystack_order_ref']: $order['payment_ref']) ?>",
        ref: "<?= htmlspecialchars(isset($_SESSION['paystack_order_ref']) ? $_SESSION['paystack_order_ref']: $order['payment_ref']) ?>",

        callback: function(response){
            window.location.href =
                "<?= BASE_URL ?>index.php?page=paystack_callback&reference=" + response.reference;
        },
        onClose: function(){
            alert('Payment cancelled');
        }
    });
    handler.openIframe();
}
</script>

<?php include BASE_PATH . '/views/templates/footer.php'; ?>
