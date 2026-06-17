<?php
use App\Core\Session;

$title = 'Pembayaran — Zeta';
$success = Session::consumeFlash('success');
$error   = Session::consumeFlash('error');

/* ── Derived state ── */
$isPending   = ($payment['internal_status'] ?? '') === 'pending';
$isPaid      = ($payment['internal_status'] ?? '') === 'paid';
$hasToken    = !empty($payment['snap_token']) && ($midtransClientKey !== '');
$needCreate  = ($payment === null) && ($consultation['status'] ?? '') === 'waiting_payment';
$amount      = (float) ($payment['amount'] ?? $consultation['current_price'] ?? 0);
$orderId     = $payment['order_id'] ?? null;
$consultId   = $consultation['id'];
$paymentId   = $payment['id'] ?? null;

// CSRF token untuk AJAX — csrf_helper is loaded by the framework boot
$csrfHelper = BASE_PATH . '/app/Helpers/csrf_helper.php';
if (file_exists($csrfHelper)) require_once $csrfHelper;
$csrfToken   = function_exists('csrf_token') ? csrf_token() : ($_SESSION['_csrf_token'] ?? '');

ob_start();
?>

<link rel="stylesheet" href="<?= e(url('/assets/css/payment-page.css')) ?>">

<?php if ($success): ?>
<div class="pay-flash pay-flash-success">
    <svg width="15" height="15" viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
    <?= e($success) ?>
</div>
<?php endif; ?>
<?php if ($error): ?>
<div class="pay-flash pay-flash-error" id="pay-flash-error">
    <svg width="15" height="15" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5"/><path d="M12 8v4M12 16h.01" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
    <?= e($error) ?>
</div>
<?php endif; ?>

<?php if ($isPaid): ?>
<!-- ═══════════════════════════════════
     STATE: LUNAS
═══════════════════════════════════════ -->
<div class="pay-success-wrap">
    <div class="pay-success-icon">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke="#10b981" stroke-width="1.5" stroke-linecap="round"/></svg>
    </div>
    <h1 class="pay-success-title">Pembayaran Berhasil!</h1>
    <p class="pay-success-sub">Konsultasi Anda telah aktif dan siap dimulai</p>

    <div class="pay-receipt">
        <div class="pay-receipt-row">
            <span>Layanan</span>
            <strong><?= e($consultation['sub_service_name']) ?></strong>
        </div>
        <div class="pay-receipt-row">
            <span>Kategori</span>
            <strong><?= e($consultation['category_name']) ?></strong>
        </div>
        <div class="pay-receipt-row">
            <span>Order ID</span>
            <code><?= e($orderId) ?></code>
        </div>
        <div class="pay-receipt-row pay-receipt-total">
            <span>Total Dibayar</span>
            <strong>Rp <?= number_format($amount, 0, ',', '.') ?></strong>
        </div>
    </div>

    <a class="pay-btn pay-btn-primary" href="<?= e(url('/user/consultations/' . $consultId . '/chat')) ?>">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
        Mulai Chat Konsultasi
    </a>
    <a class="pay-btn pay-btn-ghost" href="<?= e(url('/user/consultations')) ?>">Lihat Semua Konsultasi</a>
</div>

<?php else: ?>
<!-- ═══════════════════════════════════
     STATE: PAYMENT FORM / PENDING
