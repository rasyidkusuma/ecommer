# Ecommerce PHP Project

## Setup
1. Copy `c:\ecommerce` ke folder web server Anda, misalnya `C:\xampp\htdocs\ecommerce`.
2. Jalankan Apache dan MySQL.
3. Pastikan database `ecommerce` sudah dibuat dan koneksi di `koneksi.php` benar.
4. Jika belum ada, jalankan upgrade schema:
   - `http://localhost/ecommerce/db/upgrade_schema.php`
5. Untuk membuat admin default, buka:
   - `http://localhost/ecommerce/db/create_admin.php`

## Login
- Admin default: `admin` / `admin123`
- User: daftar melalui `user/register.php`

## Fitur
- Responsive Bootstrap layout
- Dark mode toggle
- Produk dengan pagination dan kategori
- Keranjang, checkout, wishlist
- User registration/login
- Admin dashboard
- Placeholder Midtrans & RajaOngkir integration

## Notes
- Isi `config.php` dengan API key Midtrans dan RajaOngkir jika ingin menggunakan layanan tersebut.
