<?php
use App\Core\Session;

$title = 'Superadmin Dashboard — Zeta';
ob_start();

// ─── Prepare all chart datasets ───────────────────────────
function extractChart(array $rows, string $labelKey = 'label'): array {
    return [
        'labels'       => array_column($rows, $labelKey),
        'revenue'      => array_map(fn($r) => (float)$r['total'], $rows),
        'transactions' => array_map(fn($r) => (int)($r['transactions'] ?? 0), $rows),
    ];
}

$chartWeekly  = extractChart($weeklyRevenue ?? []);
$chartMonthly = extractChart($monthlyRevenue ?? []);
$chartYearly  = extractChart($yearlyRevenue ?? []);

// Fallback if empty
if (empty($chartMonthly['labels'])) { $chartMonthly = ['labels'=>[date('M Y')],'revenue'=>[0],'transactions'=>[0]]; }

// Consultation pie chart data
$consultPie = [
    'labels' => ['Aktif', 'Selesai', 'Menunggu', 'Dibatalkan'],
    'data'   => [
        (int)($consultStats['active']    ?? 0),
        (int)($consultStats['closed']    ?? 0),
        (int)($consultStats['waiting']   ?? 0),
        (int)($consultStats['cancelled'] ?? 0),
    ],
    'colors' => ['#818cf8', '#34d399', '#fbbf24', '#f87171'],
];
?>

<link rel="stylesheet" href="<?= e(url('/assets/css/superadmin-dashboard.css')) ?>">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

<!-- Header -->
<div class="sa-dash-header">
    <div>
        <h1 class="sa-dash-title">Superadmin Overview</h1>
        <p class="sa-dash-subtitle">Selamat datang kembali, <?= e(Session::get('user_name')) ?>. Berikut ringkasan performa sistem Zeta.</p>
    </div>
    <div class="sa-dash-actions">
        <a class="btn btn-secondary" href="<?= e(url('/superadmin/finance')) ?>">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            Keuangan
        </a>
        <a class="btn btn-secondary" href="<?= e(url('/superadmin/consultations')) ?>">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            Pipeline
        </a>
        <a class="btn btn-primary" href="<?= e(url('/superadmin/users/pending')) ?>">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
            Approval Pending
        </a>
    </div>
</div>

<!-- KPI Grid -->
<div class="sa-kpi-grid">
    <div class="sa-kpi-card">
        <div class="sa-kpi-header"><span class="sa-kpi-title">Total Pendapatan</span>
            <div class="sa-kpi-icon sa-icon-emerald"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
        </div>
        <div class="sa-kpi-value">Rp <?= number_format($totalRevenue, 0, ',', '.') ?></div>
        <div class="sa-kpi-desc"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg><span>Dari <strong><?= e($consultStats['closed'] ?? 0) ?></strong> transaksi sukses</span></div>
    </div>
    <div class="sa-kpi-card">
        <div class="sa-kpi-header"><span class="sa-kpi-title">Konsultasi Aktif</span>
            <div class="sa-kpi-icon sa-icon-blue"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
        </div>
        <div class="sa-kpi-value"><?= e($consultStats['active'] ?? 0) ?></div>
        <div class="sa-kpi-desc">Sesi konsultasi sedang berjalan</div>
    </div>
    <div class="sa-kpi-card">
        <div class="sa-kpi-header"><span class="sa-kpi-title">User Approvals</span>
            <div class="sa-kpi-icon sa-icon-amber"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
        </div>
        <div class="sa-kpi-value"><?= e($userStats['pending_approvals'] ?? 0) ?></div>
        <div class="sa-kpi-desc">User baru menunggu persetujuan</div>
    </div>
    <div class="sa-kpi-card">
        <div class="sa-kpi-header"><span class="sa-kpi-title">Menunggu Bayar</span>
            <div class="sa-kpi-icon sa-icon-rose"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
        </div>
        <div class="sa-kpi-value"><?= e($consultStats['waiting'] ?? 0) ?></div>
        <div class="sa-kpi-desc">Transaksi belum diselesaikan</div>
    </div>
</div>

