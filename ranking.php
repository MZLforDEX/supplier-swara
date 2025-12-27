<?php
// Compute final scores and ranking using SWARA bobot
$kriteria = fetch_all('SELECT * FROM kriteria ORDER BY urutan ASC');
$suppliers = fetch_all('SELECT * FROM supplier ORDER BY id_supplier ASC');

// load nilai
$vals = [];
$rows = fetch_all('SELECT * FROM nilai_supplier');
foreach($rows as $r) $vals[$r['id_supplier']][$r['id_kriteria']] = (int)$r['nilai'];

// prepare per-kriteria stats for normalization
$stats = [];
foreach($kriteria as $k){
    $kid = $k['id_kriteria'];
    $col = array_column($vals, $kid);
    $col = array_values(array_filter($col, function($v){ return $v !== null; }));
    $stats[$kid] = ['max' => (count($col)?max($col):1), 'min' => (count($col)?min($col):1), 'jenis'=>$k['jenis'], 'bobot'=>$k['bobot']];
}

$results = [];
foreach($suppliers as $s){
    $sid = $s['id_supplier'];
    $score = 0.0;
    foreach($kriteria as $k){
        $kid = $k['id_kriteria'];
        $v = $vals[$sid][$kid] ?? 0;
        $b = (float)$k['bobot'];
        $max = $stats[$kid]['max']; $min = $stats[$kid]['min'];
        if($k['jenis']=='Benefit'){
            $norm = ($max>0) ? ($v / $max) : 0;
        }else{ // Cost
            $norm = ($v>0) ? ($min / $v) : 0;
        }
        $score += $norm * $b;
    }
    $results[] = ['supplier'=>$s,'score'=>$score];
}

// sort descending
usort($results, function($a,$b){ return $b['score'] <=> $a['score']; });

?>

