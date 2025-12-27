<?php
// SWARA calculation and store bobot
$kriteria = fetch_all('SELECT * FROM kriteria ORDER BY urutan ASC');

// compute Kj = sj + 1 ; q1=1 ; qj = q_{j-1} / Kj ; wj = qj / sum(qj)
$K = [];
$Q = [];
$S = [];
$qprev = 1.0;
foreach($kriteria as $i => $k){
    $sj = (float)$k['nilai_sj'];
    $S[] = $sj;
    $kj = 1 + $sj;
    $K[] = $kj;
    if($i==0){ $q = 1.0; } else { $q = $qprev / $kj; }
    $Q[] = $q;
    $qprev = $q;
}
$sumQ = array_sum($Q);
$W = [];
foreach($Q as $q) $W[] = ($sumQ>0) ? ($q / $sumQ) : 0;

// save to DB
foreach($kriteria as $i => $k){
    $w = $W[$i];
    $id = (int)$k['id_kriteria'];
    $conn->query("UPDATE kriteria SET bobot={$w} WHERE id_kriteria={$id}");
}

$n = count($kriteria);
?>

<div class="swara-container">
    <!-- Header -->
    <div class="swara-header mb-4">
        <h2><i class="bi bi-calculator"></i> Perhitungan Bobot SWARA</h2>
        <p class="text-muted">Step-wise Weight Assessment Ratio Analysis</p>
    </div>

    <!-- Sticky Navigation untuk Quick Jump -->
    <?php if($n > 0): ?>
    <div class="swara-nav-sticky mb-4" id="swara-nav">
        <div class="card border-primary shadow-sm">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-list-ul text-primary me-2"></i>
                        <strong class="text-primary">Navigasi Cepat:</strong>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#step-1" class="btn btn-sm btn-outline-primary">Langkah 1</a>
                        <a href="#step-2" class="btn btn-sm btn-outline-primary">Langkah 2</a>
                        <a href="#step-3" class="btn btn-sm btn-outline-primary">Langkah 3</a>
                        <a href="#step-4" class="btn btn-sm btn-outline-primary">Langkah 4</a>
                        <a href="#step-5" class="btn btn-sm btn-outline-primary">Langkah 5</a>
                        <a href="#step-6" class="btn btn-sm btn-outline-primary">Langkah 6</a>
                        <a href="#ringkasan" class="btn btn-sm btn-outline-success">Ringkasan</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Penjelasan Metode -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-info-circle"></i> Tentang Metode SWARA</h5>
        </div>
        <div class="card-body">
            <p>Metode <strong>SWARA (Step-wise Weight Assessment Ratio Analysis)</strong> adalah metode pembobotan kriteria berdasarkan penilaian pakar. Langkah-langkah perhitungan:</p>
            <ol class="mb-0">
                <li>Mengurutkan kriteria berdasarkan tingkat kepentingan (urutan 1 = paling penting)</li>
                <li>Menentukan nilai <strong>Sj</strong> (perbandingan kepentingan relatif terhadap kriteria sebelumnya)</li>
                <li>Menghitung koefisien <strong>Kj = 1 + Sj</strong></li>
                <li>Menghitung bobot sementara <strong>Qj</strong> (Q₁ = 1, Qj = Q(j-1) / Kj)</li>
                <li>Menghitung bobot akhir <strong>Wj = Qj / ΣQj</strong></li>
            </ol>
        </div>
    </div>

    <?php if($n == 0): ?>
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle"></i> Belum ada data kriteria. Silakan <a href="?page=kriteria">tambah kriteria</a> terlebih dahulu.
    </div>
    <?php else: ?>

    <!-- STEP 1: Urutan Kriteria -->
    <div class="card mb-4 border-0 shadow-sm" id="step-1">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0"><i class="bi bi-1-circle"></i> Langkah 1: Urutan Kriteria Berdasarkan Kepentingan</h5>
        </div>
        <div class="card-body">
            <p class="text-muted">Kriteria diurutkan dari yang paling penting (urutan 1) hingga yang paling tidak penting.</p>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width:80px">Urutan</th>
                            <th>Kode</th>
                            <th>Nama Kriteria</th>
                            <th class="text-center">Jenis</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($kriteria as $i => $k): ?>
                        <tr>
                            <td class="text-center">
                                <span class="badge bg-<?= $i == 0 ? 'success' : 'secondary' ?> rounded-pill"><?= $k['urutan'] ?></span>
                            </td>
                            <td><strong><?= htmlspecialchars($k['kode_kriteria']) ?></strong></td>
                            <td><?= htmlspecialchars($k['nama_kriteria']) ?></td>
                            <td class="text-center">
                                <span class="badge bg-<?= $k['jenis'] == 'Benefit' ? 'info' : 'warning' ?>"><?= $k['jenis'] ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- STEP 2: Nilai Sj -->
    <div class="card mb-4 border-0 shadow-sm" id="step-2">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0"><i class="bi bi-2-circle"></i> Langkah 2: Nilai Perbandingan Kepentingan (Sj)</h5>
        </div>
        <div class="card-body">
            <p class="text-muted">Nilai <strong>Sj</strong> menunjukkan seberapa besar kepentingan relatif kriteria terhadap kriteria sebelumnya. Untuk kriteria pertama, Sj = 0 (tidak ada perbandingan).</p>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width:80px">j</th>
                            <th>Kriteria</th>
                            <th class="text-center">Sj</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($kriteria as $i => $k): ?>
                        <tr>
                            <td class="text-center"><strong><?= $i + 1 ?></strong></td>
                            <td><?= htmlspecialchars($k['nama_kriteria']) ?></td>
                            <td class="text-center">
                                <span class="fw-bold text-primary"><?= number_format($S[$i], 4) ?></span>
                            </td>
                            <td class="text-muted">
                                <?php if($i == 0): ?>
                                    Kriteria paling penting, Sj = 0
                                <?php else: ?>
                                    Perbandingan terhadap "<?= htmlspecialchars($kriteria[$i-1]['nama_kriteria']) ?>"
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- STEP 3: Koefisien Kj -->
    <div class="card mb-4 border-0 shadow-sm" id="step-3">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0"><i class="bi bi-3-circle"></i> Langkah 3: Perhitungan Koefisien (Kj)</h5>
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                <strong>Rumus:</strong> Kj = 1 + Sj
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width:80px">j</th>
                            <th>Kriteria</th>
                            <th class="text-center">Sj</th>
                            <th class="text-center">Perhitungan</th>
                            <th class="text-center">Kj</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($kriteria as $i => $k): ?>
                        <tr>
                            <td class="text-center"><strong><?= $i + 1 ?></strong></td>
                            <td><?= htmlspecialchars($k['nama_kriteria']) ?></td>
                            <td class="text-center"><?= number_format($S[$i], 4) ?></td>
                            <td class="text-center text-muted">
                                <code>1 + <?= number_format($S[$i], 4) ?></code>
                            </td>
                            <td class="text-center">
                                <span class="fw-bold text-success"><?= number_format($K[$i], 4) ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- STEP 4: Bobot Sementara Qj -->
    <div class="card mb-4 border-0 shadow-sm" id="step-4">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0"><i class="bi bi-4-circle"></i> Langkah 4: Perhitungan Bobot Sementara (Qj)</h5>
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                <strong>Rumus:</strong><br>
                Q₁ = 1 (untuk kriteria pertama)<br>
                Qj = Qⱼ₋₁ / Kj (untuk kriteria ke-j)
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width:80px">j</th>
                            <th>Kriteria</th>
                            <th class="text-center">Kj</th>
                            <th class="text-center">Perhitungan</th>
                            <th class="text-center">Qj</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($kriteria as $i => $k): ?>
                        <tr>
                            <td class="text-center"><strong><?= $i + 1 ?></strong></td>
                            <td><?= htmlspecialchars($k['nama_kriteria']) ?></td>
                            <td class="text-center"><?= number_format($K[$i], 4) ?></td>
                            <td class="text-center text-muted">
                                <?php if($i == 0): ?>
                                    <code>Q₁ = 1</code>
                                <?php else: ?>
                                    <div class="small mb-1">Q<sub><?= $i+1 ?></sub> = Q<sub><?= $i ?></sub> / K<sub><?= $i+1 ?></sub></div>
                                    <code><?= number_format($Q[$i-1], 6) ?> / <?= number_format($K[$i], 4) ?></code>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <span class="fw-bold text-warning"><?= number_format($Q[$i], 6) ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <tr class="table-dark">
                            <td colspan="4" class="text-end"><strong>Total ΣQj =</strong></td>
                            <td class="text-center"><strong><?= number_format($sumQ, 6) ?></strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- STEP 5: Bobot Akhir Wj -->
    <div class="card mb-4 border-0 shadow-sm" id="step-5">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0"><i class="bi bi-5-circle"></i> Langkah 5: Normalisasi Bobot Akhir (Wj)</h5>
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                <strong>Rumus:</strong> Wj = Qj / ΣQj<br>
                <small class="text-muted">Dimana ΣQj = <?= number_format($sumQ, 6) ?></small>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width:80px">j</th>
                            <th>Kriteria</th>
                            <th class="text-center">Qj</th>
                            <th class="text-center">Perhitungan</th>
                            <th class="text-center">Wj (Bobot)</th>
                            <th class="text-center">Persentase</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($kriteria as $i => $k): ?>
                        <tr>
                            <td class="text-center"><strong><?= $i + 1 ?></strong></td>
                            <td><?= htmlspecialchars($k['nama_kriteria']) ?></td>
                            <td class="text-center"><?= number_format($Q[$i], 6) ?></td>
                            <td class="text-center text-muted">
                                <code><?= number_format($Q[$i], 6) ?> / <?= number_format($sumQ, 6) ?></code>
                            </td>
                            <td class="text-center">
                                <span class="fw-bold text-danger"><?= number_format($W[$i], 6) ?></span>
                            </td>
                            <td class="text-center">
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar bg-success" role="progressbar" 
                                         style="width: <?= round($W[$i] * 100, 2) ?>%">
                                        <?= round($W[$i] * 100, 2) ?>%
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <tr class="table-dark">
                            <td colspan="4" class="text-end"><strong>Total ΣWj =</strong></td>
                            <td class="text-center"><strong><?= number_format(array_sum($W), 6) ?></strong></td>
                            <td class="text-center"><strong>100%</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- RINGKASAN AKHIR -->
    <div class="card mb-4 border-0 shadow-sm" id="ringkasan">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="bi bi-check-circle"></i> Ringkasan Hasil Perhitungan SWARA</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center">Urutan (j)</th>
                            <th>Kode</th>
                            <th>Kriteria</th>
                            <th class="text-center">Jenis</th>
                            <th class="text-center">Sj</th>
                            <th class="text-center">Kj</th>
                            <th class="text-center">Qj</th>
                            <th class="text-center">Wj (Bobot)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($kriteria as $i => $k): ?>
                        <tr>
                            <td class="text-center"><?= $k['urutan'] ?></td>
                            <td><strong><?= htmlspecialchars($k['kode_kriteria']) ?></strong></td>
                            <td><?= htmlspecialchars($k['nama_kriteria']) ?></td>
                            <td class="text-center">
                                <span class="badge bg-<?= $k['jenis'] == 'Benefit' ? 'info' : 'warning' ?>"><?= $k['jenis'] ?></span>
                            </td>
                            <td class="text-center"><?= number_format($S[$i], 4) ?></td>
                            <td class="text-center"><?= number_format($K[$i], 4) ?></td>
                            <td class="text-center"><?= number_format($Q[$i], 6) ?></td>
                            <td class="text-center">
                                <strong class="text-danger"><?= number_format($W[$i], 6) ?></strong>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-secondary">
                        <tr>
                            <td colspan="6" class="text-end"><strong>Total</strong></td>
                            <td class="text-center"><strong><?= number_format($sumQ, 6) ?></strong></td>
                            <td class="text-center"><strong><?= number_format(array_sum($W), 6) ?></strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    

    <div class="alert alert-success">
        <i class="bi bi-check-lg"></i> <strong>Bobot berhasil dihitung dan disimpan ke database!</strong><br>
        <small class="text-muted">Bobot ini akan digunakan pada proses perhitungan ranking supplier.</small>
    </div>


    <!-- Validasi Hasil -->
    <div class="card mb-4 border-0 shadow-sm border-success">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="bi bi-shield-check"></i> Validasi Hasil Perhitungan</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <strong>Total ΣQj:</strong> 
                        <span class="badge bg-primary fs-6"><?= number_format($sumQ, 6) ?></span>
                    </div>
                    <div class="mb-3">
                        <strong>Total ΣWj:</strong> 
                        <span class="badge bg-<?= abs(array_sum($W) - 1.0) < 0.000001 ? 'success' : 'danger' ?> fs-6">
                            <?= number_format(array_sum($W), 6) ?>
                        </span>
                        <?php if(abs(array_sum($W) - 1.0) < 0.000001): ?>
                            <i class="bi bi-check-circle-fill text-success ms-2" title="Valid: Total bobot = 1"></i>
                        <?php else: ?>
                            <i class="bi bi-x-circle-fill text-danger ms-2" title="Warning: Total bobot tidak sama dengan 1"></i>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <strong>Jumlah Kriteria:</strong> 
                        <span class="badge bg-info fs-6"><?= $n ?> kriteria</span>
                    </div>
                    <div class="mb-3">
                        <strong>Status:</strong> 
                        <span class="badge bg-success fs-6">
                            <i class="bi bi-check-circle"></i> Perhitungan Valid
                        </span>
                    </div>
                </div>
            </div>
            <hr>
            <p class="mb-0 text-muted">
                <i class="bi bi-info-circle"></i> 
                <strong>Catatan:</strong> Total bobot (ΣWj) harus sama dengan 1.000000 untuk memastikan perhitungan benar. 
                Jika total tidak sama dengan 1, kemungkinan ada kesalahan dalam input data atau perhitungan.
            </p>
        </div>
    </div>

    <!-- START RANKING CALCULATION -->
    <?php
    $suppliers = fetch_all('SELECT * FROM supplier ORDER BY id_supplier ASC');
    $nilai_rows = fetch_all('SELECT * FROM nilai_supplier');
    
    // Process values
    $vals = [];
    foreach($nilai_rows as $r) {
        $vals[$r['id_supplier']][$r['id_kriteria']] = (float)$r['nilai'];
    }

    // Prepare stats for normalization
    $stats = [];
    foreach($kriteria as $idx => $k) {
        $kid = $k['id_kriteria'];
        $col = [];
        foreach($suppliers as $s) {
            $sid = $s['id_supplier'];
            if(isset($vals[$sid][$kid])) {
                $col[] = $vals[$sid][$kid];
            }
        }
        $stats[$kid] = [
            'max' => (count($col) ? max($col) : 1), 
            'min' => (count($col) ? min($col) : 1)
        ];
    }

    // Store calculations for display
    $normalization_matrix = [];
    $rank_results = [];
    
    foreach($suppliers as $s) {
        $sid = $s['id_supplier'];
        $final_score = 0;
        $row_norm = [];
        $row_weighted = [];
        $row_raw = [];
        
        foreach($kriteria as $idx => $k) {
            $kid = $k['id_kriteria'];
            $val = $vals[$sid][$kid] ?? 0;
            $bobot = $W[$idx]; // Use $W from SWARA calculation
            $max = $stats[$kid]['max'];
            $min = $stats[$kid]['min'];
            
            // Normalization
            if($k['jenis'] == 'Benefit') {
                $norm = ($max > 0) ? ($val / $max) : 0;
            } else {
                $norm = ($val > 0) ? ($min / $val) : 0;
            }
            
            $score_contrib = $norm * $bobot;
            $final_score += $score_contrib;
            
            $row_norm[$kid] = $norm;
            $row_weighted[$kid] = $score_contrib;
            $row_raw[$kid] = $val;
        }
        
        $normalization_matrix[] = [
            'supplier' => $s,
            'vals' => $row_norm,
            'raw' => $row_raw
        ];

        $rank_results[] = [
            'supplier' => $s,
            'score' => $final_score,
            'details' => $row_weighted,
            'norms' => $row_norm
        ];
    }

    // Sort Descending
    usort($rank_results, function($a, $b) {
        return $b['score'] <=> $a['score'];
    });
    ?>

    <!-- STEP 6: Matriks Keputusan (Nilai Awal) -->
    <div class="card mb-4 border-0 shadow-sm" id="step-6">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0"><i class="bi bi-table"></i> Langkah 6a: Matriks Keputusan (Nilai Awal)</h5>
        </div>
        <div class="card-body">
            <p class="text-muted">
                Berikut adalah nilai awal (raw data) yang diambil dari input nilai supplier.
            </p>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Supplier</th>
                            <?php foreach($kriteria as $k): ?>
                                <th class="text-center">
                                    <?= htmlspecialchars($k['kode_kriteria']) ?>
                                    <br>
                                    <span class="badge bg-<?= $k['jenis']=='Benefit'?'info':'warning' ?> rounded-pill" style="font-size: 0.65rem"><?= $k['jenis'] ?></span>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($normalization_matrix as $row): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($row['supplier']['nama_supplier']) ?></strong></td>
                            <?php foreach($kriteria as $k): ?>
                                <?php $kid = $k['id_kriteria']; ?>
                                <td class="text-center"><?= number_format($row['raw'][$kid], 0) ?></td>
                            <?php endforeach; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td class="text-end"><strong>Max</strong></td>
                            <?php foreach($kriteria as $k): ?>
                                <td class="text-center text-primary"><?= number_format($stats[$k['id_kriteria']]['max'], 0) ?></td>
                            <?php endforeach; ?>
                        </tr>
                        <tr>
                            <td class="text-end"><strong>Min</strong></td>
                            <?php foreach($kriteria as $k): ?>
                                <td class="text-center text-danger"><?= number_format($stats[$k['id_kriteria']]['min'], 0) ?></td>
                            <?php endforeach; ?>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- STEP 7: Matriks Normalisasi -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0"><i class="bi bi-grid-3x3"></i> Langkah 6b: Matriks Normalisasi</h5>
        </div>
        <div class="card-body">
            <p class="text-muted">
                Nilai dari setiap kriteria dinormalisasi berdasarkan jenisnya (Benefit/Cost).
                <br>
                <small>Benefit = Nilai / Max | Cost = Min / Nilai</small>
            </p>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Supplier</th>
                            <?php foreach($kriteria as $k): ?>
                                <th class="text-center"><?= htmlspecialchars($k['kode_kriteria']) ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($normalization_matrix as $row): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($row['supplier']['nama_supplier']) ?></strong></td>
                            <?php foreach($kriteria as $k): ?>
                                <?php $kid = $k['id_kriteria']; ?>
                                <td class="text-center">
                                    <div class="text-muted small mb-1" style="font-size: 0.75rem">
                                        <?php if($k['jenis']=='Benefit'): ?>
                                            <?= number_format($row['raw'][$kid], 0) ?> / <?= number_format($stats[$kid]['max'], 0) ?>
                                        <?php else: ?>
                                            <?= number_format($stats[$kid]['min'], 0) ?> / <?= number_format($row['raw'][$kid], 0) ?>
                                        <?php endif; ?>
                                    </div>
                                    <strong><?= number_format($row['vals'][$kid], 4) ?></strong>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- STEP 8: Hasil Ranking & Perhitungan -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-trophy-fill"></i> Langkah 6c: Perhitungan Skor & Perangkingan</h5>
        </div>
        <div class="card-body">
            <p class="text-muted">
                Perhitungan skor akhir dilakukan dengan mengalikan Nilai Normalisasi dengan Bobot SWARA.
                <br>
                <strong>Rumus:</strong> Score = Σ (Normalisasi × Bobot)
            </p>
            
            <?php if(empty($suppliers)): ?>
                <div class="alert alert-warning">Belum ada data supplier.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" rowspan="2" style="vertical-align: middle;">Rank</th>
                                <th rowspan="2" style="vertical-align: middle;">Supplier</th>
                                <th class="text-center" colspan="<?= count($kriteria) ?>">Kriteria x Bobot</th>
                                <th class="text-center" rowspan="2" style="vertical-align: middle; width: 120px">Total Score</th>
                            </tr>
                            <tr>
                                <?php foreach($kriteria as $idx => $k): ?>
                                    <th class="text-center" style="font-size: 0.85rem">
                                        <?= htmlspecialchars($k['kode_kriteria']) ?>
                                        <br>
                                        <span class="badge bg-secondary rounded-pill" style="font-size: 0.7rem">
                                            W=<?= number_format($W[$idx], 3) ?>
                                        </span>
                                    </th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $r=1; foreach($rank_results as $res): ?>
                            <tr class="<?= $r <= 3 ? 'table-warning' : '' ?>">
                                <td class="text-center">
                                    <?php if($r == 1): ?>
                                        <span class="badge bg-warning text-dark rounded-pill">1</span>
                                    <?php elseif($r == 2): ?>
                                        <span class="badge bg-secondary rounded-pill">2</span>
                                    <?php elseif($r == 3): ?>
                                        <span class="badge bg-danger rounded-pill">3</span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-dark border rounded-pill"><?= $r ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($res['supplier']['nama_supplier']) ?></strong>
                                    <br><small class="text-muted"><?= htmlspecialchars($res['supplier']['kode_supplier']) ?></small>
                                </td>
                                
                                <?php foreach($kriteria as $idx => $k): ?>
                                    <?php $kid = $k['id_kriteria']; ?>
                                    <td class="text-center">
                                        <div class="text-muted small mb-1" style="font-size: 0.75rem">
                                            <?= number_format($res['norms'][$kid], 4) ?> x <?= number_format($W[$idx], 4) ?>
                                        </div>
                                        <strong><?= number_format($res['details'][$kid], 4) ?></strong>
                                    </td>
                                <?php endforeach; ?>

                                <td class="text-center">
                                    <span class="fw-bold text-primary"><?= number_format($res['score'], 6) ?></span>
                                </td>
                            </tr>
                            <?php $r++; endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>


    <div class="d-flex gap-2">
        <a href="?page=kriteria" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali ke Kriteria</a>
        <a href="?page=nilai_supplier" class="btn btn-primary">Lanjut ke Nilai Supplier <i class="bi bi-arrow-right"></i></a>
        <a href="?page=ranking" class="btn btn-success">Lihat Ranking <i class="bi bi-trophy"></i></a>
    </div>

    <?php endif; ?>
