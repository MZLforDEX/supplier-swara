<div class="about-container">
  <!-- Header -->
  <div class="about-header mb-5">
    <h1 class="mb-3"><i class="bi bi-info-circle-fill text-primary"></i> Tentang Sistem</h1>
    <p class="lead text-muted">
      Sistem Pendukung Keputusan untuk Pemilihan Supplier Terbaik menggunakan Metode SWARA
    </p>
  </div>

  <!-- Deskripsi Sistem -->
  <div class="card mb-4 border-0 shadow-sm">
    <div class="card-header bg-primary text-white">
      <h5 class="mb-0"><i class="bi bi-building"></i> Deskripsi Sistem</h5>
    </div>
    <div class="card-body">
      <p>
        Sistem ini dikembangkan untuk membantu <strong>Toko Fajar Mario</strong> di <strong>Kolaka, Sulawesi Tenggara</strong> 
        dalam mengambil keputusan untuk memilih supplier terbaik. Sistem menggunakan metode <strong>SWARA (Step-wise Weight Assessment Ratio Analysis)</strong> 
        yang merupakan salah satu metode Multi-Criteria Decision Making (MCDM) untuk menentukan bobot kriteria berdasarkan penilaian pakar.
      </p>
      <p class="mb-0">
        Dengan sistem ini, pengguna dapat mengelola data kriteria, data supplier, input nilai penilaian, menghitung bobot SWARA secara otomatis, 
        dan melihat ranking supplier terbaik berdasarkan perhitungan yang transparan dan dapat dipertanggungjawabkan.
      </p>
    </div>
  </div>

  <!-- Metode SWARA -->
  <div class="card mb-4 border-0 shadow-sm">
    <div class="card-header bg-success text-white">
      <h5 class="mb-0"><i class="bi bi-calculator"></i> Metode SWARA</h5>
    </div>
    <div class="card-body">
      <p>
        <strong>SWARA (Step-wise Weight Assessment Ratio Analysis)</strong> adalah metode pembobotan kriteria yang dikembangkan oleh 
        Kersuliene et al. (2010). Metode ini memungkinkan pakar untuk menentukan bobot kriteria secara berurutan berdasarkan tingkat kepentingan.
      </p>
      
      <h6 class="mt-4 mb-3"><i class="bi bi-list-ol"></i> Langkah-langkah Perhitungan SWARA:</h6>
      <ol>
        <li><strong>Mengurutkan kriteria</strong> berdasarkan tingkat kepentingan (urutan 1 = paling penting)</li>
        <li><strong>Menentukan nilai Sj</strong> (perbandingan kepentingan relatif terhadap kriteria sebelumnya)
          <ul>
            <li>Untuk kriteria urutan 1: Sj = 0 (tidak ada perbandingan)</li>
            <li>Untuk kriteria urutan 2, 3, dst.: Sj menunjukkan seberapa kurang penting dibandingkan kriteria sebelumnya</li>
          </ul>
        </li>
        <li><strong>Menghitung koefisien Kj</strong> = 1 + Sj</li>
        <li><strong>Menghitung bobot sementara Qj</strong>:
          <ul>
            <li>Q₁ = 1 (untuk kriteria pertama)</li>
            <li>Qj = Q(j-1) / Kj (untuk kriteria ke-j)</li>
          </ul>
        </li>
        <li><strong>Normalisasi bobot akhir Wj</strong> = Qj / ΣQj</li>
      </ol>

      <div class="alert alert-info mt-3 mb-0">
        <i class="bi bi-lightbulb"></i> <strong>Keunggulan Metode SWARA:</strong>
        <ul class="mb-0 mt-2">
          <li>Mudah dipahami dan diimplementasikan</li>
          <li>Memungkinkan penilaian berurutan berdasarkan tingkat kepentingan</li>
          <li>Hasil perhitungan transparan dan dapat dipertanggungjawabkan</li>
          <li>Cocok untuk pengambilan keputusan dengan kriteria yang memiliki hierarki kepentingan</li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Teknologi yang Digunakan -->
  <div class="card mb-4 border-0 shadow-sm">
    <div class="card-header bg-info text-white">
      <h5 class="mb-0"><i class="bi bi-code-slash"></i> Teknologi yang Digunakan</h5>
    </div>
    <div class="card-body">
      <div class="row">
        <div class="col-md-6">
          <h6 class="text-primary"><i class="bi bi-server"></i> Backend</h6>
          <ul>
            <li><strong>PHP 8.2+</strong> - Bahasa pemrograman server-side</li>
            <li><strong>MySQL/MariaDB</strong> - Database management system</li>
            <li><strong>XAMPP</strong> - Development environment</li>
          </ul>
        </div>
        <div class="col-md-6">
          <h6 class="text-success"><i class="bi bi-palette"></i> Frontend</h6>
          <ul>
            <li><strong>HTML5</strong> - Struktur halaman web</li>
            <li><strong>Bootstrap 5.3</strong> - Framework CSS untuk desain responsif</li>
            <li><strong>CSS3</strong> - Styling custom</li>
            <li><strong>JavaScript</strong> - Interaktivitas client-side</li>
            <li><strong>Bootstrap Icons</strong> - Icon library</li>
          </ul>
        </div>
      </div>
      <div class="alert alert-warning mt-3 mb-0">
        <i class="bi bi-shield-check"></i> <strong>Catatan Keamanan:</strong>
        Sistem ini dirancang untuk penggunaan lokal/internal. Tidak menggunakan sistem login untuk kemudahan demo dan pengembangan.
        Untuk penggunaan produksi, disarankan untuk menambahkan sistem autentikasi dan otorisasi.
      </div>
    </div>
  </div>

  <!-- Fitur Sistem -->
  <div class="card mb-4 border-0 shadow-sm">
    <div class="card-header bg-warning text-dark">
      <h5 class="mb-0"><i class="bi bi-star-fill"></i> Fitur Sistem</h5>
    </div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-6">
          <div class="d-flex align-items-start">
            <i class="bi bi-check-circle-fill text-success me-2 fs-5"></i>
            <div>
              <strong>Kelola Data Kriteria</strong>
              <p class="text-muted mb-0 small">Tambah, edit, dan hapus kriteria penilaian dengan urutan dan nilai Sj</p>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="d-flex align-items-start">
            <i class="bi bi-check-circle-fill text-success me-2 fs-5"></i>
            <div>
              <strong>Kelola Data Supplier</strong>
              <p class="text-muted mb-0 small">Tambah, edit, dan hapus data supplier yang akan dinilai</p>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="d-flex align-items-start">
            <i class="bi bi-check-circle-fill text-success me-2 fs-5"></i>
            <div>
              <strong>Input Nilai Supplier</strong>
              <p class="text-muted mb-0 small">Input nilai untuk setiap supplier pada setiap kriteria dengan skala 1-5</p>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="d-flex align-items-start">
            <i class="bi bi-check-circle-fill text-success me-2 fs-5"></i>
            <div>
              <strong>Perhitungan Bobot SWARA</strong>
              <p class="text-muted mb-0 small">Hitung bobot kriteria secara otomatis dengan tampilan detail perhitungan</p>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="d-flex align-items-start">
            <i class="bi bi-check-circle-fill text-success me-2 fs-5"></i>
            <div>
              <strong>Ranking Supplier</strong>
              <p class="text-muted mb-0 small">Tampilkan ranking supplier dengan podium Top 3 dan tabel lengkap</p>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="d-flex align-items-start">
            <i class="bi bi-check-circle-fill text-success me-2 fs-5"></i>
            <div>
              <strong>Dashboard & Statistik</strong>
              <p class="text-muted mb-0 small">Lihat statistik data dan status kesiapan sistem untuk perhitungan</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Cara Penggunaan -->
  <div class="card mb-4 border-0 shadow-sm">
    <div class="card-header bg-danger text-white">
      <h5 class="mb-0"><i class="bi bi-book"></i> Cara Penggunaan Sistem</h5>
    </div>
    <div class="card-body">
      <div class="row">
        <div class="col-md-12">
          <ol class="mb-0">
            <li class="mb-3">
              <strong>Kelola Data Kriteria</strong>
              <p class="text-muted mb-0 small">
                Buka menu "Data Kriteria", tambahkan kriteria penilaian dengan menentukan urutan kepentingan dan nilai Sj. 
                Pastikan kriteria urutan 1 memiliki nilai Sj = 0.
              </p>
            </li>
            <li class="mb-3">
              <strong>Kelola Data Supplier</strong>
              <p class="text-muted mb-0 small">
                Buka menu "Data Supplier", tambahkan supplier yang akan dinilai dengan mengisi kode, nama, dan alamat supplier.
              </p>
            </li>
            <li class="mb-3">
              <strong>Input Nilai Supplier</strong>
              <p class="text-muted mb-0 small">
                Buka menu "Nilai Supplier", isi nilai untuk setiap supplier pada setiap kriteria menggunakan skala 1-5 
                (dalam bentuk kata: Sangat baik, Baik, Cukup, Kurang, Buruk). Untuk kriteria harga, gunakan rentang harga.
              </p>
            </li>
            <li class="mb-3">
              <strong>Hitung Bobot SWARA</strong>
              <p class="text-muted mb-0 small">
                Buka menu "Bobot Dan Perhitungan SWARA", sistem akan menghitung bobot secara otomatis dan menampilkan 
                detail perhitungan lengkap dari langkah 1 hingga langkah 5.
              </p>
            </li>
            <li class="mb-3">
              <strong>Lihat Ranking</strong>
              <p class="text-muted mb-0 small">
                Buka menu "Ranking", sistem akan menampilkan ranking supplier terbaik dengan podium Top 3 dan tabel ranking lengkap 
                berdasarkan perhitungan score akhir.
              </p>
            </li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Informasi Tambahan -->
  <div class="card mb-4 border-0 shadow-sm">
    <div class="card-header bg-secondary text-white">
      <h5 class="mb-0"><i class="bi bi-info-square"></i> Informasi Tambahan</h5>
    </div>
    <div class="card-body">
      <div class="row">
        <div class="col-md-6">
          <h6><i class="bi bi-geo-alt"></i> Lokasi</h6>
          <p class="text-muted mb-3">
            <strong>Toko Fajar Mario</strong><br>
            Kolaka, Sulawesi Tenggara
          </p>
        </div>
        <div class="col-md-6">
          <h6><i class="bi bi-calendar"></i> Versi</h6>
          <p class="text-muted mb-3">
            <strong>Versi:</strong> 1.0<br>
            <strong>Tahun:</strong> 2025
          </p>
        </div>
      </div>
      <hr>
      <div class="alert alert-success mb-0">
        <i class="bi bi-check-circle-fill"></i> <strong>Sistem siap digunakan!</strong> 
        Pastikan database sudah diimport dan konfigurasi database di file <code>config.php</code> sudah sesuai dengan environment Anda.
      </div>
    </div>
  </div>

  <!-- Tombol Aksi -->
  <div class="text-center mb-4">
    <a href="?page=home" class="btn btn-primary btn-lg me-2">
      <i class="bi bi-house"></i> Kembali ke Beranda
    </a>
    <a href="?page=kriteria" class="btn btn-success btn-lg">
      <i class="bi bi-play-circle"></i> Mulai Menggunakan Sistem
    </a>
  </div>
</div>

<style>
.about-container {
  max-width: 1200px;
  margin: 0 auto;
}

.about-header h1 {
  color: #2c3e50;
  font-weight: 700;
}

.card {
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
  transform: translateY(-2px);
  box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

.card-header h5 {
  font-weight: 600;
}

code {
  background-color: #f8f9fa;
  padding: 2px 6px;
  border-radius: 4px;
  color: #d63384;
  font-size: 0.9em;
}
</style>
