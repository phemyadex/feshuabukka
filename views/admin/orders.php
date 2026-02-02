<?php include __DIR__ . '/../templates/header.php'; ?>

<div class="container mt-4">
    <h2>Orders</h2>

    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <table class="table table-bordered table-striped mt-3">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Customer</th>
                <th>Customer Email</th>
                <th>Payment Status</th>
                <th>Total (₦)</th>
                <th>Status</th>
                <th>Payment Ref</th>
                <th>Date</th>
                <th width="200">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($orders as $order): ?>
            
            <tr>
                <td><?= $order['id'] ?></td>
                <td><?= htmlspecialchars($order['customer_name'] ?? 'N/A') ?></td>
                <td><?= htmlspecialchars($order['email'] ?? 'N/A') ?></td>
                <td>
                    <span class="badge bg-<?= $order['payment_status'] =='paid'?'success':'warning' ?>">
                        <?= ucfirst($order['payment_status'] ?? 'N/A') ?>
                    </span>
               
                <td><?= number_format($order['total'], 2) ?></td>
                <td>
                    <!-- ✅ Editable status -->
                                <form method="POST"
                                    action="index.php?page=update_order_status"
                                    class="d-flex align-items-center">

                                    <input type="hidden" name="order_id"
                                        value="<?= (int)($order['id'] ?? 0) ?>">

                                    <?php if (($order['status'] ?? '') !== 'Delivered'): ?>
                                        <select
                                            name="status"
                                            class="form-select form-select-sm me-2"
                                            onchange="this.form.submit()"
                                        >
                                            <?php
                                            $statuses = ['pending', 'processing', 'delivered'];
                                            foreach ($statuses as $statusOption):
                                                $selected = ($order['status'] ?? '') === $statusOption ? 'selected' : '';
                                            ?>
                                                <option value="<?= $statusOption ?>" <?= $selected ?>>
                                                    <?= ucfirst($statusOption) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    <?php else: ?>
                                        <!-- Optional: show plain text instead -->
                                        <span class="badge bg-success">
                                            Delivered
                                        </span>
                                    <?php endif; ?>


                                    <noscript>
                                        <button class="btn btn-sm btn-primary">Update</button>
                                    </noscript>
                                </form>
                    
                </td>
                <td><?= $order['payment_ref'] ?? '-' ?></td>
                <td><?= date('d M Y', strtotime($order['created_at'])) ?></td>
                <td>
                    <a href="index.php?page=view_order&id=<?= $order['id'] ?>" class="btn btn-sm btn-info">View</a>
                    <a href="index.php?page=delete_order&id=<?= $order['id'] ?>" 
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Delete order?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>
