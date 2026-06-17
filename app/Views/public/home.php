<?php
$title = 'Zeta — Enterprise Infrastructure Consultation';
$theme = 'dark';
$bodyClass = 'public-page';

require BASE_PATH . '/app/Views/layouts/public-header.php';
?>

<main class="landing-stage">

  <!-- ═══════════════════════════════════════
       HERO  (original browser-frame design)
  ══════════════════════════════════════════ -->
  <section class="container hero-frame">
    <div class="browser-bar" aria-hidden="true">
      <span></span><span></span><span></span>
      <div class="browser-address">https://zeta.local</div>
    </div>

    <div class="hero">
      <div class="hero-copy">
        <p class="hero-kicker">Infrastructure Consultation Platform</p>
        <h1 class="hero-title">Arsitektur teknologi yang siap diputuskan, bukan ditebak.</h1>
        <p class="hero-description">
          Pilih layanan, validasi pembayaran, lalu konsultasikan network, database, server, dan virtualisasi dalam pipeline yang rapi.
        </p>
        <form class="hero-search" action="<?= e(url('/services')) ?>" method="get">
          <span>AI</span>
          <input aria-label="Cari kebutuhan konsultasi" placeholder="Cari layanan network, database, server">
          <button class="btn btn-primary" type="submit">Explore</button>
        </form>

        <div class="hero-cta-row" style="margin-top: 1.5rem;">
          <a class="btn-hero-primary" href="<?= e(url('/register')) ?>">
            Mulai Sekarang
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </a>
          <a class="btn-hero-ghost" href="<?= e(url('/pricing')) ?>">
            Lihat Harga
          </a>
        </div>
      </div>

      <div class="hero-visual" aria-hidden="true">
        <div class="tech-orbit tech-orbit-one"></div>
        <div class="tech-orbit tech-orbit-two"></div>
        <div class="tech-core"></div>
        <div class="tech-pipe pipe-a"></div>
        <div class="tech-pipe pipe-b"></div>
        <div class="tech-chip chip-a"></div>
        <div class="tech-chip chip-b"></div>
        <div class="hero-note">Ready for paid consultation?</div>
      </div>
    </div>

    <div class="hero-proof">
      <div>
        <strong>"Terarah"</strong>
        <p>Pipeline menjaga payment, chat, dan admin assignment tetap jelas.</p>
      </div>
      <div class="proof-logos">
        <span>Network</span>
        <span>Database</span>
        <span>Server</span>
      </div>
    </div>
  </section>


  <!-- ═══════════════════════════════════════
       STATS BAR
  ══════════════════════════════════════════ -->
  <section class="stats-bar">
    <div class="container stats-grid">
      <div class="stat-item">
        <span class="stat-num">3</span>
        <span class="stat-label">Domain Keahlian</span>
      </div>
      <div class="stat-divider"></div>
      <div class="stat-item">
        <span class="stat-num">100%</span>
        <span class="stat-label">Pipeline Terintegrasi</span>
      </div>
      <div class="stat-divider"></div>
      <div class="stat-item">
        <span class="stat-num">24/7</span>
        <span class="stat-label">Chat Tersedia</span>
      </div>
      <div class="stat-divider"></div>
      <div class="stat-item">
        <span class="stat-num">Midtrans</span>
        <span class="stat-label">Payment Gateway</span>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════
       SERVICES SHORTCUTS
  ══════════════════════════════════════════ -->
  <section class="page-section container">
    <div class="section-head">
      <div>
        <p class="section-eyebrow">Layanan Kami</p>
        <h2 class="section-headline">Tiga domain keahlian<br>untuk infrastruktur Anda</h2>
      </div>
      <a class="section-link" href="<?= e(url('/services')) ?>">
        Semua Layanan
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
      </a>
    </div>

    <div class="services-grid">

      <!-- Network -->
      <article class="svc-card svc-card--network">
        <div class="svc-icon-wrap">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
        </div>
        <div class="svc-num">01</div>
        <h3 class="svc-title">Network Architecture</h3>
        <p class="svc-desc">Desain topologi jaringan, VLAN, segmentasi, routing, dan evaluasi keamanan jaringan internal.</p>
        <ul class="svc-features">
          <li>
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
            Topologi & VLAN
          </li>
          <li>
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
            Segmentasi & Routing
          </li>
          <li>
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
            Security Evaluation
          </li>
        </ul>
        <a class="svc-cta" href="<?= e(url('/services')) ?>">
          Jelajahi Layanan
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>
      </article>

      <!-- Database -->
      <article class="svc-card svc-card--database">
        <div class="svc-icon-wrap">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>
        </div>
        <div class="svc-num">02</div>
        <h3 class="svc-title">Database Architecture</h3>
        <p class="svc-desc">Review schema, optimasi query, strategi backup, replikasi, dan pertumbuhan data jangka panjang.</p>
        <ul class="svc-features">
          <li>
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#06b6d4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
            Schema & Indexing
          </li>
          <li>
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#06b6d4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
            Query Optimization
          </li>
          <li>
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#06b6d4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
            Backup & Replikasi
          </li>
        </ul>
        <a class="svc-cta" href="<?= e(url('/services')) ?>">
          Jelajahi Layanan
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>
      </article>

      <!-- Server -->
      <article class="svc-card svc-card--server">
        <div class="svc-icon-wrap">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="8" rx="2"/><rect x="2" y="14" width="20" height="8" rx="2"/><line x1="6" y1="6" x2="6.01" y2="6"/><line x1="6" y1="18" x2="6.01" y2="18"/></svg>
        </div>
        <div class="svc-num">03</div>
        <h3 class="svc-title">Web Server & Virtualization</h3>
        <p class="svc-desc">Review deployment web server, virtualisasi, isolasi layanan, dan hardening keamanan awal server.</p>
        <ul class="svc-features">
          <li>
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#a855f7" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
            Server Deployment
          </li>
          <li>
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#a855f7" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
            Virtualisasi & Isolasi
          </li>
          <li>
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#a855f7" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
            Hardening Awal
          </li>
        </ul>
        <a class="svc-cta" href="<?= e(url('/services')) ?>">
          Jelajahi Layanan
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>
      </article>

    </div>
  </section>

  <!-- ═══════════════════════════════════════
       FEATURES / WHY ZETA
  ══════════════════════════════════════════ -->
  <section class="page-section features-section">
    <div class="container">
      <div class="section-head">
        <div>
          <p class="section-eyebrow">Kenapa Zeta</p>
          <h2 class="section-headline">Platform konsultasi yang dirancang<br>untuk skala enterprise</h2>
        </div>
      </div>

      <div class="features-grid">

        <div class="feat-card">
          <div class="feat-icon feat-icon--blue">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          </div>
          <h3 class="feat-title">Payment Tervalidasi</h3>
          <p class="feat-desc">Midtrans webhook memastikan setiap sesi chat terkunci sampai payment dikonfirmasi secara server-side.</p>
        </div>

        <div class="feat-card">
          <div class="feat-icon feat-icon--cyan">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
          </div>
          <h3 class="feat-title">Real-time Chat</h3>
          <p class="feat-desc">Sesi chat langsung dengan konsultan domain, dilengkapi polling otomatis tanpa perlu refresh halaman.</p>
        </div>

        <div class="feat-card">
          <div class="feat-icon feat-icon--purple">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
          </div>
          <h3 class="feat-title">Admin Pipeline</h3>
          <p class="feat-desc">Admin di-assign sesuai domain keahlian. Pipeline terarah memisahkan network, database, dan server specialist.</p>
        </div>

        <div class="feat-card">
          <div class="feat-icon feat-icon--green">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
          </div>
          <h3 class="feat-title">Harga Snapshot</h3>
          <p class="feat-desc">Harga dikunci saat transaksi dibuat. Perubahan harga layanan tidak mempengaruhi konsultasi yang sudah berjalan.</p>
        </div>

        <div class="feat-card">
          <div class="feat-icon feat-icon--orange">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          </div>
          <h3 class="feat-title">Expert Assignment</h3>
          <p class="feat-desc">Setiap admin hanya menerima konsultasi dari domain yang mereka kuasai, menjamin kualitas jawaban.</p>
        </div>

        <div class="feat-card">
          <div class="feat-icon feat-icon--rose">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
          </div>
          <h3 class="feat-title">Secure Payment</h3>
          <p class="feat-desc">Semua transaksi diproses Midtrans dengan enkripsi end-to-end. Data pembayaran tidak pernah menyentuh server kami.</p>
        </div>

      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════
       PRICING PREVIEW  (SHORTCUT)
  ══════════════════════════════════════════ -->
  <section class="page-section pricing-section">
    <div class="container">
      <div class="pricing-top">
        <div>
          <p class="section-eyebrow">Harga Transparan</p>
          <h2 class="section-headline">Mulai dari sesi konsultasi<br>yang terjangkau</h2>
          <p class="section-sub">Harga final mengikuti sublayanan yang dipilih. Tidak ada biaya tersembunyi.</p>
        </div>
        <a class="pricing-view-all" href="<?= e(url('/pricing')) ?>">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
          Lihat Semua Harga
        </a>
      </div>

      <div class="pricing-cards">

        <article class="price-card">
          <div class="price-card-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
          </div>
          <div class="price-card-label">Network Review</div>
          <div class="price-card-from">Mulai dari</div>
          <div class="price-card-value">Rp 250.000</div>
          <a class="price-card-btn" href="<?= e(url('/pricing')) ?>">Lihat Detail →</a>
        </article>

        <article class="price-card price-card--featured">
          <div class="price-card-badge">Populer</div>
          <div class="price-card-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>
          </div>
          <div class="price-card-label">Database Review</div>
          <div class="price-card-from">Mulai dari</div>
          <div class="price-card-value">Rp 275.000</div>
          <a class="price-card-btn price-card-btn--featured" href="<?= e(url('/pricing')) ?>">Lihat Detail →</a>
        </article>

        <article class="price-card">
          <div class="price-card-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="8" rx="2"/><rect x="2" y="14" width="20" height="8" rx="2"/><line x1="6" y1="6" x2="6.01" y2="6"/><line x1="6" y1="18" x2="6.01" y2="18"/></svg>
          </div>
          <div class="price-card-label">Server Review</div>
          <div class="price-card-from">Mulai dari</div>
          <div class="price-card-value">Rp 350.000</div>
          <a class="price-card-btn" href="<?= e(url('/pricing')) ?>">Lihat Detail →</a>
        </article>

      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════
       HOW IT WORKS
  ══════════════════════════════════════════ -->
  <section class="page-section container">
    <div class="section-head">
      <div>
        <p class="section-eyebrow">Cara Kerja</p>
        <h2 class="section-headline">Tiga langkah menuju<br>konsultasi terstruktur</h2>
      </div>
    </div>

    <div class="flow-grid">
      <div class="flow-card">
        <div class="flow-step-num">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
        </div>
        <span class="flow-label">Langkah 01</span>
        <h3 class="flow-title">Pilih Layanan</h3>
        <p class="flow-desc">Pilih sublayanan yang paling relevan dengan masalah teknis infrastruktur Anda dari katalog kami.</p>
        <a class="flow-link" href="<?= e(url('/services')) ?>">Lihat Layanan →</a>
      </div>
      <div class="flow-connector" aria-hidden="true">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.2)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
      </div>

      <div class="flow-card">
        <div class="flow-step-num">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
        </div>
        <span class="flow-label">Langkah 02</span>
        <h3 class="flow-title">Bayar via Midtrans</h3>
        <p class="flow-desc">Lakukan pembayaran aman melalui Midtrans. Status dikonfirmasi otomatis melalui webhook backend.</p>
        <a class="flow-link" href="<?= e(url('/pricing')) ?>">Lihat Harga →</a>
      </div>
      <div class="flow-connector" aria-hidden="true">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.2)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
      </div>

      <div class="flow-card">
        <div class="flow-step-num">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        </div>
        <span class="flow-label">Langkah 03</span>
        <h3 class="flow-title">Chat Konsultasi</h3>
        <p class="flow-desc">Chat terbuka setelah payment valid. Diskusikan masalah teknis langsung dengan konsultan domain Anda.</p>
        <a class="flow-link" href="<?= e(url('/register')) ?>">Mulai Sekarang →</a>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════
       CTA BAND
  ══════════════════════════════════════════ -->
  <section class="page-section container">
    <div class="cta-band">
      <div class="cta-glow" aria-hidden="true"></div>
      <div class="cta-content">
        <p class="section-eyebrow" style="margin-bottom: 0.75rem;">Siap Memulai?</p>
        <h2 class="cta-title">Infrastruktur yang lebih baik<br>dimulai dari konsultasi yang tepat.</h2>
        <p class="cta-desc">Bergabunglah dan akses konsultan domain yang berpengalaman di bidang network, database, dan server.</p>
        <div class="cta-btns">
          <a class="btn-hero-primary" href="<?= e(url('/register')) ?>">
            Buat Akun Gratis
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </a>
          <a class="btn-hero-ghost" href="<?= e(url('/pricing')) ?>">
            Lihat Harga
          </a>
          <a class="btn-hero-ghost" href="<?= e(url('/services')) ?>">
            Eksplorasi Layanan
          </a>
        </div>
      </div>
    </div>
  </section>

</main>

<?php require BASE_PATH . '/app/Views/layouts/public-footer.php'; ?>
