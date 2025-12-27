# Sistem Pendukung Keputusan Pemilihan Supplier Terbaik (SWARA)

Ringkasan: aplikasi web sederhana untuk menentukan supplier terbaik menggunakan metode SWARA.

Persyaratan:
- XAMPP (Apache + PHP + MySQL)
- Import `supplier_swara.sql` ke MySQL

Langkah menjalankan (Windows + XAMPP):
1. Salin folder proyek ke `C:\xampp\htdocs\supplier4` atau set VirtualHost ke folder ini.
2. Buka phpMyAdmin atau command line MySQL, lalu impor `supplier_swara.sql` (termasuk data awal):

```sql
-- di phpMyAdmin: import file db.sql
-- atau di shell mysql:
mysql -u root -p < path_to/db.sql
```

3. Pastikan `config.php` mengarah ke credential MySQL Anda (default root, password kosong)
4. Buka browser: `http://localhost/supplier4/index.php`

Alur penggunaan:
- Masukkan/ubah Kriteria (menu Data Kriteria)
- Masukkan/ubah Supplier (menu Data Supplier)
- Masukkan nilai untuk setiap supplier per kriteria (menu Nilai Supplier)
- Jalankan perhitungan bobot SWARA (menu Bobot SWARA)
- Lihat perhitungan akhir dan ranking (menu Perhitungan & Ranking)

Catatan:
- Tidak ada sistem login untuk kemudahan demo lokal.
- Metode SWARA diimplementasikan sesuai langkah: Kj = Sj + 1; Q1=1; Qj=Qj-1/Kj; Wj = Qj / sum(Qj).
