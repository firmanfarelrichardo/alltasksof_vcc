<?php
$title = 'Layanan Konsultasi - Zeta';
$theme = 'dark';
$bodyClass = 'public-page';
require BASE_PATH . '/app/Views/layouts/public-header.php';

/**
 * Map category name keywords to service images and accent colors.
 * Falls back gracefully if no match is found.
 */
function getCategoryMeta(string $name, int $index): array {
    $name = strtolower($name);
    if (str_contains($name, 'network') || str_contains($name, 'jaringan')) {
        return [
            'img'     => url('/assets/img/services/network.png'),
            'icon'    => '🌐',
            'tag'     => 'Network',
            'color'   => '#2563eb',
            'glow'    => 'rgba(37, 99, 235, 0.28)',
            'badge'   => 'Network Architecture',
        ];
    }
    if (str_contains($name, 'database') || str_contains($name, 'db') || str_contains($name, 'data')) {
        return [
            'img'     => url('/assets/img/services/database.png'),
            'icon'    => '🗄️',
            'tag'     => 'Database',
            'color'   => '#7c3aed',
            'glow'    => 'rgba(124, 58, 237, 0.28)',
            'badge'   => 'Database Engineering',
        ];
    }
    if (str_contains($name, 'server') || str_contains($name, 'virtual') || str_contains($name, 'cloud')) {
        return [
            'img'     => url('/assets/img/services/server.png'),
            'icon'    => '🖥️',
            'tag'     => 'Server',
            'color'   => '#059669',
            'glow'    => 'rgba(5, 150, 105, 0.28)',
            'badge'   => 'Infrastructure & Virtualization',
        ];
    }
    // Fallback colors cycling through blue/purple/green
    $fallbacks = [
        ['#2563eb', 'rgba(37,99,235,0.28)', '⚙️', 'Service'],
        ['#7c3aed', 'rgba(124,58,237,0.28)', '🔧', 'Service'],
        ['#059669', 'rgba(5,150,105,0.28)',  '🛠️', 'Service'],
    ];
    $fb = $fallbacks[$index % 3];
    return [
        'img'   => null,
        'icon'  => $fb[2],
        'tag'   => $fb[3],
        'color' => $fb[0],
        'glow'  => $fb[1],
        'badge' => 'Consulting Service',
    ];
}
?>

<link rel="stylesheet" href="<?= e(url('/assets/css/services.css')) ?>">

