
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'views/templates/header.php';
?>

<div class="container py-5">
    <h2 class="mb-4">Your Cart</h2>

    <?php if (empty($cartItems)): ?>
        <div class="alert alert-info text-center">
            Your cart is empty.
        </div>

        <div class="text-center">
            <a href="<?= BASE_URL ?>index.php?page=menu" class="btn btn-primary">
                Go to Menu
            </a>
        </div>

    <?php else: ?>

        <form method="POST" action="<?= BASE_URL ?>index.php?page=cart_update">
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Food</th>
                            <th style="width:120px;">Qty</th>
                            <th>Price</th>
                            <th>Total</th>
                            <th style="width:80px;" class="d-none">Action</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                        $grandTotal = 0;
                        foreach ($cartItems as $item):
                            $qty   = max(1, (int)$item['quantity']);
                            $price = (float)$item['price'];
                            $total = $price * $qty;
                            $grandTotal += $total;
                        ?>
                            <tr>
                                <td><?= htmlspecialchars($item['name']) ?></td>

                                <td>
                                    <input
                                        type="number"
                                        name="quantity[<?= (int)$item['id'] ?>]"
                                        value="<?= $qty ?>"
                                        min="1"
                                        class="form-control form-control-sm text-center"
                                        onchange="this.form.submit()"
                                    >
                                </td>

                                <td>₦<?= number_format($price, 2) ?></td>

                                <td>₦<?= number_format($total, 2) ?></td>

                                <td class="d-none text-center">
                                    <a
                                        href="<?= BASE_URL ?>index.php? Page=cart_remove&id=<?= (int)$item['id'] ?>"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Remove this item?')"
                                    >
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    </tbody>
                </table>
            </div>
        </form>

        <div class="d-flex justify-content-between align-items-center mt-4">
            <a href="<?= BASE_URL ?>index.php?page=menu" class="btn btn-secondary btn-sm">
                ← Back to Menu
            </a>

            <h5 class="mb-0">
                Grand Total: <strong>₦<?= number_format($grandTotal, 2) ?></strong>
            </h5>
        </div>

        <div class="text-end mt-3">
            <a href="<?= BASE_URL ?>index.php?page=checkout" class="btn btn-success btn-lg">
                Proceed to Checkout
            </a>
        </div>

    <?php endif; ?>
</div>

<?php include 'views/templates/footer.php'; ?>
