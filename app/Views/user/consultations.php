<?php
use App\Core\Session;

$title   = 'Riwayat Konsultasi — Zeta';
$success = Session::consumeFlash('success');
$consultations = $consultations ?? [];

/* ── Per-status config ── */
$cStatusCfg = [
    'waiting_payment' => ['Menunggu Bayar',  '#f59e0b', 'rgba(245,158,11,0.13)'],
    'active'          => ['Chat Aktif',       '#10b981', 'rgba(16,185,129,0.13)'],
    'closed'          => ['Selesai',           '#6366f1', 'rgba(99,102,241,0.13)'],
    'cancelled'       => ['Dibatalkan',        '#ef4444', 'rgba(239,68,68,0.13)'],
];
$pStatusCfg = [
    'paid'      => ['Lunas',     '#10b981', 'rgba(16,185,129,0.13)'],
    'pending'   => ['Menunggu',  '#f59e0b', 'rgba(245,158,11,0.13)'],
    'cancelled' => ['Batal',     '#ef4444', 'rgba(239,68,68,0.13)'],
];

/* ── Stats ── */
$total  = count($consultations);
$active = count(array_filter($consultations, fn($c) => $c['status'] === 'active'));
$paid   = count(array_filter($consultations, fn($c) => ($c['internal_status'] ?? '') === 'paid'));
$totalAmt = array_sum(array_column(
    array_filter($consultations, fn($c) => ($c['internal_status'] ?? '') === 'paid'),
    'amount'
));

ob_start();
?>

<link rel="stylesheet" href="<?= e(url('/assets/css/user-consultations.css')) ?>">

<?php if ($success): ?>
<div class="ucl-flash-success">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
    <?= e($success) ?>
</div>
<?php endif; ?>

<!-- ── PAGE HEADER ── -->
<div class="ucl-header">
    <div>
        <h1 class="ucl-title">Riwayat Konsultasi</h1>
        <p class="ucl-subtitle">Seluruh riwayat konsultasi, pembayaran, dan status sesi Anda</p>
    </div>
    <div class="ucl-header-actions">
        <button id="ucl-export-btn" class="ucl-btn-export" title="Export ke PDF">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none"><path d="M12 15V3M12 15l-4-4M12 15l4-4M3 21h18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            Export PDF
        </button>
        <a class="ucl-btn-primary" href="<?= e(url('/services')) ?>">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none"><path d="M12 4v16M4 12h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            Konsultasi Baru
        </a>
    </div>
</div>

<!-- ── STAT CARDS ── -->
<div class="ucl-stats">
    <div class="ucl-stat">
        <div class="ucl-stat-icon" style="background:rgba(99,102,241,0.12);color:#818cf8">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
        </div>
        <div><span class="ucl-stat-num"><?= $total ?></span><span class="ucl-stat-lbl">Total</span></div>
    </div>
    <div class="ucl-stat">
        <div class="ucl-stat-icon" style="background:rgba(16,185,129,0.12);color:#34d399">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
        </div>
        <div><span class="ucl-stat-num"><?= $active ?></span><span class="ucl-stat-lbl">Chat Aktif</span></div>
    </div>
    <div class="ucl-stat">
        <div class="ucl-stat-icon" style="background:rgba(59,130,246,0.12);color:#60a5fa">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
        </div>
        <div><span class="ucl-stat-num"><?= $paid ?></span><span class="ucl-stat-lbl">Lunas</span></div>
    </div>
    <div class="ucl-stat">
        <div class="ucl-stat-icon" style="background:rgba(245,158,11,0.12);color:#fbbf24">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zM12 6v6l4 2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
        </div>
        <div><span class="ucl-stat-num">Rp <?= number_format($totalAmt, 0, ',', '.') ?></span><span class="ucl-stat-lbl">Total Dibayar</span></div>
    </div>
</div>

