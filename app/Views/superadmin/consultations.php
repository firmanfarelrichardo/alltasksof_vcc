<?php
$title = 'Pipeline Konsultasi — Zeta';
$totalPages = max(1, (int) ceil($total / $limit));

$tabs = [
    'all'       => ['label' => 'Semua',          'color' => '#94a3b8'],
    'pending'   => ['label' => 'Menunggu Bayar',  'color' => '#fbbf24'],
    'paid'      => ['label' => 'Lunas',           'color' => '#34d399'],
    'active'    => ['label' => 'Aktif',           'color' => '#818cf8'],
    'closed'    => ['label' => 'Selesai',         'color' => '#64748b'],
    'cancelled' => ['label' => 'Dibatalkan',      'color' => '#f87171'],
];

// Sort helper — generates URL with toggled direction (preserves date params)
function sortUrl(string $col, string $currentSort, string $currentDir, string $type, string $search, int $page, string $dateFrom = '', string $dateTo = '', string $period = ''): string {
    $dir = ($currentSort === $col && $currentDir === 'asc') ? 'desc' : 'asc';
    $params = array_filter([
        'tab'       => $type,
        'q'         => $search,
        'sort'      => $col,
        'dir'       => $dir,
        'page'      => $page,
        'period'    => $period,
        'date_from' => $dateFrom,
        'date_to'   => $dateTo,
    ], fn($v) => $v !== '' && $v !== null);
    return url('/superadmin/consultations?' . http_build_query($params));
}
function sortIcon(string $col, string $currentSort, string $currentDir): string {
    if ($col !== $currentSort) {
        return '<svg class="sort-icon sort-neutral" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 8l5-5 5 5"/><path d="M7 16l5 5 5-5"/></svg>';
    }
    return $currentDir === 'asc'
        ? '<svg class="sort-icon sort-active" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3l8 8H4z"/></svg>'
        : '<svg class="sort-icon sort-active" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21l8-8H4z"/></svg>';
}

ob_start();
?>

<link rel="stylesheet" href="<?= e(url('/assets/css/superadmin-dashboard.css')) ?>">

<!-- Page Header -->
<div class="sa-dash-header">
    <div>
        <h1 class="sa-dash-title">Pipeline Konsultasi</h1>
        <p class="sa-dash-subtitle">Pantau dan kelola seluruh alur konsultasi dari semua user di platform.</p>
    </div>
    <div style="display:flex; gap: 0.75rem;">
        <button id="btn-export-pdf" class="btn btn-secondary" type="button">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><path d="M9 13h6"/><path d="M9 17h6"/><path d="M9 9h1"/></svg>
            Export PDF
        </button>
        <a href="<?= e(url('/superadmin/dashboard')) ?>" class="btn btn-secondary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
            Dashboard
        </a>
    </div>
</div>

<!-- Tab Navigation -->
<div class="sa-tabs">
    <?php foreach ($tabs as $key => $tab): ?>
    <a class="sa-tab <?= $type === $key ? 'sa-tab-active' : '' ?>"
       href="<?= e(url('/superadmin/consultations?' . http_build_query(array_filter(['tab' => $key, 'sort' => $sortBy, 'dir' => $sortDir, 'period' => $period, 'date_from' => $dateFrom, 'date_to' => $dateTo], fn($v) => $v !== '')))) ?>">
        <span class="sa-tab-dot" style="background: <?= $tab['color'] ?>;"></span>
        <?= $tab['label'] ?>
    </a>
    <?php endforeach; ?>
</div>

