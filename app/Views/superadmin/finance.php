<?php
$title      = 'Laporan Keuangan — Zeta';
$totalPages = max(1, (int) ceil($total / $limit));

$summary    = $summary ?? [];
$byCategory = $byCategory ?? [];
$byWeek     = $byWeek  ?? [];
$byMonth    = $byMonth ?? [];
$byYear     = $byYear  ?? [];

// Rupiah formatter
function rp(float $v): string { return 'Rp ' . number_format($v, 0, ',', '.'); }

// Sort URL helper
function finSortUrl(string $col, string $cs, string $cd, string $search, string $period, string $df, string $dt, int $page): string {
    $dir = ($cs === $col && $cd === 'asc') ? 'desc' : 'asc';
    return url('/superadmin/finance?' . http_build_query(array_filter([
        'q' => $search, 'sort' => $col, 'dir' => $dir, 'page' => $page,
        'period' => $period, 'date_from' => $df, 'date_to' => $dt,
    ], fn($v) => $v !== '' && $v !== null)));
}
function finSortIcon(string $col, string $cs, string $cd): string {
    if ($col !== $cs) return '<svg class="sort-icon sort-neutral" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 8l5-5 5 5"/><path d="M7 16l5 5 5-5"/></svg>';
    return $cd === 'asc'
        ? '<svg class="sort-icon sort-active" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3l8 8H4z"/></svg>'
        : '<svg class="sort-icon sort-active" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21l8-8H4z"/></svg>';
}

$periods = ['week' => 'Minggu Ini', 'month' => 'Bulan Ini', 'quarter' => 'Kuartal Ini', 'year' => 'Tahun Ini'];

// Chart data — all three granularities
$mkChart = fn(array $rows, string $lk) => [
    'labels'  => json_encode(array_column($rows, $lk)),
    'revenue' => json_encode(array_map(fn($r) => (float)$r['total'], $rows)),
    'tx'      => json_encode(array_map(fn($r) => (int)($r['transactions'] ?? 0), $rows)),
];
$cW = $mkChart($byWeek,  'label');
$cM = $mkChart($byMonth, 'label');
$cY = $mkChart($byYear,  'label');
$chartCatLabels  = json_encode(array_column($byCategory, 'category_name'));
$chartCatRevenue = json_encode(array_map(fn($r) => (float)$r['revenue'], $byCategory));

ob_start();
?>

<link rel="stylesheet" href="<?= e(url('/assets/css/superadmin-dashboard.css')) ?>">

<!-- Page Header -->
<div class="sa-dash-header">
    <div>
        <h1 class="sa-dash-title">Laporan Keuangan</h1>
        <p class="sa-dash-subtitle">Pantau pendapatan, transaksi, dan breakdown per kategori layanan platform.</p>
    </div>
    <div style="display:flex; gap:0.75rem; align-items:center;">
        <button id="btn-export-pdf" class="btn btn-secondary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
            Export PDF
        </button>
        <a href="<?= e(url('/superadmin/dashboard')) ?>" class="btn btn-secondary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
            Dashboard
        </a>
    </div>
</div>

<!-- KPI Cards -->
<div class="sa-kpi-grid" style="grid-template-columns: repeat(4,1fr); margin-bottom:1.75rem;">
    <div class="sa-kpi-card" style="--glow-color:rgba(16,185,129,0.2)">
        <div class="sa-kpi-header"><span class="sa-kpi-title">Total Pendapatan</span>
            <div class="sa-kpi-icon sa-icon-emerald">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </div>
        </div>
        <div class="sa-kpi-value" style="font-size:1.3rem;"><?= rp((float)($summary['total_revenue'] ?? 0)) ?></div>
        <div class="sa-kpi-desc">Dari <?= (int)($summary['total_transactions'] ?? 0) ?> transaksi lunas</div>
    </div>
    <div class="sa-kpi-card" style="--glow-color:rgba(99,102,241,0.2)">
        <div class="sa-kpi-header"><span class="sa-kpi-title">Total Transaksi</span>
            <div class="sa-kpi-icon sa-icon-blue">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
            </div>
        </div>
        <div class="sa-kpi-value"><?= number_format((int)($summary['total_transactions'] ?? 0)) ?></div>
        <div class="sa-kpi-desc">Pembayaran sukses</div>
    </div>
    <div class="sa-kpi-card" style="--glow-color:rgba(245,158,11,0.2)">
        <div class="sa-kpi-header"><span class="sa-kpi-title">Rata-rata Transaksi</span>
            <div class="sa-kpi-icon sa-icon-amber">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 20V10"/><path d="M12 20V4"/><path d="M6 20v-6"/></svg>
            </div>
        </div>
        <div class="sa-kpi-value" style="font-size:1.3rem;"><?= rp((float)($summary['avg_transaction'] ?? 0)) ?></div>
        <div class="sa-kpi-desc">Per transaksi</div>
    </div>
    <div class="sa-kpi-card">
        <div class="sa-kpi-header"><span class="sa-kpi-title">User Unik</span>
            <div class="sa-kpi-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
        </div>
        <div class="sa-kpi-value"><?= (int)($summary['unique_users'] ?? 0) ?></div>
        <div class="sa-kpi-desc">Klien berbeda</div>
    </div>
