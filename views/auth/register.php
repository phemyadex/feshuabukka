<?php include 'views/templates/header.php'; ?>
<div class="container">
    <h2>Register</h2>
    <form method="POST" action="">
    <div class="mb-3">
    <label>Name</label>
    <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
    <label>Phone</label>
    <input type="text" name="phone" class="form-control" required>
    </div>
    <div class="mb-3">
    <label>Password</label>
    <input type="password" name="password" class="form-control" required>
    </div>
    <button class="btn btn-success">Register</button>
    <p class="mt-2">Already have an account? <a href="<?=BASE_URL?>index.php?page=login">Login</a></p>
    </form>
</div>
<?php include 'views/templates/footer.php'; ?>
