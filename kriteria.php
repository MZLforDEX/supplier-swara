<?php
// Kriteria CRUD and display
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    if(isset($_POST['add'])){
        $kode = $conn->real_escape_string($_POST['kode']);
        $nama = $conn->real_escape_string($_POST['nama']);
        $jenis = $conn->real_escape_string($_POST['jenis']);
        $urutan = (int)$_POST['urutan'];
        $sj = (float)$_POST['nilai_sj'];
        $conn->query("INSERT INTO kriteria (kode_kriteria,nama_kriteria,jenis,urutan,nilai_sj) VALUES ('{$kode}','{$nama}','{$jenis}',{$urutan},{$sj})");
    }
    if(isset($_POST['edit'])){
        $id = (int)$_POST['id_kriteria'];
        $kode = $conn->real_escape_string($_POST['kode']);
        $nama = $conn->real_escape_string($_POST['nama']);
        $jenis = $conn->real_escape_string($_POST['jenis']);
        $urutan = (int)$_POST['urutan'];
        $sj = (float)$_POST['nilai_sj'];
        $conn->query("UPDATE kriteria SET kode_kriteria='{$kode}',nama_kriteria='{$nama}',jenis='{$jenis}',urutan={$urutan},nilai_sj={$sj} WHERE id_kriteria={$id}");
    }
    if(isset($_POST['delete'])){
        $id = (int)$_POST['id_kriteria'];
        $conn->query("DELETE FROM kriteria WHERE id_kriteria={$id}");
    }
}

$kriteria = fetch_all('SELECT * FROM kriteria ORDER BY urutan ASC');
?>
<h2>Data Kriteria</h2>

<div class="alert alert-info mb-3">
  <i class="bi bi-info-circle"></i> <strong>Penting tentang Kolom "Urut":</strong><br>
  Kolom <strong>Urut</strong> menentukan urutan kepentingan kriteria dalam metode SWARA. 
  <ul class="mb-0 mt-2">
    <li><strong>Urut 1</strong> = Kriteria paling penting (nilai Sj = 0)</li>
    <li><strong>Urut 2, 3, dst.</strong> = Kriteria dengan tingkat kepentingan menurun</li>
    <li>Urutan ini digunakan untuk menghitung bobot SWARA secara berurutan</li>
    <li>Nilai Sj menunjukkan perbandingan kepentingan relatif terhadap kriteria sebelumnya</li>
  </ul>
</div>



<div class="row">
  <div class="col-md-6">
    <div class="table-responsive">
      <table class="table table-sm table-striped">
      <thead><tr><th>#</th><th>Kode</th><th>Nama</th><th>Jenis</th><th>Urutan <i class="bi bi-question-circle" data-bs-toggle="tooltip" title="Urutan kepentingan: 1 = paling penting"></i></th><th>Sj</th><th>Bobot</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach($kriteria as $k): ?>
        <tr>
          <td><?= $k['id_kriteria'] ?></td>
          <td><?= htmlspecialchars($k['kode_kriteria']) ?></td>
          <td><?= htmlspecialchars($k['nama_kriteria']) ?></td>
          <td><?= $k['jenis'] ?></td>
          <td><?= $k['urutan'] ?></td>
          <td><?= $k['nilai_sj'] ?></td>
          <td><?= round($k['bobot'],4) ?></td>
          <td>
            <button class="btn btn-sm btn-outline-primary" onclick="editRow(<?= $k['id_kriteria'] ?>, '<?= htmlspecialchars(addslashes($k['kode_kriteria'])) ?>', '<?= htmlspecialchars(addslashes($k['nama_kriteria'])) ?>', '<?= $k['jenis'] ?>', <?= $k['urutan'] ?>, <?= $k['nilai_sj'] ?>)">Edit</button>
            <form method="post" style="display:inline" onsubmit="return confirm('Hapus kriteria?')">
              <input type="hidden" name="id_kriteria" value="<?= $k['id_kriteria'] ?>">
              <button name="delete" class="btn btn-sm btn-outline-danger">Hapus</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
      </table>
    </div>
  </div>
  <div class="col-md-6">
    <h5 id="form-title">Tambah Kriteria</h5>
    <form method="post" id="kriteria-form">
      <input type="hidden" name="id_kriteria" id="id_kriteria">
      <div class="mb-2"><label class="form-label">Kode</label><input class="form-control" name="kode" id="kode"></div>
      <div class="mb-2"><label class="form-label">Nama</label><input class="form-control" name="nama" id="nama"></div>
      <div class="mb-2"><label class="form-label">Jenis</label>
        <select name="jenis" id="jenis" class="form-select"><option>Benefit</option><option>Cost</option></select></div>
      <div class="mb-2">
        <label class="form-label">
          Urutan <span class="text-danger">*</span>
          <i class="bi bi-question-circle text-muted" data-bs-toggle="tooltip" title="Urutan kepentingan kriteria. 1 = paling penting, 2 = kedua terpenting, dst. Urutan ini menentukan bagaimana bobot SWARA dihitung."></i>
        </label>
        <input type="number" name="urutan" id="urutan" class="form-control" value="1" min="1" required>
        <small class="text-muted">
          <i class="bi bi-lightbulb"></i> <strong>Tips:</strong> Urutkan dari yang paling penting (1) hingga yang paling tidak penting. 
          Kriteria dengan urutan 1 akan memiliki nilai Sj = 0 (tidak ada perbandingan).
        </small>
      </div>
      <div class="mb-2">
        <label class="form-label">
          Nilai Sj <span class="text-danger">*</span>
          <i class="bi bi-question-circle text-muted" data-bs-toggle="tooltip" title="Nilai perbandingan kepentingan relatif terhadap kriteria sebelumnya. Untuk urutan 1, nilai Sj = 0."></i>
        </label>
        <input type="text" name="nilai_sj" id="nilai_sj" class="form-control" value="0" required>
        <small class="text-muted">
          <i class="bi bi-info-circle"></i> Nilai Sj menunjukkan seberapa besar kepentingan kriteria ini dibandingkan kriteria sebelumnya. 
          Contoh: 0.20 berarti 20% lebih penting dari kriteria sebelumnya.
        </small>
      </div>
      <div>
        <button type="submit" name="add" class="btn btn-primary" id="btn-add">Tambah</button>
        <button type="submit" name="edit" class="btn btn-success d-none" id="btn-edit">Simpan Perubahan</button>
        <button type="button" class="btn btn-secondary" onclick="resetForm()">Batal</button>
      </div>
    </form>
  </div>
