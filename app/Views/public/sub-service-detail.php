<?php
use App\Core\Session;

$title = e($subService['name']) . ' — Zeta';
$theme = 'dark';
$bodyClass = 'public-page';
$canConsult = Session::get('role') === 'user' && Session::get('status') === 'approved';
require BASE_PATH . '/app/Views/layouts/public-header.php';

/* ── Accent color by category ───────────────────── */
function ssAccent(string $cat): array {
    $c = strtolower($cat);
    if (str_contains($c,'network')||str_contains($c,'jaringan'))
        return ['#2563eb','rgba(37,99,235,0.15)','rgba(37,99,235,0.08)','#93c5fd'];
    if (str_contains($c,'database')||str_contains($c,'data'))
        return ['#7c3aed','rgba(124,58,237,0.15)','rgba(124,58,237,0.08)','#c4b5fd'];
    if (str_contains($c,'server')||str_contains($c,'virtual')||str_contains($c,'cloud'))
        return ['#059669','rgba(5,150,105,0.15)','rgba(5,150,105,0.08)','#6ee7b7'];
    return ['#ea580c','rgba(234,88,12,0.15)','rgba(234,88,12,0.08)','#fdba74'];
}

/* ── SVG icon by sub-service name ───────────────── */
function ssIcon(string $name): string {
    $n = strtolower($name);
    if (str_contains($n,'vlan')||str_contains($n,'segmenta'))
        return '<path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
    if (str_contains($n,'routing')||str_contains($n,'route'))
        return '<path d="M3 12h18M3 6h18M3 18h18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>';
    if (str_contains($n,'firewall')||str_contains($n,'security')||str_contains($n,'keamanan'))
        return '<path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>';
    if (str_contains($n,'topolog')||str_contains($n,'network'))
        return '<circle cx="12" cy="5" rx="2" stroke="currentColor" stroke-width="1.5"/><circle cx="5" cy="19" rx="2" stroke="currentColor" stroke-width="1.5"/><circle cx="19" cy="19" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M12 7v4M12 11l-5 6M12 11l5 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>';
    if (str_contains($n,'schema')||str_contains($n,'skema'))
        return '<ellipse cx="12" cy="5" rx="9" ry="3" stroke="currentColor" stroke-width="1.5"/><path d="M21 12c0 1.66-4.03 3-9 3S3 13.66 3 12M3 5v14c0 1.66 4.03 3 9 3s9-1.34 9-3V5" stroke="currentColor" stroke-width="1.5"/>';
    if (str_contains($n,'query')||str_contains($n,'optimasi'))
        return '<path d="M22 12h-4l-3 9L9 3l-3 9H2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
    if (str_contains($n,'backup')||str_contains($n,'recovery'))
        return '<path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M17 8l-5-5-5 5M12 3v12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
    if (str_contains($n,'replika')||str_contains($n,'replication'))
        return '<path d="M16 4h2a2 2 0 012 2v14a2 2 0 01-2 2H6a2 2 0 01-2-2V6a2 2 0 012-2h2M8 2h8v4H8z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>';
    if (str_contains($n,'virtual')||str_contains($n,'vm'))
        return '<rect x="2" y="3" width="20" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M8 21h8M12 17v4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>';
    if (str_contains($n,'docker')||str_contains($n,'container'))
        return '<path d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>';
    if (str_contains($n,'hardening')||str_contains($n,'isolasi'))
        return '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>';
    if (str_contains($n,'deploy')||str_contains($n,'server'))
        return '<path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
    return '<rect x="3" y="3" width="18" height="18" rx="3" stroke="currentColor" stroke-width="1.5"/><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
}

[$color, $glow, $glowDim, $light] = ssAccent($subService['category_name']);
$icon = ssIcon($subService['name']);
?>

<link rel="stylesheet" href="<?= e(url('/assets/css/subservice-detail.css')) ?>">

