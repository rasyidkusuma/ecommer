<?php
session_start();
include 'koneksi.php';
include 'config.php';
include 'inc/header.php';

$cart = isset($_SESSION['cart']) && is_array($_SESSION['cart']) ? $_SESSION['cart'] : [];
if(empty($cart)){
    echo '<div class="alert alert-warning">Keranjang kosong. <a href="index.php">Belanja sekarang</a></div>';
    include 'inc/footer.php';
    exit;
}

$cartCounts = array_count_values($cart);
$ids = array_map('intval', array_keys($cartCounts));
$data = mysqli_query($conn, "SELECT * FROM produk WHERE id IN (" . implode(',', $ids) . ")");
$items = [];
$total = 0;
while($d = mysqli_fetch_assoc($data)){
    $quantity = $cartCounts[$d['id']];
    $items[] = $d + ['quantity' => $quantity];
    $total += $d['harga'] * $quantity;
}

$shipOptions = [
    ['service' => 'jne_reg', 'name' => 'JNE REG', 'cost' => 15000],
    ['service' => 'tiki_reg', 'name' => 'TIKI REG', 'cost' => 13000],
    ['service' => 'pos_kilat', 'name' => 'POS Kilat', 'cost' => 17000],
];

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $shippingOption = $_POST['shipping_option'];
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $shippingCost = floatval($_POST['shipping_cost']);
    $_SESSION['checkout'] = [
        'address' => $address,
        'shipping_option' => $shippingOption,
        'shipping_cost' => $shippingCost,
        'total' => $total + $shippingCost
    ];
    header('Location: payment_midtrans.php');
    exit;
}
?>
<div class="row">
  <div class="col-md-8">
    <div class="card mb-4">
      <div class="card-body">
        <h4>Detail Keranjang</h4>
        <?php foreach($items as $it): ?>
          <div class="d-flex justify-content-between align-items-center border-bottom py-3">
            <div>
              <strong><?php echo htmlspecialchars($it['nama_produk']); ?></strong><br>
              <small>Qty: <?php echo $it['quantity']; ?></small>
            </div>
            <div>Rp. <?php echo number_format($it['harga'] * $it['quantity'],0,',','.'); ?></div>
          </div>
        <?php endforeach; ?>
        <div class="mt-3 text-end">
          <strong>Subtotal: Rp. <?php echo number_format($total,0,',','.'); ?></strong>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-body">
        <h4>Pengiriman dan Pembayaran</h4>
        <form method="post" action="checkout.php">
          <div class="mb-3">
            <label class="form-label">Alamat Pengiriman</label>
            <textarea name="address" class="form-control" required><?php echo isset($_SESSION['user_logged_in']) ? '' : ''; ?></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Pilih Opsi Pengiriman</label>
            <select name="shipping_option" class="form-select" onchange="document.getElementById('shipping_cost').value = this.selectedOptions[0].dataset.cost;">
              <?php foreach($shipOptions as $option): ?>
                <option value="<?php echo $option['service']; ?>" data-cost="<?php echo $option['cost']; ?>"><?php echo $option['name']; ?> - Rp. <?php echo number_format($option['cost'],0,',','.'); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <input type="hidden" id="shipping_cost" name="shipping_cost" value="<?php echo $shipOptions[0]['cost']; ?>">
          <button class="btn btn-primary">Lanjut ke Pembayaran</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3 mb-3">
      <h5>Ringkasan Order</h5>
      <p>Subtotal: Rp. <?php echo number_format($total,0,',','.'); ?></p>
      <p>Estimasi Ongkos Kirim: Rp. <?php echo number_format($shipOptions[0]['cost'],0,',','.'); ?></p>
      <p><strong>Total Estimasi: Rp. <?php echo number_format($total + $shipOptions[0]['cost'],0,',','.'); ?></strong></p>
      <small class="text-muted">Jika ingin biaya kirim real gunakan API RajaOngkir dengan kunci di config.php.</small>
    </div>
  </div>
</div>
<?php include 'inc/footer.php'; ?>