<div class="ranking-container">
    <!-- Header -->
    <div class="ranking-header mb-4">
        <h2><i class="bi bi-trophy-fill"></i> Ranking Supplier</h2>
        <p class="text-muted">Hasil perhitungan dan peringkat supplier berdasarkan metode SWARA</p>
    </div>

    <?php if(count($results) == 0): ?>
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle"></i> Belum ada data untuk ditampilkan. Pastikan sudah mengisi nilai supplier.
    </div>
    <?php else: ?>

    <!-- Top 3 Podium -->
    <?php if(count($results) >= 3): ?>
    <div class="podium-section mb-5">
        <h4 class="text-center mb-4"><i class="bi bi-award"></i> Top 3 Supplier Terbaik</h4>
        <div class="podium-container">
            <!-- Rank 2 (Silver) -->
            <div class="podium-item podium-second">
                <div class="podium-medal">
                    <i class="bi bi-trophy-fill"></i>
                </div>
                <div class="podium-rank">2</div>
                <div class="podium-content">
                    <div class="podium-name"><?= htmlspecialchars($results[1]['supplier']['nama_supplier']) ?></div>
                    <div class="podium-code"><?= htmlspecialchars($results[1]['supplier']['kode_supplier']) ?></div>
                    <div class="podium-score"><?= number_format($results[1]['score'], 4) ?></div>
                </div>
                <div class="podium-base"></div>
            </div>

            <!-- Rank 1 (Gold) -->
            <div class="podium-item podium-first">
                <div class="podium-crown">
                    <i class="bi bi-star-fill"></i>
                </div>
                <div class="podium-medal">
                    <i class="bi bi-trophy-fill"></i>
                </div>
                <div class="podium-rank">1</div>
                <div class="podium-content">
                    <div class="podium-name"><?= htmlspecialchars($results[0]['supplier']['nama_supplier']) ?></div>
                    <div class="podium-code"><?= htmlspecialchars($results[0]['supplier']['kode_supplier']) ?></div>
                    <div class="podium-score"><?= number_format($results[0]['score'], 4) ?></div>
                </div>
                <div class="podium-base"></div>
            </div>

            <!-- Rank 3 (Bronze) -->
            <div class="podium-item podium-third">
                <div class="podium-medal">
                    <i class="bi bi-trophy-fill"></i>
                </div>
                <div class="podium-rank">3</div>
                <div class="podium-content">
                    <div class="podium-name"><?= htmlspecialchars($results[2]['supplier']['nama_supplier']) ?></div>
                    <div class="podium-code"><?= htmlspecialchars($results[2]['supplier']['kode_supplier']) ?></div>
                    <div class="podium-score"><?= number_format($results[2]['score'], 4) ?></div>
                </div>
                <div class="podium-base"></div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Full Ranking Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-list-ol"></i> Daftar Lengkap Ranking</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 80px;" class="text-center">No</th>
                            <th>Supplier</th>
                            <th class="text-center" style="width: 150px;">Score</th>
                            <th class="text-center" style="width: 100px;">Rank</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $r=1; foreach($results as $res): 
                            $isTop3 = $r <= 3;
                            $rankClass = $r == 1 ? 'rank-first' : ($r == 2 ? 'rank-second' : ($r == 3 ? 'rank-third' : ''));
                        ?>
                        <tr class="<?= $rankClass ?> <?= $isTop3 ? 'table-warning' : '' ?>">
                            <td class="text-center">
                                <?php if($r == 1): ?>
                                    <span class="rank-badge rank-badge-gold"><?= $r ?></span>
                                <?php elseif($r == 2): ?>
                                    <span class="rank-badge rank-badge-silver"><?= $r ?></span>
                                <?php elseif($r == 3): ?>
                                    <span class="rank-badge rank-badge-bronze"><?= $r ?></span>
                                <?php else: ?>
                                    <span class="rank-number"><?= $r ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <?php if($r == 1): ?>
                                        <i class="bi bi-trophy-fill text-warning me-2"></i>
                                    <?php elseif($r == 2): ?>
                                        <i class="bi bi-trophy-fill text-secondary me-2"></i>
                                    <?php elseif($r == 3): ?>
                                        <i class="bi bi-trophy-fill text-danger me-2"></i>
                                    <?php else: ?>
                                        <i class="bi bi-person-circle text-muted me-2"></i>
                                    <?php endif; ?>
                                    <div>
                                        <strong><?= htmlspecialchars($res['supplier']['nama_supplier']) ?></strong>
                                        <br><small class="text-muted"><?= htmlspecialchars($res['supplier']['kode_supplier']) ?></small>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary rounded-pill px-3 py-2"><?= number_format($res['score'], 4) ?></span>
                            </td>
                            <td class="text-center">
                                <?php if($r <= 3): ?>
                                    <span class="rank-medal rank-medal-<?= $r == 1 ? 'gold' : ($r == 2 ? 'silver' : 'bronze') ?>">
                                        <i class="bi bi-trophy-fill"></i> <?= $r ?>
                                    </span>
                                <?php else: ?>
                                    <span class="rank-text"><?= $r ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php $r++; endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php endif; ?>
</div>

<style>
.ranking-container {
    max-width: 1200px;
    margin: 0 auto;
}

.ranking-header h2 {
    color: #2c3e50;
    margin-bottom: 0.25rem;
}

/* Podium Styles */
.podium-section {
    padding: 2rem 0;
}

.podium-container {
    display: flex;
    justify-content: center;
    align-items: flex-end;
    gap: 1.5rem;
    max-width: 900px;
    margin: 0 auto;
    padding: 2rem 1rem;
}

.podium-item {
    flex: 1;
    max-width: 250px;
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    animation: fadeInUp 0.6s ease backwards;
}

.podium-item:nth-child(1) { animation-delay: 0.2s; }
.podium-item:nth-child(2) { animation-delay: 0s; }
.podium-item:nth-child(3) { animation-delay: 0.4s; }

.podium-first {
    order: 2;
}

.podium-second {
    order: 1;
}

.podium-third {
    order: 3;
}

.podium-crown {
    font-size: 2.5rem;
    color: #FFD700;
    margin-bottom: 0.5rem;
    animation: bounce 2s infinite;
    filter: drop-shadow(0 4px 8px rgba(255, 215, 0, 0.4));
}

.podium-medal {
    font-size: 3rem;
    margin-bottom: 0.5rem;
    filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2));
}

.podium-first .podium-medal {
    color: #FFD700;
    font-size: 4rem;
}

.podium-second .podium-medal {
    color: #C0C0C0;
}

.podium-third .podium-medal {
    color: #CD7F32;
}

