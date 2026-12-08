# Kelapa Aren Handy Craft — Katalog, Toko & Manajemen Stok (SIAP PAKAI)
PHP 8 Native + MySQL/MariaDB + HTML/CSS/JS. Semua file sudah lengkap di zip ini; tidak ada yang perlu digabung manual.

## CARA MENJALANKAN DI LAPTOP (XAMPP, Windows) — ikuti urut
1. **Install XAMPP** (versi PHP 8.x) dari apachefriends.org bila belum ada.
2. **Ekstrak zip ini.** Anda akan mendapat folder `umkm`.
3. **Pindahkan folder `umkm`** ke `C:\xampp\htdocs\` sehingga ada file `C:\xampp\htdocs\umkm\index.php`.
4. Buka **XAMPP Control Panel** → klik **Start** pada **Apache** dan **MySQL** (tulisan jadi hijau).
5. Buka browser: **http://localhost/phpmyadmin**
6. Klik tab **Import** → **Choose File** → pilih **`install_xampp.sql`** (ada di dalam folder umkm) → klik **Import** paling bawah. Tunggu sampai muncul tulisan hijau. (Database dan semua 9 tabel dibuat otomatis. Cukup SATU file ini.)
7. Buka **http://localhost/umkm/cek.php** → semua baris harus tertulis **OK**. (Jika ada GAGAL, lihat bagian Masalah di bawah.)
8. Buka web: **http://localhost/umkm/**

## Alamat penting
| Halaman | URL |
|---|---|
| Beranda (publik) | http://localhost/umkm/ |
| Katalog | http://localhost/umkm/catalog.php |
| Masuk (pembeli & tim, SATU halaman) | http://localhost/umkm/login.php |
| Daftar pembeli baru | http://localhost/umkm/register.php |
| Keranjang / Checkout | http://localhost/umkm/cart.php |
| Lacak pesanan | http://localhost/umkm/track.php |

## Akun login testing (password semua: `admin123`)
| Username | Peran | Boleh |
|---|---|---|
| owner | pemilik | semua + kelola akun tim |
| admin | admin | kelola barang, pesanan, beranda, pengaturan |
| produksi | produksi | lihat, stok masuk/keluar, tahapan pesanan, kendala |
Akun **pembeli** dibuat sendiri lewat halaman Daftar. Ganti password tim di menu **Akun Tim** (login owner).

## Tampilan
Tema hijau hutan + krem + emas. Beranda: hero, kotak sorotan (bisa diedit), bar kategori, kategori bulat dengan jumlah produk, promo, tentang kami, produk unggulan (otomatis dari produk terlaris/unggulan, ada tombol Tambah ke Keranjang), kontak.

## Alur toko
Pengunjung lihat beranda & katalog tanpa login → buka produk → **Tambah ke Keranjang / Beli Sekarang** → **Checkout** (diminta masuk/daftar) → isi data kirim → pesanan **tersimpan di web** → pembeli lihat di **Pesanan Saya**.
Admin: login → menu **Pesanan Web** (ada angka pesanan baru) → **Proses** → catat tahapan produksi/pengiriman.

## Mengelola isi web (tanpa ubah kode)
- **Tambah produk + foto:** login admin → *Stok & Katalog* → isi form di bawah (Jenis: *Barang jadi*, isi harga, pilih foto JPG/PNG/WEBP maks 2 MB). Foto otomatis tersimpan di folder `uploads/`. Tanpa foto, tampil placeholder "Foto segera hadir".
- **Produk unggulan di beranda:** centang "Produk unggulan" saat edit barang.
- **4 kotak di beranda:** menu *Tampilan Beranda* (ubah teks, link, urutan, hapus, tambah).
- **Judul/teks beranda, nomor WhatsApp, email, alamat:** menu *Pengaturan Situs*. **Ganti nomor WA contoh (6281234567890) dengan nomor asli!**
- **Stok masuk/keluar & peringatan stok menipis:** halaman *Stok & Katalog* dan *Dashboard*.
- **Ekspor Excel (CSV):** tombol di halaman Stok dan Pesanan.

## Masalah umum
| Masalah | Solusi |
|---|---|
| Apache tidak mau Start | Port 80 dipakai program lain (Skype/IIS). XAMPP → Apache **Config** → httpd.conf → ganti `Listen 80` jadi `Listen 8080`, lalu buka `http://localhost:8080/umkm/` |
| Halaman 404 | Pastikan lokasinya `htdocs\umkm\index.php`, bukan `htdocs\umkm\umkm\` |
| "Koneksi database gagal" | MySQL belum hijau, atau import belum dilakukan. Cek `config/db.php` (host localhost, user root, password kosong) |
| Import error | Hapus database `pjbl_ketahanan_umkm` di phpMyAdmin (tab Operations → Drop) lalu import ulang `install_xampp.sql`. Gunakan XAMPP (MariaDB). |
| cek.php ada yang GAGAL | Baca nama barisnya: tabel GAGAL = import belum sukses; uploads GAGAL = beri izin tulis ke folder `uploads` |
| Foto tidak bisa diupload | Ukuran maks 2 MB; format JPG/PNG/WEBP |
| Menu tanpa 🛒 Keranjang | Pastikan baris terakhir `includes/init.php` berisi `require_once __DIR__.'/shop.php';` (sudah ada di zip ini) |

## Struktur folder
```
umkm/
├─ index.php catalog.php product.php track.php login.php        (publik + login tim)
├─ cart.php checkout.php my_orders.php register.php customer_logout.php  (toko)
├─ admin/  dashboard items orders order_detail web_orders issues highlights settings users export logout
├─ config/db.php          (pengaturan koneksi & kontak cadangan)
├─ includes/init.php shop.php
├─ assets/css/style.css shop.css
├─ uploads/               (foto produk)
├─ install_xampp.sql      (SATU file database lengkap)
├─ cek.php                (cek instalasi — hapus sebelum dipublikasikan)
└─ README.md
```
Database (9 tabel): users, items, orders, order_stage_logs, operational_issues (dari rekan tim) + site_highlights, site_settings, customers, order_items.

## Sebelum presentasi
1. Ganti nomor WA & email (Pengaturan Situs) dan password akun tim. 2. Tambah 2–3 produk dengan foto. 3. Coba skenario: daftar pembeli → checkout → proses sebagai admin → cek di Pesanan Saya. 4. Hapus `cek.php` bila dipublikasikan.

## Keamanan & teknis (untuk dokumentasi)
PDO prepared statement · password di-hash · token CSRF di semua form · output di-escape · upload foto divalidasi MIME & nama diacak, eksekusi PHP di `uploads/` diblokir · akses admin dibatasi per peran · akun pembeli terpisah dari akun tim · path relatif.
Keterbatasan: pembayaran tidak ada di web (admin konfirmasi via WA/email); stok dikurangi manual saat barang dikirim; belum ada pagination.
