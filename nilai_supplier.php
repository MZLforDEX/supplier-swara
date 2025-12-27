<?php
// Input nilai supplier matrix
$kriteria = fetch_all('SELECT * FROM kriteria ORDER BY urutan ASC');
$suppliers = fetch_all('SELECT * FROM supplier ORDER BY id_supplier ASC');

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['save_values'])){
    // values are posted as nilai[ supplier_id ][ kriteria_id ]
    $vals = $_POST['nilai'] ?? [];
    foreach($vals as $sid => $arr){
        $sid = (int)$sid;
        foreach($arr as $kid => $v){
            $kid = (int)$kid;
            $n = max(1, min(5, (int)$v));
            // check if exists
            $res = $conn->query("SELECT id_nilai FROM nilai_supplier WHERE id_supplier={$sid} AND id_kriteria={$kid}");
            if($res && $res->num_rows>0){
                $conn->query("UPDATE nilai_supplier SET nilai={$n} WHERE id_supplier={$sid} AND id_kriteria={$kid}");
            }else{
                $conn->query("INSERT INTO nilai_supplier (id_supplier,id_kriteria,nilai) VALUES ({$sid},{$kid},{$n})");
            }
        }
    }
    $saved = true;
}

// load existing values
$existing = [];
$rows = fetch_all('SELECT * FROM nilai_supplier');
foreach($rows as $r) $existing[$r['id_supplier']][$r['id_kriteria']] = $r['nilai'];

// Opsi skala berbentuk kata per kriteria (nilai tetap 1-5)
function get_opsi_skala($k){
    $kode = strtoupper($k['kode_kriteria'] ?? '');
    $nama = strtolower($k['nama_kriteria'] ?? '');

    // Skala khusus untuk harga (cost)
    if($kode === 'C1' || str_contains($nama, 'harga')){
        return [
            5 => '5 - Sangat mahal (> Rp 3.000.000)',
            4 => '4 - Mahal (Rp 2.000.000 - Rp 3.000.000)',
            3 => '3 - Sedang (Rp 1.000.000 - Rp 2.000.000)',
            2 => '2 - Murah (Rp 500.000 - Rp 1.000.000)',
            1 => '1 - Sangat murah (< Rp 500.000)',
        ];
    }

    // Skala umum (benefit)
    return [
        5 => '5 - Sangat baik',
        4 => '4 - Baik',
        3 => '3 - Cukup',
        2 => '2 - Kurang',
        1 => '1 - Buruk',
    ];
}
?>
<div class="nilai-wrapper">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div>
      <h2 class="mb-1"><i class="bi bi-clipboard-check"></i> Input Nilai Supplier</h2>
      <p class="text-muted mb-0">Gunakan skala 1-5 dengan deskripsi kata untuk setiap kriteria.</p>
    </div>
    <div class="text-end">
      <span class="badge bg-primary">Kriteria: <?= count($kriteria) ?></span>
      <span class="badge bg-success">Supplier: <?= count($suppliers) ?></span>
    </div>
  </div>

  <?php if(isset($saved)): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="bi bi-check-circle"></i> Nilai berhasil disimpan.
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

    <!-- Tampilkan Matriks Keputusan setelah simpan -->
    <div class="card mb-4 border-success">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="bi bi-table"></i> Matriks Data Nilai Tersimpan</h5>
        </div>
        <div class="card-body">
            <p class="text-muted mb-2">Berikut adalah data matriks keputusan yang baru saja disimpan:</p>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-sm text-center">
                    <thead class="table-light">
                        <tr>
                            <th>Supplier</th>
                            <?php foreach($kriteria as $k): ?>
                                <th><?= htmlspecialchars($k['kode_kriteria']) ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($suppliers as $s): ?>
                        <tr>
                            <td class="text-start"><strong><?= htmlspecialchars($s['nama_supplier']) ?></strong></td>
                            <?php foreach($kriteria as $k): 
                                $v = $existing[$s['id_supplier']][$k['id_kriteria']] ?? '-';
                            ?>
                                <td>
                                    <span class="badge bg-light text-dark border"><?= $v ?></span>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
  <?php endif; ?>

  <div class="card mb-3 shadow-sm">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
      <div>
        <strong>Panduan Singkat</strong>
        <small class="text-muted d-block">Pilih nilai yang paling sesuai dengan kondisi supplier.</small>
      </div>
      <div class="d-flex gap-2 flex-wrap">
        <span class="badge bg-success">5 - Sangat baik</span>
        <span class="badge bg-info text-dark">4 - Baik</span>
        <span class="badge bg-secondary">3 - Cukup</span>
        <span class="badge bg-warning text-dark">2 - Kurang</span>
        <span class="badge bg-danger">1 - Buruk</span>
      </div>
    </div>
    <div class="card-body p-0">
      <form method="post">
        <div class="table-responsive nilai-table-container">
          <table class="table table-bordered table-sm table-striped align-middle mb-0">
          <thead class="table-light sticky-top">
            <tr>
              <th style="min-width:180px">Supplier \ Kriteria</th>
              <?php foreach($kriteria as $k): ?>
                <th class="text-center">
                  <div class="fw-bold"><?= htmlspecialchars($k['kode_kriteria']) ?></div>
                  <small class="text-muted"><?= htmlspecialchars($k['nama_kriteria']) ?></small><br>
                  <span class="badge bg-<?= $k['jenis']=='Benefit' ? 'success' : 'danger' ?>"><?= $k['jenis'] ?></span>
                </th>
              <?php endforeach; ?>
            </tr>
          </thead>
          <tbody>
            <?php foreach($suppliers as $s): ?>
            <tr>
              <td>
                <strong><?= htmlspecialchars($s['nama_supplier']) ?></strong>
                <br><small class="text-muted"><?= htmlspecialchars($s['kode_supplier']) ?></small>
              </td>
              <?php foreach($kriteria as $k): $v = $existing[$s['id_supplier']][$k['id_kriteria']] ?? 3; $opsi = get_opsi_skala($k); ?>
              <td>
                <select name="nilai[<?= $s['id_supplier'] ?>][<?= $k['id_kriteria'] ?>]" class="form-select form-select-sm nilai-select">
                  <?php foreach($opsi as $nilai => $label): ?>
                    <option value="<?= $nilai ?>" <?= ($v == $nilai) ? 'selected' : '' ?>><?= $label ?></option>
                  <?php endforeach; ?>
                </select>
              </td>
              <?php endforeach; ?>
            </tr>
            <?php endforeach; ?>
          </tbody>
          </table>
        </div>
        <div class="p-3 border-top d-flex gap-2 flex-wrap">
          <button name="save_values" class="btn btn-primary">
            <i class="bi bi-save"></i> Simpan Nilai
          </button>
          <a href="?page=swara" class="btn btn-outline-success">
            <i class="bi bi-calculator"></i> Hitung Bobot SWARA
          </a>
          <a href="?page=ranking" class="btn btn-outline-warning">
            <i class="bi bi-trophy"></i> Lihat Ranking
          </a>
        </div>
      </form>
    </div>
  </div>
</div>



<style>
.nilai-wrapper h2 { color:#2c3e50; }
.nilai-table-container { max-height: 70vh; }
.sticky-top { top: 0; z-index: 9; }
.table tbody tr:hover { background-color: #f6f9ff; }
.nilai-select { background-color:#fff; border-color:#e0e6ed; }
.card { border: 1px solid #e6e9ed; }
.card-header { border-bottom: 1px solid #e6e9ed; }
</style>