<!-- ── TOOLBAR: Search + Filter + Sort ── -->
<div class="ucl-card ucl-toolbar-card">

    <div class="ucl-toolbar">
        <!-- Search -->
        <div class="ucl-search-wrap">
            <svg class="ucl-search-ico" width="15" height="15" viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="1.5"/><path d="M21 21l-4.35-4.35" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            <input id="ucl-search" type="search" class="ucl-search" placeholder="Cari layanan, kategori, status..." autocomplete="off">
            <span id="ucl-search-clear" class="ucl-search-clear" hidden>✕</span>
        </div>

        <!-- Filter by consult status -->
        <div class="ucl-filter-pills" role="group">
            <button class="ucl-pill active" data-filter="all">Semua</button>
            <button class="ucl-pill" data-filter="active"          style="--pc:#10b981">Chat Aktif</button>
            <button class="ucl-pill" data-filter="waiting_payment" style="--pc:#f59e0b">Menunggu Bayar</button>
            <button class="ucl-pill" data-filter="closed"          style="--pc:#6366f1">Selesai</button>
            <button class="ucl-pill" data-filter="cancelled"       style="--pc:#ef4444">Dibatalkan</button>
        </div>

        <!-- Results count -->
        <div class="ucl-results-count">
            <span id="ucl-count"><?= $total ?></span> konsultasi
        </div>
    </div>
</div>

