<?php
// Get statistics
$kriteria_count = count(fetch_all('SELECT id_kriteria FROM kriteria'));
$supplier_count = count(fetch_all('SELECT id_supplier FROM supplier'));
$nilai_count = count(fetch_all('SELECT id_nilai FROM nilai_supplier'));
$bobot_calculated = count(fetch_all('SELECT id_kriteria FROM kriteria WHERE bobot > 0'));

// Check if ready for ranking
$ready_for_ranking = ($kriteria_count > 0 && $supplier_count > 0 && $nilai_count > 0 && $bobot_calculated > 0);
?>

<div class="home-container">
  <!-- Hero Section -->
  <div class="hero-section mb-5">
    <div class="hero-content">
      <div class="hero-badge mb-3">
        <i class="bi bi-star-fill"></i> Sistem Pendukung Keputusan
      </div>
      <h1 class="hero-title">
        Metode <span class="text-gradient">SWARA</span>
      </h1>
      <p class="hero-subtitle">
       SISTEM PENDUKUNG KEPUTUSAN PEMILIHAN SUPPLIER TERBAIK MENGGUNAKAN METODE SWARA
      </p>
      <div class="hero-actions mt-4">
        <a class="btn btn-primary btn-lg me-2" href="?page=kriteria">
          <i class="bi bi-play-circle"></i> Mulai Sekarang
        </a>
        <a class="btn btn-outline-primary btn-lg" href="?page=about">
          <i class="bi bi-info-circle"></i> Pelajari Lebih Lanjut
        </a>
      </div>
    </div>
    <div class="hero-visual">
      <div class="floating-card card-1">
        <i class="bi bi-clipboard-data"></i>
      </div>
      <div class="floating-card card-2">
        <i class="bi bi-trophy"></i>
      </div>
      <div class="floating-card card-3">
        <i class="bi bi-graph-up"></i>
      </div>
    </div>
  </div>

  <!-- Statistics Dashboard -->
  <div class="stats-section mb-5">
    <div class="row g-4">
      <div class="col-md-3 col-sm-6">
        <div class="stat-card stat-primary">
          <div class="stat-icon">
            <i class="bi bi-list-check"></i>
          </div>
          <div class="stat-content">
            <div class="stat-value"><?= $kriteria_count ?></div>
            <div class="stat-label">Kriteria</div>
          </div>
          <a href="?page=kriteria" class="stat-link">
            <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="stat-card stat-success">
          <div class="stat-icon">
            <i class="bi bi-people"></i>
          </div>
          <div class="stat-content">
            <div class="stat-value"><?= $supplier_count ?></div>
            <div class="stat-label">Supplier</div>
          </div>
          <a href="?page=supplier" class="stat-link">
            <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="stat-card stat-info">
          <div class="stat-icon">
            <i class="bi bi-clipboard-check"></i>
          </div>
          <div class="stat-content">
            <div class="stat-value"><?= $nilai_count ?></div>
            <div class="stat-label">Nilai Terisi</div>
          </div>
          <a href="?page=nilai_supplier" class="stat-link">
            <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="stat-card stat-warning">
          <div class="stat-icon">
            <i class="bi bi-calculator"></i>
          </div>
          <div class="stat-content">
            <div class="stat-value"><?= $bobot_calculated ?></div>
            <div class="stat-label">Bobot Dihitung</div>
          </div>
          <a href="?page=swara" class="stat-link">
            <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Quick Actions -->
  <div class="section-header mb-4">
    <h3><i class="bi bi-lightning-charge"></i> Akses Cepat</h3>
    <p class="text-muted">Navigasi cepat ke fitur utama sistem</p>
  </div>

  <div class="row g-4 mb-5">
    <div class="col-lg-3 col-md-6">
      <div class="feature-card">
        <div class="feature-icon feature-icon-primary">
          <i class="bi bi-list-check"></i>
        </div>
        <div class="feature-content">
          <h5 class="feature-title">Data Kriteria</h5>
          <p class="feature-desc">Kelola kriteria penilaian untuk proses SWARA. Tambah, edit, atau hapus kriteria sesuai kebutuhan.</p>
          <a href="?page=kriteria" class="feature-link">
            Kelola Kriteria <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>

    <div class="col-lg-3 col-md-6">
      <div class="feature-card">
        <div class="feature-icon feature-icon-success">
          <i class="bi bi-people"></i>
        </div>
        <div class="feature-content">
          <h5 class="feature-title">Data Supplier</h5>
          <p class="feature-desc">Kelola daftar supplier yang akan dibandingkan. Tambahkan informasi supplier secara lengkap.</p>
          <a href="?page=supplier" class="feature-link">
            Kelola Supplier <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>

    <div class="col-lg-3 col-md-6">
      <div class="feature-card">
        <div class="feature-icon feature-icon-info">
          <i class="bi bi-clipboard-data"></i>
        </div>
        <div class="feature-content">
          <h5 class="feature-title">Nilai Supplier</h5>
          <p class="feature-desc">Masukkan nilai untuk setiap supplier berdasarkan kriteria yang telah ditentukan.</p>
          <a href="?page=nilai_supplier" class="feature-link">
            Input Nilai <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>

    <div class="col-lg-3 col-md-6">
      <div class="feature-card">
        <div class="feature-icon feature-icon-warning">
          <i class="bi bi-calculator"></i>
        </div>
        <div class="feature-content">
          <h5 class="feature-title">Bobot SWARA</h5>
          <p class="feature-desc">Hitung bobot kriteria menggunakan metode SWARA dengan proses perhitungan yang transparan.</p>
          <a href="?page=swara" class="feature-link">
            Hitung Bobot <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Workflow Guide -->
  <div class="workflow-section mb-5">
    <div class="section-header mb-4">
      <h3><i class="bi bi-diagram-3"></i> Alur Kerja Sistem</h3>
      <p class="text-muted">Ikuti langkah-langkah berikut untuk menggunakan sistem</p>
    </div>
    <div class="workflow-container">
      <div class="workflow-step">
        <div class="step-number">1</div>
        <div class="step-content">
          <h5>Data Kriteria</h5>
          <p>Tambahkan kriteria penilaian dengan urutan dan nilai Sj</p>
        </div>
        <div class="step-arrow">
          <i class="bi bi-arrow-right"></i>
        </div>
      </div>
      <div class="workflow-step">
        <div class="step-number">2</div>
        <div class="step-content">
          <h5>Data Supplier</h5>
          <p>Tambahkan supplier yang akan dinilai</p>
        </div>
        <div class="step-arrow">
          <i class="bi bi-arrow-right"></i>
        </div>
      </div>
      <div class="workflow-step">
        <div class="step-number">3</div>
        <div class="step-content">
          <h5>Input Nilai</h5>
          <p>Berikan nilai untuk setiap supplier pada setiap kriteria</p>
        </div>
        <div class="step-arrow">
          <i class="bi bi-arrow-right"></i>
        </div>
      </div>
      <div class="workflow-step">
        <div class="step-number">4</div>
        <div class="step-content">
          <h5>Hitung Bobot</h5>
          <p>Jalankan perhitungan bobot SWARA</p>
        </div>
        <div class="step-arrow">
          <i class="bi bi-arrow-right"></i>
        </div>
      </div>
      <div class="workflow-step">
        <div class="step-number">5</div>
        <div class="step-content">
          <h5>Lihat Ranking</h5>
          <p>Lihat hasil ranking supplier terbaik</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Status & Quick Start -->
  <?php if($ready_for_ranking): ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <div class="d-flex align-items-center">
      <i class="bi bi-check-circle-fill me-3 fs-4"></i>
      <div>
        <strong>Sistem siap untuk perhitungan!</strong> Semua data telah lengkap. 
        <a href="?page=ranking" class="alert-link">Lihat Ranking Sekarang</a>
      </div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  <?php else: ?>
  <div class="alert alert-info">
    <div class="d-flex align-items-center">
      <i class="bi bi-info-circle-fill me-3 fs-4"></i>
      <div>
        <strong>Mulai dengan langkah pertama:</strong> Pastikan data kriteria, supplier, dan nilai sudah lengkap sebelum melakukan perhitungan.
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>

