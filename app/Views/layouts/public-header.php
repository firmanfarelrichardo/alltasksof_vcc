<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Zeta') ?></title>
    <link rel="icon" type="image/png" href="<?= e(url('/assets/img/zeta-icon-192.png')) ?>">
    <link rel="stylesheet" href="<?= e(url('/assets/css/theme.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('/assets/css/main.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('/assets/css/landing.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('/assets/css/forms.css')) ?>">
    <?php if (isset($_SESSION['user_id'])): ?>
    <link rel="stylesheet" href="<?= e(url('/assets/css/chat-widget.css')) ?>">
    <?php endif; ?>
</head>
<body class="<?= e($bodyClass ?? 'public-page') ?>">
    <header class="public-header">
        <div class="container public-nav">
            <a class="brand public-brand" href="<?= e(url('/')) ?>" aria-label="Zeta">
                <img class="brand-icon" src="<?= e(url('/assets/img/zeta-icon-192.png')) ?>" alt="" aria-hidden="true">
                <span>Zeta</span>
            </a>

            <nav class="public-links" aria-label="Navigasi publik">
                <a href="<?= e(url('/')) ?>">Home</a>
                <a href="<?= e(url('/services')) ?>">Services</a>
                <a href="<?= e(url('/pricing')) ?>">Pricing</a>
                <a href="<?= e(url('/faq')) ?>">FAQ</a>
                <a href="<?= e(url('/contact')) ?>">Contact</a>
            </nav>

            <div class="public-actions">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php
                    $role = $_SESSION['role'] ?? 'user';

                    $dashboardUrl = match ($role) {
                        'superadmin' => '/superadmin/dashboard',
                        'admin' => '/admin/dashboard',
                        default => '/user/dashboard',
                    };
                    ?>
                    <a class="btn btn-primary public-start" href="<?= e(url($dashboardUrl)) ?>">Dashboard</a>
                <?php else: ?>
                    <a class="public-login" href="<?= e(url('/login')) ?>">Login</a>
                    <a class="btn btn-primary public-start" href="<?= e(url('/register')) ?>">Get started</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

<?php if (isset($_SESSION['user_id'])): ?>
<?php
    $cwRole = $_SESSION['role'] ?? 'user';
    $cwScope = ($cwRole === 'admin' || $cwRole === 'superadmin') ? 'admin' : 'user';
    $cwUserId = (int) ($_SESSION['user_id'] ?? 0);
    $cwCsrf = csrf_token();
?>
    <!-- ═══ Floating Chat Widget ═══ -->
    <button
        class="cw-fab"
        id="cw-fab"
        type="button"
        aria-label="Buka chat konsultasi"
        aria-expanded="false"
        aria-controls="cw-panel"
        data-scope="<?= e($cwScope) ?>"
        data-uid="<?= $cwUserId ?>"
        data-csrf="<?= e($cwCsrf) ?>"
        data-api-base="<?= e(url($cwScope === 'admin' ? '/api/admin' : '/api/user')) ?>"
    >
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
        </svg>
        <span class="cw-badge" id="cw-badge" hidden>0</span>
    </button>

    <div class="cw-panel" id="cw-panel" role="dialog" aria-label="Chat konsultasi" aria-modal="false">
        <!-- Panel top bar -->
        <div class="cw-panel-head">
            <p class="cw-panel-title">💬 Konsultasi Aktif</p>
            <button class="cw-close-btn" id="cw-close" type="button" aria-label="Tutup">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <!-- Two-column body -->
        <div class="cw-body">

            <!-- LEFT: Consultation list -->
            <div class="cw-list-col">
                <div class="cw-list-head">Sesi Aktif</div>
                <div class="cw-list" id="cw-list-view">
                    <p class="cw-loading">Memuat...</p>
                </div>
            </div>

            <!-- RIGHT: Chat area -->
            <div class="cw-chat-col" id="cw-chat-col">
                <!-- Placeholder (shown when no consultation selected) -->
                <div class="cw-chat-placeholder" id="cw-placeholder">
                    <svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    <p>Pilih konsultasi di sebelah kiri untuk mulai chat</p>
                </div>

                <!-- Chat view (hidden until consultation selected) -->
                <div id="cw-chat-view" hidden style="display:contents;">
                    <!-- Chat sub-header -->
                    <div class="cw-chat-head">
                        <span class="cw-chat-title" id="cw-chat-title">Konsultasi</span>
                        <span class="cw-chat-status active" id="cw-chat-status">Aktif</span>
                    </div>

                    <!-- Messages -->
                    <div class="cw-messages" id="cw-messages" aria-live="polite">
                        <p class="cw-msg-empty">Memuat pesan...</p>
                    </div>

                    <!-- Readonly notice -->
                    <div class="cw-readonly-notice" id="cw-readonly-notice" hidden></div>

                    <!-- Composer -->
                    <form class="cw-composer" id="cw-send-form">
                        <textarea
                            id="cw-textarea"
                            name="message"
                            rows="1"
                            maxlength="3000"
                            placeholder="Tulis pesan..."
                            aria-label="Tulis pesan konsultasi"
                            disabled
                        ></textarea>
                        <button class="cw-send-btn" id="cw-send-btn" type="submit" aria-label="Kirim" disabled>
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        </button>
                    </form>
                    <p class="cw-chat-notice" id="cw-chat-notice"></p>
                </div>
            </div>

        </div><!-- /.cw-body -->
    </div>

    <script src="<?= e(url('/assets/js/chat-widget.js')) ?>"></script>
<?php endif; ?>
