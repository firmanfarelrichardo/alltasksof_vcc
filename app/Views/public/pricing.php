<?php
$title = 'Transparent Pricing — Zeta';
$theme = 'dark';
$bodyClass = 'public-page';
require BASE_PATH . '/app/Views/layouts/public-header.php';

/* ── Helpers ───────────────────────────────────────── */
function pricingIcon(string $name): string {
    $n = strtolower($name);
    if (str_contains($n,'vlan')||str_contains($n,'segmenta'))
        return '<path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
    if (str_contains($n,'routing')||str_contains($n,'route'))
        return '<path d="M3 12h18M3 6h18M3 18h18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>';
    if (str_contains($n,'firewall')||str_contains($n,'security')||str_contains($n,'keamanan'))
        return '<path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>';
    if (str_contains($n,'topolog')||str_contains($n,'network')||str_contains($n,'jaringan'))
        return '<circle cx="12" cy="5" rx="2" stroke="currentColor" stroke-width="1.5"/><circle cx="5" cy="19" rx="2" stroke="currentColor" stroke-width="1.5"/><circle cx="19" cy="19" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M12 7v4M12 11l-5 6M12 11l5 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>';
    if (str_contains($n,'wifi')||str_contains($n,'wireless'))
        return '<path d="M5 12.55a11 11 0 0114.08 0M1.42 9a16 16 0 0121.16 0M8.53 16.11a6 6 0 016.95 0M12 20h.01" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
    if (str_contains($n,'bandwidt')||str_contains($n,'performa'))
        return '<path d="M22 12h-4l-3 9L9 3l-3 9H2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
    if (str_contains($n,'schema')||str_contains($n,'skema'))
        return '<ellipse cx="12" cy="5" rx="9" ry="3" stroke="currentColor" stroke-width="1.5"/><path d="M21 12c0 1.66-4.03 3-9 3S3 13.66 3 12M3 5v14c0 1.66 4.03 3 9 3s9-1.34 9-3V5" stroke="currentColor" stroke-width="1.5"/>';
    if (str_contains($n,'index')||str_contains($n,'indeks'))
        return '<path d="M4 6h16M4 12h16M4 18h7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>';
    if (str_contains($n,'backup')||str_contains($n,'recovery'))
        return '<path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M17 8l-5-5-5 5M12 3v12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
    if (str_contains($n,'query')||str_contains($n,'optimasi')||str_contains($n,'optim'))
        return '<path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
    if (str_contains($n,'replika')||str_contains($n,'replication'))
        return '<path d="M16 4h2a2 2 0 012 2v14a2 2 0 01-2 2H6a2 2 0 01-2-2V6a2 2 0 012-2h2M8 2h8v4H8z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>';
    if (str_contains($n,'migrasi')||str_contains($n,'migration'))
        return '<path d="M5 12h14M12 5l7 7-7 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
    if (str_contains($n,'virtual')||str_contains($n,'vm'))
        return '<rect x="2" y="3" width="20" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M8 21h8M12 17v4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>';
    if (str_contains($n,'docker')||str_contains($n,'container'))
        return '<path d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>';
    if (str_contains($n,'hardening')||str_contains($n,'isolasi'))
        return '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>';
    if (str_contains($n,'nginx')||str_contains($n,'apache')||str_contains($n,'web server'))
        return '<path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
    if (str_contains($n,'deploy')||str_contains($n,'deployment'))
        return '<path d="M12 19V5M5 12l7-7 7 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
    if (str_contains($n,'monitor')||str_contains($n,'logging'))
        return '<path d="M22 12h-4l-3 9L9 3l-3 9H2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
    return '<rect x="3" y="3" width="18" height="18" rx="3" stroke="currentColor" stroke-width="1.5"/><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
}

function pricingAccent(string $cat): array {
    $c = strtolower($cat);
    if (str_contains($c,'network')||str_contains($c,'jaringan'))
        return ['#2563eb','rgba(37,99,235,0.14)','#93c5fd'];
    if (str_contains($c,'database')||str_contains($c,'data'))
        return ['#7c3aed','rgba(124,58,237,0.14)','#c4b5fd'];
    if (str_contains($c,'server')||str_contains($c,'virtual')||str_contains($c,'cloud'))
        return ['#059669','rgba(5,150,105,0.14)','#6ee7b7'];
    $idx = crc32($cat) % 3;
    $palettes = [
        ['#ea580c','rgba(234,88,12,0.14)','#fdba74'],
        ['#0891b2','rgba(8,145,178,0.14)','#67e8f9'],
        ['#dc2626','rgba(220,38,38,0.14)','#fca5a5'],
    ];
    return $palettes[abs($idx)];
}