<!-- Charts Row -->
<div class="sa-main-grid" style="grid-template-columns: 1fr 340px; gap: 1.25rem; margin-bottom: 1.5rem;">

    <!-- Revenue Chart (switchable) -->
    <div class="sa-panel">
        <div class="sa-panel-header">
            <h2 class="sa-panel-title" id="revenue-chart-title">Pendapatan Bulanan</h2>
            <div class="chart-toggle-group">
                <button class="chart-toggle-btn" data-mode="weekly">Mingguan</button>
                <button class="chart-toggle-btn chart-toggle-active" data-mode="monthly">Bulanan</button>
                <button class="chart-toggle-btn" data-mode="yearly">Tahunan</button>
            </div>
        </div>
        <div class="sa-panel-body">
            <div class="sa-chart-container" style="height:280px;">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Consultation Pie Chart -->
    <div class="sa-panel">
        <div class="sa-panel-header">
            <h2 class="sa-panel-title">Status Konsultasi</h2>
            <a href="<?= e(url('/superadmin/consultations')) ?>" class="sa-panel-action">Detail →</a>
        </div>
        <div class="sa-panel-body" style="display:flex; flex-direction:column; align-items:center; gap:1.25rem;">
            <div style="height:200px; width:200px; position:relative;">
                <canvas id="consultPieChart"></canvas>
            </div>
            <!-- Legend -->
            <div style="display:flex; flex-direction:column; gap:0.5rem; width:100%;">
                <?php
                $pieLabels = ['Aktif','Selesai','Menunggu','Dibatalkan'];
                $pieColors = ['#818cf8','#34d399','#fbbf24','#f87171'];
                $pieVals   = [
                    $consultStats['active']    ?? 0,
                    $consultStats['closed']    ?? 0,
                    $consultStats['waiting']   ?? 0,
                    $consultStats['cancelled'] ?? 0,
                ];
                $pieTotal = max(1, array_sum($pieVals));
                foreach ($pieLabels as $i => $pl):
                    $pct = round($pieVals[$i] / $pieTotal * 100, 1);
                ?>
                <div style="display:flex; align-items:center; justify-content:space-between; gap:8px;">
                    <div style="display:flex; align-items:center; gap:7px;">
                        <span style="width:8px; height:8px; border-radius:50%; background:<?= $pieColors[$i] ?>; flex-shrink:0;"></span>
                        <span style="font-size:0.78rem; color:#94a3b8;"><?= $pl ?></span>
                    </div>
                    <div style="display:flex; align-items:center; gap:8px;">
                        <span style="font-size:0.78rem; font-weight:700; color:#e2e8f0;"><?= $pieVals[$i] ?></span>
                        <span style="font-size:0.7rem; color:#475569; min-width:34px; text-align:right;"><?= $pct ?>%</span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- Module & Quick Links -->
<div class="sa-panel">
    <div class="sa-panel-header">
        <h2 class="sa-panel-title">Aktivitas & Modul</h2>
    </div>
    <div class="sa-panel-body">
        <ul class="sa-widget-list">
            <li class="sa-widget-item">
                <div class="sa-widget-info">
                    <div class="sa-widget-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
                    <div class="sa-widget-text"><h4>Kelola Admin</h4><p><?= e($userStats['total_admins'] ?? 0) ?> Admin Terdaftar</p></div>
                </div>
                <a href="<?= e(url('/superadmin/admins')) ?>" class="sa-badge">View</a>
            </li>
            <li class="sa-widget-item">
                <div class="sa-widget-info">
                    <div class="sa-widget-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg></div>
                    <div class="sa-widget-text"><h4>Katalog Layanan</h4><p>Manajemen kategori & harga</p></div>
                </div>
                <a href="<?= e(url('/superadmin/services')) ?>" class="sa-badge">View</a>
            </li>
            <li class="sa-widget-item">
                <div class="sa-widget-info">
                    <div class="sa-widget-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
                    <div class="sa-widget-text"><h4>Laporan Keuangan</h4><p>Rp <?= number_format($totalRevenue, 0, ',', '.') ?> total</p></div>
                </div>
                <a href="<?= e(url('/superadmin/finance')) ?>" class="sa-badge">View</a>
            </li>
            <li class="sa-widget-item">
                <div class="sa-widget-info">
                    <div class="sa-widget-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
                    <div class="sa-widget-text"><h4>Pipeline Konsultasi</h4><p><?= e($consultStats['total'] ?? 0) ?> Total Transaksi</p></div>
                </div>
                <a href="<?= e(url('/superadmin/consultations')) ?>" class="sa-badge">View</a>
            </li>
            <?php if (($userStats['pending_approvals'] ?? 0) > 0): ?>
            <li class="sa-widget-item" style="border-color: rgba(245,158,11,0.2); background: rgba(245,158,11,0.03);">
                <div class="sa-widget-info">
                    <div class="sa-widget-icon" style="color:#fbbf24; background:rgba(245,158,11,0.1);"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></div>
                    <div class="sa-widget-text"><h4>Action Required</h4><p><?= $userStats['pending_approvals'] ?> user butuh approval</p></div>
                </div>
                <a href="<?= e(url('/superadmin/users/pending')) ?>" class="sa-badge sa-badge-alert">Review</a>
            </li>
            <?php endif; ?>
        </ul>
    </div>
</div>

<!-- Chart JS -->
<script>
Chart.defaults.color = '#64748b';
Chart.defaults.font.family = "'Inter', sans-serif";