<!-- ── MAIN TABLE ── -->
<div class="ucl-card ucl-table-card" id="ucl-table-container">

    <?php if (empty($consultations)): ?>
        <div class="ucl-empty">
            <div class="ucl-empty-icon">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            </div>
            <h3>Belum ada konsultasi</h3>
            <p>Pilih layanan untuk memulai sesi konsultasi pertama Anda.</p>
            <a class="ucl-btn-primary" href="<?= e(url('/services')) ?>">Jelajahi Layanan</a>
        </div>

    <?php else: ?>
        <div class="ucl-table-wrap">
            <table class="ucl-table" id="ucl-table">
                <thead>
                    <tr>
                        <th class="ucl-th-sort" data-col="0" data-type="num">
                            #
                            <svg class="ucl-sort-icon" width="11" height="11" viewBox="0 0 24 24" fill="none"><path d="M7 15l5 5 5-5M7 9l5-5 5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </th>
                        <th class="ucl-th-sort" data-col="1" data-type="str">
                            Layanan
                            <svg class="ucl-sort-icon" width="11" height="11" viewBox="0 0 24 24" fill="none"><path d="M7 15l5 5 5-5M7 9l5-5 5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </th>
                        <th class="ucl-th-sort" data-col="2" data-type="str">
                            Kategori
                            <svg class="ucl-sort-icon" width="11" height="11" viewBox="0 0 24 24" fill="none"><path d="M7 15l5 5 5-5M7 9l5-5 5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </th>
                        <th class="ucl-th-sort" data-col="3" data-type="str">
                            Status Konsultasi
                            <svg class="ucl-sort-icon" width="11" height="11" viewBox="0 0 24 24" fill="none"><path d="M7 15l5 5 5-5M7 9l5-5 5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </th>
                        <th class="ucl-th-sort" data-col="4" data-type="str">
                            Pembayaran
                            <svg class="ucl-sort-icon" width="11" height="11" viewBox="0 0 24 24" fill="none"><path d="M7 15l5 5 5-5M7 9l5-5 5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </th>
                        <th class="ucl-th-sort" data-col="5" data-type="num">
                            Nominal
                            <svg class="ucl-sort-icon" width="11" height="11" viewBox="0 0 24 24" fill="none"><path d="M7 15l5 5 5-5M7 9l5-5 5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </th>
                        <th class="ucl-th-sort" data-col="6" data-type="date">
                            Dibuat
                            <svg class="ucl-sort-icon" width="11" height="11" viewBox="0 0 24 24" fill="none"><path d="M7 15l5 5 5-5M7 9l5-5 5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="ucl-tbody">
                    <?php foreach ($consultations as $idx => $c):
                        $cs   = $c['status'] ?? 'waiting_payment';
                        $ps   = $c['internal_status'] ?? 'pending';
                        [$csLabel, $csColor, $csBg] = $cStatusCfg[$cs] ?? ['Unknown','#64748b','rgba(100,116,139,0.12)'];
                        [$psLabel, $psColor, $psBg] = $pStatusCfg[$ps] ?? ['—','#64748b','rgba(100,116,139,0.12)'];
                        $amount   = (float)($c['amount'] ?? 0);
                        $createdAt = $c['created_at'] ?? null;
                        $dateDisp  = $createdAt ? date('d M Y', strtotime($createdAt)) : '—';
                        $timeDisp  = $createdAt ? date('H:i', strtotime($createdAt)) : '';
                        $dateSort  = $createdAt ? date('YmdHi', strtotime($createdAt)) : '0';
                    ?>
                    <tr class="ucl-row"
                        data-status="<?= e($cs) ?>"
                        data-search="<?= e(strtolower($c['sub_service_name'] . ' ' . $c['category_name'] . ' ' . $csLabel . ' ' . $psLabel)) ?>">
                        <td class="ucl-td-id"><?= $c['id'] ?></td>
                        <td class="ucl-td-service">
                            <div class="ucl-service-dot-wrap">
                                <span class="ucl-service-dot" style="background:<?= $csColor ?>"></span>
                                <span class="ucl-service-name"><?= e($c['sub_service_name']) ?></span>
                            </div>
                        </td>
                        <td><span class="ucl-cat-badge"><?= e($c['category_name']) ?></span></td>
                        <td>
                            <span class="ucl-badge" style="--bc:<?= $csColor ?>;--bbg:<?= $csBg ?>">
                                <?= e($csLabel) ?>
                            </span>
                        </td>
                        <td>
                            <span class="ucl-badge" style="--bc:<?= $psColor ?>;--bbg:<?= $psBg ?>">
                                <?= e($psLabel) ?>
                            </span>
                        </td>
                        <td class="ucl-td-amount" data-val="<?= $amount ?>">
                            <?= $amount > 0 ? 'Rp ' . number_format($amount, 0, ',', '.') : '<span class="ucl-no-amount">—</span>' ?>
                        </td>
                        <td class="ucl-td-date" data-val="<?= $dateSort ?>">
                            <span class="ucl-date"><?= e($dateDisp) ?></span>
                            <?php if ($timeDisp): ?>
                            <span class="ucl-time"><?= e($timeDisp) ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="ucl-action-group">
                                <a class="ucl-action-btn ucl-action-detail" href="<?= e(url('/user/consultations/' . $c['id'])) ?>">
                                    Detail
                                </a>
                                <?php if ($ps === 'pending' && $cs === 'waiting_payment'): ?>
                                <a class="ucl-action-btn ucl-action-pay" href="<?= e(url('/user/consultations/' . $c['id'] . '/payment')) ?>">
                                    Bayar
                                </a>
                                <?php elseif ($cs === 'active'): ?>
                                <a class="ucl-action-btn ucl-action-chat" href="<?= e(url('/user/consultations/' . $c['id'] . '/chat')) ?>">
                                    Chat
                                </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- No results state (after filter/search) -->
        <div id="ucl-no-results" class="ucl-empty" hidden>
            <div class="ucl-empty-icon">🔍</div>
            <h3>Tidak ada hasil</h3>
            <p>Tidak ada konsultasi yang cocok dengan filter Anda.</p>
            <button class="ucl-btn-ghost" onclick="uclResetAll()">Reset Filter</button>
        </div>
    <?php endif; ?>
</div>



<script>
/* ──────────────────────────────────────────────────
   Consultations page — Search / Filter / Sort / PDF
   ────────────────────────────────────────────────── */

