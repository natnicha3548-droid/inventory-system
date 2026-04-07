<?php include('../config/db.php'); ?>
<?php include('../includes/header.php'); ?>

<h2 class="mb-3">📦 รายการสินค้า</h2>

<a href="create.php" class="btn btn-primary mb-3">+ เพิ่มสินค้า</a>

<table class="table table-hover bg-white">
    <thead class="table-dark">
        <tr>
            <th>ชื่อสินค้า</th>
            <th>หมวดหมู่</th>
            <th>ราคา</th>
            <th>สต็อก</th>
            <th>จัดการ</th>
        </tr>
    </thead>

    <?php
    $res = $conn->query("
SELECT p.*, c.name as category_name
FROM products p
LEFT JOIN categories c ON p.category_id = c.id
");

    while ($r = $res->fetch_assoc()) {
        echo "<tr>
<td>{$r['name']}</td>
<td>{$r['category_name']}</td>
<td>{$r['price']} บาท</td>
<td>{$r['stock_quantity']}</td>
<td>
<a href='edit.php?id={$r['id']}' class='btn btn-warning btn-sm'>แก้ไข</a>
<a href='delete.php?id={$r['id']}' class='btn btn-danger btn-sm'>ลบ</a>
</td>
</tr>";
    }
    ?>
</table>

<?php include('../includes/footer.php'); ?>