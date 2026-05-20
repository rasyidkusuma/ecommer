<?php
include 'koneksi.php';
include 'inc/header.php';

$q = '';
if(isset($_GET['q'])){
    $q = mysqli_real_escape_string($conn, trim($_GET['q']));
}

$sql = "SELECT * FROM produk";
if($q !== ''){
    $sql .= " WHERE nama_produk LIKE '%$q%' OR deskripsi LIKE '%$q%'";
}

$data = mysqli_query($conn, $sql);
?>

<div class="row row-cols-1 row-cols-md-3 g-4">
<?php while($d = mysqli_fetch_array($data)){ ?>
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
          <a href="proses_cart.php?id=<?php echo $d['id']; ?>" class="btn btn-primary btn-sm">Add to Cart</a>
          <?php if(isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']===true): ?>
            <a href="edit.php?id=<?php echo $d['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
            <a href="hapus.php?id=<?php echo $d['id']; ?>" class="btn btn-danger btn-sm">Hapus</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
<?php } ?>
</div>

<?php include 'inc/footer.php'; ?>