</div>

<!-- Charts Row -->
<div class="fin-chart-row">
    <!-- Revenue chart with toggle -->
    <div class="sa-panel fin-chart-main">
        <div class="sa-panel-header">
            <h2 class="sa-panel-title" id="fin-rev-title">Pendapatan Bulanan</h2>
            <div class="chart-toggle-group">
                <button class="chart-toggle-btn" data-mode="weekly">Mingguan</button>
                <button class="chart-toggle-btn chart-toggle-active" data-mode="monthly">Bulanan</button>
                <button class="chart-toggle-btn" data-mode="yearly">Tahunan</button>
            </div>
        </div>
        <div class="sa-panel-body">
            <div style="height:260px; position:relative;">
                <canvas id="chartRevenue"></canvas>
            </div>
        </div>
    </div>
    <!-- Category breakdown chart -->
    <div class="sa-panel fin-chart-side">
        <div class="sa-panel-header">
            <h2 class="sa-panel-title">Per Kategori</h2>
        </div>
        <div class="sa-panel-body">
            <div style="height:260px; position:relative;">
                <canvas id="chartCategory"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Category breakdown table -->
<?php if (!empty($byCategory)): ?>
<div class="sa-panel" style="margin-bottom:1.5rem;">
    <div class="sa-panel-header">
        <h2 class="sa-panel-title">Pendapatan per Kategori Layanan</h2>
    </div>
    <div class="sa-panel-body" style="padding:0;">
        <table class="sa-table">
            <thead>
                <tr>
                    <th>Kategori Layanan</th>
                    <th style="text-align:right;">Jumlah Transaksi</th>
                    <th style="text-align:right;">Total Pendapatan</th>
                    <th>Proporsi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $totalRev = max(1, (float)($summary['total_revenue'] ?? 1));
                $catColors = ['#818cf8','#34d399','#fbbf24','#f87171','#60a5fa','#a78bfa','#fb923c'];
                foreach ($byCategory as $i => $cat):
                    $pct = round(((float)$cat['revenue'] / $totalRev) * 100, 1);
                    $color = $catColors[$i % count($catColors)];
                ?>
                <tr>
                    <td>
                        <div style="display:flex; align-items:center; gap:9px;">
                            <span style="width:10px; height:10px; border-radius:50%; background:<?= $color ?>; flex-shrink:0;"></span>
                            <strong style="color:#e2e8f0;"><?= e($cat['category_name']) ?></strong>
                        </div>
                    </td>
                    <td style="text-align:right; color:#94a3b8;"><?= number_format((int)$cat['transactions']) ?></td>
                    <td style="text-align:right;"><strong class="sa-price"><?= rp((float)$cat['revenue']) ?></strong></td>
                    <td style="min-width:160px;">
                        <div style="display:flex; align-items:center; gap:8px;">
                            <div style="flex:1; height:6px; background:rgba(255,255,255,0.06); border-radius:100px; overflow:hidden;">
                                <div style="width:<?= $pct ?>%; height:100%; background:<?= $color ?>; border-radius:100px;"></div>
                            </div>
                            <span style="font-size:0.75rem; color:#64748b; min-width:36px;"><?= $pct ?>%</span>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<!-- Filter Panel -->
