<?php
// Supplier CRUD
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    if(isset($_POST['add'])){
        $kode = $conn->real_escape_string($_POST['kode']);
        $nama = $conn->real_escape_string($_POST['nama']);
        $alamat = $conn->real_escape_string($_POST['alamat']);
        $conn->query("INSERT INTO supplier (kode_supplier,nama_supplier,alamat) VALUES ('{$kode}','{$nama}','{$alamat}')");
    }
    if(isset($_POST['edit'])){
        $id = (int)$_POST['id_supplier'];
        $kode = $conn->real_escape_string($_POST['kode']);
        $nama = $conn->real_escape_string($_POST['nama']);
        $alamat = $conn->real_escape_string($_POST['alamat']);
        $conn->query("UPDATE supplier SET kode_supplier='{$kode}', nama_supplier='{$nama}', alamat='{$alamat}' WHERE id_supplier={$id}");
    }
    if(isset($_POST['delete'])){
        $id = (int)$_POST['id_supplier'];
        $conn->query("DELETE FROM supplier WHERE id_supplier={$id}");
    }
}

$suppliers = fetch_all('SELECT * FROM supplier ORDER BY id_supplier ASC');
?>
<h2>Data Supplier</h2>
<div class="row">
  <div class="col-md-6">
    <div class="table-responsive">
      <table class="table table-sm table-striped">
      <thead><tr><th>#</th><th>Kode</th><th>Nama</th><th>Alamat</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach($suppliers as $s): ?>
        <tr>
          <td><?= $s['id_supplier'] ?></td>
          <td><?= htmlspecialchars($s['kode_supplier']) ?></td>
          <td><?= htmlspecialchars($s['nama_supplier']) ?></td>
          <td><?= htmlspecialchars($s['alamat']) ?></td>
          <td>
            <button class="btn btn-sm btn-outline-primary" onclick="editSup(<?= $s['id_supplier'] ?>, '<?= htmlspecialchars(addslashes($s['kode_supplier'])) ?>','<?= htmlspecialchars(addslashes($s['nama_supplier'])) ?>','<?= htmlspecialchars(addslashes($s['alamat'])) ?>')">Edit</button>
            <form method="post" style="display:inline" onsubmit="return confirm('Hapus supplier?')">
              <input type="hidden" name="id_supplier" value="<?= $s['id_supplier'] ?>">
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
    <h5 id="form-title">Tambah Supplier</h5>
    <form method="post" id="supplier-form">
      <input type="hidden" name="id_supplier" id="id_supplier">
      <div class="mb-2"><label class="form-label">Kode</label><input class="form-control" name="kode" id="kode"></div>
      <div class="mb-2"><label class="form-label">Nama</label><input class="form-control" name="nama" id="nama"></div>
      <div class="mb-2"><label class="form-label">Alamat</label><input class="form-control" name="alamat" id="alamat"></div>
      <div>
        <button type="submit" name="add" class="btn btn-primary" id="btn-add">Tambah</button>
        <button type="submit" name="edit" class="btn btn-success d-none" id="btn-edit">Simpan Perubahan</button>
        <button type="button" class="btn btn-secondary" onclick="resetForm()">Batal</button>
      </div>
    </form>
  </div>
</div>

<script>
function editSup(id,kode,nama,alamat){
  document.getElementById('form-title').innerText = 'Edit Supplier';
  document.getElementById('id_supplier').value = id;
  document.getElementById('kode').value = kode;
  document.getElementById('nama').value = nama;
  document.getElementById('alamat').value = alamat;
  document.getElementById('btn-add').classList.add('d-none');
  document.getElementById('btn-edit').classList.remove('d-none');
}
function resetForm(){
  document.getElementById('form-title').innerText = 'Tambah Supplier';
  document.getElementById('supplier-form').reset();
  document.getElementById('btn-add').classList.remove('d-none');
  document.getElementById('btn-edit').classList.add('d-none');
}
</script>