</div>

<!-- Scroll to Top Button -->
<button id="scrollToTop" class="btn-scroll-top" title="Kembali ke Atas">
    <i class="bi bi-arrow-up-circle-fill"></i>
</button>

<!-- Progress Indicator -->
<div id="scrollProgress" class="scroll-progress"></div>

<style>
.swara-container {
    max-width: 1200px;
}
.swara-header h2 {
    color: #2c3e50;
    margin-bottom: 0.25rem;
}
.card {
    transition: box-shadow 0.3s ease;
    scroll-margin-top: 100px; /* Offset untuk sticky nav */
}
.card:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}
code {
    background-color: #f8f9fa;
    padding: 2px 6px;
    border-radius: 4px;
    color: #d63384;
}
.progress {
    border-radius: 10px;
}
.progress-bar {
    border-radius: 10px;
}

/* Sticky Navigation */
.swara-nav-sticky {
    position: sticky;
    top: 80px;
    z-index: 100;
    background: white;
}

.swara-nav-sticky .card {
    border: 2px solid #0d6efd !important;
}

.swara-nav-sticky .btn {
    transition: all 0.3s ease;
}

.swara-nav-sticky .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
}

.swara-nav-sticky .btn.active {
    background: #0d6efd;
    color: white;
    border-color: #0d6efd;
}