// Collect unique categories + global stats
$categories   = array_unique(array_column($subServices, 'category_name'));
sort($categories);
$totalServices = count($subServices);
$prices        = array_column($subServices, 'price');
$minPrice      = !empty($prices) ? min($prices) : 0;
$maxPrice      = !empty($prices) ? max($prices) : 0;
?>

<link rel="stylesheet" href="<?= e(url('/assets/css/pricing.css')) ?>">

<main class="prx-page">

    <!-- ── HERO ── -->
    <section class="prx-hero">
        <div class="prx-hero-bg" aria-hidden="true"></div>
        <div class="container prx-hero-inner">
            <div class="prx-eyebrow">
                <span class="prx-eyebrow-dot"></span>
                Transparent Pricing
            </div>
            <h1 class="prx-hero-title">Harga yang<br><span class="prx-hero-grad">jelas &amp; transparan</span></h1>
            <p class="prx-hero-sub">
                Semua harga bersifat <strong>real-time</strong> — diambil langsung dari database dan menjadi
                snapshot tetap saat transaksi dibuat. Tidak ada biaya tersembunyi.
            </p>

            <!-- Stats -->
            <div class="prx-stats">
                <div class="prx-stat">
                    <strong><?= $totalServices ?></strong>
                    <span>Total Layanan</span>
                </div>
                <div class="prx-stat-div"></div>
                <div class="prx-stat">
                    <strong><?= count($categories) ?></strong>
                    <span>Kategori</span>
                </div>
                <div class="prx-stat-div"></div>
                <div class="prx-stat">
                    <strong>Rp <?= number_format($minPrice, 0, ',', '.') ?></strong>
                    <span>Mulai dari</span>
                </div>
                <div class="prx-stat-div"></div>
                <div class="prx-stat">
                    <strong>100%</strong>
                    <span>Transparan</span>
                </div>
            </div>
        </div>
    </section>

    <!-- ── TOOLBAR ── -->
    <div class="container prx-toolbar">
        <!-- Search -->
        <div class="prx-search-wrap">
            <svg class="prx-search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none">
                <circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="1.5"/>
                <path d="M21 21l-4.35-4.35" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
            <input id="prx-search" type="search" class="prx-search"
                   placeholder="Cari layanan atau kategori..."
                   autocomplete="off" aria-label="Cari layanan">
            <span id="prx-clear" class="prx-search-clear" hidden>✕</span>
        </div>

        <!-- Category filter pills -->
        <div class="prx-filter-pills" role="group" aria-label="Filter kategori">
            <button class="prx-pill active" data-cat="all">Semua</button>
            <?php foreach ($categories as $cat):
                [$color] = pricingAccent($cat);
            ?>
            <button class="prx-pill" data-cat="<?= e(strtolower($cat)) ?>"
                    style="--pill-color:<?= $color ?>">
                <?= e($cat) ?>
            </button>
            <?php endforeach; ?>
        </div>

        <!-- Sort -->
        <div class="prx-sort-wrap">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" style="color:#475569;flex-shrink:0">
                <path d="M3 6h18M7 12h10M11 18h2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
            <select id="prx-sortby" class="prx-select" aria-label="Urutkan">
                <option value="default">Default</option>
                <option value="name-asc">Nama A→Z</option>
                <option value="name-desc">Nama Z→A</option>
                <option value="price-asc">Harga Terendah</option>
                <option value="price-desc">Harga Tertinggi</option>
                <option value="cat-asc">Kategori A→Z</option>
            </select>

            <!-- View toggle -->
            <div class="prx-view-toggle" role="group" aria-label="Tampilan">
                <button id="prx-view-grid" class="prx-view-btn active" title="Grid" aria-pressed="true">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.5"/></svg>
                </button>
                <button id="prx-view-list" class="prx-view-btn" title="List" aria-pressed="false">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Results bar -->
    <div class="container prx-results-bar">
        <span id="prx-count"><?= $totalServices ?> layanan ditemukan</span>
        <span id="prx-active-cat" class="prx-active-cat"></span>
    </div>

    <!-- ── PRICING GRID ── -->
    <div class="container">
        <?php if (empty($subServices)): ?>
            <div class="prx-empty">
                <div class="prx-empty-icon">📭</div>
                <h3>Belum ada harga aktif</h3>
                <p>Harga akan tampil setelah sublayanan aktif tersedia.</p>
            </div>
        <?php else: ?>
            <div id="prx-grid" class="prx-grid">
                <?php foreach ($subServices as $idx => $ss):
                    [$color, $bg, $light] = pricingAccent($ss['category_name']);
                    $icon = pricingIcon($ss['name']);
                    $catSlug = strtolower($ss['category_name']);
                ?>
                <article class="prx-card"
                         data-name="<?= e(strtolower($ss['name'])) ?>"
                         data-cat="<?= e($catSlug) ?>"
                         data-price="<?= (float)$ss['price'] ?>"
                         style="--c:<?= $color ?>;--bg:<?= $bg ?>;--lt:<?= $light ?>">

                    <div class="prx-card-header">
                        <div class="prx-card-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><?= $icon ?></svg>
                        </div>
                        <span class="prx-card-cat"><?= e($ss['category_name']) ?></span>
                    </div>

                    <h2 class="prx-card-name"><?= e($ss['name']) ?></h2>

                    <div class="prx-card-price-row">
                        <div>
                            <span class="prx-per-session">per sesi</span>
                            <strong class="prx-card-price">Rp <?= e(number_format((float)$ss['price'], 0, ',', '.')) ?></strong>
                        </div>
                        <a class="prx-card-btn" href="<?= e(url('/sub-services/' . $ss['id'])) ?>">
                            Pilih
                            <svg width="13" height="13" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
                    </div>

                    <ul class="prx-card-perks">
                        <li>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Konsultan terverifikasi
                        </li>
                        <li>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Chat real-time
                        </li>
                        <li>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Harga snapshot tetap
                        </li>
                    </ul>
                </article>
                <?php endforeach; ?>
            </div>

            <!-- No results -->
            <div id="prx-no-results" class="prx-empty" hidden>
                <div class="prx-empty-icon">🔍</div>
                <h3>Tidak ada hasil</h3>
                <p>Tidak ada layanan yang cocok dengan filter Anda.</p>
                <button class="prx-btn-ghost" onclick="resetFilters()">Reset Filter</button>
            </div>
        <?php endif; ?>
    </div>

    <!-- ── FAQ STRIP ── -->
    <section class="container prx-faq">
        <div class="prx-faq-header">
            <h2>Pertanyaan Umum tentang Harga</h2>
        </div>
        <div class="prx-faq-grid">
            <div class="prx-faq-item">
                <div class="prx-faq-q">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5"/><path d="M9.09 9a3 3 0 015.83 1c0 2-3 3-3 3M12 17h.01" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                    Apakah harga bisa berubah?
                </div>
                <p>Harga yang Anda bayar adalah snapshot saat transaksi dibuat. Perubahan harga di kemudian hari tidak mempengaruhi transaksi yang sudah ada.</p>
            </div>
            <div class="prx-faq-item">
                <div class="prx-faq-q">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5"/><path d="M9.09 9a3 3 0 015.83 1c0 2-3 3-3 3M12 17h.01" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                    Apakah ada biaya tersembunyi?
                </div>
                <p>Tidak ada. Harga yang tertera adalah harga final per sesi konsultasi. Pembayaran diproses via Midtrans dengan metode pembayaran yang aman.</p>
            </div>
            <div class="prx-faq-item">
                <div class="prx-faq-q">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5"/><path d="M9.09 9a3 3 0 015.83 1c0 2-3 3-3 3M12 17h.01" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                    Bagaimana proses pembayaran?
                </div>
                <p>Pilih sublayanan → Buat transaksi → Bayar via Midtrans → Konfirmasi otomatis → Sesi konsultasi chat aktif.</p>
            </div>
        </div>
    </section>

    <!-- ── CTA ── -->
    <section class="container prx-cta-section">
        <div class="prx-cta">
            <div class="prx-cta-glow" aria-hidden="true"></div>
            <div class="prx-cta-inner">
                <div>
                    <p class="prx-cta-eyebrow">Siap memulai?</p>
                    <h2 class="prx-cta-title">Pilih layanan &amp; mulai konsultasi</h2>
                    <p class="prx-cta-sub">Daftar gratis, verifikasi akun, lalu pilih sublayanan yang sesuai.</p>
                </div>
                <div class="prx-cta-actions">
                    <a class="prx-btn-primary" href="<?= e(url('/register')) ?>">
                        Daftar Gratis
                        <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    <a class="prx-btn-ghost" href="<?= e(url('/services')) ?>">Lihat Layanan</a>
                </div>
            </div>
        </div>
    </section>

