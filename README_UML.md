# Dokumentasi UML - Sistem Pendukung Keputusan SWARA

## Tentang Sistem

Sistem Pendukung Keputusan untuk pemilihan supplier terbaik menggunakan metode **SWARA (Step-wise Weight Assessment Ratio Analysis)**. Sistem ini dikembangkan untuk **Toko Fajar Mario** di Kolaka, Sulawesi Tenggara.

**Teknologi:**
- Backend: PHP 8.2+ dengan MySQL/MariaDB
- Frontend: HTML5, Bootstrap 5.3, CSS3
- Database: MySQL/MariaDB (XAMPP)
- Tidak menggunakan sistem login (untuk kemudahan demo lokal)

---

## Daftar File Dokumentasi UML

### 1. Use Case Diagram (PlantUML)
- **File:** `USE_CASE_DIAGRAM.puml`
- **Format:** PlantUML (.puml)
- **Deskripsi:** Diagram use case lengkap dengan 7 use case utama dan relasi antar use case
- **Isi:**
  - UC1: Kelola Data Kriteria
  - UC2: Kelola Data Supplier
  - UC3: Input Nilai Supplier
  - UC4: Hitung Bobot SWARA
  - UC5: Lihat Ranking Supplier
  - UC6: Lihat Beranda/Dashboard
  - UC7: Lihat Informasi Sistem
- **Relasi:**
  - UC3 memerlukan UC1 dan UC2 (include)
  - UC4 memerlukan UC1 (include)
  - UC5 memerlukan UC3 dan UC4 (include)

### 2. Use Case & Flowchart Dokumentasi (Markdown)
- **File:** `USECASE_FLOWCHART.md`
- **Format:** Markdown dengan diagram Mermaid
- **Deskripsi:** Dokumentasi lengkap use case, flowchart, dan activity diagram dalam format Mermaid
- **Mencakup:**
  - Use Case Diagram (Mermaid)
  - Flowchart Utama - Alur Penggunaan Sistem
  - Activity Diagram - Proses Perhitungan SWARA
  - Activity Diagram - Proses Ranking Supplier
  - Flowchart Detail - Proses Input Nilai
  - Flowchart Detail - Proses Perhitungan Ranking
  - Penjelasan detail setiap Use Case dengan Precondition, Main Flow, dan Postcondition

### 3. Verifikasi Perhitungan SWARA
- **File:** `VERIFIKASI_SWARA.md`
- **Format:** Markdown
- **Deskripsi:** Dokumentasi verifikasi perhitungan SWARA dan analisis kode
- **Mencakup:**
  - Analisis kode perhitungan
  - Verifikasi rumus SWARA
  - Contoh perhitungan manual
  - Kesimpulan verifikasi

---

## Cara Menggunakan Diagram

### Untuk File PlantUML (.puml)

#### 1. Online (PlantUML Web Server)
1. Buka https://www.plantuml.com/plantuml/uml/
2. Copy isi file `USE_CASE_DIAGRAM.puml`
3. Paste ke editor online
4. Diagram akan otomatis dirender

#### 2. VS Code Extension
1. Install extension "PlantUML" di VS Code
2. Buka file `USE_CASE_DIAGRAM.puml`
3. Tekan `Alt + D` untuk preview diagram
4. Tekan `Ctrl + Shift + P` → "PlantUML: Export Current Diagram" untuk export

#### 3. Command Line (PlantUML JAR)
```bash
# Download PlantUML jar dari https://plantuml.com/download
java -jar plantuml.jar USE_CASE_DIAGRAM.puml

# Export ke PNG
java -jar plantuml.jar -tpng USE_CASE_DIAGRAM.puml

# Export ke SVG
java -jar plantuml.jar -tsvg USE_CASE_DIAGRAM.puml

# Export ke PDF
java -jar plantuml.jar -tpdf USE_CASE_DIAGRAM.puml
```

