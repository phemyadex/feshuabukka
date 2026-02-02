<?php include BASE_PATH . '/views/templates/header.php'; ?>
<div class="container">
    <h2 class="mb-4">Dashboard</h2>

    <!-- Dashboard Stats -->
    <div class="row g-4 mb-4">
        <?php
        $stats = [
            ['title' => 'Total Orders', 'value' => (int)($totalOrders ?? 0), 'icon' => 'bi-receipt', 'bg' => 'primary'],
            ['title' => 'Total Sales', 'value' => '₦' . number_format($totalSales ?? 0, 2), 'icon' => 'bi-cash-stack', 'bg' => 'success'],
            ['title' => 'Total Customers', 'value' => (int)($totalCustomers ?? 0), 'icon' => 'bi-people-fill', 'bg' => 'warning'],
            ['title' => 'Total Foods', 'value' => (int)($totalFoods ?? 0), 'icon' => 'bi-basket-fill', 'bg' => 'danger'],
        ];
        foreach ($stats as $stat): ?>
            <div class="col-md-3">
                <div class="card text-white bg-<?= $stat['bg'] ?> text-center">
                    <div class="card-body">
                        <h5><?= $stat['title'] ?></h5>
                        <p class="display-6"><?= $stat['value'] ?></p>
                        <i class="bi <?= $stat['icon'] ?>" style="font-size:2rem;"></i>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Recent Orders -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Recent Orders</h5>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Order #</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($ordersDetailed)): ?>
                    <?php foreach ($ordersDetailed as $row):
                        $order  = $row['order'];
                        $items  = $row['items'] ?? [];
                        $total  = $row['total'] > 0 ? $row['total'] : ($order['total'] ?? 0);
                                    ?>
                        <tr>
                            <td>#<?= (int)($order['id'] ?? 0) ?></td>
                            <td><?= count($items) ?></td>
                            <td>₦<?= number_format($total, 2) ?></td>
                            <td>
                                <?php if (($order['status'] ?? '') === 'delivered'): ?>

                                <!-- ✅ Delivered: show green label only -->
                                <span class="badge bg-success">
                                    <?= ucfirst($order['status']) ?>
                                </span>

                            <?php else: ?>

                                <!-- ✅ Editable status -->
                                <form method="POST"
                                    action="index.php?page=update_order_status"
                                    class="d-flex align-items-center">

                                    <input type="hidden" name="order_id"
                                        value="<?= (int)($order['id'] ?? 0) ?>">

                                    <select name="status"
                                            class="form-select form-select-sm me-2"
                                            onchange="this.form.submit()">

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

                                    <noscript>
                                        <button class="btn btn-sm btn-primary">Update</button>
                                    </noscript>
                                </form>

                            <?php endif; ?>

                            </td>
                            <td>
                                <span class="badge bg-<?= ($order['payment_status'] ?? '') === 'paid' ? 'success' : 'warning' ?>">
                                    <?= ucfirst($order['payment_status'] ?? 'N/A') ?>
                                </span>
                            </td>
                            <td>
                                <a href="index.php?page=view_order&id=<?= (int)($order['id'] ?? 0) ?>" class="btn btn-sm btn-primary">View</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-3">No orders found</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include BASE_PATH . '/views/templates/footer.php'; ?>