<!-- Filter Panel -->
<div class="sa-filter-panel">
    <form method="get" action="<?= e(url('/superadmin/consultations')) ?>" id="filter-form">
        <input type="hidden" name="tab" value="<?= e($type) ?>">
        <input type="hidden" name="sort" value="<?= e($sortBy) ?>">
        <input type="hidden" name="dir" value="<?= e($sortDir) ?>">

        <!-- Row 1: Search + Submit -->
        <div class="sa-filter-row">
            <div class="sa-filter-input-wrap" style="flex:1; max-width:500px">
                <svg class="sa-filter-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                <input class="sa-filter-input" name="q" value="<?= e($search) ?>" placeholder="Cari nama user, email, layanan, atau order ID...">
            </div>

            <!-- Quick period pills -->
            <div class="sa-period-pills">
                <span class="sa-period-label">Periode:</span>
                <?php
                $periods = ['week' => 'Minggu Ini', 'month' => 'Bulan Ini', 'year' => 'Tahun Ini'];
                foreach ($periods as $pKey => $pLabel):
                    $isActive = $period === $pKey;
                    $pUrl = url('/superadmin/consultations?' . http_build_query(array_filter([
                        'tab' => $type, 'sort' => $sortBy, 'dir' => $sortDir,
                        'q' => $search, 'period' => $isActive ? '' : $pKey,
                    ], fn($v) => $v !== '')));
                ?>
                <a href="<?= e($pUrl) ?>" class="sa-period-pill <?= $isActive ? 'sa-period-active' : '' ?>">
                    <?= $pLabel ?>
                </a>
                <?php endforeach; ?>
            </div>

            <button class="btn btn-primary" type="submit">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="6" x2="20" y2="6"></line><line x1="4" y1="12" x2="14" y2="12"></line><line x1="4" y1="18" x2="9" y2="18"></line></svg>
                Filter
            </button>
            <?php if (!empty($search) || !empty($dateFrom) || !empty($dateTo) || !empty($period)): ?>
            <a href="<?= e(url('/superadmin/consultations?' . http_build_query(['tab' => $type, 'sort' => $sortBy, 'dir' => $sortDir]))) ?>" class="btn btn-secondary">Reset</a>
            <?php endif; ?>
        </div>

        <!-- Row 2: Date range -->
        <div class="sa-date-row">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color:#64748b; flex-shrink:0"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
            <span class="sa-date-label">Tanggal Mulai:</span>
            <input type="date" class="sa-date-input" name="date_from"
                   value="<?= e($period === '' ? $dateFrom : '') ?>"
                   placeholder="Dari tanggal">
            <span class="sa-date-sep">—</span>
            <span class="sa-date-label">Tanggal Akhir:</span>
            <input type="date" class="sa-date-input" name="date_to"
                   value="<?= e($period === '' ? $dateTo : '') ?>"
                   placeholder="Sampai tanggal">
            <?php if (!empty($dateFrom) || !empty($dateTo) || !empty($period)): ?>
            <span class="sa-date-active-badge">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="8 12 10.5 14.5 16 9"/></svg>
                <?php if (!empty($period)): ?>
                    Periode: <?= ucfirst($periods[$period] ?? $period) ?>
                <?php else: ?>
                    <?= !empty($dateFrom) ? date('d M Y', strtotime($dateFrom)) : 'Awal' ?>
                    → <?= !empty($dateTo) ? date('d M Y', strtotime($dateTo)) : 'Hari ini' ?>
                <?php endif; ?>
            </span>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Pipeline Table Panel -->