.podium-rank {
    font-size: 3rem;
    font-weight: 900;
    margin-bottom: 0.5rem;
    line-height: 1;
}

.podium-first .podium-rank {
    color: #FFD700;
    text-shadow: 2px 2px 4px rgba(255, 215, 0, 0.3);
}

.podium-second .podium-rank {
    color: #C0C0C0;
    text-shadow: 2px 2px 4px rgba(192, 192, 192, 0.3);
}

.podium-third .podium-rank {
    color: #CD7F32;
    text-shadow: 2px 2px 4px rgba(205, 127, 50, 0.3);
}

.podium-content {
    background: white;
    border-radius: 12px;
    padding: 1.5rem 1rem;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
    width: 100%;
    text-align: center;
    margin-bottom: 0.5rem;
    border: 3px solid transparent;
    transition: all 0.3s ease;
}

.podium-first .podium-content {
    border-color: #FFD700;
    background: linear-gradient(135deg, #fff9e6 0%, #ffffff 100%);
    transform: scale(1.1);
}

.podium-second .podium-content {
    border-color: #C0C0C0;
    background: linear-gradient(135deg, #f5f5f5 0%, #ffffff 100%);
}

.podium-third .podium-content {
    border-color: #CD7F32;
    background: linear-gradient(135deg, #faf5f0 0%, #ffffff 100%);
}

.podium-name {
    font-size: 1.1rem;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 0.25rem;
}

.podium-code {
    font-size: 0.85rem;
    color: #6c757d;
    margin-bottom: 0.5rem;
}

.podium-score {
    font-size: 1.5rem;
    font-weight: 700;
    color: #0d6efd;
}

.podium-base {
    width: 100%;
    border-radius: 8px 8px 0 0;
    height: 20px;
}

.podium-first .podium-base {
    background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
    height: 30px;
    box-shadow: 0 4px 12px rgba(255, 215, 0, 0.4);
}

.podium-second .podium-base {
    background: linear-gradient(135deg, #C0C0C0 0%, #A8A8A8 100%);
    height: 20px;
    box-shadow: 0 4px 12px rgba(192, 192, 192, 0.3);
}

.podium-third .podium-base {
    background: linear-gradient(135deg, #CD7F32 0%, #B87333 100%);
    height: 15px;
    box-shadow: 0 4px 12px rgba(205, 127, 50, 0.3);
}

/* Table Styles */
.rank-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    font-weight: 900;
    font-size: 1.1rem;
    color: white;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.rank-badge-gold {
    background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
}

.rank-badge-silver {
    background: linear-gradient(135deg, #C0C0C0 0%, #A8A8A8 100%);
}

.rank-badge-bronze {
    background: linear-gradient(135deg, #CD7F32 0%, #B87333 100%);
}

.rank-number {
    font-weight: 600;
    color: #6c757d;
}

.rank-medal {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-weight: 700;
    font-size: 0.9rem;
}

.rank-medal-gold {
    background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
    color: white;
}

.rank-medal-silver {
    background: linear-gradient(135deg, #C0C0C0 0%, #A8A8A8 100%);
    color: white;
}

.rank-medal-bronze {
    background: linear-gradient(135deg, #CD7F32 0%, #B87333 100%);
    color: white;
}

.rank-text {
    font-weight: 600;
    color: #6c757d;
}

.rank-first {
    background: linear-gradient(90deg, rgba(255, 215, 0, 0.1) 0%, rgba(255, 215, 0, 0.05) 100%);
}

.rank-second {
    background: linear-gradient(90deg, rgba(192, 192, 192, 0.1) 0%, rgba(192, 192, 192, 0.05) 100%);
}

.rank-third {
    background: linear-gradient(90deg, rgba(205, 127, 50, 0.1) 0%, rgba(205, 127, 50, 0.05) 100%);
}

/* Animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes bounce {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-10px);
    }
}

/* Responsive */
@media (max-width: 768px) {
    .podium-container {
        flex-direction: column;
        align-items: center;
    }
    
    .podium-item {
        max-width: 100%;
        margin-bottom: 1rem;
    }
    
    .podium-first {
        order: 1;
    }
    
    .podium-second {
        order: 2;
    }
    
    .podium-third {
        order: 3;
    }
    
    .podium-first .podium-content {
        transform: scale(1);
    }
}
</style>
