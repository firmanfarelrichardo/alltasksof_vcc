<?php
use App\Core\Session;

$title   = 'Admin Pipeline — Zeta';
$success = Session::consumeFlash('success');

$tabs = [
    'all'       => ['/admin/pipeline/all',                    'Semua',          '#94a3b8'],
    'pending'   => ['/admin/pipeline/payments/pending',       'Menunggu Bayar', '#fbbf24'],
    'cancelled' => ['/admin/pipeline/payments/cancelled',     'Dibatalkan',     '#f87171'],
    'paid'      => ['/admin/pipeline/payments/success',       'Lunas',          '#34d399'],
    'active'    => ['/admin/pipeline/consultations/active',   'Aktif',          '#818cf8'],
    'closed'    => ['/admin/pipeline/consultations/closed',   'Selesai',        '#64748b'],
];

$summaryMap = [
    'all'       => null,
    'pending'   => 'pending',
    'cancelled' => 'cancelled',
    'paid'      => 'paid',
    'active'    => 'active',
    'closed'    => 'closed',
];

$totalPages = max(1, (int) ceil($total / $limit));

// --- Helpers ---
function adminSortUrl(string $col, string $base, string $curSort, string $curDir, string $search, int $page): string {
    $dir = ($curSort === $col && $curDir === 'asc') ? 'desc' : 'asc';
    return url($base . '?' . http_build_query(['q' => $search, 'sort' => $col, 'dir' => $dir, 'page' => $page]));
}
function adminSortIcon(string $col, string $curSort, string $curDir): string {
    if ($col !== $curSort) return '<svg class="sort-icon sort-neutral" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 8l5-5 5 5"/><path d="M7 16l5 5 5-5"/></svg>';
    return $curDir === 'asc'
        ? '<svg class="sort-icon sort-active" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3l8 8H4z"/></svg>'
        : '<svg class="sort-icon sort-active" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21l8-8H4z"/></svg>';
}

$baseUrl = $tabs[$type][0];
ob_start();
?>

<link rel="stylesheet" href="<?= e(url('/assets/css/superadmin-dashboard.css')) ?>">

<!-- Page Header -->
<div class="sa-dash-header">
    <div>
        <h1 class="sa-dash-title">Pipeline Konsultasi</h1>
        <p class="sa-dash-subtitle">Kelola konsultasi dalam scope assignment layanan Anda.</p>
    </div>
    <div style="display:flex; gap:0.75rem;">
        <button id="btn-export-pdf" class="btn btn-secondary" type="button">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><path d="M9 13h6"/><path d="M9 17h6"/></svg>
            Export PDF
        </button>
        <a href="<?= e(url('/admin/dashboard')) ?>" class="btn btn-secondary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
            Dashboard
        </a>
    </div>
</div>

<!-- KPI Cards -->
<div class="sa-kpi-grid" style="grid-template-columns: repeat(5, 1fr); margin-bottom: 1.5rem;">
    <?php foreach (array_slice($tabs, 1) as $key => [$href, $label, $color]): ?>
    <a href="<?= e(url($href)) ?>" class="sa-kpi-card sa-kpi-link <?= $type === $key ? 'sa-kpi-active' : '' ?>" style="text-decoration:none;">
        <div class="sa-kpi-header">
            <span class="sa-kpi-title"><?= $label ?></span>
            <span class="sa-pipe-dot" style="background:<?= $color ?>; width:10px; height:10px; border-radius:50%; display:inline-block;"></span>
        </div>
        <div class="sa-kpi-value" style="font-size:1.6rem;"><?= (int)($summary[$summaryMap[$key]] ?? 0) ?></div>
    </a>
    <?php endforeach; ?>
</div>

<!-- Flash -->
<?php if ($success): ?>
<div class="sa-flash sa-flash-success">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    <?= e($success) ?>
</div>
<?php endif; ?>

<!-- Tabs -->
<div class="sa-tabs" style="margin-bottom: 1.25rem;">
    <?php foreach ($tabs as $key => [$href, $label, $color]): ?>
    <a class="sa-tab <?= $type === $key ? 'sa-tab-active' : '' ?>"
       href="<?= e(url($href . '?' . http_build_query(['sort' => $sortBy, 'dir' => $sortDir]))) ?>">
        <span class="sa-tab-dot" style="background:<?= $color ?>"></span>
        <?= $label ?>
    </a>
    <?php endforeach; ?>
