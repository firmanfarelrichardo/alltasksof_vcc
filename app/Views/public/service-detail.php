<?php
$title = e($category['name']) . ' — Zeta';
$theme = 'dark';
$bodyClass = 'public-page';
require BASE_PATH . '/app/Views/layouts/public-header.php';

/** ──────────────────────────────────────────────
 *  Helper: assign SVG icon based on sub-service name keywords
 * ────────────────────────────────────────────── */
function getSubServiceIcon(string $name): string {
    $n = strtolower($name);

    // Network sub-services
    if (str_contains($n,'vlan') || str_contains($n,'segmenta'))
        return '<path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
    if (str_contains($n,'routing') || str_contains($n,'route'))
        return '<path d="M3 12h18M3 6h18M3 18h18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>';
    if (str_contains($n,'firewall') || str_contains($n,'security') || str_contains($n,'keamanan'))
        return '<path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>';
    if (str_contains($n,'topolog') || str_contains($n,'desain jaringan') || str_contains($n,'network'))
        return '<circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.5"/><path d="M3 9l9-7 9 7v11a1 1 0 01-1 1H4a1 1 0 01-1-1z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>';
    if (str_contains($n,'wifi') || str_contains($n,'wireless'))
        return '<path d="M5 12.55a11 11 0 0114.08 0M1.42 9a16 16 0 0121.16 0M8.53 16.11a6 6 0 016.95 0M12 20h.01" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
    if (str_contains($n,'bandwidt') || str_contains($n,'performa'))
        return '<path d="M22 12h-4l-3 9L9 3l-3 9H2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';

    // Database sub-services
    if (str_contains($n,'schema') || str_contains($n,'skema'))
        return '<ellipse cx="12" cy="5" rx="9" ry="3" stroke="currentColor" stroke-width="1.5"/><path d="M21 12c0 1.66-4.03 3-9 3S3 13.66 3 12M3 5v14c0 1.66 4.03 3 9 3s9-1.34 9-3V5" stroke="currentColor" stroke-width="1.5"/>';
    if (str_contains($n,'index') || str_contains($n,'indeks'))
        return '<path d="M4 6h16M4 12h16M4 18h7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>';
    if (str_contains($n,'backup') || str_contains($n,'recovery'))
        return '<path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M17 8l-5-5-5 5M12 3v12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
    if (str_contains($n,'query') || str_contains($n,'optimasi') || str_contains($n,'optim'))
        return '<path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
    if (str_contains($n,'replika') || str_contains($n,'replication'))
        return '<path d="M16 4h2a2 2 0 012 2v14a2 2 0 01-2 2H6a2 2 0 01-2-2V6a2 2 0 012-2h2M8 2h8v4H8z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>';
    if (str_contains($n,'migrasi') || str_contains($n,'migration'))
        return '<path d="M5 12h14M12 5l7 7-7 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';

    // Server / Virtual sub-services
    if (str_contains($n,'virtual') || str_contains($n,'vm'))
        return '<rect x="2" y="3" width="20" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M8 21h8M12 17v4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>';
    if (str_contains($n,'docker') || str_contains($n,'container') || str_contains($n,'kubernetes'))
        return '<path d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>';
    if (str_contains($n,'hardening') || str_contains($n,'isolasi'))
        return '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>';
    if (str_contains($n,'nginx') || str_contains($n,'apache') || str_contains($n,'web server'))
        return '<path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
    if (str_contains($n,'deploy') || str_contains($n,'deployment'))
        return '<path d="M12 19V5M5 12l7-7 7 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
    if (str_contains($n,'monitor') || str_contains($n,'logging'))
        return '<path d="M22 12h-4l-3 9L9 3l-3 9H2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
    if (str_contains($n,'cloud') || str_contains($n,'aws') || str_contains($n,'azure'))
        return '<path d="M18 10h-1.26A8 8 0 109 20h9a5 5 0 000-10z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>';

    // Generic fallback
    return '<path d="M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2v-4M9 21H5a2 2 0 01-2-2v-4m0 0h18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
}

