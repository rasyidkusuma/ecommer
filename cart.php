<?php
session_start();
include 'koneksi.php';
include 'inc/header.php';

$cart = isset($_SESSION['cart']) && is_array($_SESSION['cart']) ? $_SESSION['cart'] : [];
if(empty($cart)){
    echo '<div class="alert alert-warning">Keranjang kosong. <a href="index.php">Belanja sekarang</a></div>';
    include 'inc/footer.php';
    exit;
}

$counts = array_count_values($cart);
$ids = array_map('intval', array_keys($counts));
$data = mysqli_query($conn, "SELECT * FROM produk WHERE id IN (" . implode(',', $ids) . ")");
$total = 0;
?>
<div class="row">
  <div class="col-md-8">
    <div class="card mb-4">
      <div class="card-body">
        <h3 class="card-title">Keranjang Anda</h3>
        <?php while($d = mysqli_fetch_assoc($data)): ?>
          <?php $quantity = $counts[$d['id']]; $lineTotal = $d['harga'] * $quantity; $total += $lineTotal; ?>
          <div class="d-flex justify-content-between align-items-center border-bottom py-3">
            <div>
              <strong><?php echo htmlspecialchars($d['nama_produk']); ?></strong><br>
              <small>Qty: <?php echo $quantity; ?></small>
            </div>
            <div>
              <span class="me-3">Rp. <?php echo number_format($lineTotal,0,',','.'); ?></span>
              <a href="proses_cart.php?action=remove_cart&id=<?php echo $d['id']; ?>" class="btn btn-sm btn-outline-danger">Hapus</a>
            </div>
          </div>
        <?php endwhile; ?>
        <div class="text-end mt-3">
          <h5>Total: Rp. <?php echo number_format($total,0,',','.'); ?></h5>
          <a href="checkout.php" class="btn btn-success">Checkout</a>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include 'inc/footer.php'; ?>