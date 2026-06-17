<?php
use App\Core\Session;

$title = 'User Approval — Zeta';
$success = Session::consumeFlash('success');
ob_start();
?>

<link rel="stylesheet" href="<?= e(url('/assets/css/superadmin-dashboard.css')) ?>">

<!-- Page Header -->
<div class="sa-dash-header">
    <div>
        <h1 class="sa-dash-title">User Approval</h1>
        <p class="sa-dash-subtitle">Setujui atau tolak akun pengguna baru yang menunggu verifikasi.</p>
    </div>
    <a href="<?= e(url('/superadmin/dashboard')) ?>" class="btn btn-secondary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
        Kembali ke Dashboard
    </a>
</div>

<!-- Flash -->
<?php if ($success): ?>
<div class="sa-flash sa-flash-success">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    <?= e($success) ?>
</div>
<?php endif; ?>

<!-- Content Panel -->
<div class="sa-panel">
    <div class="sa-panel-header">
        <h2 class="sa-panel-title">
            Daftar Pengguna Pending
            <?php if (!empty($users)): ?>
            <span class="sa-badge sa-badge-alert" style="font-size:0.75rem; vertical-align: middle;"><?= count($users) ?> Menunggu</span>
            <?php endif; ?>
        </h2>
    </div>
    <div class="sa-panel-body">
        <?php if (empty($users)): ?>
        <!-- Empty State -->
        <div class="sa-empty-state">
            <div class="sa-empty-icon">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M8 14s1.5 2 4 2 4-2 4-2"></path><line x1="9" y1="9" x2="9.01" y2="9"></line><line x1="15" y1="9" x2="15.01" y2="9"></line></svg>
            </div>
            <h3>Tidak Ada Pengguna Pending</h3>
            <p>Semua akun telah diproses. Daftar ini akan terisi otomatis saat ada registrasi baru.</p>
        </div>
        <?php else: ?>
        <!-- User Cards Grid -->
        <div class="sa-approval-grid">
            <?php foreach ($users as $user): ?>
            <div class="sa-approval-card">
                <div class="sa-approval-avatar">
                    <?= strtoupper(substr($user['name'], 0, 2)) ?>
                </div>
                <div class="sa-approval-info">
                    <h3><?= e($user['name']) ?></h3>
                    <p><?= e($user['email']) ?></p>
                    <span class="sa-approval-date">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        Daftar: <?= e(date('d M Y', strtotime($user['created_at']))) ?>
                    </span>
                </div>
                <div class="sa-approval-badge"><?= status_badge($user['status'] ?? null) ?></div>
                <div class="sa-approval-actions">
                    <form method="post" action="<?= e(url('/superadmin/users/' . $user['id'] . '/approve')) ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="_method" value="PATCH">
                        <button class="sa-btn-approve" type="submit">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Approve
                        </button>
                    </form>
                    <form method="post" action="<?= e(url('/superadmin/users/' . $user['id'] . '/reject')) ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="_method" value="PATCH">
                        <button class="sa-btn-reject" type="submit">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                            Reject
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
.sa-flash {
    display: flex; align-items: center; gap: 10px;
    padding: 0.875rem 1.25rem; border-radius: 12px;
    font-size: 0.875rem; font-weight: 500;
    margin-bottom: 1.5rem; border: 1px solid;
}
.sa-flash-success {
    background: rgba(16,185,129,0.08); border-color: rgba(16,185,129,0.25); color: #34d399;
}
.sa-approval-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1rem;
}
.sa-approval-card {
    display: flex; align-items: center; gap: 1rem;
    padding: 1.25rem 1.5rem;
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(255,255,255,0.07);
    border-radius: 14px;
    transition: background 0.15s, border-color 0.15s;
}
.sa-approval-card:hover { background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.12); }
.sa-approval-avatar {
    width: 48px; height: 48px; border-radius: 13px;
    background: linear-gradient(135deg, #6366f1, #4f46e5);
    color: #fff; font-weight: 700; font-size: 1.1rem;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.sa-approval-info { flex: 1; min-width: 0; }
.sa-approval-info h3 { margin: 0 0 2px; font-size: 0.95rem; font-weight: 600; color: #e2e8f0; }
.sa-approval-info p { margin: 0 0 4px; font-size: 0.8rem; color: #64748b; }
.sa-approval-date { font-size: 0.72rem; color: #475569; display: inline-flex; align-items: center; gap: 4px; }
.sa-approval-badge { flex-shrink: 0; }
.sa-approval-actions { display: flex; gap: 0.5rem; flex-shrink: 0; }
.sa-btn-approve, .sa-btn-reject {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 0.45rem 0.9rem; border-radius: 9px;
    font-size: 0.8rem; font-weight: 600; cursor: pointer;
    border: 1px solid transparent; transition: all 0.15s;
}
.sa-btn-approve {
    background: rgba(16,185,129,0.12); border-color: rgba(16,185,129,0.3);
    color: #34d399;
}
.sa-btn-approve:hover { background: rgba(16,185,129,0.2); border-color: rgba(16,185,129,0.5); }
.sa-btn-reject {
    background: rgba(239,68,68,0.1); border-color: rgba(239,68,68,0.25);
    color: #f87171;
}
.sa-btn-reject:hover { background: rgba(239,68,68,0.18); border-color: rgba(239,68,68,0.45); }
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