/* PHP data for PDF export */
var uclUserName   = <?= json_encode((string) Session::get('user_name')) ?>;
var uclTotalAll   = <?= $total ?>;
var uclActiveCount= <?= $active ?>;
var uclPaidCount  = <?= $paid ?>;
var uclTotalAmtFmt= <?= json_encode(number_format($totalAmt, 0, ',', '.')) ?>;

var uclSearchEl   = null;
var uclClearEl    = null;
var uclCountEl    = null;
var uclTbody      = null;
var uclAllRows    = [];
var uclActiveFilter = 'all';
var uclSortCol    = -1;
var uclSortDir    = 'asc';

/* ── Get text value of a cell for sorting ── */
function uclCellVal(row, col, type) {
    var cell = row.querySelectorAll('td')[col];
    if (!cell) return '';
    if (type === 'num' || type === 'date') {
        return parseFloat(cell.dataset.val || '0') || 0;
    }
    return (cell.textContent || '').trim().toLowerCase();
}

/* ── Apply search + filter + sort ── */
function uclApply() {
    var q = uclSearchEl.value.trim().toLowerCase();

    // Filter rows
    var visible = uclAllRows.filter(function(row) {
        var matchFilter = uclActiveFilter === 'all' || row.dataset.status === uclActiveFilter;
        var matchSearch = !q || (row.dataset.search || '').indexOf(q) !== -1;
        return matchFilter && matchSearch;
    });

    // Sort
    if (uclSortCol >= 0) {
        var th = document.querySelectorAll('.ucl-th-sort')[uclSortCol];
        var type = th ? th.dataset.type : 'str';
        visible.sort(function(a, b) {
            var av = uclCellVal(a, uclSortCol, type);
            var bv = uclCellVal(b, uclSortCol, type);
            if (typeof av === 'number') {
                return uclSortDir === 'asc' ? av - bv : bv - av;
            }
            var cmp = av.localeCompare(bv, 'id');
            return uclSortDir === 'asc' ? cmp : -cmp;
        });
    }

    // Re-render
    var visSet = new Set(visible);
    uclAllRows.forEach(function(row) {
        row.style.display = visSet.has(row) ? '' : 'none';
    });

    // Re-order visible rows in DOM
    visible.forEach(function(row) { uclTbody.appendChild(row); });

    // Count
    var n = visible.length;
    if (uclCountEl) uclCountEl.textContent = n;

    // No-results
    var noResult = document.getElementById('ucl-no-results');
    var tableWrap = document.querySelector('.ucl-table-wrap');
    if (noResult) noResult.hidden = n > 0;
    if (tableWrap) tableWrap.style.display = n > 0 ? '' : 'none';
}

/* ── Reset all ── */
function uclResetAll() {
    if (uclSearchEl) { uclSearchEl.value = ''; }
    if (uclClearEl)  { uclClearEl.hidden = true; }
    uclActiveFilter = 'all';
    document.querySelectorAll('.ucl-pill').forEach(function(p) {
        p.classList.toggle('active', p.dataset.filter === 'all');
    });
    uclSortCol = -1;
    uclSortDir = 'asc';
    document.querySelectorAll('.ucl-th-sort').forEach(function(th) {
        th.classList.remove('sort-asc', 'sort-desc');
    });
    uclApply();
}

/* ── Sort header click ── */
function uclSortBy(colIdx) {
    if (uclSortCol === colIdx) {
        uclSortDir = uclSortDir === 'asc' ? 'desc' : 'asc';
    } else {
        uclSortCol = colIdx;
        uclSortDir = 'asc';
    }
    document.querySelectorAll('.ucl-th-sort').forEach(function(th, i) {
        th.classList.remove('sort-asc', 'sort-desc');
        if (i === colIdx) {
            th.classList.add(uclSortDir === 'asc' ? 'sort-asc' : 'sort-desc');
        }
    });
    uclApply();
}