<div class="sa-panel">
    <div class="sa-panel-header">
        <h2 class="sa-panel-title">
            <?= $tabs[$type]['label'] ?? 'Semua' ?>
            <span class="sa-badge"><?= $total ?> Entri</span>
        </h2>
        <?php if ($totalPages > 1): ?>
        <span style="font-size: 0.8rem; color: #64748b;">Hal. <?= $page ?>/<?= $totalPages ?></span>
        <?php endif; ?>
    </div>
    <div class="sa-panel-body" style="padding: 0;">

        <?php if (empty($items)): ?>
        <div class="sa-empty-state" style="padding: 3rem 2rem;">
            <div class="sa-empty-icon">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
            </div>
            <h3>Tidak Ada Data</h3>
            <p>Belum ada konsultasi dengan status ini<?= !empty($search) ? ' yang cocok dengan pencarian "' . e($search) . '"' : '' ?>.</p>
        </div>
        <?php else: ?>

        <div class="sa-table-wrap" id="pipeline-table-container">
            <table class="sa-table sa-sortable-table" id="pipeline-table">
                <thead>
                    <tr>
                        <th class="sa-th-sort">
                            <a href="<?= e(sortUrl('user_name', $sortBy, $sortDir, $type, $search, $page, $dateFrom, $dateTo, $period)) ?>">
                                User <?= sortIcon('user_name', $sortBy, $sortDir) ?>
                            </a>
                        </th>
                        <th class="sa-th-sort">
                            <a href="<?= e(sortUrl('category', $sortBy, $sortDir, $type, $search, $page, $dateFrom, $dateTo, $period)) ?>">
                                Layanan <?= sortIcon('category', $sortBy, $sortDir) ?>
                            </a>
                        </th>
                        <th class="sa-th-sort">
                            <a href="<?= e(sortUrl('status', $sortBy, $sortDir, $type, $search, $page, $dateFrom, $dateTo, $period)) ?>">
                                Status <?= sortIcon('status', $sortBy, $sortDir) ?>
                            </a>
                        </th>
                        <th class="sa-th-sort">
                            <a href="<?= e(sortUrl('payment', $sortBy, $sortDir, $type, $search, $page, $dateFrom, $dateTo, $period)) ?>">
                                Pembayaran <?= sortIcon('payment', $sortBy, $sortDir) ?>
                            </a>
                        </th>
                        <th class="sa-th-sort">
                            <a href="<?= e(sortUrl('amount', $sortBy, $sortDir, $type, $search, $page, $dateFrom, $dateTo, $period)) ?>">
                                Jumlah <?= sortIcon('amount', $sortBy, $sortDir) ?>
                            </a>
                        </th>
                        <th class="sa-th-sort">
                            <a href="<?= e(sortUrl('created_at', $sortBy, $sortDir, $type, $search, $page, $dateFrom, $dateTo, $period)) ?>">
                                Dibuat <?= sortIcon('created_at', $sortBy, $sortDir) ?>
                            </a>
                        </th>
                        <th class="sa-th-sort">
                            <a href="<?= e(sortUrl('paid_at', $sortBy, $sortDir, $type, $search, $page, $dateFrom, $dateTo, $period)) ?>">
                                Dibayar <?= sortIcon('paid_at', $sortBy, $sortDir) ?>
                            </a>
                        </th>
                        <th>Order ID</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td>
                            <div class="sa-tbl-user">
                                <div class="sa-tbl-avatar"><?= strtoupper(substr($item['user_name'], 0, 2)) ?></div>
                                <div>
                                    <div class="sa-tbl-user-name"><?= e($item['user_name']) ?></div>
                                    <div class="sa-tbl-user-email"><?= e($item['user_email']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="sa-tbl-service-name"><?= e($item['sub_service_name']) ?></div>
                            <div class="sa-tbl-category-chip"><?= e($item['category_name']) ?></div>
                        </td>
                        <td><?= status_badge($item['status'] ?? null) ?></td>
                        <td>
                            <?= status_badge($item['internal_status'] ?? null) ?>
                            <?php if (!empty($item['payment_type'])): ?>
                            <div style="font-size:0.7rem; color:#64748b; margin-top:3px;"><?= e($item['payment_type']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong class="sa-price">Rp <?= number_format((float)($item['amount'] ?? 0), 0, ',', '.') ?></strong>
                        </td>
                        <td>
                            <div class="sa-timestamp"><?= e($item['created_at'] ? date('d M Y', strtotime($item['created_at'])) : '—') ?></div>
                            <div class="sa-timestamp-sub"><?= e($item['created_at'] ? date('H:i', strtotime($item['created_at'])) : '') ?></div>
                        </td>
                        <td>
                            <?php if (!empty($item['paid_at'])): ?>
                            <div class="sa-timestamp sa-timestamp-paid"><?= e(date('d M Y', strtotime($item['paid_at']))) ?></div>
                            <div class="sa-timestamp-sub"><?= e(date('H:i', strtotime($item['paid_at']))) ?></div>
                            <?php else: ?>
                            <span style="color:#334155; font-size:0.78rem;">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (!empty($item['order_id'])): ?>
                            <code class="sa-code"><?= e($item['order_id']) ?></code>
                            <?php else: ?>
                            <span style="color:#334155;">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php endif; ?>
    </div>
</div>

<!-- Pagination -->
<?php if ($totalPages > 1): ?>
<div class="sa-pagination">
    <?php if ($page > 1): ?>
    <a href="<?= e(url('/superadmin/consultations?' . http_build_query(['tab'=>$type,'q'=>$search,'sort'=>$sortBy,'dir'=>$sortDir,'page'=>$page-1]))) ?>" class="sa-page-btn">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
        Sebelumnya
    </a>
    <?php endif; ?>
    <?php for ($p = max(1, $page - 2); $p <= min($totalPages, $page + 2); $p++): ?>
    <a href="<?= e(url('/superadmin/consultations?' . http_build_query(['tab'=>$type,'q'=>$search,'sort'=>$sortBy,'dir'=>$sortDir,'page'=>$p]))) ?>"
       class="sa-page-num <?= $p === $page ? 'sa-page-current' : '' ?>"><?= $p ?></a>
    <?php endfor; ?>
    <?php if ($page < $totalPages): ?>
    <a href="<?= e(url('/superadmin/consultations?' . http_build_query(['tab'=>$type,'q'=>$search,'sort'=>$sortBy,'dir'=>$sortDir,'page'=>$page+1]))) ?>" class="sa-page-btn">
        Berikutnya
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
    </a>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- jsPDF + AutoTable CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>

<script>
document.getElementById('btn-export-pdf')?.addEventListener('click', function () {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });

    const pageW = doc.internal.pageSize.getWidth();
    const now   = new Date().toLocaleString('id-ID', { timeZone: 'Asia/Jakarta' });

    // ── Header gradient bar ──
    doc.setFillColor(63, 71, 189); // Indigo 600
    doc.rect(0, 0, pageW, 22, 'F');

    // Logo / Brand
    doc.setTextColor(255, 255, 255);
    doc.setFontSize(15);
    doc.setFont('helvetica', 'bold');
    doc.text('ZETA', 14, 10);
    doc.setFontSize(8);
    doc.setFont('helvetica', 'normal');
    doc.text('Consultation Platform', 14, 15);

    // Title right side
    doc.setFontSize(12);
    doc.setFont('helvetica', 'bold');
    doc.text('Laporan Pipeline Konsultasi', pageW - 14, 10, { align: 'right' });
    doc.setFontSize(8);
    doc.setFont('helvetica', 'normal');
    doc.text('Dicetak: ' + now, pageW - 14, 15, { align: 'right' });

    // ── Sub-header metadata ──
    doc.setTextColor(60, 60, 60);
    doc.setFontSize(9);
    doc.setFont('helvetica', 'normal');
    const tabLabel = <?= json_encode($tabs[$type]['label'] ?? 'Semua') ?>;
    const searchTxt = <?= json_encode($search) ?>;
    doc.text('Filter Status: ' + tabLabel, 14, 29);
    if (searchTxt) doc.text('Kata kunci: ' + searchTxt, 14, 34);
    doc.text('Total Entri: <?= $total ?>', 14, searchTxt ? 39 : 34);

    // ── Table ──
    const rows = <?= json_encode(array_map(function($item) {
        return [
            $item['user_name'] . "\n" . $item['user_email'],
            $item['sub_service_name'] . "\n" . $item['category_name'],
            $item['status'] ?? '—',
            $item['internal_status'] ?? '—',
            'Rp ' . number_format((float)($item['amount'] ?? 0), 0, ',', '.'),
            $item['created_at'] ? date('d/m/Y H:i', strtotime($item['created_at'])) : '—',
            $item['paid_at'] ? date('d/m/Y H:i', strtotime($item['paid_at'])) : '—',
            $item['order_id'] ?? '—',
        ];
    }, $items)) ?>;

    const statusColors = {
        'pending':    { r: 245, g: 158, b: 11  },
        'paid':       { r: 16,  g: 185, b: 129 },
        'active':     { r: 99,  g: 102, b: 241 },
        'closed':     { r: 100, g: 116, b: 139 },
        'cancelled':  { r: 239, g: 68,  b: 68  },
        'waiting_payment': { r: 99, g: 102, b: 241 },
    };

    doc.autoTable({
        startY: searchTxt ? 43 : 38,
        head: [['User / Email', 'Layanan / Kategori', 'Status', 'Pembayaran', 'Jumlah', 'Dibuat', 'Dibayar', 'Order ID']],
        body: rows,
        styles: {
            fontSize: 8,
            cellPadding: { top: 3.5, right: 4, bottom: 3.5, left: 4 },
            lineColor: [240, 240, 248],
            lineWidth: 0.3,
            valign: 'middle',
            overflow: 'linebreak',
            fontStyle: 'normal',
            textColor: [30, 30, 50],
        },
        headStyles: {
            fillColor: [30, 41, 89],
            textColor: [255, 255, 255],
            fontStyle: 'bold',
            fontSize: 8.5,
            halign: 'center',
        },
        alternateRowStyles: {
            fillColor: [247, 248, 255],
        },
        columnStyles: {
            0: { cellWidth: 42 },
            1: { cellWidth: 48 },
            2: { cellWidth: 22, halign: 'center' },
            3: { cellWidth: 25, halign: 'center' },
            4: { cellWidth: 28, halign: 'right', fontStyle: 'bold', textColor: [20, 20, 50] },
            5: { cellWidth: 28, halign: 'center' },
            6: { cellWidth: 28, halign: 'center' },
            7: { cellWidth: 'auto', fontStyle: 'italic', textColor: [100, 100, 150] },
        },
        didParseCell: function(data) {
            // Color-code status cells
            if (data.section === 'body' && (data.column.index === 2 || data.column.index === 3)) {
                const val = (data.cell.raw || '').toLowerCase().trim();
                const c = statusColors[val];
                if (c) {
                    data.cell.styles.textColor = [c.r, c.g, c.b];
                    data.cell.styles.fontStyle = 'bold';
                }
            }
        },
        didDrawPage: function(data) {
            // Footer
            const pageNum = doc.getCurrentPageInfo().pageNumber;
            const totalPg = doc.getNumberOfPages();
            doc.setFontSize(7.5);
            doc.setTextColor(150, 150, 170);
            doc.text('Zeta Consultation Platform — Dokumen Rahasia', 14, doc.internal.pageSize.getHeight() - 6);
            doc.text('Halaman ' + pageNum + ' dari ' + totalPg, pageW - 14, doc.internal.pageSize.getHeight() - 6, { align: 'right' });

            // Bottom line
            doc.setDrawColor(200, 200, 220);
            doc.setLineWidth(0.5);
            doc.line(14, doc.internal.pageSize.getHeight() - 9, pageW - 14, doc.internal.pageSize.getHeight() - 9);
        },
        margin: { top: 10, right: 14, bottom: 14, left: 14 },
    });

    const fname = 'pipeline-konsultasi-<?= $type ?>-' + new Date().toISOString().slice(0, 10) + '.pdf';
    doc.save(fname);
});
</script>