═══════════════════════════════════════ -->
<div class="pay-page">

    <!-- ── LEFT: Info & Steps ── -->
    <div class="pay-left">

        <div class="pay-breadcrumb">
            <a href="<?= e(url('/user/consultations')) ?>">Konsultasi</a>
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none"><path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            <span>Pembayaran</span>
        </div>

        <!-- Order Summary Card -->
        <div class="pay-summary-card">
            <div class="pay-summary-header">
                <div class="pay-summary-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <div class="pay-summary-title">Ringkasan Pesanan</div>
                    <div class="pay-summary-id"><?= $orderId ? 'Order: ' . e($orderId) : 'Pesanan baru' ?></div>
                </div>
            </div>

            <div class="pay-summary-body">
                <div class="pay-summary-row">
                    <span class="pay-summary-lbl">Layanan</span>
                    <span class="pay-summary-val"><?= e($consultation['sub_service_name']) ?></span>
                </div>
                <div class="pay-summary-row">
                    <span class="pay-summary-lbl">Kategori</span>
                    <span class="pay-summary-val"><?= e($consultation['category_name']) ?></span>
                </div>
                <div class="pay-summary-row">
                    <span class="pay-summary-lbl">Status</span>
                    <span class="pay-summary-val">
                        <span class="pay-status-tag <?= $isPending ? 'pay-tag-pending' : 'pay-tag-waiting' ?>">
                            <?= $isPending ? 'Menunggu Bayar' : 'Belum Dibayar' ?>
                        </span>
                    </span>
                </div>
                <div class="pay-summary-divider"></div>
                <div class="pay-summary-row pay-summary-total">
                    <span>Total</span>
                    <span>Rp <?= number_format($amount, 0, ',', '.') ?></span>
                </div>
            </div>
        </div>

        <!-- Steps -->
        <div class="pay-steps">
            <div class="pay-steps-title">Alur Pembayaran</div>
            <div class="pay-step <?= ($needCreate || $isPending) ? 'pay-step-done' : '' ?>">
                <div class="pay-step-num">
                    <?php if (!$needCreate): ?><svg width="12" height="12" viewBox="0 0 24 24" fill="none"><path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg><?php else: ?>1<?php endif; ?>
                </div>
                <div>
                    <div class="pay-step-label">Buat Transaksi</div>
                    <div class="pay-step-desc">Order ID digenerate untuk sesi ini</div>
                </div>
            </div>
            <div class="pay-step-line"></div>
            <div class="pay-step <?= $isPending ? 'pay-step-active' : '' ?>">
                <div class="pay-step-num">2</div>
                <div>
                    <div class="pay-step-label">Pilih Metode & Bayar</div>
                    <div class="pay-step-desc">Transfer bank, e-wallet, QRIS, dll</div>
                </div>
            </div>
            <div class="pay-step-line"></div>
            <div class="pay-step">
                <div class="pay-step-num">3</div>
                <div>
                    <div class="pay-step-label">Konsultasi Aktif</div>
                    <div class="pay-step-desc">Sesi chat dengan konsultan dimulai</div>
                </div>
            </div>
        </div>

        <div class="pay-security">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            Pembayaran diproses aman oleh <strong>Midtrans</strong> — PCI DSS certified
        </div>
    </div>

    <!-- ── RIGHT: Action Panel ── -->
    <div class="pay-right">

        <?php if ($needCreate || ($isPending && $hasToken)): ?>
        <div class="pay-action-card">
            <div class="pay-action-header">
                <div class="pay-action-icon <?= $isPending ? 'pay-icon-amber' : 'pay-icon-blue' ?>">
                    <?php if ($isPending): ?>
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zM12 6v6l4 2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                    <?php else: ?>
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                    <?php endif; ?>
                </div>
                <div>
                    <h2 class="pay-action-title"><?= $isPending ? 'Menunggu Pembayaran' : 'Siap untuk Membayar' ?></h2>
                    <p class="pay-action-sub"><?= $isPending ? 'Transaksi sudah dibuat, selesaikan pembayaran Anda' : 'Klik tombol di bawah untuk memilih metode pembayaran' ?></p>
                </div>
            </div>

            <div class="pay-amount-display">
                <div class="pay-amount-label">Total Tagihan</div>
                <div class="pay-amount-num">Rp <?= number_format($amount, 0, ',', '.') ?></div>
                <?php if ($orderId): ?>
                <div class="pay-order-id">Order: <?= e($orderId) ?></div>
                <?php endif; ?>
            </div>

            <!-- Error inline (dari AJAX) -->
            <div id="pay-inline-error" class="pay-flash pay-flash-error" style="display:none"></div>

            <!-- Main pay button (AJAX → snap in-page) -->
            <button class="pay-btn pay-btn-primary pay-btn-lg" id="pay-main-btn" type="button">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                <?= $isPending ? 'Bayar Sekarang' : 'Lanjut ke Pembayaran' ?>
            </button>

            <?php if ($isPending): ?>
            <div class="pay-divider"><span>atau</span></div>

            <!-- Refresh status: tetap di halaman ini -->
            <button id="pay-refresh-btn" class="pay-btn pay-btn-ghost pay-btn-full" type="button">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Refresh Status Pembayaran
            </button>

            <div class="pay-pending-note">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5"/><path d="M12 8v4M12 16h.01" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                Sudah bayar tapi status belum update? Klik <em>Refresh Status</em>.
            </div>
            <?php else: ?>
            <div class="pay-methods">
                <div class="pay-methods-label">Metode yang tersedia</div>
                <div class="pay-methods-icons">
                    <span class="pay-method-chip">Transfer Bank</span>
                    <span class="pay-method-chip">QRIS</span>
                    <span class="pay-method-chip">GoPay</span>
                    <span class="pay-method-chip">OVO</span>
                    <span class="pay-method-chip">Dana</span>
                    <span class="pay-method-chip">Kartu Kredit</span>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <?php elseif ($isPending && !$hasToken): ?>
        <div class="pay-action-card pay-action-error">
            <div class="pay-action-header">
                <div class="pay-action-icon pay-icon-red">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5"/><path d="M12 8v4M12 16h.01" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <h2 class="pay-action-title">Konfigurasi Bermasalah</h2>
                    <p class="pay-action-sub">Midtrans Client Key atau Snap belum dikonfigurasi</p>
                </div>
            </div>
            <p class="pay-error-detail">Pastikan <code>MIDTRANS_CLIENT_KEY</code> dan <code>MIDTRANS_SERVER_KEY</code> sudah diisi pada file <code>.env</code>.</p>
        </div>

        <?php else: ?>
        <div class="pay-action-card">
            <div class="pay-action-header">
                <div class="pay-action-icon pay-icon-gray">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <h2 class="pay-action-title">Pembayaran Tidak Aktif</h2>
                    <p class="pay-action-sub">Pesanan ini tidak dapat diproses saat ini</p>
                </div>
            </div>
            <a class="pay-btn pay-btn-ghost" href="<?= e(url('/user/consultations')) ?>">Kembali ke Konsultasi</a>
        </div>
        <?php endif; ?>

    </div>