</main>

<script>
/* ── Pricing page: search / category filter / sort / view toggle ── */

var prxGrid      = null;
var prxNoResult  = null;
var prxCountEl   = null;
var prxSearchEl  = null;
var prxClearBtn  = null;
var prxSortEl    = null;
var prxBtnGrid   = null;
var prxBtnList   = null;
var prxAllCards  = [];
var prxActiveCat = 'all';

/* ── Filter + Sort engine ── */
function prxApply() {
    var q    = prxSearchEl.value.trim().toLowerCase();
    var sort = prxSortEl.value;

    var visible = prxAllCards.filter(function(card) {
        var matchQ = !q || card.dataset.name.indexOf(q) !== -1 || card.dataset.cat.indexOf(q) !== -1;
        var matchC = prxActiveCat === 'all' || card.dataset.cat === prxActiveCat;
        return matchQ && matchC;
    });

    visible.sort(function(a, b) {
        if (sort === 'name-asc')  return (a.dataset.name||'').localeCompare(b.dataset.name||'');
        if (sort === 'name-desc') return (b.dataset.name||'').localeCompare(a.dataset.name||'');
        if (sort === 'price-asc') return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
        if (sort === 'price-desc')return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
        if (sort === 'cat-asc')   return (a.dataset.cat||'').localeCompare(b.dataset.cat||'');
        return 0;
    });

    var visSet = new Set(visible);
    prxAllCards.forEach(function(card) {
        var show = visSet.has(card);
        card.style.display = show ? '' : 'none';
        if (show) card.style.order = String(visible.indexOf(card));
    });

    var n = visible.length;
    if (prxCountEl) {
        prxCountEl.textContent = n === prxAllCards.length
            ? n + ' layanan ditemukan'
            : n + ' dari ' + prxAllCards.length + ' layanan';
    }
    if (prxNoResult) prxNoResult.hidden = n > 0;
    if (prxGrid)     prxGrid.style.display = n > 0 ? '' : 'none';
}