<div class="sa-filter-panel">
    <form method="get" action="<?= e(url('/superadmin/finance')) ?>" id="fin-filter-form">
        <input type="hidden" name="sort" value="<?= e($sortBy) ?>">
        <input type="hidden" name="dir" value="<?= e($sortDir) ?>">
        <div class="sa-filter-row">
            <div class="sa-filter-input-wrap" style="flex:1; max-width:500px;">
                <svg class="sa-filter-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input class="sa-filter-input" name="q" value="<?= e($search) ?>" placeholder="Cari user, email, layanan, atau order ID...">
            </div>
            <div class="sa-period-pills">
                <span class="sa-period-label">Periode:</span>
                <?php foreach ($periods as $pKey => $pLabel):
                    $isActive = $period === $pKey;
                    $pUrl = url('/superadmin/finance?' . http_build_query(array_filter([
                        'q' => $search, 'sort' => $sortBy, 'dir' => $sortDir,
                        'period' => $isActive ? '' : $pKey,
                    ], fn($v) => $v !== '')));
                ?>
                <a href="<?= e($pUrl) ?>" class="sa-period-pill <?= $isActive ? 'sa-period-active' : '' ?>"><?= $pLabel ?></a>
                <?php endforeach; ?>
            </div>
            <button class="btn btn-primary" type="submit">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="12" x2="14" y2="12"/><line x1="4" y1="18" x2="9" y2="18"/></svg>
                Filter
            </button>
            <?php if (!empty($search) || !empty($dateFrom) || !empty($dateTo) || !empty($period)): ?>
            <a href="<?= e(url('/superadmin/finance?' . http_build_query(['sort' => $sortBy, 'dir' => $sortDir]))) ?>" class="btn btn-secondary">Reset</a>
            <?php endif; ?>
        </div>
        <div class="sa-date-row">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color:#64748b; flex-shrink:0;"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            <span class="sa-date-label">Dari:</span>
            <input type="date" class="sa-date-input" name="date_from" value="<?= e($period === '' ? $dateFrom : '') ?>">
            <span class="sa-date-sep">—</span>
            <span class="sa-date-label">Sampai:</span>
            <input type="date" class="sa-date-input" name="date_to" value="<?= e($period === '' ? $dateTo : '') ?>">
            <?php if (!empty($dateFrom) || !empty($dateTo) || !empty($period)): ?>
            <span class="sa-date-active-badge">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="8 12 10.5 14.5 16 9"/></svg>
                <?= !empty($period) ? $periods[$period] : (date('d M Y', strtotime($dateFrom)) . ' → ' . (!empty($dateTo) ? date('d M Y', strtotime($dateTo)) : 'Hari ini')) ?>
            </span>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Transactions Table -->
