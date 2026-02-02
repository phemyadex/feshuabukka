<?php include 'views/templates/header.php'; ?>
<h2>Phone OTP Verification</h2>
<form method="POST" action="">
<div class="mb-3">
<label>Enter OTP sent to your phone</label>
<input type="text" name="otp" class="form-control" required>
</div>
<button class="btn btn-success">Verify OTP</button>
</form>
<?php include 'views/templates/footer.php'; ?>
