<?php include('../config/db.php'); ?>
<?php include('../includes/header.php'); ?>

<h2 class="mb-4">🔄 จัดการสต็อก</h2>

<div class="card p-4">

    <form action="store.php" method="POST">

        <!-- เลือกสินค้า -->
        <select name="product_id" id="product" class="form-control mb-3">
            <option value="">-- เลือกสินค้า --</option>

            <?php
            $res = $conn->query("SELECT * FROM products");
            while ($p = $res->fetch_assoc()) {
                echo "<option value='{$p['id']}'>
{$p['name']}
</option>";
            }
            ?>
        </select>

        <!-- แสดงชื่อสินค้า -->
        <div id="productName" class="alert alert-info" style="display:none;"></div>

        <!-- ประเภท -->
        <select name="type" class="form-control mb-3">
            <option value="IN">📥 รับเข้า (เพิ่มสต็อก)</option>
            <option value="OUT">📤 จ่ายออก (ลดสต็อก)</option>
        </select>

        <!-- จำนวน -->
        <input name="quantity" class="form-control mb-3" placeholder="กรอกจำนวน">

        <button class="btn btn-primary">💾 บันทึก</button>

    </form>

</div>

<script>
    let product = document.getElementById("product");
    let productName = document.getElementById("productName");

    product.addEventListener("change", function() {
        let name = this.options[this.selectedIndex].text;

        if (this.value) {
            productName.style.display = "block";
            productName.innerHTML = "📦 คุณกำลังจัดการสินค้า: <b>" + name + "</b>";
        } else {
            productName.style.display = "none";
        }
    });
</script>

<?php include('../includes/footer.php'); ?>