<style>
.home-container {
  max-width: 1400px;
  margin: 0 auto;
}

/* Hero Section */
.hero-section {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-radius: 20px;
  padding: 4rem 3rem;
  color: white;
  position: relative;
  overflow: hidden;
  box-shadow: 0 20px 60px rgba(102, 126, 234, 0.3);
}

.hero-section::before {
  content: '';
  position: absolute;
  top: -50%;
  right: -50%;
  width: 200%;
  height: 200%;
  background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
  animation: rotate 20s linear infinite;
}

@keyframes rotate {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}

.hero-content {
  position: relative;
  z-index: 2;
}

.hero-badge {
  display: inline-block;
  background: rgba(255, 255, 255, 0.2);
  backdrop-filter: blur(10px);
  padding: 0.5rem 1rem;
  border-radius: 50px;
  font-size: 0.9rem;
  font-weight: 600;
}

.hero-title {
  font-size: 3.5rem;
  font-weight: 800;
  margin-bottom: 1rem;
  line-height: 1.2;
}

.text-gradient {
  background: linear-gradient(90deg, #FFD700, #FFA500);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.hero-subtitle {
  font-size: 1.2rem;
  opacity: 0.95;
  margin-bottom: 0;
  line-height: 1.6;
}

.hero-visual {
  position: absolute;
  right: 3rem;
  top: 50%;
  transform: translateY(-50%);
  z-index: 1;
}

.floating-card {
  position: absolute;
  width: 80px;
  height: 80px;
  background: rgba(255, 255, 255, 0.15);
  backdrop-filter: blur(10px);
  border-radius: 20px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 2rem;
  color: white;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}

.card-1 {
  top: -40px;
  right: 0;
  animation: float 3s ease-in-out infinite;
}

.card-2 {
  top: 50px;
  right: 100px;
  animation: float 3s ease-in-out infinite 0.5s;
}

.card-3 {
  top: 120px;
  right: 20px;
  animation: float 3s ease-in-out infinite 1s;
}

@keyframes float {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-20px); }
}