function getSubServiceAccent(int $index): array {
    $palette = [
        ['#2563eb', 'rgba(37,99,235,0.15)'],
        ['#7c3aed', 'rgba(124,58,237,0.15)'],
        ['#059669', 'rgba(5,150,105,0.15)'],
        ['#ea580c', 'rgba(234,88,12,0.15)'],
        ['#0891b2', 'rgba(8,145,178,0.15)'],
        ['#dc2626', 'rgba(220,38,38,0.15)'],
    ];
    return $palette[$index % count($palette)];
}

// Prepare category meta for breadcrumb color
$catName  = strtolower($category['name'] ?? '');
$catColor = str_contains($catName,'network') || str_contains($catName,'jaringan') ? '#2563eb'
          : (str_contains($catName,'database') || str_contains($catName,'data')   ? '#7c3aed'
          : '#059669');
?>

<link rel="stylesheet" href="<?= e(url('/assets/css/service-detail.css')) ?>">

<main class="sdt-page">

    <!-- ── BREADCRUMB ── -->
    <div class="container sdt-breadcrumb">
        <a href="<?= e(url('/services')) ?>">Services</a>
        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M5 3l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <span><?= e($category['name']) ?></span>
    </div>

    <!-- ── CATEGORY HEADER ── -->
    <div class="container sdt-header">
        <div class="sdt-header-left">
            <div class="sdt-category-badge" style="--cat-color:<?= $catColor ?>">
                <span class="sdt-badge-dot"></span>
                <?= e($category['name']) ?>
            </div>
            <h1 class="sdt-title"><?= e($category['name']) ?></h1>
            <p class="sdt-description"><?= e($category['description'] ?? 'Pilih sublayanan yang paling sesuai dengan kebutuhan teknis Anda. Setiap sesi konsultasi ditangani oleh konsultan terverifikasi.') ?></p>
        </div>
        <div class="sdt-header-meta">
            <div class="sdt-meta-item">
                <strong><?= count($subServices) ?></strong>
                <span>Sublayanan</span>
            </div>
            <div class="sdt-meta-divider"></div>
            <div class="sdt-meta-item">
                <?php
                $prices = array_column($subServices, 'price');
                $minP   = !empty($prices) ? min($prices) : 0;
                ?>
                <strong>Rp <?= number_format($minP, 0, ',', '.') ?></strong>
                <span>Mulai dari</span>
            </div>
        </div>
    </div>

    <!-- ── TOOLBAR (Search / Sort / Filter) ── -->
    <div class="container sdt-toolbar" role="toolbar" aria-label="Filter dan pencarian layanan">
        <div class="sdt-search-wrap">
            <svg class="sdt-search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none">
                <circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="1.5"/>
                <path d="M21 21l-4.35-4.35" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
            <input
                id="sdt-search"
                type="search"
                class="sdt-search"
                placeholder="Cari sublayanan..."
                autocomplete="off"
                aria-label="Cari sublayanan"
            >
            <span id="sdt-search-clear" class="sdt-search-clear" aria-label="Hapus pencarian" hidden>✕</span>
        </div>

        <div class="sdt-controls">
            <label class="sdt-label" for="sdt-sortby">Urutkan:</label>
            <select id="sdt-sortby" class="sdt-select" aria-label="Urut berdasarkan">
                <option value="default">Default</option>
                <option value="name-asc">Nama A→Z</option>
                <option value="name-desc">Nama Z→A</option>
                <option value="price-asc">Harga Terendah</option>
                <option value="price-desc">Harga Tertinggi</option>
            </select>

            <div class="sdt-view-toggle" role="group" aria-label="Tampilan">
                <button id="sdt-view-grid" class="sdt-view-btn active" title="Grid view" aria-pressed="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.5"/></svg>
                </button>
                <button id="sdt-view-list" class="sdt-view-btn" title="List view" aria-pressed="false">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- ── RESULTS COUNT ── -->
    <div class="container sdt-results-bar">
        <span id="sdt-count"><?= count($subServices) ?> sublayanan tersedia</span>
        <div id="sdt-active-filters" class="sdt-active-filters"></div>
    </div>

    <!-- ── SUB-SERVICE GRID ── -->
    <div class="container">
        <?php if (empty($subServices)): ?>
            <div class="sdt-empty">
                <div class="sdt-empty-icon">📭</div>
                <h3>Belum ada sublayanan</h3>
                <p>Sub layanan untuk kategori ini belum tersedia. Silakan cek kembali nanti.</p>
                <a class="sdt-btn-ghost" href="<?= e(url('/services')) ?>">← Kembali ke Services</a>
            </div>
        <?php else: ?>
            <div id="sdt-grid" class="sdt-grid">
                <?php foreach ($subServices as $idx => $ss):
                    [$accentColor, $accentBg] = getSubServiceAccent($idx);
                    $iconPath = getSubServiceIcon($ss['name']);
                ?>
                <article
                    class="sdt-card"
                    data-name="<?= e(strtolower($ss['name'])) ?>"
                    data-desc="<?= e(strtolower($ss['description'] ?? '')) ?>"
                    data-price="<?= (float)$ss['price'] ?>"
                    style="--accent:<?= $accentColor ?>;--accent-bg:<?= $accentBg ?>"
                >
                    <!-- Icon + Badge -->
                    <div class="sdt-card-top">
                        <div class="sdt-card-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                                <?= $iconPath ?>
                            </svg>
                        </div>
                        <span class="sdt-card-index"><?= str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    </div>

                    <!-- Content -->
                    <h2 class="sdt-card-title"><?= e($ss['name']) ?></h2>
                    <p class="sdt-card-desc"><?= e($ss['description'] ?? 'Layanan konsultasi teknologi enterprise yang disesuaikan dengan kebutuhan organisasi Anda.') ?></p>

                    <!-- Price + CTA -->
                    <div class="sdt-card-footer">
                        <div class="sdt-price-wrap">
                            <span class="sdt-price-label">Harga konsultasi</span>
                            <strong class="sdt-price">Rp <?= e(number_format((float)$ss['price'], 0, ',', '.')) ?></strong>
                        </div>
                        <a class="sdt-card-btn" href="<?= e(url('/sub-services/' . $ss['id'])) ?>">
                            Detail
                            <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>

            <!-- No results state -->
            <div id="sdt-no-results" class="sdt-empty" hidden>
                <div class="sdt-empty-icon">🔍</div>
                <h3>Tidak ada hasil</h3>
                <p>Tidak ada sublayanan yang cocok dengan pencarian Anda.</p>
                <button class="sdt-btn-ghost" onclick="document.getElementById('sdt-search').value='';applyFilters()">Reset Pencarian</button>
            </div>
        <?php endif; ?>
    </div>

    <!-- ── CTA STRIP ── -->
    <div class="container sdt-cta-strip">
        <div class="sdt-cta-strip-inner">
            <div>
                <p class="sdt-cta-label">Belum tahu mana yang cocok?</p>
                <p class="sdt-cta-sub">Pilih satu sublayanan dan konsultasikan kebutuhan Anda secara langsung dengan konsultan kami.</p>
            </div>
            <div class="sdt-cta-actions">
                <a class="sdt-btn-primary" href="<?= e(url('/register')) ?>">
                    Mulai Konsultasi
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <a class="sdt-btn-ghost" href="<?= e(url('/pricing')) ?>">Lihat Pricing</a>
            </div>
        </div>
    </div>

