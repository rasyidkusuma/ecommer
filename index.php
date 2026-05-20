<?php
session_start();
include 'koneksi.php';

$hasCategory = false;
$categories = [];
$catCheck = mysqli_query($conn, "SHOW COLUMNS FROM produk LIKE 'kategori'");
if($catCheck && mysqli_num_rows($catCheck) > 0){
    $hasCategory = true;
    $catRes = mysqli_query($conn, "SELECT DISTINCT kategori FROM produk WHERE kategori <> '' ORDER BY kategori ASC");
    while($cat = mysqli_fetch_assoc($catRes)){
        $categories[] = $cat;
    }
}

$q = isset($_GET['q']) ? mysqli_real_escape_string($conn, trim($_GET['q'])) : '';
$category = isset($_GET['category']) ? mysqli_real_escape_string($conn, trim($_GET['category'])) : '';
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 6;
$offset = ($page - 1) * $limit;
$where = '1';
if($q !== ''){
    $where .= " AND (nama_produk LIKE '%$q%' OR deskripsi LIKE '%$q%')";
}
if($hasCategory && $category !== ''){
    $where .= " AND kategori='$category'";
}

$countResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM produk WHERE $where");
$total = mysqli_fetch_assoc($countResult)['total'];
$totalPages = max(1, ceil($total / $limit));

$data = mysqli_query($conn, "SELECT * FROM produk WHERE $where ORDER BY id DESC LIMIT $offset, $limit");
include 'inc/header.php';
?>
<div class="row mb-4">
  <div class="col">
    <h2>Produk</h2>
    <p class="text-muted">Menampilkan <?php echo number_format(mysqli_num_rows($data)); ?> produk dari <?php echo number_format($total); ?></p>
  </div>
</div>
<div class="row row-cols-1 row-cols-md-3 g-4">
<?php while($d = mysqli_fetch_assoc($data)): ?>
  <div class="col">
    <div class="card h-100 shadow-sm">
      <?php if(!empty($d['gambar'])): ?>
        <img src="uploads/<?php echo htmlspecialchars($d['gambar']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($d['nama_produk']); ?>">
      <?php endif; ?>
      <div class="card-body d-flex flex-column">
        <h5 class="card-title"><?php echo htmlspecialchars($d['nama_produk']); ?></h5>
        <?php if($hasCategory && !empty($d['kategori'])): ?>
          <p class="badge bg-secondary"><?php echo htmlspecialchars($d['kategori']); ?></p>
        <?php endif; ?>
        <p class="card-text flex-grow-1"><?php echo htmlspecialchars($d['deskripsi']); ?></p>
        <p class="fw-bold">Rp. <?php echo number_format($d['harga'],0,',','.'); ?></p>
        <div class="d-flex gap-2 flex-wrap">
          <a href="proses_cart.php?action=add_cart&id=<?php echo $d['id']; ?>" class="btn btn-primary btn-sm">Add to Cart</a>
          <a href="proses_cart.php?action=add_wishlist&id=<?php echo $d['id']; ?>" class="btn btn-outline-warning btn-sm">Wishlist</a>
          <?php if(isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']===true): ?>
            <a href="edit.php?id=<?php echo $d['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
            <a href="hapus.php?id=<?php echo $d['id']; ?>" class="btn btn-danger btn-sm">Hapus</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
<?php endwhile; ?>
</div>
<nav aria-label="Page navigation">
  <ul class="pagination justify-content-center">
    <?php for($i=1; $i<=$totalPages; $i++): ?>
      <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
        <a class="page-link" href="index.php?q=<?php echo urlencode($q); ?>&category=<?php echo urlencode($category); ?>&page=<?php echo $i; ?>"><?php echo $i; ?></a>
      </li>
    <?php endfor; ?>
  </ul>
</nav>
<?php include 'inc/footer.php'; ?>