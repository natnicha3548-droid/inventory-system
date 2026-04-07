<?php include('../config/db.php'); ?>
<?php include('../includes/header.php'); ?>

<?php
$id = $_GET['id'];
$p = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
?>

<h2>✏️ แก้ไขสินค้า</h2>

<div class="card p-4">
    <form action="update.php" method="POST">

        <input type="hidden" name="id" value="<?php echo $p['id']; ?>">

        <input name="name" value="<?php echo $p['name']; ?>" class="form-control mb-3">

        <select name="category_id" class="form-control mb-3">
            <?php
            $cats = $conn->query("SELECT * FROM categories");
            while ($c = $cats->fetch_assoc()) {
                $selected = ($c['id'] == $p['category_id']) ? "selected" : "";
                echo "<option value='{$c['id']}' $selected>{$c['name']}</option>";
            }
            ?>
        </select>

        <input name="price" value="<?php echo $p['price']; ?>" class="form-control mb-3">

        <button class="btn btn-warning">อัปเดต</button>
    </form>
</div>

<?php include('../includes/footer.php'); ?>