<main class="svc-page">

    <!-- ── HERO ── -->
    <section class="svc-hero">
        <div class="container svc-hero-inner">
            <div class="svc-hero-eyebrow">
                <span class="svc-eyebrow-dot"></span>
                Service Catalog
            </div>
            <h1 class="svc-hero-title">Solusi Konsultasi<br><span class="svc-hero-accent">Infrastruktur Teknologi</span></h1>
            <p class="svc-hero-sub">
                Tiga domain keahlian untuk membantu organisasi Anda membuat keputusan arsitektur yang tepat —
                dari desain jaringan, pengelolaan data, hingga deployment server dan virtualisasi.
            </p>
            <div class="svc-hero-stats">
                <div class="svc-stat">
                    <strong><?= count($categories) ?></strong>
                    <span>Domain Layanan</span>
                </div>
                <div class="svc-stat-divider"></div>
                <div class="svc-stat">
                    <strong>Expert</strong>
                    <span>Konsultan Bersertifikat</span>
                </div>
                <div class="svc-stat-divider"></div>
                <div class="svc-stat">
                    <strong>Real-time</strong>
                    <span>Chat & Consultation</span>
                </div>
            </div>
        </div>
        <div class="svc-hero-grid-bg" aria-hidden="true"></div>
    </section>

    <!-- ── CATEGORY CARDS ── -->
    <section class="container svc-catalog">

        <?php if (empty($categories)): ?>
            <div class="svc-empty">
                <div class="svc-empty-icon">📭</div>
                <h3>Belum ada layanan aktif</h3>
                <p>Silakan kembali lagi setelah superadmin mengaktifkan katalog layanan.</p>
            </div>
        <?php else: ?>
            <div class="svc-grid">
                <?php foreach ($categories as $index => $category):
                    $meta = getCategoryMeta($category['name'], $index);
                    $num  = str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT);
                ?>
                <article class="svc-card" style="--card-color:<?= $meta['color'] ?>;--card-glow:<?= $meta['glow'] ?>">

                    <!-- Image / Visual -->
                    <div class="svc-card-visual">
                        <?php if ($meta['img']): ?>
                            <img src="<?= e($meta['img']) ?>" alt="<?= e($category['name']) ?>" class="svc-card-img" loading="lazy">
                        <?php else: ?>
                            <div class="svc-card-img-fallback"><?= $meta['icon'] ?></div>
                        <?php endif; ?>
                        <div class="svc-card-visual-overlay"></div>
                        <span class="svc-card-num"><?= $num ?></span>
                        <span class="svc-card-badge"><?= e($meta['badge']) ?></span>
                    </div>

                    <!-- Body -->
                    <div class="svc-card-body">
                        <div class="svc-card-tag">
                            <span class="svc-tag-dot" style="background:<?= $meta['color'] ?>"></span>
                            <?= e($meta['tag']) ?>
                        </div>

                        <h2 class="svc-card-title"><?= e($category['name']) ?></h2>

                        <p class="svc-card-desc">
                            <?= e($category['description'] ?? 'Layanan konsultasi teknologi enterprise yang dirancang untuk menjawab tantangan infrastruktur modern.') ?>
                        </p>

                        <!-- Features list -->
                        <ul class="svc-card-features">
                            <?php if (str_contains(strtolower($category['name']), 'network') || str_contains(strtolower($category['name']), 'jaringan')): ?>
                                <li>Desain topologi & VLAN segmentation</li>
                                <li>Routing, firewall & security review</li>
                                <li>Network performance assessment</li>
                            <?php elseif (str_contains(strtolower($category['name']), 'database') || str_contains(strtolower($category['name']), 'data')): ?>
                                <li>Schema design & query optimization</li>
                                <li>Indexing strategy & backup planning</li>
                                <li>Replication & scaling architecture</li>
                            <?php elseif (str_contains(strtolower($category['name']), 'server') || str_contains(strtolower($category['name']), 'virtual')): ?>
                                <li>Web server deployment & hardening</li>
                                <li>Virtualization & container strategy</li>
                                <li>Service isolation & infrastructure review</li>
                            <?php else: ?>
                                <li>Analisis kebutuhan infrastruktur</li>
                                <li>Rekomendasi arsitektur terbaik</li>
                                <li>Implementasi & monitoring support</li>
                            <?php endif; ?>
                        </ul>

                        <div class="svc-card-footer">
                            <div class="svc-card-price">
                                <span class="svc-price-label">Mulai dari</span>
                                <strong class="svc-price-value">
                                    Rp <?= e(number_format((float)($category['min_price'] ?? 0), 0, ',', '.')) ?>
                                </strong>
                            </div>
                            <a class="svc-btn" href="<?= e(url('/services/' . $category['id'])) ?>">
                                Lihat Layanan
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- ── HOW IT WORKS ── -->
    <section class="container svc-how">
        <div class="svc-section-header">
            <div>
                <p class="svc-section-eyebrow">Process</p>
                <h2 class="svc-section-title">Alur Konsultasi</h2>
            </div>
            <p class="svc-section-copy">Pipeline sederhana dari pemilihan layanan hingga sesi konsultasi real-time dengan konsultan berpengalaman.</p>
        </div>

        <div class="svc-steps">
            <div class="svc-step">
                <div class="svc-step-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <span class="svc-step-num">01</span>
                <h3>Pilih Layanan</h3>
                <p>Tentukan domain konsultasi dan sublayanan yang paling sesuai dengan kebutuhan teknis organisasi Anda.</p>
            </div>
            <div class="svc-step-connector" aria-hidden="true"></div>
            <div class="svc-step">
                <div class="svc-step-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><rect x="2" y="5" width="20" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M2 10h20" stroke="currentColor" stroke-width="1.5"/></svg>
                </div>
                <span class="svc-step-num">02</span>
                <h3>Bayar via Midtrans</h3>
                <p>Lakukan pembayaran aman melalui Midtrans. Status pembayaran diverifikasi secara otomatis via webhook.</p>
            </div>
            <div class="svc-step-connector" aria-hidden="true"></div>
            <div class="svc-step">
                <div class="svc-step-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
                <span class="svc-step-num">03</span>
                <h3>Konsultasi Real-time</h3>
                <p>Chat langsung terbuka setelah pembayaran valid. Diskusikan kebutuhan teknis Anda dengan konsultan kami.</p>
            </div>
        </div>
    </section>

    <!-- ── TRUST BAR ── -->
    <section class="container svc-trust">
        <div class="svc-trust-inner">
            <p class="svc-trust-label">Dipercaya oleh tim teknologi yang mengutamakan</p>
            <div class="svc-trust-items">
                <div class="svc-trust-item">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                    Keamanan Data
                </div>
                <div class="svc-trust-item">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M13 10V3L4 14h7v7l9-11h-7z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Respons Cepat
                </div>
                <div class="svc-trust-item">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" stroke="currentColor" stroke-width="1.5"/></svg>
                    Konsultan Terverifikasi
                </div>
                <div class="svc-trust-item">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Harga Transparan
                </div>
            </div>
        </div>
    </section>

    <!-- ── CTA ── -->
    <section class="container svc-cta-section">
        <div class="svc-cta">
            <div class="svc-cta-glow" aria-hidden="true"></div>
            <div class="svc-cta-content">
                <p class="svc-section-eyebrow">Ready to start?</p>
                <h2 class="svc-cta-title">Mulai konsultasi infrastruktur Anda hari ini</h2>
                <p class="svc-cta-sub">Daftar gratis, pilih layanan, dan jadwalkan sesi pertama Anda bersama konsultan kami.</p>
                <div class="svc-cta-actions">
                    <a class="svc-btn-primary" href="<?= e(url('/register')) ?>">
                        Mulai Gratis
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    <a class="svc-btn-ghost" href="<?= e(url('/pricing')) ?>">Lihat Pricing</a>
                </div>
            </div>
        </div>
    </section>

</main>

<?php require BASE_PATH . '/app/Views/layouts/public-footer.php'; ?>
