<?php include 'views/templates/header.php'; ?>
    <div class="container">
        <h2>Login</h2>
        <form method="POST" action="">
        <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-primary">Login</button>
        <p class="mt-2">Don't have an account? <a href="<?=BASE_URL?>index.php?page=register">Register</a></p>
        </form>
    </div>
<?php include 'views/templates/footer.php'; ?>
