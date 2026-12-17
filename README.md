# LaundryCrafty — Manajemen Laundry

Aplikasi PHP native dan MySQL untuk mencatat transaksi laundry. Aplikasi menyediakan operasi CRUD transaksi, pencarian pelanggan, dan filter status pengambilan.

## Fitur

- Melihat daftar transaksi, jumlah pesanan, pesanan yang belum diambil, dan total pendapatan.
- Mencari transaksi berdasarkan nama pelanggan atau kategori.
- Memfilter transaksi berdasarkan status pengambilan.
- Menambahkan, mengubah, dan menghapus transaksi.
- Menghitung total harga dari berat cucian dan harga per kilogram.
- Validasi input di server, prepared statements, dan tampilan responsif.

## Menjalankan di Arch Linux dengan XAMPP

### 1. Nyalakan XAMPP

Jalankan Apache dan MySQL XAMPP:

```bash
sudo xampp start
```

Apache dipakai untuk phpMyAdmin. MySQL menyimpan data aplikasi.

### 2. Impor database

1. Buka `http://localhost/phpmyadmin`.
2. Pilih tab **Import** di menu bagian atas.
3. Klik **Choose File / Pilih File**, lalu pilih `database.sql` dari folder proyek ini.
4. Gulir ke bawah dan klik **Import / Go / Kirim**.
5. Pastikan database `crud_laundry` muncul di daftar sebelah kiri.

File `database.sql` akan membuat database dan tabel `transaksi`.

### 3. Jalankan aplikasi menggunakan PHP XAMPP

Gunakan PHP bawaan XAMPP agar ekstensi `pdo_mysql` tersedia. Dari terminal, masuk ke folder proyek lalu jalankan:

```bash
cd "/home/flaze/Projects/PWeb/Web-Programming-Week-11-CRUD"
/opt/lampp/bin/php -S localhost:8000
```

Biarkan terminal tetap terbuka selama aplikasi digunakan. Jika server PHP lama masih berjalan, hentikan dengan `Ctrl+C` sebelum menjalankan perintah di atas.

### 4. Buka aplikasi

Buka `http://localhost:8000` di browser. `http://localhost/phpmyadmin` digunakan untuk mengelola database.

## Konfigurasi database

Konfigurasi bawaan XAMPP umumnya memakai `root` tanpa password. Nilainya ada di `config.php`:

```php
$host = '127.0.0.1';
$database = 'crud_laundry';
$username = 'root';
$password = '';
```

Sesuaikan nilai tersebut jika konfigurasi MySQL XAMPP-mu berbeda.

## Struktur proyek

```text
├── config.php    # Koneksi PDO MySQL dan helper escaping HTML
├── database.sql  # Database dan tabel transaksi
├── form.php      # Form tambah dan edit transaksi
├── hapus.php     # Menghapus transaksi
├── index.php     # Ringkasan, pencarian, filter, dan daftar transaksi
├── style.css     # Tampilan responsif
└── README.md
```
