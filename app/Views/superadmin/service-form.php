<?php
use App\Core\Session;

$isEdit = $category !== null;
$title  = $isEdit ? 'Edit Layanan — Zeta' : 'Tambah Layanan — Zeta';
$error  = Session::consumeFlash('error');
ob_start();
?>

<link rel="stylesheet" href="<?= e(url('/assets/css/superadmin-dashboard.css')) ?>">

<!-- Page Header -->
<div class="sa-dash-header">
    <div>
        <h1 class="sa-dash-title"><?= $isEdit ? 'Edit Layanan' : 'Tambah Layanan' ?></h1>
        <p class="sa-dash-subtitle"><?= $isEdit ? 'Perbarui detail kategori layanan yang ada.' : 'Tambahkan kategori layanan konsultasi baru ke platform.' ?></p>
    </div>
    <a href="<?= e(url('/superadmin/services')) ?>" class="btn btn-secondary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
        Kembali ke Layanan
    </a>
</div>

<?php if ($error): ?>
<div class="sa-flash sa-flash-error"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg><?= e($error) ?></div>
<?php endif; ?>

<!-- Form Panel -->
<div style="max-width: 680px;">
    <div class="sa-panel">
        <div class="sa-panel-header">
            <h2 class="sa-panel-title">Informasi Layanan</h2>
        </div>
        <div class="sa-panel-body">
            <form method="post" action="<?= e(url($isEdit ? '/superadmin/services/' . $category['id'] : '/superadmin/services')) ?>" class="sa-form">
                <?= csrf_field() ?>
                <?php if ($isEdit): ?><input type="hidden" name="_method" value="PATCH"><?php endif; ?>

                <div class="sa-form-group">
                    <label class="sa-form-label" for="name">Nama Layanan <span class="sa-required">*</span></label>
                    <input class="sa-form-input" id="name" name="name" type="text" value="<?= e($category['name'] ?? '') ?>" placeholder="Contoh: Konsultasi Hukum" required>
                </div>

                <div class="sa-form-group">
                    <label class="sa-form-label" for="slug">Slug (URL Identifier)</label>
                    <input class="sa-form-input" id="slug" name="slug" type="text" value="<?= e($category['slug'] ?? '') ?>" placeholder="Contoh: konsultasi-hukum">
                    <span class="sa-form-hint">Biarkan kosong untuk generate otomatis dari nama.</span>
                </div>

                <div class="sa-form-group">
                    <label class="sa-form-label" for="description">Deskripsi</label>
                    <input class="sa-form-input" id="description" name="description" type="text" value="<?= e($category['description'] ?? '') ?>" placeholder="Deskripsi singkat layanan...">
                </div>

                <div class="sa-form-group">
                    <label class="sa-form-toggle">
                        <input type="checkbox" name="is_active" value="1" <?= !$isEdit || (int)$category['is_active'] === 1 ? 'checked' : '' ?>>
                        <span class="sa-toggle-track"></span>
                        <span class="sa-toggle-label">Aktifkan Layanan</span>
                    </label>
                </div>

                <div class="sa-form-actions">
                    <a href="<?= e(url('/superadmin/services')) ?>" class="btn btn-secondary">Batal</a>
                    <button class="btn btn-primary" type="submit">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Layanan' ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.sa-flash { display: flex; align-items: center; gap: 10px; padding: 0.875rem 1.25rem; border-radius: 12px; font-size: 0.875rem; font-weight: 500; margin-bottom: 1.5rem; border: 1px solid; }
.sa-flash-error { background: rgba(239,68,68,0.08); border-color: rgba(239,68,68,0.25); color: #f87171; }
.sa-form { display: flex; flex-direction: column; gap: 1.5rem; }
.sa-form-group { display: flex; flex-direction: column; gap: 0.5rem; }
.sa-form-label { font-size: 0.82rem; font-weight: 600; color: #94a3b8; letter-spacing: 0.02em; }
.sa-required { color: #f87171; }
.sa-form-input {
    background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);
    color: #e2e8f0; border-radius: 10px; padding: 0.75rem 1rem;
    font-size: 0.9rem; width: 100%; transition: border-color 0.15s, box-shadow 0.15s;
}
.sa-form-input::placeholder { color: #334155; }
.sa-form-input:focus { outline: none; border-color: rgba(99,102,241,0.5); box-shadow: 0 0 0 3px rgba(99,102,241,0.1); }
.sa-form-hint { font-size: 0.75rem; color: #475569; }
.sa-form-toggle { display: flex; align-items: center; gap: 12px; cursor: pointer; }
.sa-form-toggle input { display: none; }
.sa-toggle-track {
    width: 44px; height: 24px; border-radius: 100px;
    background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.12);
    position: relative; transition: background 0.2s;
}
.sa-toggle-track::after {
    content: ''; position: absolute;
    width: 18px; height: 18px; border-radius: 50%;
    background: #64748b; top: 2px; left: 2px;
    transition: transform 0.2s, background 0.2s;
}
.sa-form-toggle input:checked + .sa-toggle-track {
    background: rgba(99,102,241,0.4); border-color: rgba(99,102,241,0.5);
}
.sa-form-toggle input:checked + .sa-toggle-track::after {
    transform: translateX(20px); background: #818cf8;
}
.sa-toggle-label { font-size: 0.9rem; color: #cbd5e1; font-weight: 500; }
.sa-form-actions { display: flex; gap: 0.75rem; justify-content: flex-end; padding-top: 0.5rem; border-top: 1px solid rgba(255,255,255,0.06); }
</style>

<?php
$content = ob_get_clean();
require BASE_PATH . '/app/Views/layouts/dashboard-layout.php';
?>
