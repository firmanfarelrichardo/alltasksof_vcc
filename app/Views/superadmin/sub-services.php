<?php
use App\Core\Session;

$title = 'Manajemen Sublayanan — Zeta';
$success = Session::consumeFlash('success');
$error   = Session::consumeFlash('error');
ob_start();
?>

<link rel="stylesheet" href="<?= e(url('/assets/css/superadmin-dashboard.css')) ?>">

<!-- Page Header -->
<div class="sa-dash-header">
    <div>
        <h1 class="sa-dash-title">Sublayanan & Harga</h1>
        <p class="sa-dash-subtitle">Kelola sub layanan, deskripsi, dan penetapan harga konsultasi.</p>
    </div>
    <div style="display:flex; gap: 1rem;">
        <a href="<?= e(url('/superadmin/services')) ?>" class="btn btn-secondary">Kategori</a>
        <a class="btn btn-primary" href="<?= e(url('/superadmin/sub-services/create')) ?>">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Tambah Sublayanan
        </a>
    </div>
</div>

<?php if ($success): ?>
<div class="sa-flash sa-flash-success"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg><?= e($success) ?></div>
<?php endif; ?>
<?php if ($error): ?>
<div class="sa-flash sa-flash-error"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg><?= e($error) ?></div>
<?php endif; ?>

<!-- Stats Row -->
<?php
$active   = count(array_filter($subServices, fn($s) => (int)$s['is_active'] === 1));
$inactive = count($subServices) - $active;
$totalRev = array_sum(array_column($subServices, 'price'));
?>
<div class="sa-kpi-grid" style="grid-template-columns: repeat(3, 1fr); margin-bottom: 1.5rem;">
    <div class="sa-kpi-card">
        <div class="sa-kpi-header"><span class="sa-kpi-title">Total Sublayanan</span><div class="sa-kpi-icon sa-icon-blue"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg></div></div>
        <div class="sa-kpi-value"><?= count($subServices) ?></div>
        <div class="sa-kpi-desc">Sub layanan tersedia</div>
    </div>
    <div class="sa-kpi-card">
        <div class="sa-kpi-header"><span class="sa-kpi-title">Aktif</span><div class="sa-kpi-icon sa-icon-emerald"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg></div></div>
        <div class="sa-kpi-value"><?= $active ?></div>
        <div class="sa-kpi-desc">Sublayanan aktif</div>
    </div>
    <div class="sa-kpi-card">
        <div class="sa-kpi-header"><span class="sa-kpi-title">Nonaktif</span><div class="sa-kpi-icon sa-icon-amber"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></div></div>
        <div class="sa-kpi-value"><?= $inactive ?></div>
        <div class="sa-kpi-desc">Dinonaktifkan</div>
    </div>
</div>

<!-- Table Panel -->
<div class="sa-panel">
    <div class="sa-panel-header">
        <h2 class="sa-panel-title">Semua Sublayanan</h2>
    </div>
    <div class="sa-panel-body" style="padding: 0;">
        <div class="sa-table-wrap">
            <table class="sa-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($subServices as $sub): ?>
                    <tr>
                        <td>
                            <div class="sa-tbl-name">
                                <div class="sa-tbl-icon" style="color: #34d399; background: rgba(16,185,129,0.1); border-color: rgba(16,185,129,0.2);">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                                </div>
                                <span><?= e($sub['name']) ?></span>
                            </div>
                        </td>
                        <td><span class="sa-category-chip"><?= e($sub['category_name']) ?></span></td>
                        <td><strong class="sa-price">Rp <?= number_format((float)$sub['price'], 0, ',', '.') ?></strong></td>
                        <td>
                            <?php if ((int)$sub['is_active'] === 1): ?>
                            <span class="sa-status-badge sa-status-active">Aktif</span>
                            <?php else: ?>
                            <span class="sa-status-badge sa-status-inactive">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="sa-tbl-actions">
                                <a class="sa-tbl-btn" href="<?= e(url('/superadmin/sub-services/' . $sub['id'] . '/edit')) ?>">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                    Edit
                                </a>
                                <form method="post" action="<?= e(url('/superadmin/sub-services/' . $sub['id'])) ?>" style="display:inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button class="sa-tbl-btn sa-tbl-btn-danger" type="submit">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg>
                                        Disable
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.sa-flash { display: flex; align-items: center; gap: 10px; padding: 0.875rem 1.25rem; border-radius: 12px; font-size: 0.875rem; font-weight: 500; margin-bottom: 1.5rem; border: 1px solid; }
.sa-flash-success { background: rgba(16,185,129,0.08); border-color: rgba(16,185,129,0.25); color: #34d399; }
.sa-flash-error { background: rgba(239,68,68,0.08); border-color: rgba(239,68,68,0.25); color: #f87171; }
.sa-table-wrap { overflow-x: auto; }
.sa-table { width: 100%; border-collapse: collapse; }
.sa-table thead tr { border-bottom: 1px solid rgba(255,255,255,0.07); }
.sa-table th { padding: 0.875rem 1.5rem; font-size: 0.72rem; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.06em; text-align: left; }
.sa-table td { padding: 1rem 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.04); font-size: 0.875rem; color: #cbd5e1; vertical-align: middle; }
.sa-table tbody tr:hover { background: rgba(255,255,255,0.02); }
.sa-table tbody tr:last-child td { border-bottom: none; }
.sa-tbl-name { display: flex; align-items: center; gap: 10px; }
.sa-tbl-icon { width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 1px solid; }
.sa-category-chip { padding: 0.2rem 0.65rem; border-radius: 100px; font-size: 0.72rem; font-weight: 600; background: rgba(99,102,241,0.1); border: 1px solid rgba(99,102,241,0.2); color: #818cf8; }
.sa-price { color: #f8fafc; font-weight: 700; font-size: 0.92rem; }
.sa-status-badge { padding: 0.2rem 0.65rem; border-radius: 100px; font-size: 0.72rem; font-weight: 700; }
.sa-status-active { background: rgba(16,185,129,0.12); border: 1px solid rgba(16,185,129,0.3); color: #34d399; }
.sa-status-inactive { background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.25); color: #f87171; }
.sa-tbl-actions { display: flex; gap: 0.5rem; }
.sa-tbl-btn { display: inline-flex; align-items: center; gap: 5px; padding: 0.4rem 0.8rem; border-radius: 8px; font-size: 0.78rem; font-weight: 600; cursor: pointer; text-decoration: none; transition: all 0.15s; border: 1px solid rgba(255,255,255,0.1); background: rgba(255,255,255,0.04); color: #94a3b8; }
.sa-tbl-btn:hover { background: rgba(255,255,255,0.08); border-color: rgba(255,255,255,0.18); color: #e2e8f0; }
.sa-tbl-btn-danger { border-color: rgba(239,68,68,0.2); background: rgba(239,68,68,0.06); color: #f87171; }
.sa-tbl-btn-danger:hover { background: rgba(239,68,68,0.14); border-color: rgba(239,68,68,0.4); }
</style>

<?php
$content = ob_get_clean();
require BASE_PATH . '/app/Views/layouts/dashboard-layout.php';
?>
