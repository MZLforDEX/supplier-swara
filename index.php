<?php
require 'config.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$allowed = ['home','kriteria','supplier','nilai_supplier','swara','ranking','about'];
if(!in_array($page,$allowed)) $page = 'home';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistem Pendukung Keputusan - SWARA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css?v=2">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="?page=home">
      <img src="assets/img/logo.svg" alt="Logo" class="logo me-2" />
      <span>Toko Fajar Mario - SWARA</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="?page=home">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="?page=kriteria">Data Kriteria</a></li>
        <li class="nav-item"><a class="nav-link" href="?page=supplier">Data Supplier</a></li>
        <li class="nav-item"><a class="nav-link" href="?page=nilai_supplier">Nilai Supplier</a></li>
        <li class="nav-item"><a class="nav-link" href="?page=swara">Bobot Dan Perhitungan SWARA</a></li>
        <li class="nav-item"><a class="nav-link" href="?page=ranking">Ranking</a></li>
        <li class="nav-item"><a class="nav-link" href="?page=about">Tentang Sistem</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-4">
  <?php
    $file = $page . '.php';
    if (file_exists($file)) {
        include $file;
    } else {
        echo '<div class="alert alert-warning">Halaman tidak ditemukan: ' . htmlspecialchars($file) . '</div>';
    }
  ?>
</div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Navbar active link and scrolled shadow
(function(){
  function getQuery(name){
    const params = new URLSearchParams(window.location.search);
    return params.get(name) || 'home';
  }
  function markActive(){
    const page = getQuery('page');
    document.querySelectorAll('.navbar .nav-link').forEach(a=>{
      a.classList.remove('active');
      const href = a.getAttribute('href') || '';
      if(href.indexOf('page=' + page) !== -1 || (page==='home' && href.indexOf('page=home') !== -1)){
        a.classList.add('active');
      }
    });
  }
  function onScroll(){
    const nav = document.querySelector('.navbar');
    if(!nav) return;
    if(window.scrollY > 8) nav.classList.add('scrolled'); else nav.classList.remove('scrolled');
  }
  document.addEventListener('DOMContentLoaded', function(){
    markActive();
    onScroll();
    window.addEventListener('popstate', markActive);
    window.addEventListener('scroll', onScroll, {passive:true});
  });
})();
</script>
</body>
</html>