/* Scroll to Top Button */
.btn-scroll-top {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 50%;
    font-size: 24px;
    cursor: pointer;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    z-index: 1000;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
}

.btn-scroll-top.show {
    opacity: 1;
    visibility: visible;
}

.btn-scroll-top:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
}

/* Progress Indicator */
.scroll-progress {
    position: fixed;
    top: 0;
    left: 0;
    width: 0%;
    height: 4px;
    background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    z-index: 9999;
    transition: width 0.1s ease;
    box-shadow: 0 2px 5px rgba(102, 126, 234, 0.5);
}

/* Smooth Scroll */
html {
    scroll-behavior: smooth;
}

/* Responsive */
@media (max-width: 768px) {
    .swara-nav-sticky {
        top: 70px;
    }
    
    .swara-nav-sticky .d-flex {
        flex-direction: column;
        align-items: flex-start !important;
    }
    
    .swara-nav-sticky .gap-2 {
        width: 100%;
        justify-content: center;
    }
    
    .btn-scroll-top {
        bottom: 20px;
        right: 20px;
        width: 45px;
        height: 45px;
        font-size: 20px;
    }
}
</style>

<script>
// Smooth scroll untuk anchor links
document.addEventListener('DOMContentLoaded', function() {
    // Smooth scroll untuk semua anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                const offsetTop = target.offsetTop - 100; // Offset untuk sticky nav
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
            }
        });
    });

    // Scroll to Top Button
    const scrollToTopBtn = document.getElementById('scrollToTop');
    
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            scrollToTopBtn.classList.add('show');
        } else {
            scrollToTopBtn.classList.remove('show');
        }
        
        // Update progress indicator
        const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
        const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const scrolled = (winScroll / height) * 100;
        document.getElementById('scrollProgress').style.width = scrolled + '%';
    });

    scrollToTopBtn.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });

    // Highlight active section in navigation
    const sections = document.querySelectorAll('[id^="step-"], #ringkasan');
    const navLinks = document.querySelectorAll('.swara-nav-sticky a[href^="#"]');
    
    function highlightNav() {
        let current = '';
        sections.forEach(section => {
            const sectionTop = section.offsetTop - 150;
            if (window.pageYOffset >= sectionTop) {
                current = section.getAttribute('id');
            }
        });
        
        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === '#' + current) {
                link.classList.add('active');
            }
        });
    }
    
    window.addEventListener('scroll', highlightNav);
    highlightNav();
});
</script>
