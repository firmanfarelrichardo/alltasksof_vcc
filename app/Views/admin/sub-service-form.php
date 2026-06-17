<?php
$title = 'Edit Harga Sublayanan — Admin Zeta';
ob_start();
?>

<link rel="stylesheet" href="<?= e(url('/assets/css/superadmin-dashboard.css')) ?>">

<!-- Page Header -->
<div class="sa-dash-header">
    <div>
        <h1 class="sa-dash-title">Edit Harga Sublayanan</h1>
        <p class="sa-dash-subtitle">Perbarui harga untuk sublayanan dalam scope Anda.</p>
    </div>
    <a href="<?= e(url('/admin/sub-services')) ?>" class="btn btn-secondary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
        Kembali
    </a>
</div>

<div style="max-width: 600px;">
    <!-- Info Card -->
    <div class="sa-info-card">
        <div class="sa-info-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
        </div>
        <div class="sa-info-body">
            <h3><?= e($subService['name']) ?></h3>
            <p><?= e($subService['category_name']) ?></p>
            <div class="sa-info-meta">
                <span class="sa-info-price-old">Harga saat ini: <strong>Rp <?= number_format((float)$subService['price'], 0, ',', '.') ?></strong></span>
            </div>
        </div>
    </div>

    <!-- Form Panel -->
    <div class="sa-panel" style="margin-top:1.5rem;">
        <div class="sa-panel-header">
            <h2 class="sa-panel-title">Ubah Harga</h2>
        </div>
        <div class="sa-panel-body">
            <form method="post" action="<?= e(url('/admin/sub-services/' . $subService['id'])) ?>" class="sa-form">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="PATCH">

                <div class="sa-form-group">
                    <label class="sa-form-label" for="price">Harga Baru (Rp) <span class="sa-required">*</span></label>
                    <div class="sa-price-input-wrap">
                        <span class="sa-price-prefix">Rp</span>
                        <input class="sa-form-input sa-price-input" id="price" name="price"
                               type="number" min="0" step="1000"
                               value="<?= e($subService['price']) ?>" required>
                    </div>
                    <span class="sa-form-hint">Masukkan nominal harga dalam satuan Rupiah tanpa pemisah ribuan.</span>
                </div>

                <div class="sa-form-actions">
                    <a href="<?= e(url('/admin/sub-services')) ?>" class="btn btn-secondary">Batal</a>
                    <button class="btn btn-primary" type="submit">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        Simpan Harga
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.sa-info-card {
    display: flex; align-items: flex-start; gap: 1.25rem;
    padding: 1.5rem; border-radius: 16px;
    background: rgba(99,102,241,0.05);
    border: 1px solid rgba(99,102,241,0.15);
}
.sa-info-icon {
    width: 52px; height: 52px; border-radius: 14px; flex-shrink: 0;
    background: rgba(99,102,241,0.12); border: 1px solid rgba(99,102,241,0.2);
    color: #818cf8; display: flex; align-items: center; justify-content: center;
}
.sa-info-body {}
.sa-info-body h3 { margin: 0 0 4px; font-size: 1.05rem; font-weight: 700; color: #e2e8f0; }
.sa-info-body p { margin: 0 0 8px; font-size: 0.82rem; color: #64748b; }
.sa-info-meta {}
.sa-info-price-old { font-size: 0.85rem; color: #94a3b8; }
.sa-info-price-old strong { color: #f8fafc; }
.sa-form { display: flex; flex-direction: column; gap: 1.5rem; }
.sa-form-group { display: flex; flex-direction: column; gap: 0.5rem; }
.sa-form-label { font-size: 0.82rem; font-weight: 600; color: #94a3b8; letter-spacing: 0.02em; }
.sa-required { color: #f87171; }
.sa-form-input {
    background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);
    color: #e2e8f0; border-radius: 10px; padding: 0.75rem 1rem;
    font-size: 0.9rem; width: 100%; transition: border-color 0.15s, box-shadow 0.15s;
}
.sa-form-input:focus { outline: none; border-color: rgba(99,102,241,0.5); box-shadow: 0 0 0 3px rgba(99,102,241,0.1); }
.sa-form-hint { font-size: 0.75rem; color: #475569; }
.sa-price-input-wrap { position: relative; display: flex; align-items: center; }
.sa-price-prefix { position: absolute; left: 14px; color: #64748b; font-weight: 600; font-size: 0.9rem; pointer-events: none; }
.sa-price-input { padding-left: 2.5rem !important; }
.sa-form-actions { display: flex; gap: 0.75rem; justify-content: flex-end; padding-top: 0.5rem; border-top: 1px solid rgba(255,255,255,0.06); }
</style>

<?php
$content = ob_get_clean();
require BASE_PATH . '/app/Views/layouts/dashboard-layout.php';
?>