</main>

<script>
/* ──────────────────────────────────────────────
   Service Detail — Filter / Sort / View Toggle
   ────────────────────────────────────────────── */

// Declare all variables at top scope so they're accessible everywhere
var sdtGrid     = null;
var sdtNoResult = null;
var sdtCountEl  = null;
var sdtSearchEl = null;
var sdtClearBtn = null;
var sdtSortEl   = null;
var sdtBtnGrid  = null;
var sdtBtnList  = null;
var sdtAllCards = [];

// ── Core: filter + sort (declared as function declaration so it's hoisted) ──
function applyFilters() {
    if (!sdtGrid) return;

    var q    = sdtSearchEl.value.trim().toLowerCase();
    var sort = sdtSortEl.value;

    // Filter: show/hide cards
    var visible = sdtAllCards.filter(function(card) {
        if (!q) return true;
        var name = card.dataset.name || '';
        var desc = card.dataset.desc || '';
        return name.indexOf(q) !== -1 || desc.indexOf(q) !== -1;
    });

    // Sort
    visible.sort(function(a, b) {
        if (sort === 'name-asc')   return (a.dataset.name || '').localeCompare(b.dataset.name || '');
        if (sort === 'name-desc')  return (b.dataset.name || '').localeCompare(a.dataset.name || '');
        if (sort === 'price-asc')  return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
        if (sort === 'price-desc') return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
        return 0;
    });

    var visibleSet = new Set(visible);

    sdtAllCards.forEach(function(card, i) {
        var isVisible = visibleSet.has(card);
        card.style.display = isVisible ? '' : 'none';
        if (isVisible) {
            card.style.order = String(visible.indexOf(card));
        }
    });

    // Update count label
    var n = visible.length;
    if (sdtCountEl) {
        sdtCountEl.textContent = n === sdtAllCards.length
            ? n + ' sublayanan tersedia'
            : n + ' dari ' + sdtAllCards.length + ' sublayanan';
    }

    // No results state
    if (sdtNoResult) sdtNoResult.hidden = (n > 0);
    if (sdtGrid)     sdtGrid.style.display = (n > 0) ? '' : 'none';
}

