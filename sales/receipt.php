<?php include('../config/db.php'); ?>
<?php include('../includes/header.php'); ?>

<?php
$id = $_GET['id'];

$sale = $conn->query("SELECT * FROM sales WHERE id=$id")->fetch_assoc();
$items = $conn->query("
SELECT si.*, p.name 
FROM sale_items si
JOIN products p ON si.product_id = p.id
WHERE sale_id=$id
");
?>

<h2>🧾 ใบเสร็จ</h2>

<table class="table bg-white">
    <tr>
        <th>สินค้า</th>
        <th>จำนวน</th>
        <th>ราคา</th>
        <th>รวม</th>
    </tr>

    <?php while ($i = $items->fetch_assoc()) {
        $sum = $i['quantity'] * $i['price'];

        echo "<tr>
<td>{$i['name']}</td>
<td>{$i['quantity']}</td>
<td>{$i['price']}</td>
<td>$sum</td>
</tr>";
    } ?>

    <tr>
        <td colspan="3"><b>รวมทั้งหมด</b></td>
        <td><b><?php echo $sale['total']; ?></b></td>
    </tr>

</table>

<?php include('../includes/footer.php'); ?>