<!-- <?php
// Assuming controllers passed these variables:
// $total_orders, $total_sales, $total_customers, $total_foods
?>

<?php include BASE_PATH . '/views/templates/header.php'; ?>

<h2 class="mb-4">Dashboard</h2>

<div class="row g-4">

    <!-- Total Orders -->
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body text-center">
                <h5>Total Orders</h5>
                <p class="display-6"><?= isset($total_orders) ? $total_orders : 0 ?></p>
                <i class="bi bi-cart-fill" style="font-size:2rem;"></i>
            </div>
        </div>
    </div>

    <!-- Total Sales -->
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body text-center">
                <h5>Total Sales</h5>
                <p class="display-6">₦<?= isset($total_sales) ? number_format($total_sales,2) : '0.00' ?></p>
                <i class="bi bi-currency-dollar" style="font-size:2rem;"></i>
            </div>
        </div>
    </div>

    <!-- Total Customers -->
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body text-center">
                <h5>Total Customers</h5>
                <p class="display-6"><?= isset($total_customers) ? $total_customers : 0 ?></p>
                <i class="bi bi-people-fill" style="font-size:2rem;"></i>
            </div>
        </div>
    </div>

    <!-- Total Foods -->
    <div class="col-md-3">
        <div class="card text-white bg-danger">
            <div class="card-body text-center">
                <h5>Total Foods</h5>
                <p class="display-6"><?= isset($total_foods) ? $total_foods : 0 ?></p>
                <i class="bi bi-basket-fill" style="font-size:2rem;"></i>
            </div>
        </div>
    </div>

</div>

<!-- Recent Orders Table -->
<div class="mt-5">
    <h4>Recent Orders</h4>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>#Order ID</th>
                <th>Customer</th>
                <th>Total</th>
                <th>Status</th>
                <th>Payment</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($recent_orders)): ?>
                <?php foreach($recent_orders as $order): ?>
                    <tr>
                        <td><?= $order['id'] ?></td>
                        <td><?= $order['customer_name'] ?></td>
                        <td>₦<?= number_format($order['total'],2) ?></td>
                        <td><?= $order['status'] ?></td>
                        <td><?= ucfirst($order['payment_status']) ?></td>
                        <td><?= $order['created_at'] ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6" class="text-center">No recent orders</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include BASE_PATH . '/views/templates/footer.php'; ?> -->
