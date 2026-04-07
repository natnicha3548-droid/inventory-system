<?php include('../config/db.php'); ?>
<?php include('../includes/header.php'); ?>

<h2 class="mb-4">🛒 ระบบขายสินค้า (POS)</h2>

<div class="card p-4">

    <form method="POST" action="add_to_cart.php">

        <!-- เลือกสินค้า -->
        <label>📦 เลือกสินค้า</label>
        <select name="product_id" id="product" class="form-control mb-3" required>
            <option value="">-- กรุณาเลือกสินค้า --</option>

            <?php
            $res = $conn->query("SELECT * FROM products");
            while ($p = $res->fetch_assoc()) {
                echo "<option value='{$p['id']}' data-price='{$p['price']}'>
{$p['name']} ({$p['price']} บาท)
</option>";
            }
            ?>
        </select>

        <!-- แสดงสินค้า -->
        <div id="productName" class="alert alert-info" style="display:none;"></div>

        <!-- จำนวน -->
        <input type="number" name="quantity" id="qty" class="form-control mb-3"
            placeholder="กรอกจำนวน" disabled>

        <button class="btn btn-primary">เพิ่มสินค้า</button>

    </form>

</div>

<h4 class="mt-4">🧾 รายการสินค้า</h4>

<table class="table bg-white">
    <tr>
        <th>สินค้า</th>
        <th>จำนวน</th>
        <th>ราคา</th>
        <th>รวม</th>
    </tr>

    <?php
    $total = 0;

    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $sum = $item['price'] * $item['qty'];
            $total += $sum;

            echo "<tr>
<td>{$item['name']}</td>
<td>{$item['qty']}</td>
<td>{$item['price']}</td>
<td>$sum</td>
</tr>";
        }
    }
    ?>

    <tr>
        <td colspan="3"><b>รวมทั้งหมด</b></td>
        <td><b><?php echo $total; ?></b></td>
    </tr>

</table>

<form action="checkout.php" method="POST">
    <button class="btn btn-success">💰 ชำระเงิน</button>
</form>

<script>
    // อ้าง element
    let product = document.getElementById("product");
    let qty = document.getElementById("qty");
    let nameBox = document.getElementById("productName");

    // เมื่อเลือกสินค้า
    product.addEventListener("change", function() {

        let name = this.options[this.selectedIndex].text;

        if (this.value !== "") {
            qty.disabled = false; // เปิดช่องจำนวน
            nameBox.style.display = "block";
            nameBox.innerHTML = "📦 คุณเลือก: <b>" + name + "</b>";
        } else {
            qty.disabled = true;
            qty.value = "";
            nameBox.style.display = "none";
        }

    });
</script>

<?php include('../includes/footer.php'); ?>