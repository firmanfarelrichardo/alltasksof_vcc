<?php
use App\Core\Session;

$title = 'Assignment Admin — Zeta';
$success = Session::consumeFlash('success');
ob_start();
?>

<link rel="stylesheet" href="<?= e(url('/assets/css/superadmin-dashboard.css')) ?>">

<!-- Page Header -->
<div class="sa-dash-header">
    <div>
        <h1 class="sa-dash-title">Scope Layanan</h1>
        <p class="sa-dash-subtitle">Atur layanan yang dapat ditangani oleh <strong style="color:#818cf8"><?= e($admin['name']) ?></strong>.</p>
    </div>
    <a href="<?= e(url('/superadmin/admins')) ?>" class="btn btn-secondary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
        Kembali
    </a>
</div>

<?php if ($success): ?>
<div class="sa-flash sa-flash-success">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    <?= e($success) ?>
</div>
<?php endif; ?>

<div class="sa-assign-grid">
    <!-- Add Assignment Form -->
    <div class="sa-panel">
        <div class="sa-panel-header">
            <h2 class="sa-panel-title">Tambah Scope Layanan</h2>
        </div>
        <div class="sa-panel-body">
            <!-- Admin Profile Summary -->
            <div class="sa-assign-profile">
                <div class="sa-assign-avatar">
                    <?= strtoupper(substr($admin['name'], 0, 2)) ?>
                </div>
                <div>
                    <h3><?= e($admin['name']) ?></h3>
                    <p><?= e($admin['email']) ?></p>
                </div>
            </div>

            <form method="post" action="<?= e(url('/superadmin/admins/' . $admin['id'] . '/assignments')) ?>" class="sa-form">
                <?= csrf_field() ?>
                <div class="sa-form-group">
                    <label class="sa-form-label" for="service_category_id">Pilih Kategori Layanan</label>
                    <select class="sa-form-select" id="service_category_id" name="service_category_id" required>
                        <option value="" disabled selected>— Pilih layanan —</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= e($category['id']) ?>"><?= e($category['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button class="btn btn-primary" type="submit" style="width: 100%">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="16"></line><line x1="8" y1="12" x2="16" y2="12"></line></svg>
                    Tambah Assignment
                </button>
            </form>
        </div>
    </div>

    <!-- Current Assignments -->
    <div class="sa-panel">
        <div class="sa-panel-header">
            <h2 class="sa-panel-title">
                Assignment Saat Ini
                <?php if (!empty($assignments)): ?>
                <span class="sa-badge"><?= count($assignments) ?> Layanan</span>
                <?php endif; ?>
            </h2>
        </div>
        <div class="sa-panel-body">
            <?php if (empty($assignments)): ?>
            <div class="sa-empty-state">
                <div class="sa-empty-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="3" y1="9" x2="21" y2="9"></line><line x1="9" y1="21" x2="9" y2="9"></line></svg>
                </div>
                <h3>Belum Ada Assignment</h3>
                <p>Tambahkan layanan di form sebelah kiri agar admin dapat menangani konsultasi.</p>
            </div>
            <?php else: ?>
            <ul class="sa-assign-list">
                <?php foreach ($assignments as $assignment): ?>
                <li class="sa-assign-item">
                    <div class="sa-assign-item-info">
                        <div class="sa-assign-dot"></div>
                        <span><?= e($assignment['service_name']) ?></span>
                    </div>
                    <form method="post" action="<?= e(url('/superadmin/admins/' . $admin['id'] . '/assignments/' . $assignment['id'])) ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="_method" value="DELETE">
                        <button class="sa-btn-unassign" type="submit">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                            Hapus
                        </button>
                    </form>
                </li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.sa-flash {
    display: flex; align-items: center; gap: 10px;
    padding: 0.875rem 1.25rem; border-radius: 12px;
    font-size: 0.875rem; font-weight: 500;
    margin-bottom: 1.5rem; border: 1px solid;
}
.sa-flash-success { background: rgba(16,185,129,0.08); border-color: rgba(16,185,129,0.25); color: #34d399; }
.sa-assign-grid { display: grid; grid-template-columns: 1fr 1.2fr; gap: 1.5rem; }
@media (max-width: 900px) { .sa-assign-grid { grid-template-columns: 1fr; } }
.sa-assign-profile {
    display: flex; align-items: center; gap: 1rem;
    padding: 1rem; background: rgba(99,102,241,0.05);
    border: 1px solid rgba(99,102,241,0.15); border-radius: 12px;
    margin-bottom: 1.5rem;
}
.sa-assign-avatar {
    width: 46px; height: 46px; border-radius: 12px; flex-shrink: 0;
    background: linear-gradient(135deg, #4f46e5, #7c3aed);
    color: #fff; font-weight: 700; font-size: 1.05rem;
    display: flex; align-items: center; justify-content: center;
}
.sa-assign-profile h3 { margin: 0 0 3px; font-size: 0.95rem; font-weight: 600; color: #e2e8f0; }
.sa-assign-profile p { margin: 0; font-size: 0.78rem; color: #64748b; }
.sa-form { display: flex; flex-direction: column; gap: 1.25rem; }
.sa-form-group { display: flex; flex-direction: column; gap: 0.5rem; }
.sa-form-label { font-size: 0.82rem; font-weight: 600; color: #94a3b8; letter-spacing: 0.02em; }
.sa-form-select {
    background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.12);
    color: #e2e8f0; border-radius: 10px; padding: 0.7rem 1rem;
    font-size: 0.9rem; width: 100%; appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat; background-position: right 12px center;
}
.sa-form-select:focus { outline: none; border-color: rgba(99,102,241,0.5); box-shadow: 0 0 0 3px rgba(99,102,241,0.1); }
.sa-assign-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 0.75rem; }
.sa-assign-item {
    display: flex; align-items: center; justify-content: space-between;
    padding: 0.875rem 1rem;
    background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.07);
    border-radius: 10px;
}
.sa-assign-item-info { display: flex; align-items: center; gap: 10px; }
.sa-assign-dot {
    width: 8px; height: 8px; border-radius: 50%;
    background: #818cf8; box-shadow: 0 0 6px rgba(129,140,248,0.5);
    flex-shrink: 0;
}
.sa-assign-item-info span { font-size: 0.88rem; color: #cbd5e1; font-weight: 500; }
.sa-btn-unassign {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 0.35rem 0.75rem; border-radius: 8px; font-size: 0.75rem; font-weight: 600;
    background: rgba(239,68,68,0.08); border: 1px solid rgba(239,68,68,0.2);
    color: #f87171; cursor: pointer; transition: all 0.15s;
}
.sa-btn-unassign:hover { background: rgba(239,68,68,0.16); border-color: rgba(239,68,68,0.4); }
.sa-empty-state {
    text-align: center; padding: 2.5rem 2rem; display: flex;
    flex-direction: column; align-items: center; gap: 0.75rem;
}
.sa-empty-icon {
    width: 64px; height: 64px; border-radius: 50%;
    background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);
    display: flex; align-items: center; justify-content: center; color: #334155;
}
.sa-empty-state h3 { margin: 0; font-size: 1rem; color: #e2e8f0; }
.sa-empty-state p { margin: 0; font-size: 0.82rem; color: #64748b; max-width: 300px; }
</style>

<?php
$content = ob_get_clean();
require BASE_PATH . '/app/Views/layouts/dashboard-layout.php';
?>
