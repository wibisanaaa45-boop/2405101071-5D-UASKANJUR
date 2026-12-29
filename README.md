# JUJUR MART – PHP + MySQL (Laragon)

Website kantin kampus: toko untuk mahasiswa (katalog, keranjang, checkout QRIS, struk PDF) dan dashboard untuk admin & manager.

## Cara pasang di Laragon
1. Salin folder ini ke `C:\laragon\www\jujurmart`.
2. Jalankan **Start All** di Laragon (Apache/Nginx + MySQL).
3. Buat database dengan mengimpor `database/schema.sql`:
   - HeidiSQL (Database → Run SQL file…) **atau** terminal Laragon: `mysql -u root < database/schema.sql`
4. Buka `http://localhost/jujurmart/` (atau `http://jujurmart.test/` bila Auto Virtual Hosts aktif).
5. Login admin: `http://localhost/jujurmart/login.php`

Pengaturan database ada di `config/config.php` (bawaan Laragon: user `root`, tanpa kata sandi). Butuh PHP 8.0+ dengan ekstensi `pdo_mysql` (aktif di Laragon).

## Akun awal
| Peran   | Username  | Kata sandi   |
|---------|-----------|--------------|
| Admin   | `admin`   | `admin123`   |
| Manager | `manager` | `manager123` |

Ganti lewat menu **Pengaturan** setelah login pertama.

## Struktur folder
```
jujurmart/
├── api/                  endpoint JSON untuk toko
│   ├── products.php        daftar produk
│   ├── orders.php          buat pesanan / riwayat
│   └── pay.php             pembayaran (simulasi QRIS)
├── assets/
│   ├── css/style.css       tema toko (biru/putih/abu, mode gelap)
│   ├── css/dashboard.css   tambahan gaya dashboard
│   └── js/app.js           aplikasi toko (katalog, keranjang, struk)
├── config/
│   ├── config.php          pengaturan aplikasi & database
│   └── database.php        koneksi PDO
├── dashboard/index.php   ringkasan, transaksi terbaru, stok menipis
├── database/schema.sql   skema tabel + data awal (28 produk, 2 akun)
├── includes/             functions.php, header.php, footer.php
├── products/index.php    kelola produk & stok (admin), lihat (manager)
├── reports/index.php     laporan penjualan + unduh CSV
├── settings/index.php    profil & ganti kata sandi
├── transactions/index.php daftar transaksi + filter
├── index.php             halaman toko
├── login.php  logout.php
└── README.md
```

## Hak akses
- **Admin:** semua menu, boleh ubah harga/stok dan tambah produk.
- **Manager:** melihat dashboard, produk, transaksi, laporan (tanpa mengubah data).

## Keamanan yang sudah ada
Kata sandi di-hash (`password_hash`), query memakai prepared statement, token CSRF pada semua form, sesi diperbarui saat login, pembatasan 5 percobaan login gagal per 5 menit, total pesanan dihitung server, stok dikunci saat transaksi (`FOR UPDATE`).

## Sebelum online (produksi)
- `api/pay.php` masih **simulasi** QRIS: siapa pun yang tahu kode pesanan bisa menandainya lunas. Ganti dengan webhook payment gateway (Midtrans/Xendit, dsb.) yang memverifikasi tanda tangan.
- Pakai HTTPS, ganti kata sandi bawaan, dan buat user MySQL khusus (jangan `root`).
- Folder `config/`, `includes/`, `database/` sudah diberi `.htaccess` agar tidak bisa dibuka langsung (Apache). Di Nginx tambahkan aturan `deny` yang setara.
- Riwayat pelanggan disimpan per perangkat (kode pesanan di `localStorage`); belum ada akun pelanggan (karena itu tidak ada `register.php`).
- Ilustrasi produk adalah SVG di `assets/js/app.js`; produk baru memakai gambar generik sampai foto dipasang.