</div>

<!-- ═══════════════════════════════════
     SNAP SCRIPT (always loaded when pending or needCreate)
     onSuccess/onPending → stay on THIS page + reload
     onClose → re-enable button (tetap di halaman)
═══════════════════════════════════════ -->
<?php if ($needCreate || ($isPending && $hasToken)): ?>
<script src="<?= e($snapScriptUrl) ?>" data-client-key="<?= e($midtransClientKey) ?>"></script>
<script>
(function() {
    /* ── Config from PHP ── */
    var CONSULT_ID  = <?= (int)$consultId ?>;
    var PAYMENT_ID  = <?= $paymentId ? (int)$paymentId : 'null' ?>;
    var CSRF_TOKEN  = <?= json_encode($csrfToken) ?>;
    var SNAP_TOKEN  = <?= json_encode($payment['snap_token'] ?? null) ?>;
    var NEED_CREATE = <?= $needCreate ? 'true' : 'false' ?>;
    var CREATE_URL  = <?= json_encode(url('/api/user/consultations/' . $consultId . '/create-payment')) ?>;
    var REFRESH_URL = <?= json_encode($paymentId ? url('/user/payments/' . $paymentId . '/refresh-status') : null) ?>;
    var PAGE_URL    = window.location.href;

    var mainBtn    = document.getElementById('pay-main-btn');
    var refreshBtn = document.getElementById('pay-refresh-btn');
    var errBox     = document.getElementById('pay-inline-error');

    /* ── Show Snap (in-page, no redirect until snap itself closes) ── */
    function openSnap(token) {
        window.snap.pay(token, {
            onSuccess: function(result) {
                /* Stay on payment page — reload to show updated status */
                window.location.reload();
            },
            onPending: function(result) {
                /* Stay on payment page — reload to show pending state */
                window.location.reload();
            },
            onError: function(result) {
                showError('Terjadi kesalahan saat memproses pembayaran. Silakan coba lagi.');
                resetBtn();
            },
            onClose: function() {
                /* User closed popup — just re-enable button, stay on page */
                resetBtn();
            }
        });
    }

    /* ── Reset button to original state ── */
    function resetBtn() {
        if (!mainBtn) return;
        mainBtn.disabled = false;
        mainBtn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>'
            + (NEED_CREATE ? ' Lanjut ke Pembayaran' : ' Bayar Sekarang');
    }

    /* ── Show inline error ── */
    function showError(msg) {
        if (!errBox) return;
        errBox.textContent = msg;
        errBox.style.display = 'flex';
        setTimeout(function() { errBox.style.display = 'none'; }, 6000);
    }

    /* ── Main button click ── */
    if (mainBtn) {
        mainBtn.addEventListener('click', function() {
            mainBtn.disabled = true;
            mainBtn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-dasharray="30 10"/></svg> Menyiapkan...';

            if (!NEED_CREATE && SNAP_TOKEN) {
                /* Already have token — open snap directly */
                openSnap(SNAP_TOKEN);
            } else {
                /* AJAX: create payment → get snap_token → open snap on same page */
                fetch(CREATE_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({ _token: CSRF_TOKEN }),
                })
                .then(function(res) { return res.json(); })
                .then(function(data) {
                    if (data.success && data.snap_token) {
                        /* Update state so refresh button works */
                        PAYMENT_ID = data.payment_id;
                        SNAP_TOKEN = data.snap_token;
                        NEED_CREATE = false;
                        openSnap(data.snap_token);
                    } else {
                        showError(data.message || 'Gagal membuat transaksi. Coba lagi.');
                        resetBtn();
                    }
                })
                .catch(function(err) {
                    showError('Koneksi gagal: ' + err.message);
                    resetBtn();
                });
            }
        });
    }

    /* ── Refresh Status button (AJAX, stay on page) ── */
    if (refreshBtn) {
        refreshBtn.addEventListener('click', function() {
            if (!REFRESH_URL && !PAYMENT_ID) {
                showError('Order belum dibuat. Klik Bayar Sekarang terlebih dahulu.');
                return;
            }
            var url = REFRESH_URL || <?= json_encode(url('/user/payments/')) ?> + PAYMENT_ID + '/refresh-status';

            refreshBtn.disabled = true;
            refreshBtn.textContent = 'Memeriksa status...';

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ _token: CSRF_TOKEN }),
            })
            .then(function() {
                /* Reload page to reflect updated status */
                window.location.reload();
            })
            .catch(function() {
                /* Fallback: reload anyway */
                window.location.reload();
            });
        });
    }

})();
</script>
<?php endif; ?>

<?php endif; /* not isPaid */ ?>

<?php
$content = ob_get_clean();
require BASE_PATH . '/app/Views/layouts/dashboard-layout.php';
?>
