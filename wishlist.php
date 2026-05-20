<?php
session_start();
include 'koneksi.php';
include 'inc/header.php';

$wishlist = isset($_SESSION['wishlist']) && is_array($_SESSION['wishlist']) ? array_unique($_SESSION['wishlist']) : [];
if(empty($wishlist)){
    echo '<div class="alert alert-info">Wishlist kosong. <a href="index.php">Telusuri produk</a></div>';
    include 'inc/footer.php';
    exit;
}

$ids = array_map('intval', $wishlist);
$data = mysqli_query($conn, "SELECT * FROM produk WHERE id IN (" . implode(',', $ids) . ")");
?>
<div class="row row-cols-1 row-cols-md-3 g-4">
<?php while($d = mysqli_fetch_assoc($data)): ?>
  <div class="col">
    <div class="card h-100">
      <?php if(!empty($d['gambar'])): ?>
        <img src="uploads/<?php echo htmlspecialchars($d['gambar']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($d['nama_produk']); ?>">
      <?php endif; ?>
      <div class="card-body d-flex flex-column">
        <h5 class="card-title"><?php echo htmlspecialchars($d['nama_produk']); ?></h5>
        <p class="card-text flex-grow-1"><?php echo htmlspecialchars($d['deskripsi']); ?></p>
        <p class="fw-bold">Rp. <?php echo number_format($d['harga'],0,',','.'); ?></p>
        <div class="d-flex gap-2">
          <a href="proses_cart.php?action=add_cart&id=<?php echo $d['id']; ?>" class="btn btn-primary btn-sm">Add to Cart</a>
          <a href="proses_cart.php?action=remove_wishlist&id=<?php echo $d['id']; ?>" class="btn btn-danger btn-sm">Hapus</a>
        </div>
      </div>
    </div>
  </div>
<?php endwhile; ?>
</div>
<?php include 'inc/footer.php'; ?>