/* ── Reset all filters ── */
function resetFilters() {
    prxSearchEl.value = '';
    prxClearBtn.hidden = true;
    prxSortEl.value = 'default';
    prxActiveCat = 'all';
    document.querySelectorAll('.prx-pill').forEach(function(p) {
        p.classList.toggle('active', p.dataset.cat === 'all');
    });
    prxApply();
}

/* ── View toggle ── */
function prxSetView(v) {
    if (!prxGrid) return;
    prxGrid.classList.toggle('prx-grid--list', v === 'list');
    prxBtnGrid.classList.toggle('active', v === 'grid');
    prxBtnList.classList.toggle('active', v === 'list');
    prxBtnGrid.setAttribute('aria-pressed', String(v === 'grid'));
    prxBtnList.setAttribute('aria-pressed', String(v === 'list'));
}

/* ── Init ── */
document.addEventListener('DOMContentLoaded', function() {
    prxGrid     = document.getElementById('prx-grid');
    prxNoResult = document.getElementById('prx-no-results');
    prxCountEl  = document.getElementById('prx-count');
    prxSearchEl = document.getElementById('prx-search');
    prxClearBtn = document.getElementById('prx-clear');
    prxSortEl   = document.getElementById('prx-sortby');
    prxBtnGrid  = document.getElementById('prx-view-grid');
    prxBtnList  = document.getElementById('prx-view-list');

    if (!prxGrid || !prxSearchEl) return;

    prxAllCards = Array.from(prxGrid.querySelectorAll('.prx-card'));

    /* Search */
    prxSearchEl.addEventListener('input', function() {
        prxClearBtn.hidden = prxSearchEl.value.length === 0;
        prxApply();
    });
    prxClearBtn.addEventListener('click', function() {
        prxSearchEl.value = '';
        prxClearBtn.hidden = true;
        prxSearchEl.focus();
        prxApply();
    });

    /* Sort */
    prxSortEl.addEventListener('change', prxApply);

    /* Category pills */
    document.querySelectorAll('.prx-pill').forEach(function(pill) {
        pill.addEventListener('click', function() {
            prxActiveCat = pill.dataset.cat;
            document.querySelectorAll('.prx-pill').forEach(function(p) {
                p.classList.toggle('active', p === pill);
            });
            prxApply();
        });
    });

    /* View toggle */
    prxBtnGrid.addEventListener('click', function() { prxSetView('grid'); });
    prxBtnList.addEventListener('click', function() { prxSetView('list'); });

    /* Animate cards in */
    prxAllCards.forEach(function(card, i) {
        card.style.opacity = '0';
        card.style.transform = 'translateY(14px)';
        setTimeout(function() {
            card.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
            card.style.opacity    = '1';
            card.style.transform  = 'translateY(0)';
        }, 40 + i * 55);
    });
});
</script>

<?php require BASE_PATH . '/app/Views/layouts/public-footer.php'; ?>