// ── View toggle ──
function setView(v) {
    if (!sdtGrid) return;
    sdtGrid.classList.toggle('sdt-grid--list', v === 'list');
    sdtBtnGrid.classList.toggle('active', v === 'grid');
    sdtBtnList.classList.toggle('active', v === 'list');
    sdtBtnGrid.setAttribute('aria-pressed', String(v === 'grid'));
    sdtBtnList.setAttribute('aria-pressed', String(v === 'list'));
}

// ── Init after DOM is ready ──
document.addEventListener('DOMContentLoaded', function() {
    sdtGrid     = document.getElementById('sdt-grid');
    sdtNoResult = document.getElementById('sdt-no-results');
    sdtCountEl  = document.getElementById('sdt-count');
    sdtSearchEl = document.getElementById('sdt-search');
    sdtClearBtn = document.getElementById('sdt-search-clear');
    sdtSortEl   = document.getElementById('sdt-sortby');
    sdtBtnGrid  = document.getElementById('sdt-view-grid');
    sdtBtnList  = document.getElementById('sdt-view-list');

    if (!sdtGrid || !sdtSearchEl || !sdtSortEl) return;

    sdtAllCards = Array.from(sdtGrid.querySelectorAll('.sdt-card'));

    // Search input
    sdtSearchEl.addEventListener('input', function() {
        sdtClearBtn.hidden = sdtSearchEl.value.length === 0;
        applyFilters();
    });

    // Clear search
    sdtClearBtn.addEventListener('click', function() {
        sdtSearchEl.value = '';
        sdtClearBtn.hidden = true;
        sdtSearchEl.focus();
        applyFilters();
    });

    // Sort change
    sdtSortEl.addEventListener('change', applyFilters);

    // View toggle
    sdtBtnGrid.addEventListener('click', function() { setView('grid'); });
    sdtBtnList.addEventListener('click', function() { setView('list'); });

    // Animate cards in on load
    sdtAllCards.forEach(function(card, i) {
        card.style.opacity = '0';
        card.style.transform = 'translateY(16px)';
        setTimeout(function() {
            card.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
            card.style.opacity    = '1';
            card.style.transform  = 'translateY(0)';
        }, 50 + i * 70);
    });
});
</script>

<?php require BASE_PATH . '/app/Views/layouts/public-footer.php'; ?>