// ─── Revenue chart datasets (from PHP) ────────────────────
const datasets = {
    weekly:  { labels: <?= json_encode($chartWeekly['labels']) ?>,  revenue: <?= json_encode($chartWeekly['revenue']) ?>,  transactions: <?= json_encode($chartWeekly['transactions']) ?> },
    monthly: { labels: <?= json_encode($chartMonthly['labels']) ?>, revenue: <?= json_encode($chartMonthly['revenue']) ?>, transactions: <?= json_encode($chartMonthly['transactions']) ?> },
    yearly:  { labels: <?= json_encode($chartYearly['labels']) ?>,  revenue: <?= json_encode($chartYearly['revenue']) ?>,  transactions: <?= json_encode($chartYearly['transactions']) ?> },
};
const titleMap = { weekly: 'Pendapatan Mingguan', monthly: 'Pendapatan Bulanan', yearly: 'Pendapatan Tahunan' };

// ─── Build revenue chart ───────────────────────────────────
const revCtx = document.getElementById('revenueChart').getContext('2d');
let gradient = revCtx.createLinearGradient(0, 0, 0, 280);
gradient.addColorStop(0, 'rgba(99,102,241,0.35)');
gradient.addColorStop(1, 'rgba(99,102,241,0.0)');

let currentMode = 'monthly';
const revChart = new Chart(revCtx, {
    type: 'line',
    data: {
        labels: datasets.monthly.labels,
        datasets: [{
            label: 'Pendapatan',
            data: datasets.monthly.revenue,
            borderColor: '#818cf8',
            backgroundColor: gradient,
            borderWidth: 2.5,
            pointBackgroundColor: '#fff',
            pointBorderColor: '#6366f1',
            pointBorderWidth: 2,
            pointRadius: 4,
            pointHoverRadius: 6,
            fill: true, tension: 0.4,
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: 'rgba(15,23,42,0.92)',
                titleColor: '#e2e8f0', bodyColor: '#f8fafc',
                padding: 12, cornerRadius: 10, displayColors: false,
                callbacks: {
                    label: ctx => 'Rp ' + new Intl.NumberFormat('id-ID').format(ctx.parsed.y)
                }
            }
        },
        scales: {
            x: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#94a3b8', font: { size: 11 } } },
            y: {
                grid: { color: 'rgba(255,255,255,0.05)' },
                beginAtZero: true,
                ticks: {
                    color: '#94a3b8', font: { size: 11 },
                    callback: v => v >= 1000000 ? 'Rp '+(v/1000000).toFixed(1)+'M' : v >= 1000 ? 'Rp '+(v/1000).toFixed(0)+'K' : 'Rp '+v
                }
            }
        },
        interaction: { intersect: false, mode: 'index' },
    }
});

// ─── Toggle buttons ────────────────────────────────────────
document.querySelectorAll('.chart-toggle-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const mode = this.dataset.mode;
        if (mode === currentMode) return;
        currentMode = mode;
        document.querySelectorAll('.chart-toggle-btn').forEach(b => b.classList.remove('chart-toggle-active'));
        this.classList.add('chart-toggle-active');
        document.getElementById('revenue-chart-title').textContent = titleMap[mode];
        const d = datasets[mode];
        revChart.data.labels = d.labels;
        revChart.data.datasets[0].data = d.revenue;
        revChart.update('active');
    });
});

// ─── Consultation Pie Chart ────────────────────────────────
new Chart(document.getElementById('consultPieChart'), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode($consultPie['labels']) ?>,
        datasets: [{
            data: <?= json_encode($consultPie['data']) ?>,
            backgroundColor: <?= json_encode($consultPie['colors']) ?>,
            borderColor: 'rgba(15,23,42,0.8)',
            borderWidth: 3,
            hoverOffset: 8,
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        cutout: '68%',
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: 'rgba(15,23,42,0.92)',
                titleColor: '#e2e8f0', bodyColor: '#f8fafc',
                padding: 10, cornerRadius: 8,
                callbacks: {
                    label: ctx => ' ' + ctx.label + ': ' + ctx.parsed + ' konsultasi'
                }
            }
        }
    }
});
</script>

<style>
/* Chart toggle */
.chart-toggle-group { display: flex; gap: 0.25rem; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.07); border-radius: 10px; padding: 3px; }
.chart-toggle-btn { padding: 0.3rem 0.75rem; border-radius: 7px; font-size: 0.75rem; font-weight: 600; cursor: pointer; border: none; background: transparent; color: #64748b; transition: all 0.15s; white-space: nowrap; }
.chart-toggle-btn:hover { color: #94a3b8; }
.chart-toggle-active { background: rgba(99,102,241,0.15) !important; color: #818cf8 !important; }
.sa-main-grid { display: grid; }
</style>

<?php
$content = ob_get_clean();
require BASE_PATH . '/app/Views/layouts/dashboard-layout.php';
?>
