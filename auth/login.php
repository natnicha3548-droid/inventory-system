<?php include('../includes/header.php'); ?>

<h2>เข้าสู่ระบบ</h2>

<form action="check.php" method="POST" class="card p-3">
    <input name="username" class="form-control mb-2" placeholder="Username">
    <input name="password" type="password" class="form-control mb-2" placeholder="Password">
    <button class="btn btn-primary">เข้าสู่ระบบ</button>
</form>

<?php include('../includes/footer.php'); ?>