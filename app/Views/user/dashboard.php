<?php

use App\Core\Session;

$title = 'Dashboard — Zeta';
$userName  = (string) Session::get('user_name');
$userStatus = (string) Session::get('status');

// Safe defaults
$stats      = $stats      ?? ['waiting_payment'=>0,'active'=>0,'closed'=>0,'cancelled'=>0,'paid'=>0];
$history    = $history    ?? [];
$totalAll   = $totalAll   ?? 0;
$totalSpent = $totalSpent ?? 0.0;
$monthly    = $monthly    ?? [];

$hour = (int) date('G');
$greeting = $hour < 12 ? 'Selamat pagi' : ($hour < 18 ? 'Selamat siang' : 'Selamat malam');

$statusConfig = [
    'waiting_payment' => ['label'=>'Menunggu Bayar', 'color'=>'#f59e0b', 'bg'=>'rgba(245,158,11,0.12)', 'icon'=>'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
    'active'          => ['label'=>'Aktif / Chat',   'color'=>'#10b981', 'bg'=>'rgba(16,185,129,0.12)', 'icon'=>'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z'],
    'closed'          => ['label'=>'Selesai',         'color'=>'#6366f1', 'bg'=>'rgba(99,102,241,0.12)', 'icon'=>'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
    'cancelled'       => ['label'=>'Dibatalkan',      'color'=>'#ef4444', 'bg'=>'rgba(239,68,68,0.12)',  'icon'=>'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z'],
    'paid'            => ['label'=>'Pembayaran OK',   'color'=>'#3b82f6', 'bg'=>'rgba(59,130,246,0.12)', 'icon'=>'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'],
];

ob_start();
?>

<link rel="stylesheet" href="<?= e(url('/assets/css/user-dashboard.css')) ?>">

<!-- ── GREETING ── -->
<div class="udb-greeting">
    <div class="udb-greeting-left">
        <div class="udb-avatar"><?= mb_strtoupper(mb_substr($userName, 0, 1)) ?></div>
        <div>
            <p class="udb-greeting-text"><?= e($greeting) ?>, <strong><?= e($userName) ?></strong> 👋</p>
            <p class="udb-greeting-sub">Berikut ringkasan aktivitas konsultasi Anda hari ini</p>
        </div>
    </div>
    <div class="udb-greeting-right">
        <span class="udb-status-pill udb-status-<?= e($userStatus) ?>">
            <span class="udb-status-dot"></span>
            Akun <?= $userStatus === 'approved' ? 'Terverifikasi' : ucfirst($userStatus) ?>
        </span>
        <a class="udb-btn-primary" href="<?= e(url('/services')) ?>">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none"><path d="M12 4v16M4 12h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            Mulai Konsultasi Baru
        </a>
    </div>
</div>

<!-- ── STAT CARDS ── -->
<div class="udb-stats-row">
    <div class="udb-stat-card">
        <div class="udb-stat-icon" style="background:rgba(99,102,241,0.12);color:#818cf8">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
        </div>
        <div class="udb-stat-info">
            <span class="udb-stat-num"><?= $totalAll ?></span>
            <span class="udb-stat-label">Total Konsultasi</span>
        </div>
    </div>
    <div class="udb-stat-card">
        <div class="udb-stat-icon" style="background:rgba(16,185,129,0.12);color:#34d399">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
        </div>
        <div class="udb-stat-info">
            <span class="udb-stat-num"><?= $stats['active'] ?></span>
            <span class="udb-stat-label">Chat Aktif</span>
        </div>
    </div>
    <div class="udb-stat-card">
        <div class="udb-stat-icon" style="background:rgba(245,158,11,0.12);color:#fbbf24">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
        </div>
        <div class="udb-stat-info">
            <span class="udb-stat-num"><?= $stats['waiting_payment'] ?></span>
            <span class="udb-stat-label">Menunggu Bayar</span>
        </div>
    </div>
    <div class="udb-stat-card">
        <div class="udb-stat-icon" style="background:rgba(59,130,246,0.12);color:#60a5fa">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
        </div>
        <div class="udb-stat-info">
            <span class="udb-stat-num">Rp <?= number_format($totalSpent, 0, ',', '.') ?></span>
            <span class="udb-stat-label">Total Dibayar</span>
        </div>
    </div>
</div>

<!-- ── MAIN GRID: Chart + Status Breakdown ── -->
<div class="udb-main-grid">

    <!-- Spending Chart -->
    <div class="udb-card udb-chart-card">
        <div class="udb-card-header">
            <div>
                <h2 class="udb-card-title">Pengeluaran Konsultasi</h2>
                <p class="udb-card-sub">6 bulan terakhir · hanya pembayaran sukses</p>
            </div>
            <span class="udb-chart-badge">Monthly</span>
        </div>
        <div class="udb-chart-wrap">
            <canvas id="udb-spending-chart" height="180"></canvas>
        </div>
    </div>

    <!-- Status breakdown -->
    <div class="udb-card udb-status-card">
        <div class="udb-card-header">
            <h2 class="udb-card-title">Status Konsultasi</h2>
        </div>
        <div class="udb-donut-wrap">
            <canvas id="udb-donut-chart" width="160" height="160"></canvas>
            <div class="udb-donut-center">
                <strong><?= $totalAll ?></strong>
                <span>Total</span>
            </div>
        </div>
        <div class="udb-status-legend">
            <?php foreach ($statusConfig as $key => $cfg): if ($key === 'paid') continue; ?>
            <div class="udb-legend-item">
                <span class="udb-legend-dot" style="background:<?= $cfg['color'] ?>"></span>
                <span class="udb-legend-label"><?= $cfg['label'] ?></span>
                <span class="udb-legend-val"><?= $stats[$key] ?? 0 ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

</div><!-- /udb-main-grid -->

<!-- ── RECENT CONSULTATIONS ── -->
<div class="udb-card udb-recent-card">
    <div class="udb-card-header">
        <div>
            <h2 class="udb-card-title">Konsultasi Terakhir</h2>
            <p class="udb-card-sub">5 konsultasi terbaru Anda</p>
        </div>
        <a class="udb-link-all" href="<?= e(url('/user/consultations')) ?>">
            Lihat semua
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </a>
    </div>

    <?php if (empty($history)): ?>
        <div class="udb-empty">
            <div class="udb-empty-icon">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            </div>
            <h3>Belum ada konsultasi</h3>
            <p>Pilih layanan dan mulai sesi konsultasi pertama Anda.</p>
            <a class="udb-btn-primary" href="<?= e(url('/services')) ?>">Jelajahi Layanan</a>
        </div>
    <?php else: ?>
        <div class="udb-table-wrap">
            <table class="udb-table">
                <thead>
                    <tr>
                        <th>Layanan</th>
                        <th>Kategori</th>
                        <th>Status Konsultasi</th>
                        <th>Pembayaran</th>
                        <th>Nominal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($history as $c):
                        $cStatus = $c['status'] ?? 'waiting_payment';
                        $pStatus = $c['internal_status'] ?? null;
                        $cfg     = $statusConfig[$cStatus] ?? $statusConfig['waiting_payment'];
                    ?>
                    <tr>
                        <td class="udb-td-service">
                            <span class="udb-service-dot" style="background:<?= $cfg['color'] ?>"></span>
                            <?= e($c['sub_service_name']) ?>
                        </td>
                        <td><span class="udb-cat-badge"><?= e($c['category_name']) ?></span></td>
                        <td>
                            <span class="udb-status-tag" style="--sc:<?= $cfg['color'] ?>;--sbg:<?= $cfg['bg'] ?>">
                                <?= e($cfg['label']) ?>
                            </span>
                        </td>
                        <td>
                            <?php
                            $pCfg = ['paid'=>['Lunas','#10b981'],'pending'=>['Menunggu','#f59e0b'],'cancelled'=>['Batal','#ef4444']];
                            [$pLabel,$pColor] = $pCfg[$pStatus ?? 'pending'] ?? ['—','#475569'];
                            ?>
                            <span style="color:<?= $pColor ?>;font-size:0.78rem;font-weight:600"><?= $pLabel ?></span>
                        </td>
                        <td class="udb-td-price">Rp <?= number_format((float)($c['amount'] ?? 0), 0, ',', '.') ?></td>
                        <td>
                            <a class="udb-row-btn" href="<?= e(url('/user/consultations/' . $c['id'])) ?>">Detail</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- ── QUICK ACTIONS ── -->
<div class="udb-quick-row">
    <a class="udb-quick-card" href="<?= e(url('/services')) ?>">
        <div class="udb-quick-icon" style="background:rgba(99,102,241,0.12);color:#818cf8">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M4 6h16M4 10h16M4 14h8M4 18h4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
        </div>
        <div>
            <strong>Service Catalog</strong>
            <p>Pilih layanan konsultasi baru</p>
        </div>
        <svg class="udb-quick-arrow" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </a>
    <a class="udb-quick-card" href="<?= e(url('/user/consultations')) ?>">
        <div class="udb-quick-icon" style="background:rgba(16,185,129,0.12);color:#34d399">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
        </div>
        <div>
            <strong>Riwayat Konsultasi</strong>
            <p>Lihat semua konsultasi & pembayaran</p>
        </div>
        <svg class="udb-quick-arrow" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </a>
    <a class="udb-quick-card" href="<?= e(url('/pricing')) ?>">
        <div class="udb-quick-icon" style="background:rgba(245,158,11,0.12);color:#fbbf24">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm0 0v4m0 8v4m-4-8h8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
        </div>
        <div>
            <strong>Cek Harga</strong>
            <p>Lihat daftar harga semua layanan</p>
        </div>
        <svg class="udb-quick-arrow" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </a>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function () {
    'use strict';

    // ── Data from PHP ──
    var monthlyLabels = <?= json_encode(array_keys($monthly)) ?>;
    var monthlyData   = <?= json_encode(array_values($monthly)) ?>;
    var donutData     = [
        <?= $stats['waiting_payment'] ?>,
        <?= $stats['active'] ?>,
        <?= $stats['closed'] ?>,
        <?= $stats['cancelled'] ?>
    ];

    // ── Shared Chart defaults ──
    Chart.defaults.color = '#64748b';
    Chart.defaults.font.family = 'inherit';
    Chart.defaults.font.size   = 12;

    // ── Spending Bar Chart ──
    var spendingCtx = document.getElementById('udb-spending-chart');
    if (spendingCtx) {
        new Chart(spendingCtx, {
            type: 'bar',
            data: {
                labels: monthlyLabels,
                datasets: [{
                    label: 'Total Dibayar (Rp)',
                    data: monthlyData,
                    backgroundColor: 'rgba(99,102,241,0.25)',
                    borderColor: '#818cf8',
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                    hoverBackgroundColor: 'rgba(99,102,241,0.45)',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(ctx) {
                                return ' Rp ' + ctx.raw.toLocaleString('id-ID');
                            }
                        },
                        backgroundColor: '#1e293b',
                        borderColor: 'rgba(255,255,255,0.1)',
                        borderWidth: 1,
                        titleColor: '#f1f5f9',
                        bodyColor: '#94a3b8',
                        padding: 10,
                        cornerRadius: 10,
                    }
                },
                scales: {
                    x: {
                        grid: { color: 'rgba(255,255,255,0.05)' },
                        border: { display: false },
                        ticks: { color: '#475569' }
                    },
                    y: {
                        grid: { color: 'rgba(255,255,255,0.05)' },
                        border: { display: false },
                        ticks: {
                            color: '#475569',
                            callback: function(val) {
                                return val === 0 ? '0' : 'Rp ' + (val / 1000).toFixed(0) + 'k';
                            }
                        }
                    }
                }
            }
        });
    }

    // ── Donut Chart ──
    var donutCtx = document.getElementById('udb-donut-chart');
    if (donutCtx) {
        new Chart(donutCtx, {
            type: 'doughnut',
            data: {
                labels: ['Menunggu Bayar', 'Aktif / Chat', 'Selesai', 'Dibatalkan'],
                datasets: [{
                    data: donutData,
                    backgroundColor: ['#f59e0b','#10b981','#6366f1','#ef4444'],
                    borderColor: '#0f172a',
                    borderWidth: 3,
                    hoverOffset: 8,
                }]
            },
            options: {
                responsive: false,
                cutout: '72%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        borderColor: 'rgba(255,255,255,0.1)',
                        borderWidth: 1,
                        titleColor: '#f1f5f9',
                        bodyColor: '#94a3b8',
                        padding: 10,
                        cornerRadius: 10,
                    }
                }
            }
        });
    }
}());
</script>

<?php
$content = ob_get_clean();
require BASE_PATH . '/app/Views/layouts/dashboard-layout.php';
?>