<div class="sa-panel">
    <div class="sa-panel-header">
        <h2 class="sa-panel-title">
            Detail Transaksi
            <span class="sa-badge"><?= $total ?> Transaksi</span>
        </h2>
        <?php if ($totalPages > 1): ?><span style="font-size:0.8rem; color:#64748b;">Hal. <?= $page ?>/<?= $totalPages ?></span><?php endif; ?>
    </div>
    <div class="sa-panel-body" style="padding:0;">
        <?php if (empty($items)): ?>
        <div class="sa-empty-state" style="padding:3rem 2rem;">
            <div class="sa-empty-icon"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
            <h3>Tidak Ada Transaksi</h3>
            <p>Belum ada transaksi yang sesuai dengan filter yang dipilih.</p>
        </div>
        <?php else: ?>
        <div class="sa-table-wrap" id="fin-table">
            <table class="sa-table">
                <thead>
                    <tr>
                        <th class="sa-th-sort">
                            <a href="<?= e(finSortUrl('user_name', $sortBy, $sortDir, $search, $period, $dateFrom, $dateTo, $page)) ?>">
                                User <?= finSortIcon('user_name', $sortBy, $sortDir) ?>
                            </a>
                        </th>
                        <th class="sa-th-sort">
                            <a href="<?= e(finSortUrl('category', $sortBy, $sortDir, $search, $period, $dateFrom, $dateTo, $page)) ?>">
                                Kategori <?= finSortIcon('category', $sortBy, $sortDir) ?>
                            </a>
                        </th>
                        <th class="sa-th-sort">
                            <a href="<?= e(finSortUrl('sub_service', $sortBy, $sortDir, $search, $period, $dateFrom, $dateTo, $page)) ?>">
                                Sublayanan <?= finSortIcon('sub_service', $sortBy, $sortDir) ?>
                            </a>
                        </th>
                        <th class="sa-th-sort">
                            <a href="<?= e(finSortUrl('amount', $sortBy, $sortDir, $search, $period, $dateFrom, $dateTo, $page)) ?>">
                                Jumlah <?= finSortIcon('amount', $sortBy, $sortDir) ?>
                            </a>
                        </th>
                        <th>Metode</th>
                        <th class="sa-th-sort">
                            <a href="<?= e(finSortUrl('created_at', $sortBy, $sortDir, $search, $period, $dateFrom, $dateTo, $page)) ?>">
                                Dibuat <?= finSortIcon('created_at', $sortBy, $sortDir) ?>
                            </a>
                        </th>
                        <th class="sa-th-sort">
                            <a href="<?= e(finSortUrl('paid_at', $sortBy, $sortDir, $search, $period, $dateFrom, $dateTo, $page)) ?>">
                                Dibayar <?= finSortIcon('paid_at', $sortBy, $sortDir) ?>
                            </a>
                        </th>
                        <th>Order ID</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td>
                            <div class="sa-tbl-user">
                                <div class="sa-tbl-avatar"><?= strtoupper(substr($item['user_name'], 0, 2)) ?></div>
                                <div>
                                    <div class="sa-tbl-user-name"><?= e($item['user_name']) ?></div>
                                    <div class="sa-tbl-user-email"><?= e($item['user_email']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td><span class="sa-tbl-category-chip"><?= e($item['category_name']) ?></span></td>
                        <td style="color:#cbd5e1; font-size:0.83rem;"><?= e($item['sub_service_name']) ?></td>
                        <td><strong class="sa-price"><?= rp((float)$item['amount']) ?></strong></td>
                        <td>
                            <?php if (!empty($item['payment_type'])): ?>
                            <span class="fin-method-badge"><?= e(strtoupper($item['payment_type'])) ?></span>
                            <?php else: ?><span style="color:#334155;">—</span><?php endif; ?>
                        </td>
                        <td>
                            <div class="sa-timestamp"><?= $item['created_at'] ? date('d M Y', strtotime($item['created_at'])) : '—' ?></div>
                            <div class="sa-timestamp-sub"><?= $item['created_at'] ? date('H:i', strtotime($item['created_at'])) : '' ?></div>
                        </td>
                        <td>
                            <div class="sa-timestamp sa-timestamp-paid"><?= $item['paid_at'] ? date('d M Y', strtotime($item['paid_at'])) : '—' ?></div>
                            <div class="sa-timestamp-sub"><?= $item['paid_at'] ? date('H:i', strtotime($item['paid_at'])) : '' ?></div>
                        </td>
                        <td><code class="sa-code"><?= e($item['order_id'] ?? '—') ?></code></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Pagination -->
<?php if ($totalPages > 1): ?>
<div class="sa-pagination">
    <?php if ($page > 1): ?>
    <a href="<?= e(url('/superadmin/finance?' . http_build_query(array_filter(['q'=>$search,'sort'=>$sortBy,'dir'=>$sortDir,'period'=>$period,'date_from'=>$dateFrom,'date_to'=>$dateTo,'page'=>$page-1], fn($v)=>$v!='')))) ?>" class="sa-page-btn">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg> Sebelumnya
    </a>
    <?php endif; ?>
    <?php for ($p = max(1,$page-2); $p <= min($totalPages,$page+2); $p++): ?>
    <a href="<?= e(url('/superadmin/finance?' . http_build_query(array_filter(['q'=>$search,'sort'=>$sortBy,'dir'=>$sortDir,'period'=>$period,'date_from'=>$dateFrom,'date_to'=>$dateTo,'page'=>$p], fn($v)=>$v!='')))) ?>"
       class="sa-page-num <?= $p===$page?'sa-page-current':'' ?>"><?= $p ?></a>
    <?php endfor; ?>
    <?php if ($page < $totalPages): ?>
    <a href="<?= e(url('/superadmin/finance?' . http_build_query(array_filter(['q'=>$search,'sort'=>$sortBy,'dir'=>$sortDir,'period'=>$period,'date_from'=>$dateFrom,'date_to'=>$dateTo,'page'=>$page+1], fn($v)=>$v!='')))) ?>" class="sa-page-btn">
        Berikutnya <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
    </a>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- Chart.js + jsPDF -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>

<script>
Chart.defaults.color = '#64748b';
Chart.defaults.font.family = 'Inter, sans-serif';

// ─── All 3 revenue datasets from PHP ──────────────────────
const finDatasets = {
    weekly:  { labels: <?= $cW['labels'] ?>, revenue: <?= $cW['revenue'] ?>, tx: <?= $cW['tx'] ?> },
    monthly: { labels: <?= $cM['labels'] ?>, revenue: <?= $cM['revenue'] ?>, tx: <?= $cM['tx'] ?> },
    yearly:  { labels: <?= $cY['labels'] ?>, revenue: <?= $cY['revenue'] ?>, tx: <?= $cY['tx'] ?> },
};
const finTitleMap = { weekly:'Pendapatan Mingguan', monthly:'Pendapatan Bulanan', yearly:'Pendapatan Tahunan' };
let finMode = 'monthly';

// ─── Revenue Bar+Line Chart ────────────────────────────────
const revEl = document.getElementById('chartRevenue');
let finRevChart;
if (revEl) {
    finRevChart = new Chart(revEl, {
        type: 'bar',
        data: {
            labels: finDatasets.monthly.labels,
            datasets: [
                {
                    label: 'Pendapatan (Rp)',
                    data: finDatasets.monthly.revenue,
                    backgroundColor: 'rgba(99,102,241,0.22)',
                    borderColor: '#818cf8',
                    borderWidth: 2,
                    borderRadius: 6,
                    yAxisID: 'yRev',
                },
                {
                    label: 'Transaksi',
                    data: finDatasets.monthly.tx,
                    type: 'line',
                    borderColor: '#34d399',
                    backgroundColor: 'rgba(52,211,153,0.08)',
                    borderWidth: 2,
                    pointBackgroundColor: '#34d399',
                    pointRadius: 4,
                    tension: 0.4,
                    yAxisID: 'yTx',
                }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { position: 'top', labels: { color: '#64748b', boxWidth: 12, font: { size: 11 } } } },
            scales: {
                x: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#475569' } },
                yRev: { position: 'left', grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#475569', callback: v => 'Rp '+(v>=1000000?(v/1000000).toFixed(1)+'M':v>=1000?(v/1000).toFixed(0)+'K':v) } },
                yTx:  { position: 'right', grid: { display: false }, ticks: { color: '#34d399' } },
            },
            interaction: { intersect: false, mode: 'index' },
        }
    });
}

// ─── Toggle buttons ────────────────────────────────────────
document.querySelectorAll('.chart-toggle-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const mode = this.dataset.mode;
        if (!finRevChart || mode === finMode) return;
        finMode = mode;
        document.querySelectorAll('.chart-toggle-btn').forEach(b => b.classList.remove('chart-toggle-active'));
        this.classList.add('chart-toggle-active');
        const titleEl = document.getElementById('fin-rev-title');
        if (titleEl) titleEl.textContent = finTitleMap[mode];
        const d = finDatasets[mode];
        finRevChart.data.labels = d.labels;
        finRevChart.data.datasets[0].data = d.revenue;
        finRevChart.data.datasets[1].data = d.tx;
        finRevChart.update('active');
    });
});

