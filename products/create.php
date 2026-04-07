<?php include('../config/db.php'); ?>
<?php include('../includes/header.php'); ?>

<h2 class="mb-4">➕ เพิ่มสินค้า</h2>

<div class="card p-4">
    <form action="store.php" method="POST">

        <input name="name" class="form-control mb-3" placeholder="ชื่อสินค้า">

        <select name="category_id" class="form-control mb-3">
            <option value="">-- เลือกหมวดหมู่ --</option>
            <?php
            $cats = $conn->query("SELECT * FROM categories");
            while ($c = $cats->fetch_assoc()) {
                echo "<option value='{$c['id']}'>{$c['name']}</option>";
            }
            ?>
        </select>

        <input name="sku" class="form-control mb-3" placeholder="SKU">
        <input name="price" class="form-control mb-3" placeholder="ราคา">
        <input name="stock_quantity" class="form-control mb-3" placeholder="จำนวนสินค้า">
        <input name="min_stock" class="form-control mb-3" placeholder="จำนวนขั้นต่ำ">

        <button class="btn btn-success">💾 บันทึก</button>

    </form>
</div>

<?php include('../includes/footer.php'); ?>