/* ── PDF Export with jsPDF (programmatic, beautiful) ── */
function uclExportPdf() {
    var btn = document.getElementById('ucl-export-btn');
    if (btn) {
        btn.disabled = true;
        btn.textContent = 'Membuat PDF...';
    }

    // Dynamically load jsPDF
    var s = document.createElement('script');
    s.src = 'https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js';
    s.onload = function() {
        var s2 = document.createElement('script');
        s2.src = 'https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js';
        s2.onload = function() {
            try { buildPdf(); }
            catch(e) {
                console.error(e);
                alert('Gagal membuat PDF: ' + e.message);
            } finally {
                if (btn) { btn.disabled = false; btn.innerHTML = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none"><path d="M12 15V3M12 15l-4-4M12 15l4-4M3 21h18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg> Export PDF'; }
            }
        };
        document.head.appendChild(s2);
    };
    document.head.appendChild(s);
}

function buildPdf() {
    var jsPDF = window.jspdf.jsPDF;
    var doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
    var pw = doc.internal.pageSize.getWidth();
    var ph = doc.internal.pageSize.getHeight();

    // ── HEADER GRADIENT BAR ──
    doc.setFillColor(79, 70, 229);   // indigo-600
    doc.rect(0, 0, pw, 22, 'F');
    doc.setFillColor(99, 102, 241);  // indigo-500
    doc.rect(0, 0, pw * 0.45, 22, 'F');

    // Brand
    doc.setFont('helvetica', 'bold');
    doc.setFontSize(16);
    doc.setTextColor(255, 255, 255);
    doc.text('ZETA', 12, 14);

    doc.setFont('helvetica', 'normal');
    doc.setFontSize(9);
    doc.setTextColor(199, 210, 254);  // indigo-200
    doc.text('Consultation Platform', 30, 14);

    // Title right
    doc.setFont('helvetica', 'bold');
    doc.setFontSize(11);
    doc.setTextColor(255, 255, 255);
    doc.text('RIWAYAT KONSULTASI', pw - 12, 9, { align: 'right' });
    doc.setFont('helvetica', 'normal');
    doc.setFontSize(8);
    doc.setTextColor(199, 210, 254);
    doc.text('Dicetak: ' + new Date().toLocaleString('id-ID'), pw - 12, 16, { align: 'right' });

    // ── USER INFO BAR ──
    var userName = document.querySelector('.udb-avatar') ? document.querySelector('.ucl-title') : null;
    var nameText = uclUserName || 'Pengguna';
    doc.setFillColor(243, 244, 246); // gray-100
    doc.rect(0, 22, pw, 12, 'F');
    doc.setFont('helvetica', 'normal');
    doc.setFontSize(8.5);
    doc.setTextColor(55, 65, 81);
    doc.text('Pengguna: ' + nameText, 12, 30);
    doc.text('Total Konsultasi: ' + uclTotalAll + '  |  Chat Aktif: ' + uclActiveCount + '  |  Lunas: ' + uclPaidCount + '  |  Total Dibayar: Rp ' + uclTotalAmtFmt, pw / 2, 30, { align: 'center' });

    // ── SUMMARY BOXES ──
    // NOTE: jsPDF setFillColor does NOT support alpha — use solid light colors
    var boxY = 38;
    var boxW = (pw - 24 - 9) / 4;
    var boxes = [
        {
            label: 'Total Konsultasi', val: String(uclTotalAll),
            strip: [79, 70, 229],       // indigo-600
            bg:    [238, 240, 255],     // indigo-50 (solid light)
            border:[199, 210, 254],     // indigo-200
        },
        {
            label: 'Chat Aktif', val: String(uclActiveCount),
            strip: [5, 150, 105],       // emerald-600
            bg:    [209, 250, 229],     // emerald-100
            border:[110, 231, 183],     // emerald-300
        },
        {
            label: 'Lunas', val: String(uclPaidCount),
            strip: [37, 99, 235],       // blue-600
            bg:    [219, 234, 254],     // blue-100
            border:[147, 197, 253],     // blue-300
        },
        {
            label: 'Total Dibayar', val: 'Rp ' + uclTotalAmtFmt,
            strip: [217, 119, 6],       // amber-600
            bg:    [254, 243, 199],     // amber-100
            border:[252, 211, 77],      // amber-300
        },
    ];
    boxes.forEach(function(b, i) {
        var x = 12 + i * (boxW + 3);

        // Background (solid light color)
        doc.setDrawColor(b.border[0], b.border[1], b.border[2]);
        doc.setLineWidth(0.5);
        doc.setFillColor(b.bg[0], b.bg[1], b.bg[2]);
        doc.roundedRect(x, boxY, boxW, 15, 2, 2, 'FD');

        // Accent left strip (solid color)
        doc.setDrawColor(b.strip[0], b.strip[1], b.strip[2]);
        doc.setFillColor(b.strip[0], b.strip[1], b.strip[2]);
        doc.roundedRect(x, boxY, 3, 15, 1, 1, 'F');

        // Label — dark gray, readable
        doc.setFont('helvetica', 'bold');
        doc.setFontSize(6.5);
        doc.setTextColor(75, 85, 99);     // gray-600
        doc.text(b.label.toUpperCase(), x + 6, boxY + 5.5);

        // Value — very dark, bold, large
        doc.setFont('helvetica', 'bold');
        doc.setFontSize(11);
        doc.setTextColor(17, 24, 39);     // gray-900
        doc.text(b.val, x + 6, boxY + 12.5);
    });

    // ── TABLE ──
    // Collect visible rows from current DOM state
    var rows = [];
    var visibleRows = uclAllRows.filter(function(r) { return r.style.display !== 'none'; });
    visibleRows.forEach(function(row, idx) {
        var tds = row.querySelectorAll('td');
        var cs  = row.dataset.status || '';
        var csColors = {
            'active': [16,185,129], 'waiting_payment': [245,158,11],
            'closed': [99,102,241], 'cancelled': [239,68,68]
        };
        var csColor = csColors[cs] || [100,116,139];

        rows.push({
            id:       tds[0] ? tds[0].textContent.trim() : '',
            service:  tds[1] ? (tds[1].querySelector('.ucl-service-name') || tds[1]).textContent.trim() : '',
            category: tds[2] ? tds[2].textContent.trim() : '',
            cStatus:  tds[3] ? tds[3].textContent.trim() : '',
            pStatus:  tds[4] ? tds[4].textContent.trim() : '',
            amount:   tds[5] ? tds[5].textContent.trim() : '—',
            date:     tds[6] ? tds[6].textContent.replace(/\s+/g,' ').trim() : '—',
            csColor:  csColor,
        });
    });

    doc.autoTable({
        startY: boxY + 19,
        margin: { left: 12, right: 12 },
        head: [['#', 'Layanan', 'Kategori', 'Status Konsultasi', 'Pembayaran', 'Nominal', 'Tanggal Dibuat']],
        body: rows.map(function(r) {
            return [r.id, r.service, r.category, r.cStatus, r.pStatus, r.amount, r.date];
        }),
        styles: {
            font: 'helvetica',
            fontSize: 8,
            cellPadding: { top: 3.5, right: 4, bottom: 3.5, left: 4 },
            lineColor: [229, 231, 235],
            lineWidth: 0.2,
        },
        headStyles: {
            fillColor: [79, 70, 229],
            textColor: 255,
            fontStyle: 'bold',
            fontSize: 7.5,
            halign: 'left',
        },
        alternateRowStyles: {
            fillColor: [249, 250, 251],
        },
        columnStyles: {
            0: { cellWidth: 10, halign: 'center', textColor: [156, 163, 175] },
            5: { halign: 'right', fontStyle: 'bold' },
            6: { textColor: [107, 114, 128], fontSize: 7.5 },
        },
        didParseCell: function(data) {
            // Color-code status column
            if (data.section === 'body' && data.column.index === 3) {
                var r = rows[data.row.index];
                if (r) {
                    // Use darker colors for legibility on white/light-gray bg
                    var statusDark = {
                        'active':          [4, 120, 87],    // emerald-700
                        'waiting_payment': [180, 83, 9],    // amber-700
                        'closed':          [67, 56, 202],   // indigo-700
                        'cancelled':       [185, 28, 28],   // red-700
                    };
                    var rowEl = uclAllRows.filter(function(el){ return el.style.display !== 'none'; })[data.row.index];
                    var st = rowEl ? rowEl.dataset.status : '';
                    data.cell.styles.textColor = statusDark[st] || [75, 85, 99];
                    data.cell.styles.fontStyle = 'bold';
                }
            }
            if (data.section === 'body' && data.column.index === 4) {
                var txt = (data.cell.raw || '').toLowerCase();
                if (txt.indexOf('lunas') !== -1)          data.cell.styles.textColor = [4, 120, 87];    // emerald-700
                else if (txt.indexOf('menunggu') !== -1)  data.cell.styles.textColor = [180, 83, 9];    // amber-700
                else if (txt.indexOf('batal') !== -1)     data.cell.styles.textColor = [185, 28, 28];   // red-700
                data.cell.styles.fontStyle = 'bold';
            }
        },
    });

    // ── FOOTER on each page ──
    var pageCount = doc.internal.getNumberOfPages();
    for (var p = 1; p <= pageCount; p++) {
        doc.setPage(p);
        doc.setFillColor(243, 244, 246);
        doc.rect(0, ph - 8, pw, 8, 'F');
        doc.setFont('helvetica', 'normal');
        doc.setFontSize(7);
        doc.setTextColor(156, 163, 175);
        doc.text('Zeta Consultation Platform  •  Dokumen ini digenerate secara otomatis', 12, ph - 2.5);
        doc.text('Halaman ' + p + ' dari ' + pageCount, pw - 12, ph - 2.5, { align: 'right' });
    }

    // Save
    var ts = new Date().toISOString().slice(0,10);
    doc.save('zeta-konsultasi-' + ts + '.pdf');
}

/* ── Init ── */
document.addEventListener('DOMContentLoaded', function() {
    uclSearchEl = document.getElementById('ucl-search');
    uclClearEl  = document.getElementById('ucl-search-clear');
    uclCountEl  = document.getElementById('ucl-count');
    uclTbody    = document.getElementById('ucl-tbody');

    if (!uclTbody) return;

    uclAllRows = Array.from(uclTbody.querySelectorAll('.ucl-row'));

    // Search
    if (uclSearchEl) {
        uclSearchEl.addEventListener('input', function() {
            uclClearEl.hidden = uclSearchEl.value.length === 0;
            uclApply();
        });
    }

    // Clear search
    if (uclClearEl) {
        uclClearEl.addEventListener('click', function() {
            uclSearchEl.value = '';
            uclClearEl.hidden = true;
            uclSearchEl.focus();
            uclApply();
        });
    }

    // Filter pills
    document.querySelectorAll('.ucl-pill').forEach(function(pill) {
        pill.addEventListener('click', function() {
            uclActiveFilter = pill.dataset.filter;
            document.querySelectorAll('.ucl-pill').forEach(function(p) {
                p.classList.toggle('active', p === pill);
            });
            uclApply();
        });
    });

    // Sort headers
    document.querySelectorAll('.ucl-th-sort').forEach(function(th, i) {
        th.addEventListener('click', function() { uclSortBy(i); });
    });

    // Export PDF button
    var exportBtn = document.getElementById('ucl-export-btn');
    if (exportBtn) {
        exportBtn.addEventListener('click', uclExportPdf);
    }

    // Default sort: newest first (col 6, date, desc)
    uclSortCol = 6;
    uclSortDir = 'desc';
    var dateTh = document.querySelectorAll('.ucl-th-sort')[6];
    if (dateTh) dateTh.classList.add('sort-desc');
    uclApply();
});
</script>

<?php
$content = ob_get_clean();
require BASE_PATH . '/app/Views/layouts/dashboard-layout.php';
?>
