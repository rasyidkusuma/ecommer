<?php
include 'inc/header.php';
session_start();
include 'koneksi.php';

$cart = isset($_SESSION['cart']) && is_array($_SESSION['cart']) ? $_SESSION['cart'] : [];
if(empty($cart)){
    echo '<div class="alert alert-warning">Keranjang kosong. <a href="index.php">Belanja sekarang</a></div>';
    include 'inc/footer.php';
    exit;
}

$total = 0;
$ids = array_map('intval', $cart);
$ids_list = implode(',', $ids);

$data = mysqli_query($conn, "SELECT * FROM produk WHERE id IN ($ids_list)");
$items = [];
while($d = mysqli_fetch_assoc($data)){
    $items[] = $d;
}

foreach($items as $it){
    echo '<div class="d-flex justify-content-between align-items-center mb-2">';
    echo '<div>' . htmlspecialchars($it['nama_produk']) . '<br><small>Rp. ' . number_format($it['harga'],0,',','.') . '</small></div>';
    echo '<div>1 x Rp. ' . number_format($it['harga'],0,',','.') . '</div>';
    echo '</div>';
    $total += (int)$it['harga'];
}

echo '<hr>';
echo '<h5>Total: Rp. ' . number_format($total,0,',','.') . '</h5>';

echo '<a href="index.php" class="btn btn-secondary me-2">Lanjut Belanja</a>';
echo '<button id="checkoutBtn" class="btn btn-success">Checkout</button>';

?>

<script>
document.getElementById('checkoutBtn').addEventListener('click', function(){
  Swal.fire({
    title: 'Konfirmasi',
    text: 'Lanjutkan ke pembayaran? (demo)',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Ya, checkout'
  }).then((res)=>{
    if(res.isConfirmed){
      Swal.fire('Sukses','Proses checkout demo selesai.','success');
    }
  })
});
</script>

<?php include 'inc/footer.php'; ?>
