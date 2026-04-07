<?php include('config/db.php'); ?>
<?php include('includes/header.php'); ?>

<h2 class="mb-4">📊 แดชบอร์ด</h2>

<?php
$total = $conn->query("SELECT COUNT(*) t FROM products")->fetch_assoc()['t'];
$low = $conn->query("SELECT COUNT(*) l FROM products WHERE stock_quantity<=min_stock")->fetch_assoc()['l'];
$sales = $conn->query("SELECT SUM(total) s FROM sales")->fetch_assoc()['s'];
?>

<div class="row g-4">

    <div class="col-md-4">
        <div class="card p-4 text-center">
            <h5>📦 สินค้าทั้งหมด</h5>
            <h2><?php echo $total; ?></h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-4 text-center">
            <h5>⚠️ สินค้าใกล้หมด</h5>
            <h2><?php echo $low; ?></h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-4 text-center">
            <h5>💰 ยอดขายรวม</h5>
            <h2><?php echo $sales ?? 0; ?> บาท</h2>
        </div>
    </div>

</div>

<?php include('includes/footer.php'); ?>