</div>

<!-- Filter -->
<form method="get" action="<?= e(url($baseUrl)) ?>" class="sa-filter-form">
    <input type="hidden" name="sort" value="<?= e($sortBy) ?>">
    <input type="hidden" name="dir" value="<?= e($sortDir) ?>">
    <div class="sa-filter-input-wrap">
        <svg class="sa-filter-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
        <input class="sa-filter-input" name="q" value="<?= e($search) ?>" placeholder="Cari nama user, email, atau layanan...">
    </div>
    <button class="btn btn-primary" type="submit">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="6" x2="20" y2="6"></line><line x1="4" y1="12" x2="14" y2="12"></line><line x1="4" y1="18" x2="9" y2="18"></line></svg>
        Filter
    </button>
    <?php if (!empty($search)): ?>
    <a href="<?= e(url($baseUrl . '?' . http_build_query(['sort' => $sortBy, 'dir' => $sortDir]))) ?>" class="btn btn-secondary">Reset</a>
    <?php endif; ?>
</form>

<!-- Table Panel -->
<div class="sa-panel">
    <div class="sa-panel-header">
        <h2 class="sa-panel-title">
            <?= $tabs[$type][1] ?>
            <span class="sa-badge"><?= $total ?> Entri</span>
        </h2>
        <?php if ($totalPages > 1): ?>
        <span style="font-size:0.8rem; color:#64748b;">Hal. <?= $page ?>/<?= $totalPages ?></span>
        <?php endif; ?>
    </div>
    <div class="sa-panel-body" style="padding:0;">

        <?php if (empty($items)): ?>
        <div class="sa-empty-state" style="padding:3rem 2rem;">
            <div class="sa-empty-icon">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
            </div>
            <h3>Tidak Ada Konsultasi</h3>
            <p>Belum ada data <?= mb_strtolower($tabs[$type][1]) ?><?= !empty($search) ? ' yang cocok dengan pencarian "' . e($search) . '"' : '' ?>.</p>
        </div>
        <?php else: ?>

        <div class="sa-table-wrap" id="pipeline-table-container">
            <table class="sa-table sa-sortable-table" id="pipeline-table">
                <thead>
                    <tr>
                        <th class="sa-th-sort">
                            <a href="<?= e(adminSortUrl('user_name', $baseUrl, $sortBy, $sortDir, $search, $page)) ?>">User <?= adminSortIcon('user_name', $sortBy, $sortDir) ?></a>
                        </th>
                        <th class="sa-th-sort">
                            <a href="<?= e(adminSortUrl('category', $baseUrl, $sortBy, $sortDir, $search, $page)) ?>">Layanan <?= adminSortIcon('category', $sortBy, $sortDir) ?></a>
                        </th>
                        <th class="sa-th-sort">
                            <a href="<?= e(adminSortUrl('status', $baseUrl, $sortBy, $sortDir, $search, $page)) ?>">Status <?= adminSortIcon('status', $sortBy, $sortDir) ?></a>
                        </th>
                        <th class="sa-th-sort">
                            <a href="<?= e(adminSortUrl('payment', $baseUrl, $sortBy, $sortDir, $search, $page)) ?>">Pembayaran <?= adminSortIcon('payment', $sortBy, $sortDir) ?></a>
                        </th>
                        <th class="sa-th-sort">
                            <a href="<?= e(adminSortUrl('amount', $baseUrl, $sortBy, $sortDir, $search, $page)) ?>">Jumlah <?= adminSortIcon('amount', $sortBy, $sortDir) ?></a>
                        </th>
                        <th class="sa-th-sort">
                            <a href="<?= e(adminSortUrl('created_at', $baseUrl, $sortBy, $sortDir, $search, $page)) ?>">Dibuat <?= adminSortIcon('created_at', $sortBy, $sortDir) ?></a>
                        </th>
                        <th class="sa-th-sort">
                            <a href="<?= e(adminSortUrl('paid_at', $baseUrl, $sortBy, $sortDir, $search, $page)) ?>">Dibayar <?= adminSortIcon('paid_at', $sortBy, $sortDir) ?></a>
                        </th>
                        <th>Aksi</th>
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
                            <div style="font-size:0.68rem; color:#64748b; margin-top:2px;"><?= e($item['payment_type']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td><strong class="sa-price">Rp <?= number_format((float)($item['amount'] ?? 0), 0, ',', '.') ?></strong></td>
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
                            <div class="sa-tbl-actions">
                                <?php if (($item['status'] ?? '') === 'active'): ?>
                                <a class="sa-tbl-btn sa-tbl-btn-primary" href="<?= e(url('/admin/consultations/' . $item['id'] . '/chat')) ?>">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                                    Chat
                                </a>
                                <form method="post" action="<?= e(url('/admin/consultations/' . $item['id'] . '/close')) ?>" style="display:inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="_method" value="PATCH">
                                    <button class="sa-tbl-btn" type="submit">Tutup</button>
                                </form>
                                <?php elseif (($item['status'] ?? '') === 'closed'): ?>
                                <a class="sa-tbl-btn" href="<?= e(url('/admin/consultations/' . $item['id'] . '/chat')) ?>">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    Riwayat
                                </a>
                                <?php else: ?>
                                <span style="color:#334155; font-size:0.72rem;">—</span>
                                <?php endif; ?>
                            </div>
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
    <a href="<?= e(url($baseUrl . '?' . http_build_query(['q'=>$search,'sort'=>$sortBy,'dir'=>$sortDir,'page'=>$page-1]))) ?>" class="sa-page-btn">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"></polyline></svg>
        Sebelumnya
    </a>
    <?php endif; ?>
    <?php for ($p = max(1,$page-2); $p <= min($totalPages,$page+2); $p++): ?>
    <a href="<?= e(url($baseUrl . '?' . http_build_query(['q'=>$search,'sort'=>$sortBy,'dir'=>$sortDir,'page'=>$p]))) ?>"
       class="sa-page-num <?= $p===$page ? 'sa-page-current' : '' ?>"><?= $p ?></a>
    <?php endfor; ?>
    <?php if ($page < $totalPages): ?>
    <a href="<?= e(url($baseUrl . '?' . http_build_query(['q'=>$search,'sort'=>$sortBy,'dir'=>$sortDir,'page'=>$page+1]))) ?>" class="sa-page-btn">
        Berikutnya <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
    </a>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- jsPDF + AutoTable -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>

<script>
document.getElementById('btn-export-pdf')?.addEventListener('click', function () {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
    const pageW = doc.internal.pageSize.getWidth();
    const now   = new Date().toLocaleString('id-ID', { timeZone: 'Asia/Jakarta' });

    // Header gradient bar
    doc.setFillColor(63, 71, 189);
    doc.rect(0, 0, pageW, 22, 'F');

    doc.setTextColor(255, 255, 255);
    doc.setFontSize(15);
    doc.setFont('helvetica', 'bold');
    doc.text('ZETA', 14, 10);
    doc.setFontSize(8);
    doc.setFont('helvetica', 'normal');
    doc.text('Admin Pipeline Report', 14, 15);

    doc.setFontSize(12);
    doc.setFont('helvetica', 'bold');
    doc.text('Laporan Pipeline Konsultasi', pageW - 14, 10, { align: 'right' });
    doc.setFontSize(8);
    doc.setFont('helvetica', 'normal');
    doc.text('Dicetak: ' + now, pageW - 14, 15, { align: 'right' });

    doc.setTextColor(60, 60, 60);
    doc.setFontSize(9);
    const tabLabel = <?= json_encode($tabs[$type][1] ?? 'Semua') ?>;
    const adminName = <?= json_encode(Session::get('user_name') ?? '') ?>;
    const searchTxt = <?= json_encode($search) ?>;
    doc.text('Admin: ' + adminName, 14, 29);
    doc.text('Filter Status: ' + tabLabel, 14, 34);
    if (searchTxt) doc.text('Kata kunci: ' + searchTxt, 14, 39);
    doc.text('Total: <?= $total ?> entri', 14, searchTxt ? 44 : 39);

    const rows = <?= json_encode(array_map(function($item) {
        return [
            $item['user_name'] . "\n" . $item['user_email'],
            $item['sub_service_name'] . "\n" . $item['category_name'],
            $item['status'] ?? '—',
            $item['internal_status'] ?? '—',
            'Rp ' . number_format((float)($item['amount'] ?? 0), 0, ',', '.'),
            $item['created_at'] ? date('d/m/Y H:i', strtotime($item['created_at'])) : '—',
            $item['paid_at'] ? date('d/m/Y H:i', strtotime($item['paid_at'])) : '—',
        ];
    }, $items)) ?>;

    const statusColors = {
        'pending': { r:245,g:158,b:11 }, 'paid': { r:16,g:185,b:129 },
        'active': { r:99,g:102,b:241 }, 'closed': { r:100,g:116,b:139 },
        'cancelled': { r:239,g:68,b:68 }, 'waiting_payment': { r:99,g:102,b:241 },
    };

    const startY = searchTxt ? 48 : 43;

    doc.autoTable({
        startY,
        head: [['User / Email', 'Layanan / Kategori', 'Status', 'Pembayaran', 'Jumlah', 'Dibuat', 'Dibayar']],
        body: rows,
        styles: {
            fontSize: 8, cellPadding: { top: 3.5, right: 4, bottom: 3.5, left: 4 },
            lineColor: [240, 240, 248], lineWidth: 0.3,
            valign: 'middle', overflow: 'linebreak', textColor: [30, 30, 50],
        },
        headStyles: {
            fillColor: [30, 41, 89], textColor: [255, 255, 255],
            fontStyle: 'bold', fontSize: 8.5, halign: 'center',
        },
        alternateRowStyles: { fillColor: [247, 248, 255] },
        columnStyles: {
            0: { cellWidth: 46 }, 1: { cellWidth: 52 },
            2: { cellWidth: 24, halign: 'center' }, 3: { cellWidth: 26, halign: 'center' },
            4: { cellWidth: 30, halign: 'right', fontStyle: 'bold' },
            5: { cellWidth: 28, halign: 'center' }, 6: { cellWidth: 28, halign: 'center' },
        },
        didParseCell: function(data) {
            if (data.section === 'body' && (data.column.index === 2 || data.column.index === 3)) {
                const val = (data.cell.raw || '').toLowerCase().trim();
                const c = statusColors[val];
                if (c) { data.cell.styles.textColor = [c.r, c.g, c.b]; data.cell.styles.fontStyle = 'bold'; }
            }
        },
        didDrawPage: function(data) {
            const pageNum = doc.getCurrentPageInfo().pageNumber;
            const totalPg = doc.getNumberOfPages();
            doc.setFontSize(7.5); doc.setTextColor(150, 150, 170);
            doc.text('Zeta Consultation Platform — Dokumen Rahasia', 14, doc.internal.pageSize.getHeight() - 6);
            doc.text('Hal. ' + pageNum + ' / ' + totalPg, pageW - 14, doc.internal.pageSize.getHeight() - 6, { align: 'right' });
            doc.setDrawColor(200, 200, 220); doc.setLineWidth(0.5);
            doc.line(14, doc.internal.pageSize.getHeight() - 9, pageW - 14, doc.internal.pageSize.getHeight() - 9);
        },
        margin: { top: 10, right: 14, bottom: 14, left: 14 },
    });

    doc.save('pipeline-admin-<?= $type ?>-' + new Date().toISOString().slice(0, 10) + '.pdf');
});
</script>

<style>
.sa-flash { display: flex; align-items: center; gap: 10px; padding: 0.875rem 1.25rem; border-radius: 12px; font-size: 0.875rem; font-weight: 500; margin-bottom: 1.25rem; border: 1px solid; }
.sa-flash-success { background: rgba(16,185,129,0.08); border-color: rgba(16,185,129,0.25); color: #34d399; }
.sa-kpi-link { cursor: pointer; transition: transform 0.2s, box-shadow 0.2s; }
.sa-kpi-link:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
.sa-kpi-active { border-color: rgba(99,102,241,0.35) !important; background: rgba(99,102,241,0.07) !important; }
.sa-tabs { display: flex; gap: 0.5rem; padding: 0.5rem; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.07); border-radius: 14px; flex-wrap: wrap; }
.sa-tab { display: inline-flex; align-items: center; gap: 7px; padding: 0.5rem 1rem; border-radius: 10px; font-size: 0.83rem; font-weight: 600; color: #64748b; text-decoration: none; transition: all 0.15s; }
.sa-tab:hover { background: rgba(255,255,255,0.06); color: #94a3b8; }
.sa-tab-active { background: rgba(255,255,255,0.08); color: #e2e8f0; }
.sa-tab-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
.sa-filter-form { display: flex; gap: 0.75rem; align-items: center; margin-bottom: 1.5rem; }
.sa-filter-input-wrap { position: relative; flex: 1; max-width: 520px; }
.sa-filter-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #64748b; pointer-events: none; }
.sa-filter-input { width: 100%; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: #e2e8f0; border-radius: 10px; padding: 0.65rem 1rem 0.65rem 2.5rem; font-size: 0.88rem; }
.sa-filter-input::placeholder { color: #334155; }
.sa-filter-input:focus { outline: none; border-color: rgba(99,102,241,0.45); box-shadow: 0 0 0 3px rgba(99,102,241,0.1); }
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
.sa-tbl-user { display: flex; align-items: center; gap: 10px; }
.sa-tbl-avatar { width: 34px; height: 34px; border-radius: 9px; background: linear-gradient(135deg,#6366f1,#4f46e5); color:#fff; font-weight:700; font-size:0.78rem; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.sa-tbl-user-name { font-size: 0.875rem; font-weight: 600; color: #e2e8f0; }
.sa-tbl-user-email { font-size: 0.72rem; color: #64748b; }
.sa-tbl-service-name { font-size: 0.85rem; color: #cbd5e1; font-weight: 500; }
.sa-tbl-category-chip { display: inline-block; margin-top: 3px; padding: 0.15rem 0.5rem; border-radius: 100px; font-size: 0.68rem; font-weight: 600; background: rgba(99,102,241,0.1); border: 1px solid rgba(99,102,241,0.2); color: #818cf8; }
.sa-price { color: #f8fafc; font-weight: 700; font-size: 0.9rem; }
.sa-timestamp { font-size: 0.82rem; color: #94a3b8; font-weight: 500; }
.sa-timestamp-paid { color: #34d399; }
.sa-timestamp-sub { font-size: 0.7rem; color: #475569; }
.sa-tbl-actions { display: flex; gap: 0.5rem; align-items: center; }
.sa-tbl-btn { display: inline-flex; align-items: center; gap: 5px; padding: 0.4rem 0.8rem; border-radius: 8px; font-size: 0.78rem; font-weight: 600; cursor: pointer; text-decoration: none; transition: all 0.15s; border: 1px solid rgba(255,255,255,0.1); background: rgba(255,255,255,0.04); color: #94a3b8; }
.sa-tbl-btn:hover { background: rgba(255,255,255,0.08); border-color: rgba(255,255,255,0.18); color: #e2e8f0; }
.sa-tbl-btn-primary { background: rgba(99,102,241,0.12); border-color: rgba(99,102,241,0.3); color: #818cf8; }
.sa-tbl-btn-primary:hover { background: rgba(99,102,241,0.2); border-color: rgba(99,102,241,0.5); color: #a5b4fc; }
.sa-pagination { display: flex; align-items: center; justify-content: center; gap: 0.5rem; margin-top: 1.5rem; flex-wrap: wrap; }
.sa-page-btn { display: inline-flex; align-items: center; gap: 5px; padding: 0.5rem 1rem; border-radius: 9px; font-size: 0.82rem; font-weight: 600; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); color: #94a3b8; text-decoration: none; transition: all 0.15s; }
.sa-page-btn:hover { background: rgba(255,255,255,0.08); border-color: rgba(255,255,255,0.16); color: #e2e8f0; }
.sa-page-num { display: inline-flex; align-items: center; justify-content: center; width: 36px; height: 36px; border-radius: 9px; font-size: 0.85rem; font-weight: 600; color: #64748b; text-decoration: none; border: 1px solid transparent; transition: all 0.15s; }
.sa-page-num:hover { background: rgba(255,255,255,0.06); color: #e2e8f0; }
.sa-page-current { background: rgba(99,102,241,0.15); border-color: rgba(99,102,241,0.3); color: #818cf8; }
.sa-empty-state { text-align: center; display: flex; flex-direction: column; align-items: center; gap: 0.75rem; }
.sa-empty-icon { width: 72px; height: 72px; border-radius: 50%; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); display: flex; align-items: center; justify-content: center; color: #334155; }
.sa-empty-state h3 { margin: 0; font-size: 1.05rem; color: #e2e8f0; }
.sa-empty-state p { margin: 0; font-size: 0.85rem; color: #64748b; max-width: 380px; }
</style>

<?php
$content = ob_get_clean();
require BASE_PATH . '/app/Views/layouts/dashboard-layout.php';
?>
