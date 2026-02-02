<?php
require_once 'views/templates/header.php';

// SAFELY resolve user email (session → order fallback)
$email = isset($_SESSION['email']) ? $_SESSION['email']: (isset($order['email']) ? $order['email']: null);

if (!$email) {
    $_SESSION['error'] = 'Unable to determine user email';
    redirect('index.php?page=dashboard');
    exit;
}
?>

<script src="https://js.paystack.co/v1/inline.js"></script>

<div class="container mt-5">
    <h2>Checkout Payment</h2>

    <div class="alert alert-info">
        <strong>Order Ref:</strong> <?= htmlspecialchars($reference) ?><br>
        <strong>Amount:</strong> ₦<?= number_format($amount / 100) ?>
    </div>

    <div class="alert alert-secondary">
        <strong>Email:</strong> <?= htmlspecialchars($email) ?>
    </div>

    <button
        class="btn btn-success w-100"
        onclick="payWithPaystack()"
    >
        Pay Now
    </button>
</div>

<script>
function payWithPaystack() {
    let handler = PaystackPop.setup({
        key: "<?= PAYSTACK_PUBLIC_KEY ?>",
        email: "<?= htmlspecialchars($email, ENT_QUOTES) ?>",
        amount: <?= (int) $amount ?>,
        currency: "NGN",
        ref: "<?= $reference ?>",
        callback: function (response) {
            window.location.href =
                "<?= BASE_URL ?>index.php?page=paystack_callback&reference=" + response.reference;
        },
        onClose: function () {
            alert('Payment cancelled');
        }
    });

    handler.openIframe();
}
</script>

<?php require_once 'views/templates/footer.php'; ?>