</div>
<div><hr></div>

<!-- Tabel Penjelasan Nilai Sj -->
<div class="card mb-4 border-info">
  <div class="card-header bg-info text-white">
    <h5 class="mb-0"><i class="bi bi-table"></i> Penjelasan Nilai Sj (Perbandingan Kepentingan)</h5>
  </div>
  <div class="card-body">
    <p class="text-muted mb-3">
      Nilai <strong>Sj</strong> menunjukkan seberapa besar kepentingan relatif kriteria ke-j dibandingkan dengan kriteria sebelumnya (kriteria ke-(j-1)). 
      Nilai ini digunakan dalam perhitungan koefisien <strong>Kj = 1 + Sj</strong>.
    </p>
    <div class="table-responsive">
      <table class="table table-bordered table-hover mb-0">
        <thead class="table-light">
          <tr>
            <th>Kriteria</th>
            <th class="text-center" style="width: 80px;">Urutan</th>
            <th class="text-center" style="width: 100px;">Sj</th>
            <th>Makna</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>Harga</strong></td>
            <td class="text-center">1</td>
            <td class="text-center"><strong class="text-primary">0</strong></td>
            <td>Paling penting (tidak dibandingkan)</td>
          </tr>
          <tr>
            <td><strong>Kualitas Barang</strong></td>
            <td class="text-center">2</td>
            <td class="text-center"><strong>0.20</strong></td>
            <td>20% kurang penting dari Harga</td>
          </tr>
          <tr>
            <td><strong>Ketepatan Pengiriman</strong></td>
            <td class="text-center">3</td>
            <td class="text-center"><strong>0.15</strong></td>
            <td>15% kurang penting dari Kualitas</td>
          </tr>
          <tr>
            <td><strong>Ketersediaan Stok</strong></td>
            <td class="text-center">4</td>
            <td class="text-center"><strong>0.10</strong></td>
            <td>10% kurang penting dari Ketepatan</td>
          </tr>
          <tr>
            <td><strong>Pelayanan</strong></td>
            <td class="text-center">5</td>
            <td class="text-center"><strong>0.05</strong></td>
            <td>5% kurang penting dari Stok</td>
          </tr>
        </tbody>
      </table>
    </div>
    <div class="alert alert-warning mt-3 mb-0">
      <i class="bi bi-exclamation-triangle"></i> <strong>Catatan Penting:</strong>
      <ul class="mb-0 mt-2">
        <li>Nilai Sj untuk kriteria urutan 1 <strong>harus selalu 0</strong> (kriteria paling penting)</li>
        <li>Semakin besar nilai Sj, semakin rendah kepentingan kriteria tersebut dibandingkan kriteria sebelumnya</li>
        <li>Nilai Sj menunjukkan persentase seberapa kurang penting kriteria tersebut dibandingkan kriteria sebelumnya</li>
        <li>Contoh: Sj = 0.20 berarti kriteria tersebut 20% kurang penting dari kriteria sebelumnya</li>
      </ul>
    </div>
  </div>
</div>

<script>
// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
  var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
  var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
  });
  
  // Auto-set Sj to 0 if urutan is 1
  document.getElementById('urutan').addEventListener('change', function() {
    if(this.value == 1) {
      document.getElementById('nilai_sj').value = 0;
      document.getElementById('nilai_sj').readOnly = true;
    } else {
      document.getElementById('nilai_sj').readOnly = false;
    }
  });
  
  // Check on load
  if(document.getElementById('urutan').value == 1) {
    document.getElementById('nilai_sj').value = 0;
    document.getElementById('nilai_sj').readOnly = true;
  }
});

function editRow(id,kode,nama,jenis,urutan,sj){
  document.getElementById('form-title').innerText = 'Edit Kriteria';
  document.getElementById('id_kriteria').value = id;
  document.getElementById('kode').value = kode;
  document.getElementById('nama').value = nama;
  document.getElementById('jenis').value = jenis;
  document.getElementById('urutan').value = urutan;
  document.getElementById('nilai_sj').value = sj;
  document.getElementById('btn-add').classList.add('d-none');
  document.getElementById('btn-edit').classList.remove('d-none');
  
  // Auto-set Sj to 0 if urutan is 1
  if(urutan == 1) {
    document.getElementById('nilai_sj').value = 0;
    document.getElementById('nilai_sj').readOnly = true;
  } else {
    document.getElementById('nilai_sj').readOnly = false;
  }
}

function resetForm(){
  document.getElementById('form-title').innerText = 'Tambah Kriteria';
  document.getElementById('kriteria-form').reset();
  document.getElementById('urutan').value = 1;
  document.getElementById('nilai_sj').value = 0;
  document.getElementById('nilai_sj').readOnly = true;
  document.getElementById('btn-add').classList.remove('d-none');
  document.getElementById('btn-edit').classList.add('d-none');
}
</script>