<main class="ssd-page">

    <!-- ── BREADCRUMB ── -->
    <div class="container ssd-breadcrumb">
        <a href="<?= e(url('/services')) ?>">Services</a>
        <svg width="13" height="13" viewBox="0 0 14 14" fill="none"><path d="M5 3l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <a href="<?= e(url('/services/' . $subService['service_category_id'])) ?>"><?= e($subService['category_name']) ?></a>
        <svg width="13" height="13" viewBox="0 0 14 14" fill="none"><path d="M5 3l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <span><?= e($subService['name']) ?></span>
    </div>

    <!-- ── TWO-COLUMN LAYOUT ── -->
    <div class="container ssd-layout">

        <!-- LEFT: Main content -->
        <div class="ssd-main">

            <!-- Hero card -->
            <div class="ssd-hero-card" style="--c:<?= $color ?>;--glow:<?= $glow ?>;--glowdim:<?= $glowDim ?>;--lt:<?= $light ?>">
                <div class="ssd-hero-glow" aria-hidden="true"></div>

                <div class="ssd-hero-top">
                    <div class="ssd-hero-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none"><?= $icon ?></svg>
                    </div>
                    <span class="ssd-cat-badge"><?= e($subService['category_name']) ?></span>
                </div>

                <h1 class="ssd-hero-title"><?= e($subService['name']) ?></h1>

                <p class="ssd-hero-desc">
                    <?= e($subService['description'] ?? 'Layanan konsultasi teknologi enterprise yang dirancang untuk membantu organisasi Anda membuat keputusan arsitektur yang tepat dan terukur.') ?>
                </p>

                <!-- Key facts row -->
                <div class="ssd-facts">
                    <div class="ssd-fact">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5"/><path d="M12 6v6l4 2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                        <div>
                            <strong>Real-time</strong>
                            <span>Sesi konsultasi langsung</span>
                        </div>
                    </div>
                    <div class="ssd-fact">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                        <div>
                            <strong>Terverifikasi</strong>
                            <span>Konsultan bersertifikat</span>
                        </div>
                    </div>
                    <div class="ssd-fact">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="2" y="5" width="20" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M2 10h20" stroke="currentColor" stroke-width="1.5"/></svg>
                        <div>
                            <strong>Aman</strong>
                            <span>Bayar via Midtrans</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- What's included -->
            <div class="ssd-section-card">
                <div class="ssd-section-label">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Yang Anda dapatkan
                </div>

                <?php
                $name = strtolower($subService['name']);
                $cat  = strtolower($subService['category_name']);
                if (str_contains($name,'topolog') || str_contains($name,'network')):
                    $items = ['Analisis topologi jaringan existing','Rekomendasi desain dan arsitektur jaringan','Review konfigurasi switch dan router','Dokumentasi diagram topologi final','Sesi tanya jawab langsung dengan konsultan'];
                elseif (str_contains($name,'vlan') || str_contains($name,'segmenta')):
                    $items = ['Analisis kebutuhan segmentasi jaringan','Desain VLAN dan subnet plan','Rekomendasi konfigurasi trunk & access port','Review kebijakan inter-VLAN routing','Dokumentasi arsitektur final'];
                elseif (str_contains($name,'schema') || str_contains($name,'database')):
                    $items = ['Review skema database existing','Identifikasi anomali & normalisasi','Rekomendasi indeks dan relasi tabel','Panduan query optimization dasar','Dokumentasi ERD final'];
                elseif (str_contains($name,'query') || str_contains($name,'optim')):
                    $items = ['Analisis query lambat (slow query log)','Rekomendasi indexing strategy','Review execution plan','Optimasi JOIN dan subquery','Laporan performa sebelum & sesudah'];
                elseif (str_contains($name,'backup') || str_contains($name,'recovery')):
                    $items = ['Assessment strategi backup existing','Rekomendasi backup schedule & retention','Prosedur recovery & disaster plan','Estimasi RTO / RPO','Checklist validasi backup'];
                elseif (str_contains($cat,'server') || str_contains($cat,'virtual')):
                    $items = ['Review konfigurasi web server','Rekomendasi hardening & security','Analisis resource utilization','Panduan deployment best practice','Dokumentasi arsitektur infrastruktur'];
                else:
                    $items = ['Konsultasi kebutuhan teknis organisasi','Rekomendasi arsitektur & solusi','Review implementasi yang sudah ada','Panduan best practice industri','Dokumentasi hasil konsultasi'];
                endif;
                ?>

                <ul class="ssd-includes">
                    <?php foreach ($items as $item): ?>
                    <li>
                        <span class="ssd-check" style="--c:<?= $color ?>">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none"><path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <?= e($item) ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- How it works -->
            <div class="ssd-section-card">
                <div class="ssd-section-label">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M13 10V3L4 14h7v7l9-11h-7z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Alur Konsultasi
                </div>

                <div class="ssd-steps">
                    <div class="ssd-step">
                        <div class="ssd-step-num" style="--c:<?= $color ?>">01</div>
                        <div class="ssd-step-body">
                            <strong>Pilih &amp; Bayar</strong>
                            <p>Klik "Mulai Konsultasi", buat transaksi, dan selesaikan pembayaran via Midtrans.</p>
                        </div>
                    </div>
                    <div class="ssd-step-line"></div>
                    <div class="ssd-step">
                        <div class="ssd-step-num" style="--c:<?= $color ?>">02</div>
                        <div class="ssd-step-body">
                            <strong>Verifikasi Otomatis</strong>
                            <p>Status pembayaran dikonfirmasi otomatis oleh sistem webhook Midtrans dalam hitungan detik.</p>
                        </div>
                    </div>
                    <div class="ssd-step-line"></div>
                    <div class="ssd-step">
                        <div class="ssd-step-num" style="--c:<?= $color ?>">03</div>
                        <div class="ssd-step-body">
                            <strong>Sesi Chat Aktif</strong>
                            <p>Ruang konsultasi terbuka. Diskusikan kebutuhan teknis Anda langsung dengan konsultan kami.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div><!-- /ssd-main -->

        <!-- RIGHT: Sticky pricing panel -->
        <aside class="ssd-sidebar">
            <div class="ssd-price-panel" style="--c:<?= $color ?>;--glow:<?= $glow ?>;--lt:<?= $light ?>">

                <div class="ssd-panel-top">
                    <p class="ssd-panel-label">Harga konsultasi</p>
                    <div class="ssd-panel-price">
                        <span class="ssd-price-currency">Rp</span>
                        <strong><?= e(number_format((float)$subService['price'], 0, ',', '.')) ?></strong>
                    </div>
                    <p class="ssd-price-sub">per sesi · harga snapshot tetap saat pembayaran</p>
                </div>

                <!-- CTA -->
                <div class="ssd-panel-cta">
                    <?php if ($canConsult): ?>
                        <form method="post" action="<?= e(url('/user/consultations')) ?>" id="ssd-consult-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="sub_service_id" value="<?= e($subService['id']) ?>">
                            <button type="submit" class="ssd-btn-primary" id="ssd-submit-btn">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                                Mulai Konsultasi
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="<?= e(url('/register')) ?>" class="ssd-btn-primary">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M8.5 11a4 4 0 100-8 4 4 0 000 8zM20 8v6M23 11h-6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Daftar untuk Konsultasi
                        </a>
                        <a href="<?= e(url('/login')) ?>" class="ssd-btn-secondary">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Sudah punya akun? Login
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Guarantees -->
                <div class="ssd-panel-guarantees">
                    <div class="ssd-guarantee">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                        Konsultan terverifikasi
                    </div>
                    <div class="ssd-guarantee">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><rect x="2" y="5" width="20" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M2 10h20" stroke="currentColor" stroke-width="1.5"/></svg>
                        Pembayaran aman via Midtrans
                    </div>
                    <div class="ssd-guarantee">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M13 10V3L4 14h7v7l9-11h-7z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Chat aktif setelah konfirmasi
                    </div>
                    <div class="ssd-guarantee">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5"/><path d="M12 8v4l3 3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                        Harga snapshot — tidak berubah
                    </div>
                </div>

                <!-- Category link -->
                <a class="ssd-panel-cat-link" href="<?= e(url('/services/' . $subService['service_category_id'])) ?>">
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M6 4l-4 4 4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Lihat layanan lain dalam <?= e($subService['category_name']) ?>
                </a>
            </div>

            <!-- Trust badge -->
            <div class="ssd-trust-badge">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
                <p>Seluruh transaksi dienkripsi dan diproses secara aman melalui gateway Midtrans yang telah berlisensi OJK.</p>
            </div>
        </aside>

    </div><!-- /ssd-layout -->

</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var form   = document.getElementById('ssd-consult-form');
    var btn    = document.getElementById('ssd-submit-btn');
    if (!form || !btn) return;

    form.addEventListener('submit', function() {
        btn.disabled = true;
        btn.style.opacity = '0.7';
        btn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" style="animation:ssdSpin 1s linear infinite"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg> Memproses...';
    });
});
</script>

<style>
@keyframes ssdSpin {
    from { transform: rotate(0deg); }
    to   { transform: rotate(360deg); }
}
</style>

<?php require BASE_PATH . '/app/Views/layouts/public-footer.php'; ?>