#### 4. Online Tools Lainnya
- **PlantText:** https://www.planttext.com/
- **PlantUML Editor:** https://plantuml-editor.kkeisuke.com/
- **PlantUML Online:** https://www.plantuml.com/plantuml/uml/

### Untuk File Markdown dengan Diagram Mermaid

#### 1. VS Code dengan Extension Mermaid
1. Install extension "Markdown Preview Mermaid Support" di VS Code
2. Buka file `USECASE_FLOWCHART.md`
3. Tekan `Ctrl + Shift + V` untuk preview markdown
4. Diagram Mermaid akan otomatis dirender

#### 2. Online Mermaid Editor
1. Buka https://mermaid.live/
2. Copy kode Mermaid dari `USECASE_FLOWCHART.md`
3. Paste ke editor online
4. Diagram akan otomatis dirender dan dapat diexport

#### 3. GitHub/GitLab
- File markdown dengan diagram Mermaid akan otomatis dirender di GitHub/GitLab
- Buka file `USECASE_FLOWCHART.md` di repository untuk melihat diagram

#### 4. VS Code dengan Markdown Preview Enhanced
1. Install extension "Markdown Preview Enhanced"
2. Buka file `USECASE_FLOWCHART.md`
3. Klik kanan → "Markdown Preview Enhanced: Open Preview"
4. Diagram akan dirender dengan baik

---

## Struktur Sistem

### Halaman Utama (index.php)
Sistem menggunakan routing sederhana dengan parameter `?page=`:
- `?page=home` - Halaman Beranda/Dashboard
- `?page=kriteria` - Kelola Data Kriteria
- `?page=supplier` - Kelola Data Supplier
- `?page=nilai_supplier` - Input Nilai Supplier
- `?page=swara` - Hitung Bobot SWARA
- `?page=ranking` - Lihat Ranking Supplier
- `?page=about` - Informasi Sistem

### Alur Penggunaan Sistem
```
1. Beranda (Dashboard)
   ↓
2. Kelola Data Kriteria
   - Tambah/Edit/Hapus kriteria
   - Set urutan dan nilai Sj
   ↓
3. Kelola Data Supplier
   - Tambah/Edit/Hapus supplier
   ↓
4. Input Nilai Supplier
   - Input nilai 1-5 untuk setiap supplier per kriteria
   - Skala berbentuk kata (Sangat baik, Baik, Cukup, Kurang, Buruk)
   - Untuk kriteria harga: rentang harga
   ↓
5. Hitung Bobot SWARA
   - Sistem menghitung otomatis:
     * Kj = 1 + Sj
     * Q₁ = 1, Qj = Q(j-1) / Kj
     * Wj = Qj / ΣQj
   - Menampilkan detail perhitungan lengkap
   ↓
6. Lihat Ranking Supplier
   - Normalisasi nilai (Benefit/Cost)
   - Hitung score = Σ(norm × bobot)
   - Tampilkan ranking dengan podium Top 3
```

### Use Case Diagram Struktur
```
Pengguna/Admin
    ↓
Sistem SWARA
    ├── UC1: Kelola Data Kriteria
    ├── UC2: Kelola Data Supplier
    ├── UC3: Input Nilai Supplier (memerlukan UC1, UC2)
    ├── UC4: Hitung Bobot SWARA (memerlukan UC1)
    ├── UC5: Lihat Ranking (memerlukan UC3, UC4)
    ├── UC6: Lihat Beranda/Dashboard
    └── UC7: Lihat Informasi Sistem
```

### Proses Perhitungan SWARA
```
1. Urutkan kriteria berdasarkan urutan
2. Ambil nilai Sj untuk setiap kriteria
3. Hitung Kj = 1 + Sj
4. Hitung Qj:
   - Q₁ = 1
   - Qj = Q(j-1) / Kj (untuk j > 1)
5. Hitung ΣQj (total semua Qj)
6. Normalisasi: Wj = Qj / ΣQj
7. Simpan bobot Wj ke database
```