<style>
.sa-tabs { display: flex; gap: 0.5rem; padding: 0.5rem; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.07); border-radius: 14px; margin-bottom: 1.25rem; flex-wrap: wrap; }
.sa-tab { display: inline-flex; align-items: center; gap: 7px; padding: 0.5rem 1rem; border-radius: 10px; font-size: 0.83rem; font-weight: 600; color: #64748b; text-decoration: none; transition: all 0.15s; }
.sa-tab:hover { background: rgba(255,255,255,0.06); color: #94a3b8; }
.sa-tab-active { background: rgba(255,255,255,0.08); color: #e2e8f0; }
.sa-tab-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }

.sa-filter-form { display: flex; gap: 0.75rem; align-items: center; margin-bottom: 1.5rem; }
.sa-filter-input-wrap { position: relative; flex: 1; max-width: 520px; }
.sa-filter-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #64748b; pointer-events: none; }
.sa-filter-input { width: 100%; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: #e2e8f0; border-radius: 10px; padding: 0.65rem 1rem 0.65rem 2.5rem; font-size: 0.88rem; transition: border-color 0.15s; }
.sa-filter-input::placeholder { color: #334155; }
.sa-filter-input:focus { outline: none; border-color: rgba(99,102,241,0.45); box-shadow: 0 0 0 3px rgba(99,102,241,0.1); }

/* Sortable Table */
.sa-table-wrap { overflow-x: auto; }
.sa-table { width: 100%; border-collapse: collapse; }
.sa-table thead tr { border-bottom: 1px solid rgba(255,255,255,0.07); }
.sa-table th { padding: 0.75rem 1.25rem; font-size: 0.72rem; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.06em; text-align: left; white-space: nowrap; }
.sa-th-sort a { display: inline-flex; align-items: center; gap: 5px; color: #475569; text-decoration: none; transition: color 0.15s; }
.sa-th-sort a:hover { color: #94a3b8; }
.sort-icon { opacity: 0.4; }
.sort-active { opacity: 1; color: #818cf8; }
.sa-table td { padding: 0.875rem 1.25rem; border-bottom: 1px solid rgba(255,255,255,0.04); font-size: 0.85rem; color: #cbd5e1; vertical-align: middle; }
.sa-table tbody tr:hover { background: rgba(99,102,241,0.03); }
.sa-table tbody tr:last-child td { border-bottom: none; }

/* Cell components */
.sa-tbl-user { display: flex; align-items: center; gap: 10px; }
.sa-tbl-avatar { width: 34px; height: 34px; border-radius: 9px; background: linear-gradient(135deg, #6366f1, #4f46e5); color: #fff; font-weight: 700; font-size: 0.78rem; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.sa-tbl-user-name { font-size: 0.875rem; font-weight: 600; color: #e2e8f0; }
.sa-tbl-user-email { font-size: 0.72rem; color: #64748b; }
.sa-tbl-service-name { font-size: 0.85rem; color: #cbd5e1; font-weight: 500; }
.sa-tbl-category-chip { display: inline-block; margin-top: 3px; padding: 0.15rem 0.5rem; border-radius: 100px; font-size: 0.68rem; font-weight: 600; background: rgba(99,102,241,0.1); border: 1px solid rgba(99,102,241,0.2); color: #818cf8; }
.sa-price { color: #f8fafc; font-weight: 700; font-size: 0.9rem; }
.sa-timestamp { font-size: 0.82rem; color: #94a3b8; font-weight: 500; }
.sa-timestamp-paid { color: #34d399; }
.sa-timestamp-sub { font-size: 0.7rem; color: #475569; }
.sa-code { background: rgba(255,255,255,0.06); border-radius: 5px; padding: 2px 6px; font-size: 0.7rem; color: #94a3b8; font-family: 'Courier New', monospace; }

/* Pagination */
.sa-pagination { display: flex; align-items: center; justify-content: center; gap: 0.5rem; margin-top: 1.5rem; flex-wrap: wrap; }
.sa-page-btn { display: inline-flex; align-items: center; gap: 5px; padding: 0.5rem 1rem; border-radius: 9px; font-size: 0.82rem; font-weight: 600; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); color: #94a3b8; text-decoration: none; transition: all 0.15s; }
.sa-page-btn:hover { background: rgba(255,255,255,0.08); border-color: rgba(255,255,255,0.16); color: #e2e8f0; }
.sa-page-num { display: inline-flex; align-items: center; justify-content: center; width: 36px; height: 36px; border-radius: 9px; font-size: 0.85rem; font-weight: 600; color: #64748b; text-decoration: none; border: 1px solid transparent; transition: all 0.15s; }
.sa-page-num:hover { background: rgba(255,255,255,0.06); color: #e2e8f0; }
.sa-page-current { background: rgba(99,102,241,0.15); border-color: rgba(99,102,241,0.3); color: #818cf8; }

/* Empty state */
.sa-empty-state { text-align: center; padding: 3rem 2rem; display: flex; flex-direction: column; align-items: center; gap: 0.75rem; }
.sa-empty-icon { width: 72px; height: 72px; border-radius: 50%; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); display: flex; align-items: center; justify-content: center; color: #334155; }
.sa-empty-state h3 { margin: 0; font-size: 1.05rem; color: #e2e8f0; }
.sa-empty-state p { margin: 0; font-size: 0.85rem; color: #64748b; max-width: 400px; }

/* Filter Panel */
.sa-filter-panel { background: rgba(255,255,255,0.025); border: 1px solid rgba(255,255,255,0.07); border-radius: 14px; padding: 1rem 1.25rem; margin-bottom: 1.5rem; display: flex; flex-direction: column; gap: 0.875rem; }
.sa-filter-row { display: flex; gap: 0.75rem; align-items: center; flex-wrap: wrap; }
.sa-filter-input-wrap { position: relative; }
.sa-filter-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #64748b; pointer-events: none; }
.sa-filter-input { width: 100%; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: #e2e8f0; border-radius: 10px; padding: 0.65rem 1rem 0.65rem 2.5rem; font-size: 0.88rem; transition: border-color 0.15s; }
.sa-filter-input::placeholder { color: #334155; }
.sa-filter-input:focus { outline: none; border-color: rgba(99,102,241,0.45); box-shadow: 0 0 0 3px rgba(99,102,241,0.1); }

/* Period quick-select pills */
.sa-period-pills { display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap; }
.sa-period-label { font-size: 0.75rem; font-weight: 600; color: #475569; text-transform: uppercase; letter-spacing: 0.05em; white-space: nowrap; }
.sa-period-pill { display: inline-flex; align-items: center; padding: 0.35rem 0.85rem; border-radius: 100px; font-size: 0.78rem; font-weight: 600; border: 1px solid rgba(255,255,255,0.1); color: #64748b; background: rgba(255,255,255,0.03); text-decoration: none; transition: all 0.15s; white-space: nowrap; }
.sa-period-pill:hover { border-color: rgba(99,102,241,0.3); color: #818cf8; background: rgba(99,102,241,0.06); }
.sa-period-active { border-color: rgba(99,102,241,0.45) !important; color: #818cf8 !important; background: rgba(99,102,241,0.12) !important; box-shadow: 0 0 0 2px rgba(99,102,241,0.1); }

/* Date range row */
.sa-date-row { display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap; padding-top: 0.625rem; border-top: 1px solid rgba(255,255,255,0.06); }
.sa-date-label { font-size: 0.75rem; font-weight: 600; color: #475569; white-space: nowrap; }
.sa-date-input { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: #e2e8f0; border-radius: 9px; padding: 0.5rem 0.75rem; font-size: 0.83rem; transition: border-color 0.15s; }
.sa-date-input:focus { outline: none; border-color: rgba(99,102,241,0.45); box-shadow: 0 0 0 3px rgba(99,102,241,0.1); }
.sa-date-input::-webkit-calendar-picker-indicator { filter: invert(0.6); cursor: pointer; }
.sa-date-sep { color: #334155; font-size: 1.1rem; }
.sa-date-active-badge { display: inline-flex; align-items: center; gap: 6px; padding: 0.3rem 0.75rem; border-radius: 100px; font-size: 0.75rem; font-weight: 600; background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.25); color: #34d399; }
</style>

<?php
$content = ob_get_clean();
require BASE_PATH . '/app/Views/layouts/dashboard-layout.php';
?>
