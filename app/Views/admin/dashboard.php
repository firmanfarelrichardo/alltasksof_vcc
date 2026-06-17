<?php
use App\Core\Session;

$title = 'Admin Dashboard — Zeta';
ob_start();

$summary = $summary ?? [];
$pending  = (int)($summary['pending']   ?? 0);
$active   = (int)($summary['active']    ?? 0);
$paid     = (int)($summary['paid']      ?? 0);
$closed   = (int)($summary['closed']    ?? 0);
$cancelled= (int)($summary['cancelled'] ?? 0);
$urgent   = $pending + $active;
?>

<link rel="stylesheet" href="<?= e(url('/assets/css/superadmin-dashboard.css')) ?>">

<!-- Page Header -->
<div class="sa-dash-header">
    <div>
        <h1 class="sa-dash-title">Admin Workspace</h1>
        <p class="sa-dash-subtitle">Selamat datang, <strong style="color:#818cf8"><?= e(Session::get('user_name')) ?></strong>. Kelola konsultasi sesuai scope layanan yang ditugaskan.</p>
    </div>
    <div style="display:flex; gap:0.75rem;">
        <a href="<?= e(url('/admin/sub-services')) ?>" class="btn btn-secondary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
            Sublayanan
        </a>
        <a href="<?= e(url('/admin/pipeline')) ?>" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
            Buka Pipeline
        </a>
    </div>
</div>

<!-- Alert: Urgent items -->
<?php if ($urgent > 0): ?>
<div class="sa-alert-banner">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
    <div>
        <strong>Perhatian Diperlukan!</strong>
        Ada <strong><?= $urgent ?></strong> konsultasi yang membutuhkan tindakan segera
        (<?= $pending ?> menunggu bayar, <?= $active ?> sedang aktif).
    </div>
    <a href="<?= e(url('/admin/pipeline')) ?>" class="sa-alert-link">Tangani Sekarang →</a>
</div>
<?php endif; ?>

<!-- KPI Grid -->
<div class="sa-kpi-grid" style="grid-template-columns: repeat(5, 1fr); margin-bottom: 1.75rem;">
    <div class="sa-kpi-card" style="--glow-color: rgba(245,158,11,0.2)">
        <div class="sa-kpi-header">
            <span class="sa-kpi-title">Pending</span>
            <div class="sa-kpi-icon sa-icon-amber">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
        </div>
        <div class="sa-kpi-value"><?= $pending ?></div>
        <div class="sa-kpi-desc">Menunggu pembayaran</div>
    </div>
    <div class="sa-kpi-card" style="--glow-color: rgba(99,102,241,0.2)">
        <div class="sa-kpi-header">
            <span class="sa-kpi-title">Aktif</span>
            <div class="sa-kpi-icon sa-icon-blue">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
            </div>
        </div>
        <div class="sa-kpi-value"><?= $active ?></div>
        <div class="sa-kpi-desc">Sesi berjalan</div>
    </div>
    <div class="sa-kpi-card" style="--glow-color: rgba(16,185,129,0.2)">
        <div class="sa-kpi-header">
            <span class="sa-kpi-title">Lunas</span>
            <div class="sa-kpi-icon sa-icon-emerald">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            </div>
        </div>
        <div class="sa-kpi-value"><?= $paid ?></div>
        <div class="sa-kpi-desc">Pembayaran sukses</div>
    </div>
    <div class="sa-kpi-card">
        <div class="sa-kpi-header">
            <span class="sa-kpi-title">Selesai</span>
            <div class="sa-kpi-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="8 12 10.5 14.5 16 9"/></svg>
            </div>
        </div>
        <div class="sa-kpi-value"><?= $closed ?></div>
        <div class="sa-kpi-desc">Konsultasi ditutup</div>
    </div>
    <div class="sa-kpi-card" style="--glow-color: rgba(239,68,68,0.15)">
        <div class="sa-kpi-header">
            <span class="sa-kpi-title">Batal</span>
            <div class="sa-kpi-icon sa-icon-rose">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            </div>
        </div>
        <div class="sa-kpi-value"><?= $cancelled ?></div>
        <div class="sa-kpi-desc">Dibatalkan</div>
    </div>
</div>