// ─── Category Doughnut Chart ───────────────────────────────
const catEl = document.getElementById('chartCategory');
if (catEl) {
    const catLabels  = <?= $chartCatLabels ?>;
    const catRevenue = <?= $chartCatRevenue ?>;
    const palette = ['#818cf8','#34d399','#fbbf24','#f87171','#60a5fa','#a78bfa','#fb923c'];
    new Chart(catEl, {
        type: 'doughnut',
        data: {
            labels: catLabels,
            datasets: [{
                data: catRevenue,
                backgroundColor: palette.slice(0, catLabels.length),
                borderColor: 'rgba(15,23,42,0.8)',
                borderWidth: 3, hoverOffset: 8,
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false, cutout: '65%',
            plugins: {
                legend: { position: 'bottom', labels: { color: '#64748b', boxWidth: 12, padding: 12, font: { size: 10 } } },
                tooltip: { callbacks: { label: ctx => ' Rp ' + ctx.parsed.toLocaleString('id-ID') + ' (' + ((ctx.parsed / catRevenue.reduce((a,b)=>a+b,0)) * 100).toFixed(1) + '%)' } }
            }
        }
    });
}

// ─── Export PDF ────────────────────────────────────────────────────────
document.getElementById('btn-export-pdf')?.addEventListener('click', function() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
    const pageW = doc.internal.pageSize.getWidth();
    const now   = new Date().toLocaleString('id-ID', { timeZone: 'Asia/Jakarta' });

    // Header
    doc.setFillColor(16, 65, 120);
    doc.rect(0, 0, pageW, 24, 'F');
    // Accent stripe
    doc.setFillColor(16, 185, 129);
    doc.rect(0, 24, pageW, 3, 'F');

    doc.setTextColor(255,255,255);
    doc.setFontSize(16); doc.setFont('helvetica','bold');
    doc.text('ZETA', 14, 11);
    doc.setFontSize(8); doc.setFont('helvetica','normal');
    doc.text('Consultation Platform', 14, 17);

    doc.setFontSize(13); doc.setFont('helvetica','bold');
    doc.text('Laporan Keuangan', pageW-14, 11, {align:'right'});
    doc.setFontSize(8); doc.setFont('helvetica','normal');
    doc.text('Dicetak: ' + now, pageW-14, 17, {align:'right'});

    // Summary info
    doc.setTextColor(40,40,60);
    doc.setFontSize(9);
    const sumRev = <?= json_encode(rp((float)($summary['total_revenue'] ?? 0))) ?>;
    const sumTx  = <?= (int)($summary['total_transactions'] ?? 0) ?>;
    const sumAvg = <?= json_encode(rp((float)($summary['avg_transaction'] ?? 0))) ?>;
    const periodLabel = <?= json_encode(!empty($period) ? $periods[$period] : ((!empty($dateFrom) || !empty($dateTo)) ? ($dateFrom ?: 'Awal') . ' s/d ' . ($dateTo ?: 'Sekarang') : 'Semua Waktu')) ?>;
    const searchTxt = <?= json_encode($search) ?>;

    doc.setFont('helvetica','bold');
    doc.text('RINGKASAN', 14, 33);
    doc.setFont('helvetica','normal');
    doc.text('Periode: ' + periodLabel, 14, 39);
    if (searchTxt) doc.text('Kata kunci: ' + searchTxt, 14, 44);
    doc.text('Total Pendapatan: ' + sumRev + ' | Transaksi: ' + sumTx + ' | Rata-rata: ' + sumAvg, 14, searchTxt ? 49 : 44);

    // Category table
    const catRows = <?= json_encode(array_map(fn($r) => [$r['category_name'], $r['transactions'], 'Rp ' . number_format((float)$r['revenue'],0,',','.')], $byCategory)) ?>;
    if (catRows.length) {
        doc.setFont('helvetica','bold');
        doc.text('BREAKDOWN PER KATEGORI', 14, searchTxt ? 57 : 52);
        doc.autoTable({
            startY: searchTxt ? 60 : 55,
            head: [['Kategori Layanan','Transaksi','Pendapatan']],
            body: catRows,
            styles: { fontSize: 8.5, cellPadding: 3 },
            headStyles: { fillColor: [10,35,80], textColor: [255,255,255], fontStyle: 'bold' },
            columnStyles: { 0: {cellWidth:100}, 1: {halign:'center'}, 2: {halign:'right', fontStyle:'bold'} },
            alternateRowStyles: { fillColor: [245,247,255] },
            margin: { left:14, right:14 },
        });
    }

    // Transaction detail table
    const txRows = <?= json_encode(array_map(fn($item) => [
        $item['user_name']."\n".$item['user_email'],
        $item['category_name'],
        $item['sub_service_name'],
        'Rp '.number_format((float)$item['amount'],0,',','.'),
        $item['payment_type'] ?? '—',
        $item['created_at'] ? date('d/m/Y H:i', strtotime($item['created_at'])) : '—',
        $item['paid_at'] ? date('d/m/Y H:i', strtotime($item['paid_at'])) : '—',
        $item['order_id'] ?? '—',
    ], $items)) ?>;

    const finalY = doc.lastAutoTable?.finalY ?? 55;
    doc.setFont('helvetica','bold'); doc.setFontSize(9);
    doc.text('DETAIL TRANSAKSI', 14, finalY + 8);
    doc.autoTable({
        startY: finalY + 12,
        head: [['User/Email','Kategori','Sublayanan','Jumlah','Metode','Dibuat','Dibayar','Order ID']],
        body: txRows,
        styles: { fontSize: 7.5, cellPadding: {top:3,right:3,bottom:3,left:3}, lineColor:[235,235,245], lineWidth:0.3, valign:'middle', overflow:'linebreak', textColor:[30,30,50] },
        headStyles: { fillColor: [16,65,120], textColor:[255,255,255], fontStyle:'bold', fontSize:8, halign:'center' },
        alternateRowStyles: { fillColor:[247,249,255] },
        columnStyles: {
            0:{cellWidth:42}, 1:{cellWidth:30}, 2:{cellWidth:35},
            3:{cellWidth:26,halign:'right',fontStyle:'bold'},
            4:{cellWidth:20,halign:'center'},
            5:{cellWidth:26,halign:'center'}, 6:{cellWidth:26,halign:'center'},
            7:{fontStyle:'italic',textColor:[100,110,170]},
        },
        didDrawPage: function(data) {
            const pg = doc.getCurrentPageInfo().pageNumber;
            const tp = doc.getNumberOfPages();
            doc.setFontSize(7); doc.setTextColor(160,160,180);
            doc.text('Zeta Finance Report — Rahasia', 14, doc.internal.pageSize.getHeight()-6);
            doc.text('Hal. '+pg+'/'+tp, pageW-14, doc.internal.pageSize.getHeight()-6, {align:'right'});
            doc.setDrawColor(210,210,225); doc.setLineWidth(0.4);
            doc.line(14, doc.internal.pageSize.getHeight()-9, pageW-14, doc.internal.pageSize.getHeight()-9);
        },
        margin: {top:12, right:14, bottom:14, left:14},
    });

    doc.save('laporan-keuangan-zeta-' + new Date().toISOString().slice(0,10) + '.pdf');
});
</script>

<style>
/* Finance layout */
.fin-chart-row { display: grid; grid-template-columns: 1fr 360px; gap: 1.25rem; margin-bottom: 1.5rem; }
@media (max-width: 900px) { .fin-chart-row { grid-template-columns: 1fr; } }
.fin-method-badge { display: inline-block; padding: 0.18rem 0.55rem; border-radius: 6px; font-size: 0.68rem; font-weight: 700; letter-spacing: 0.04em; background: rgba(99,102,241,0.1); border: 1px solid rgba(99,102,241,0.2); color: #818cf8; }

/* Chart toggle */
.chart-toggle-group { display: flex; gap: 0.25rem; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.07); border-radius: 10px; padding: 3px; }
.chart-toggle-btn { padding: 0.3rem 0.75rem; border-radius: 7px; font-size: 0.75rem; font-weight: 600; cursor: pointer; border: none; background: transparent; color: #64748b; transition: all 0.15s; white-space: nowrap; }
.chart-toggle-btn:hover { color: #94a3b8; }
.chart-toggle-active { background: rgba(99,102,241,0.15) !important; color: #818cf8 !important; }

/* Shared components */
.sa-filter-panel { background: rgba(255,255,255,0.025); border: 1px solid rgba(255,255,255,0.07); border-radius: 14px; padding: 1rem 1.25rem; margin-bottom: 1.5rem; display: flex; flex-direction: column; gap: 0.875rem; }
.sa-filter-row { display: flex; gap: 0.75rem; align-items: center; flex-wrap: wrap; }
.sa-filter-input-wrap { position: relative; }
.sa-filter-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #64748b; pointer-events: none; }
.sa-filter-input { width: 100%; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: #e2e8f0; border-radius: 10px; padding: 0.65rem 1rem 0.65rem 2.5rem; font-size: 0.88rem; }
.sa-filter-input::placeholder { color: #334155; }
.sa-filter-input:focus { outline: none; border-color: rgba(99,102,241,0.45); box-shadow: 0 0 0 3px rgba(99,102,241,0.1); }
.sa-period-pills { display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap; }
.sa-period-label { font-size: 0.75rem; font-weight: 600; color: #475569; text-transform: uppercase; letter-spacing: 0.05em; white-space: nowrap; }
.sa-period-pill { display: inline-flex; align-items: center; padding: 0.35rem 0.85rem; border-radius: 100px; font-size: 0.78rem; font-weight: 600; border: 1px solid rgba(255,255,255,0.1); color: #64748b; background: rgba(255,255,255,0.03); text-decoration: none; transition: all 0.15s; white-space: nowrap; }
.sa-period-pill:hover { border-color: rgba(99,102,241,0.3); color: #818cf8; background: rgba(99,102,241,0.06); }
.sa-period-active { border-color: rgba(99,102,241,0.45) !important; color: #818cf8 !important; background: rgba(99,102,241,0.12) !important; box-shadow: 0 0 0 2px rgba(99,102,241,0.1); }
.sa-date-row { display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap; padding-top: 0.625rem; border-top: 1px solid rgba(255,255,255,0.06); }
.sa-date-label { font-size: 0.75rem; font-weight: 600; color: #475569; white-space: nowrap; }
.sa-date-input { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: #e2e8f0; border-radius: 9px; padding: 0.5rem 0.75rem; font-size: 0.83rem; }
.sa-date-input:focus { outline: none; border-color: rgba(99,102,241,0.45); box-shadow: 0 0 0 3px rgba(99,102,241,0.1); }
.sa-date-input::-webkit-calendar-picker-indicator { filter: invert(0.6); cursor: pointer; }
.sa-date-sep { color: #334155; font-size: 1.1rem; }
.sa-date-active-badge { display: inline-flex; align-items: center; gap: 6px; padding: 0.3rem 0.75rem; border-radius: 100px; font-size: 0.75rem; font-weight: 600; background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.25); color: #34d399; }
.sa-table-wrap { overflow-x: auto; }
.sa-table { width: 100%; border-collapse: collapse; }
.sa-table thead tr { border-bottom: 1px solid rgba(255,255,255,0.07); }
.sa-table th { padding: 0.75rem 1.25rem; font-size: 0.72rem; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.06em; text-align: left; white-space: nowrap; }
.sa-th-sort a { display: inline-flex; align-items: center; gap: 5px; color: #475569; text-decoration: none; transition: color 0.15s; }
.sa-th-sort a:hover { color: #94a3b8; }
.sort-icon { opacity: 0.4; }
.sort-active { opacity: 1; color: #818cf8; }
.sa-table td { padding: 0.875rem 1.25rem; border-bottom: 1px solid rgba(255,255,255,0.04); font-size: 0.85rem; color: #cbd5e1; vertical-align: middle; }
.sa-table tbody tr:hover { background: rgba(99,102,241,0.025); }
.sa-table tbody tr:last-child td { border-bottom: none; }
.sa-tbl-user { display: flex; align-items: center; gap: 10px; }
.sa-tbl-avatar { width: 34px; height: 34px; border-radius: 9px; background: linear-gradient(135deg,#6366f1,#4f46e5); color:#fff; font-weight:700; font-size:0.78rem; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.sa-tbl-user-name { font-size: 0.875rem; font-weight: 600; color: #e2e8f0; }
.sa-tbl-user-email { font-size: 0.72rem; color: #64748b; }
.sa-tbl-category-chip { padding: 0.2rem 0.6rem; border-radius: 100px; font-size: 0.71rem; font-weight: 600; background: rgba(99,102,241,0.1); border: 1px solid rgba(99,102,241,0.2); color: #818cf8; }
.sa-price { color: #f8fafc; font-weight: 700; font-size: 0.9rem; }
.sa-timestamp { font-size: 0.82rem; color: #94a3b8; font-weight: 500; }
.sa-timestamp-paid { color: #34d399; }
.sa-timestamp-sub { font-size: 0.7rem; color: #475569; }
.sa-code { background: rgba(255,255,255,0.06); border-radius: 5px; padding: 2px 6px; font-size: 0.69rem; color: #94a3b8; font-family: 'Courier New', monospace; }
.sa-pagination { display: flex; align-items: center; justify-content: center; gap: 0.5rem; margin-top: 1.5rem; flex-wrap: wrap; }
.sa-page-btn { display: inline-flex; align-items: center; gap: 5px; padding: 0.5rem 1rem; border-radius: 9px; font-size: 0.82rem; font-weight: 600; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); color: #94a3b8; text-decoration: none; transition: all 0.15s; }
.sa-page-btn:hover { background: rgba(255,255,255,0.08); color: #e2e8f0; }
.sa-page-num { display: inline-flex; align-items: center; justify-content: center; width: 36px; height: 36px; border-radius: 9px; font-size: 0.85rem; font-weight: 600; color: #64748b; text-decoration: none; border: 1px solid transparent; }
.sa-page-current { background: rgba(99,102,241,0.15); border-color: rgba(99,102,241,0.3); color: #818cf8; }
.sa-empty-state { text-align: center; display: flex; flex-direction: column; align-items: center; gap: 0.75rem; }
.sa-empty-icon { width: 72px; height: 72px; border-radius: 50%; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); display: flex; align-items: center; justify-content: center; color: #334155; }
.sa-empty-state h3 { margin: 0; font-size: 1.05rem; color: #e2e8f0; }
.sa-empty-state p { margin: 0; font-size: 0.85rem; color: #64748b; }
</style>

<?php
$content = ob_get_clean();
require BASE_PATH . '/app/Views/layouts/dashboard-layout.php';
?>