### Proses Ranking Supplier
```
1. Ambil data kriteria, supplier, nilai, dan bobot
2. Untuk setiap supplier:
   a. Untuk setiap kriteria:
      - Jika Benefit: norm = nilai / max_nilai
      - Jika Cost: norm = min_nilai / nilai
      - score += norm × bobot
3. Urutkan supplier berdasarkan score (descending)
4. Tampilkan ranking dengan podium Top 3
```

---

## File-File Sistem

### File PHP Utama
- `index.php` - Router utama dan layout
- `config.php` - Konfigurasi database dan helper functions
- `home.php` - Halaman beranda/dashboard
- `kriteria.php` - CRUD data kriteria
- `supplier.php` - CRUD data supplier
- `nilai_supplier.php` - Input nilai supplier (matrix)
- `swara.php` - Perhitungan dan tampilan bobot SWARA
- `ranking.php` - Perhitungan dan tampilan ranking supplier
- `about.php` - Informasi tentang sistem

### File Database
- `supplier_swara.sql` - File SQL untuk import database (struktur + data)
- `db_swara.sql` - File SQL alternatif (jika ada)

### File Dokumentasi
- `README.md` - Dokumentasi utama sistem
- `README_UML.md` - Dokumentasi UML (file ini)
- `USECASE_FLOWCHART.md` - Dokumentasi use case dan flowchart
- `VERIFIKASI_SWARA.md` - Verifikasi perhitungan SWARA
- `USE_CASE_DIAGRAM.puml` - Diagram use case (PlantUML)

### File Assets
- `assets/css/style.css` - Stylesheet custom
- `assets/img/logo.svg` - Logo sistem

---

## Catatan Penting

1. **Format Diagram:**
   - PlantUML (`.puml`) untuk Use Case Diagram
   - Mermaid (dalam markdown) untuk Flowchart dan Activity Diagram

2. **Kompatibilitas:**
   - PlantUML dapat dirender di berbagai tools yang mendukung PlantUML
   - Mermaid dapat dirender di GitHub, GitLab, VS Code, dan editor markdown modern

3. **Export Diagram:**
   - PlantUML: PNG, SVG, PDF, atau format lainnya
   - Mermaid: PNG, SVG melalui editor online

4. **Edit:**
   - File `.puml` dapat diedit dengan text editor
   - File markdown dapat diedit dengan text editor atau VS Code

5. **Database:**
   - Sistem menggunakan database `supplier_swara`
   - Tabel utama: `kriteria`, `supplier`, `nilai_supplier`
   - Pastikan database sudah diimport sebelum menggunakan sistem

6. **Konfigurasi:**
   - Edit `config.php` untuk mengatur koneksi database
   - Default: host=127.0.0.1, user=root, password='', database=supplier_swara

---

## Metode SWARA yang Digunakan

Sistem mengimplementasikan metode **SWARA (Step-wise Weight Assessment Ratio Analysis)** dengan langkah-langkah:

1. **Urutkan kriteria** berdasarkan tingkat kepentingan (urutan 1 = paling penting)
2. **Tentukan nilai Sj** (perbandingan kepentingan relatif terhadap kriteria sebelumnya)
3. **Hitung koefisien Kj** = 1 + Sj
4. **Hitung bobot sementara Qj:**
   - Q₁ = 1
   - Qj = Q(j-1) / Kj (untuk j > 1)
5. **Normalisasi bobot akhir Wj** = Qj / ΣQj

**Verifikasi:** Total bobot (ΣWj) harus sama dengan 1.000000

---

**Dibuat untuk:** Sistem Pendukung Keputusan Pemilihan Supplier Terbaik menggunakan Metode SWARA  
**Lokasi:** Toko Fajar Mario, Kolaka, Sulawesi Tenggara  
**Versi:** 1.0  
**Tanggal:** 2025