<!-- Main Grid -->
<div class="sa-main-grid">
    <!-- Pipeline Quick Access -->
    <div class="sa-panel">
        <div class="sa-panel-header">
            <h2 class="sa-panel-title">Quick Access Pipeline</h2>
            <a href="<?= e(url('/admin/pipeline')) ?>" class="sa-panel-action">Lihat Semua</a>
        </div>
        <div class="sa-panel-body">
            <ul class="sa-widget-list">
                <li class="sa-widget-item" style="<?= $pending > 0 ? 'border-color:rgba(245,158,11,0.2); background:rgba(245,158,11,0.03)' : '' ?>">
                    <div class="sa-widget-info">
                        <div class="sa-widget-icon" style="<?= $pending > 0 ? 'color:#fbbf24;background:rgba(245,158,11,0.1)' : '' ?>">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        </div>
                        <div class="sa-widget-text">
                            <h4>Pending Payment</h4>
                            <p><?= $pending ?> konsultasi menunggu</p>
                        </div>
                    </div>
                    <a href="<?= e(url('/admin/pipeline/payments/pending')) ?>" class="sa-badge <?= $pending > 0 ? 'sa-badge-alert' : '' ?>">
                        <?= $pending > 0 ? 'Tangani' : 'Lihat' ?>
                    </a>
                </li>
                <li class="sa-widget-item" style="<?= $active > 0 ? 'border-color:rgba(99,102,241,0.2); background:rgba(99,102,241,0.03)' : '' ?>">
                    <div class="sa-widget-info">
                        <div class="sa-widget-icon" style="<?= $active > 0 ? 'color:#818cf8;background:rgba(99,102,241,0.1)' : '' ?>">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                        </div>
                        <div class="sa-widget-text">
                            <h4>Konsultasi Aktif</h4>
                            <p><?= $active ?> sesi berlangsung</p>
                        </div>
                    </div>
                    <a href="<?= e(url('/admin/pipeline/consultations/active')) ?>" class="sa-badge <?= $active > 0 ? '' : '' ?>">Chat</a>
                </li>
                <li class="sa-widget-item">
                    <div class="sa-widget-info">
                        <div class="sa-widget-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="8 12 10.5 14.5 16 9"/></svg>
                        </div>
                        <div class="sa-widget-text">
                            <h4>Riwayat Selesai</h4>
                            <p><?= $closed ?> konsultasi ditutup</p>
                        </div>
                    </div>
                    <a href="<?= e(url('/admin/pipeline/consultations/closed')) ?>" class="sa-badge">Riwayat</a>
                </li>
                <li class="sa-widget-item">
                    <div class="sa-widget-info">
                        <div class="sa-widget-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                        </div>
                        <div class="sa-widget-text">
                            <h4>Sublayanan Saya</h4>
                            <p>Layanan dalam scope Anda</p>
                        </div>
                    </div>
                    <a href="<?= e(url('/admin/sub-services')) ?>" class="sa-badge">Lihat</a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Status Overview -->
    <div class="sa-panel">
        <div class="sa-panel-header">
            <h2 class="sa-panel-title">Status Overview</h2>
        </div>
        <div class="sa-panel-body">
            <!-- Progress bars -->
            <?php
            $total = max(1, $pending + $paid + $active + $closed + $cancelled);
            $bars = [
                ['label' => 'Pending',  'val' => $pending,   'color' => '#fbbf24'],
                ['label' => 'Aktif',    'val' => $active,    'color' => '#818cf8'],
                ['label' => 'Lunas',    'val' => $paid,      'color' => '#34d399'],
                ['label' => 'Selesai',  'val' => $closed,    'color' => '#64748b'],
                ['label' => 'Batal',    'val' => $cancelled, 'color' => '#f87171'],
            ];
            ?>
            <div class="sa-overview-bars">
                <?php foreach ($bars as $bar): ?>
                <div class="sa-bar-item">
                    <div class="sa-bar-header">
                        <span class="sa-bar-label">
                            <span class="sa-bar-dot" style="background:<?= $bar['color'] ?>"></span>
                            <?= $bar['label'] ?>
                        </span>
                        <span class="sa-bar-count"><?= $bar['val'] ?></span>
                    </div>
                    <div class="sa-bar-track">
                        <div class="sa-bar-fill" style="width:<?= round($bar['val'] / $total * 100) ?>%; background:<?= $bar['color'] ?>; opacity:0.7;"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="sa-overview-total">
                <span>Total Konsultasi</span>
                <strong><?= $total ?></strong>
            </div>
        </div>
    </div>
</div>

<style>
.sa-alert-banner {
    display: flex; align-items: center; gap: 12px;
    padding: 1rem 1.25rem; border-radius: 13px; margin-bottom: 1.5rem;
    background: rgba(245,158,11,0.06); border: 1px solid rgba(245,158,11,0.2);
    color: #d97706;
}
.sa-alert-banner svg { flex-shrink: 0; color: #fbbf24; }
.sa-alert-banner div { flex: 1; font-size: 0.88rem; }
.sa-alert-banner strong { color: #fbbf24; }
.sa-alert-link { font-size: 0.82rem; font-weight: 700; color: #fbbf24; text-decoration: none; white-space: nowrap; }
.sa-alert-link:hover { text-decoration: underline; }
.sa-overview-bars { display: flex; flex-direction: column; gap: 1.1rem; }
.sa-bar-item {}
.sa-bar-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; }
.sa-bar-label { display: flex; align-items: center; gap: 8px; font-size: 0.83rem; color: #94a3b8; font-weight: 500; }
.sa-bar-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
.sa-bar-count { font-size: 0.85rem; font-weight: 700; color: #e2e8f0; }
.sa-bar-track { height: 6px; background: rgba(255,255,255,0.06); border-radius: 100px; overflow: hidden; }
.sa-bar-fill { height: 100%; border-radius: 100px; transition: width 0.6s ease; }
.sa-overview-total { display: flex; justify-content: space-between; align-items: center; padding-top: 1.25rem; margin-top: 1rem; border-top: 1px solid rgba(255,255,255,0.06); font-size: 0.88rem; color: #64748b; }
.sa-overview-total strong { font-size: 1.1rem; color: #e2e8f0; }
</style>

<?php
$content = ob_get_clean();
require BASE_PATH . '/app/Views/layouts/dashboard-layout.php';
?>