/* Statistics Cards */
.stats-section {
  margin-top: 3rem;
}

.stat-card {
  background: white;
  border-radius: 16px;
  padding: 1.5rem;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
  display: flex;
  align-items: center;
  gap: 1rem;
}

.stat-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 4px;
  height: 100%;
  transition: width 0.3s ease;
}

.stat-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
}

.stat-card:hover::before {
  width: 100%;
  opacity: 0.1;
}

.stat-primary::before { background: #0d6efd; }
.stat-success::before { background: #198754; }
.stat-info::before { background: #0dcaf0; }
.stat-warning::before { background: #ffc107; }

.stat-icon {
  width: 60px;
  height: 60px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.8rem;
  color: white;
  flex-shrink: 0;
}

.stat-primary .stat-icon { background: linear-gradient(135deg, #0d6efd, #0a58ca); }
.stat-success .stat-icon { background: linear-gradient(135deg, #198754, #146c43); }
.stat-info .stat-icon { background: linear-gradient(135deg, #0dcaf0, #0aa2c0); }
.stat-warning .stat-icon { background: linear-gradient(135deg, #ffc107, #ffca2c); }

.stat-content {
  flex: 1;
}

.stat-value {
  font-size: 2rem;
  font-weight: 700;
  color: #2c3e50;
  line-height: 1;
  margin-bottom: 0.25rem;
}

.stat-label {
  font-size: 0.9rem;
  color: #6c757d;
  font-weight: 500;
}

.stat-link {
  color: #6c757d;
  font-size: 1.2rem;
  transition: all 0.3s ease;
  text-decoration: none;
}

.stat-card:hover .stat-link {
  color: #0d6efd;
  transform: translateX(5px);
}

/* Section Header */
.section-header {
  text-align: center;
}

.section-header h3 {
  font-size: 2rem;
  font-weight: 700;
  color: #2c3e50;
  margin-bottom: 0.5rem;
}

/* Feature Cards */
.feature-card {
  background: white;
  border-radius: 16px;
  padding: 2rem;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
  transition: all 0.3s ease;
  height: 100%;
  display: flex;
  flex-direction: column;
}

.feature-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
}

.feature-icon {
  width: 70px;
  height: 70px;
  border-radius: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 2rem;
  color: white;
  margin-bottom: 1.5rem;
}

.feature-icon-primary { background: linear-gradient(135deg, #0d6efd, #0a58ca); }
.feature-icon-success { background: linear-gradient(135deg, #198754, #146c43); }
.feature-icon-info { background: linear-gradient(135deg, #0dcaf0, #0aa2c0); }
.feature-icon-warning { background: linear-gradient(135deg, #ffc107, #ffca2c); }

.feature-title {
  font-size: 1.3rem;
  font-weight: 700;
  color: #2c3e50;
  margin-bottom: 0.75rem;
}

.feature-desc {
  color: #6c757d;
  line-height: 1.6;
  margin-bottom: 1.5rem;
  flex: 1;
}

.feature-link {
  color: #0d6efd;
  font-weight: 600;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  transition: all 0.3s ease;
}

.feature-link:hover {
  gap: 1rem;
  color: #0a58ca;
}

/* Workflow */
.workflow-section {
  background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
  border-radius: 20px;
  padding: 3rem;
}

.workflow-container {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 1rem;
}

.workflow-step {
  flex: 1;
  min-width: 150px;
  text-align: center;
  position: relative;
  display: flex;
  flex-direction: column;
  align-items: center;
}

.step-number {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  background: linear-gradient(135deg, #667eea, #764ba2);
  color: white;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.5rem;
  font-weight: 700;
  margin-bottom: 1rem;
  box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.step-content h5 {
  font-weight: 700;
  color: #2c3e50;
  margin-bottom: 0.5rem;
}

.step-content p {
  color: #6c757d;
  font-size: 0.9rem;
  margin: 0;
}

.step-arrow {
  position: absolute;
  right: -2rem;
  top: 30px;
  color: #667eea;
  font-size: 1.5rem;
}

.workflow-step:last-child .step-arrow {
  display: none;
}

/* Responsive */
@media (max-width: 992px) {
  .hero-title {
    font-size: 2.5rem;
  }
  
  .hero-visual {
    display: none;
  }
  
  .workflow-container {
    flex-direction: column;
  }
  
  .step-arrow {
    display: none;
  }
}

@media (max-width: 768px) {
  .hero-section {
    padding: 2.5rem 1.5rem;
  }
  
  .hero-title {
    font-size: 2rem;
  }
  
  .hero-subtitle {
    font-size: 1rem;
  }
  
  .stat-card {
    flex-direction: column;
    text-align: center;
  }
}
</style>
