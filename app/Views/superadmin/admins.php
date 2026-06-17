<?php
$title = 'Manajemen Admin — Zeta';
ob_start();
?>

<link rel="stylesheet" href="<?= e(url('/assets/css/superadmin-dashboard.css')) ?>">

<!-- Page Header -->
<div class="sa-dash-header">
    <div>
        <h1 class="sa-dash-title">Manajemen Admin</h1>
        <p class="sa-dash-subtitle">Kelola akun admin dan atur scope layanan yang mereka tangani.</p>
    </div>
    <a href="<?= e(url('/superadmin/dashboard')) ?>" class="btn btn-secondary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
        Dashboard
    </a>
</div>

<!-- Stat Row -->
<div class="sa-kpi-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); margin-bottom: 1.5rem;">
    <div class="sa-kpi-card">
        <div class="sa-kpi-header">
            <span class="sa-kpi-title">Total Admin</span>
            <div class="sa-kpi-icon sa-icon-blue">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            </div>
        </div>
        <div class="sa-kpi-value"><?= count($admins) ?></div>
        <div class="sa-kpi-desc">Admin aktif terdaftar</div>
    </div>
</div>

<!-- Admins Panel -->
<div class="sa-panel">
    <div class="sa-panel-header">
        <h2 class="sa-panel-title">Daftar Admin</h2>
    </div>
    <div class="sa-panel-body">
        <?php if (empty($admins)): ?>
        <div class="sa-empty-state">
            <div class="sa-empty-icon">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="8" r="4"/><path d="M20 21a8 8 0 1 0-16 0"/></svg>
            </div>
            <h3>Belum Ada Admin</h3>
            <p>Admin akan muncul di sini setelah akun admin didaftarkan ke sistem.</p>
        </div>
        <?php else: ?>
        <div class="sa-admin-grid">
            <?php foreach ($admins as $admin): ?>
            <div class="sa-admin-card">
                <div class="sa-admin-avatar">
                    <?= strtoupper(substr($admin['name'], 0, 2)) ?>
                </div>
                <div class="sa-admin-info">
                    <h3><?= e($admin['name']) ?></h3>
                    <p><?= e($admin['email']) ?></p>
                    <span class="sa-admin-role">Admin</span>
                </div>
                <a class="sa-btn-manage" href="<?= e(url('/superadmin/admins/' . $admin['id'] . '/assignments')) ?>">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                    Atur Assignment
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
.sa-admin-grid {
    display: grid; grid-template-columns: 1fr; gap: 1rem;
}
.sa-admin-card {
    display: flex; align-items: center; gap: 1.25rem;
    padding: 1.25rem 1.5rem;
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(255,255,255,0.07);
    border-radius: 14px;
    transition: background 0.15s, border-color 0.15s;
}
.sa-admin-card:hover { background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.12); }
.sa-admin-avatar {
    width: 52px; height: 52px; border-radius: 14px;
    background: linear-gradient(135deg, #4f46e5, #7c3aed);
    color: #fff; font-weight: 700; font-size: 1.1rem;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.sa-admin-info { flex: 1; min-width: 0; }
.sa-admin-info h3 { margin: 0 0 3px; font-size: 1rem; font-weight: 600; color: #e2e8f0; }
.sa-admin-info p { margin: 0 0 5px; font-size: 0.82rem; color: #64748b; }
.sa-admin-role {
    display: inline-block; font-size: 0.7rem; font-weight: 700;
    padding: 0.2rem 0.6rem; border-radius: 100px;
    background: rgba(99,102,241,0.12); border: 1px solid rgba(99,102,241,0.25);
    color: #818cf8; text-transform: uppercase; letter-spacing: 0.05em;
}
.sa-btn-manage {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 0.6rem 1.1rem; border-radius: 10px;
    font-size: 0.82rem; font-weight: 600;
    background: rgba(99,102,241,0.1); border: 1px solid rgba(99,102,241,0.25);
    color: #818cf8; text-decoration: none; transition: all 0.15s;
    white-space: nowrap;
}
.sa-btn-manage:hover { background: rgba(99,102,241,0.2); border-color: rgba(99,102,241,0.45); color: #a5b4fc; }
.sa-empty-state {
    text-align: center; padding: 3.5rem 2rem; display: flex;
    flex-direction: column; align-items: center; gap: 0.75rem;
}
.sa-empty-icon {
    width: 72px; height: 72px; border-radius: 50%;
    background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);
    display: flex; align-items: center; justify-content: center; color: #334155;
}
.sa-empty-state h3 { margin: 0; font-size: 1.1rem; color: #e2e8f0; }
.sa-empty-state p { margin: 0; font-size: 0.875rem; color: #64748b; max-width: 380px; }
</style>

<?php
$content = ob_get_clean();
require BASE_PATH . '/app/Views/layouts/dashboard-layout.php';
?>
