<?php
session_start();
include 'koneksi.php';
include 'config.php';
include 'inc/header.php';

if(!isset($_SESSION['checkout'])){
    header('Location: checkout.php');
    exit;
}

$checkout = $_SESSION['checkout'];
?>
<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card shadow-sm">
      <div class="card-body">
        <h3 class="card-title mb-4">Pembayaran Midtrans</h3>
        <p><strong>Alamat:</strong> <?php echo nl2br(htmlspecialchars($checkout['address'])); ?></p>
        <p><strong>Pengiriman:</strong> <?php echo htmlspecialchars($checkout['shipping_option']); ?></p>
        <p><strong>Total Bayar:</strong> Rp. <?php echo number_format($checkout['total'],0,',','.'); ?></p>
        <?php if(MIDTRANS_CLIENT_KEY && MIDTRANS_SERVER_KEY): ?>
          <div class="alert alert-info">Midtrans sandbox diaktifkan. Pastikan kunci API di <code>config.php</code>.</div>
          <button id="payButton" class="btn btn-success">Bayar dengan Midtrans</button>
          <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?php echo MIDTRANS_CLIENT_KEY; ?>"></script>
          <script>
          document.getElementById('payButton').addEventListener('click', function(){
            Swal.fire('Fitur Midtrans','Token pembayaran harus di-generate dari server. Silakan implementasikan endpoint token di server Anda.','info');
          });
          </script>
        <?php else: ?>
          <div class="alert alert-warning">API Midtrans belum dikonfigurasi. Masukkan <code>MIDTRANS_CLIENT_KEY</code> dan <code>MIDTRANS_SERVER_KEY</code> di <code>config.php</code> untuk mengaktifkannya.</div>
          <button class="btn btn-secondary" onclick="Swal.fire('Demo','Pembayaran demo selesai.','success')">Selesaikan Pembayaran Demo</button>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php include 'inc/footer.php'; ?>