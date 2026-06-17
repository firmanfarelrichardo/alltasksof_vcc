<?php
$title = 'FAQ — Zeta Infrastructure Consultation';
$bodyClass = 'public-page';
require BASE_PATH . '/app/Views/layouts/public-header.php';
?>

<main class="faq-stage">

  <!-- ── PAGE HERO ── -->
  <section class="faq-hero container">
    <div class="faq-hero-inner">
      <span class="faq-badge">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        Frequently Asked Questions
      </span>
      <h1 class="faq-title">Pertanyaan yang sering<br>kami terima</h1>
      <p class="faq-subtitle">Semua yang perlu Anda ketahui sebelum memulai konsultasi infrastruktur bersama Zeta.</p>

      <!-- Search bar (decorative / for UX) -->
      <div class="faq-search-wrap">
        <svg class="faq-search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input
          class="faq-search-input"
          id="faq-search"
          type="search"
          placeholder="Cari pertanyaan…"
          aria-label="Cari pertanyaan FAQ"
        >
      </div>
    </div>
  </section>

  <!-- ── FAQ BODY ── -->
  <section class="container faq-body">

    <!-- LEFT: Category navigation -->
    <nav class="faq-nav" aria-label="Kategori FAQ">
      <button class="faq-nav-item is-active" data-cat="all">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
        Semua
      </button>
      <button class="faq-nav-item" data-cat="general">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        Umum
      </button>
      <button class="faq-nav-item" data-cat="payment">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
        Pembayaran
      </button>
      <button class="faq-nav-item" data-cat="services">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
        Layanan
      </button>
      <button class="faq-nav-item" data-cat="chat">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        Konsultasi
      </button>
      <button class="faq-nav-item" data-cat="technical">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
        Teknis
      </button>
    </nav>

    <!-- RIGHT: FAQ accordion -->
    <div class="faq-list" id="faq-list">

      <!-- ═══ UMUM ═══ -->
      <div class="faq-group" data-cat="general">
        <h2 class="faq-group-label">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
          Umum
        </h2>

        <details class="faq-item">
          <summary class="faq-q">
            Apa itu Zeta?
            <svg class="faq-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </summary>
          <div class="faq-a">
            <p>Zeta adalah platform konsultasi infrastruktur teknologi berbasis pipeline. Kami menghubungkan klien dengan konsultan berpengalaman di bidang <strong>Network Architecture</strong>, <strong>Database Architecture</strong>, dan <strong>Web Server & Virtualization</strong> melalui sistem pembayaran dan chat yang terintegrasi.</p>
          </div>
        </details>

        <details class="faq-item">
          <summary class="faq-q">
            Siapa yang cocok menggunakan Zeta?
            <svg class="faq-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </summary>
          <div class="faq-a">
            <p>Zeta cocok untuk:</p>
            <ul>
              <li><strong>Tim IT perusahaan</strong> yang membutuhkan second opinion dari ahli eksternal</li>
              <li><strong>Startup</strong> yang ingin membangun infrastruktur yang scalable sejak awal</li>
              <li><strong>Developer / sysadmin</strong> yang menghadapi masalah teknis spesifik</li>
              <li><strong>CTO / Tech Lead</strong> yang memvalidasi keputusan arsitektur sebelum implementasi</li>
            </ul>
          </div>
        </details>

        <details class="faq-item">
          <summary class="faq-q">
            Apakah Zeta tersedia 24 jam?
            <svg class="faq-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </summary>
          <div class="faq-a">
            <p>Platform dan sistem pembayaran Zeta beroperasi 24/7. Namun waktu respons konsultan mengikuti jadwal kerja masing-masing domain. Kami menargetkan respons pertama dalam <strong>2×24 jam kerja</strong> setelah pembayaran dikonfirmasi.</p>
          </div>
        </details>

        <details class="faq-item">
          <summary class="faq-q">
            Apakah saya perlu membuat akun terlebih dahulu?
            <svg class="faq-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </summary>
          <div class="faq-a">
            <p>Ya. Anda perlu mendaftar dan login sebelum memilih layanan dan melakukan pembayaran. Pendaftaran gratis dan hanya membutuhkan email aktif.</p>
            <a class="faq-a-link" href="<?= e(url('/register')) ?>">
              Daftar sekarang →
            </a>
          </div>
        </details>
      </div>

      <!-- ═══ PEMBAYARAN ═══ -->
      <div class="faq-group" data-cat="payment">
        <h2 class="faq-group-label">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
          Pembayaran
        </h2>

        <details class="faq-item">
          <summary class="faq-q">
            Metode pembayaran apa yang tersedia?
            <svg class="faq-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </summary>
          <div class="faq-a">
            <p>Pembayaran diproses melalui <strong>Midtrans</strong>, yang mendukung berbagai metode:</p>
            <ul>
              <li>Transfer bank (BCA, Mandiri, BNI, BRI, Permata)</li>
              <li>Virtual Account</li>
              <li>GoPay & OVO (e-wallet)</li>
              <li>QRIS</li>
              <li>Kartu kredit / debit Visa & Mastercard</li>
            </ul>
          </div>
        </details>

        <details class="faq-item">
          <summary class="faq-q">
            Bagaimana status pembayaran dikonfirmasi?
            <svg class="faq-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </summary>
          <div class="faq-a">
            <p>Konfirmasi pembayaran dilakukan secara <strong>otomatis server-side</strong> melalui webhook Midtrans. Begitu pembayaran berhasil, status konsultasi Anda langsung berubah menjadi aktif dan sesi chat terbuka — tanpa perlu konfirmasi manual.</p>
          </div>
        </details>

        <details class="faq-item">
          <summary class="faq-q">
            Apakah harga bisa berubah setelah saya bayar?
            <svg class="faq-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </summary>
          <div class="faq-a">
            <p><strong>Tidak.</strong> Zeta menerapkan sistem <em>price snapshot</em>: harga yang Anda bayarkan dikunci pada saat transaksi dibuat. Perubahan harga layanan di masa mendatang tidak akan mempengaruhi konsultasi yang sudah berjalan.</p>
          </div>
        </details>

        <details class="faq-item">
          <summary class="faq-q">
            Apakah ada kebijakan refund?
            <svg class="faq-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </summary>
          <div class="faq-a">
            <p>Refund dapat diajukan jika sesi konsultasi belum dimulai (status masih <em>pending</em> atau <em>belum ada respons konsultan dalam 5 hari kerja</em>). Untuk kasus lain, silakan hubungi tim kami melalui email support.</p>
          </div>
        </details>
      </div>

      <!-- ═══ LAYANAN ═══ -->
      <div class="faq-group" data-cat="services">
        <h2 class="faq-group-label">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
          Layanan
        </h2>

        <details class="faq-item">
          <summary class="faq-q">
            Apa perbedaan antara ketiga domain layanan?
            <svg class="faq-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </summary>
          <div class="faq-a">
            <ul>
              <li><strong>Network Architecture</strong> — Desain topologi jaringan, VLAN, segmentasi, routing, dan evaluasi keamanan jaringan.</li>
              <li><strong>Database Architecture</strong> — Review schema, optimasi query, strategi backup, replikasi, dan skalabilitas data.</li>
              <li><strong>Web Server & Virtualization</strong> — Setup deployment, virtualisasi, isolasi layanan, dan hardening awal server.</li>
            </ul>
            <a class="faq-a-link" href="<?= e(url('/services')) ?>">
              Lihat semua sublayanan →
            </a>
          </div>
        </details>

        <details class="faq-item">
          <summary class="faq-q">
            Bisakah saya memilih lebih dari satu domain dalam satu transaksi?
            <svg class="faq-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </summary>
          <div class="faq-a">
            <p>Saat ini setiap transaksi mencakup satu sublayanan. Jika Anda membutuhkan konsultasi di beberapa domain, Anda dapat membuat beberapa transaksi terpisah dan mengelolanya masing-masing dari dashboard.</p>
          </div>
        </details>

        <details class="faq-item">
          <summary class="faq-q">
            Apakah konsultan yang menangani bisa dipilih sendiri?
            <svg class="faq-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </summary>
          <div class="faq-a">
            <p>Konsultan di-assign oleh sistem secara otomatis berdasarkan domain sublayanan yang Anda pilih. Setiap admin hanya menerima konsultasi dari domain keahlian mereka, memastikan Anda selalu ditangani oleh spesialis yang tepat.</p>
          </div>
        </details>

        <details class="faq-item">
          <summary class="faq-q">
            Berapa lama sesi konsultasi berlangsung?
            <svg class="faq-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </summary>
          <div class="faq-a">
            <p>Durasi sesi ditentukan berdasarkan sublayanan yang dipilih. Setiap sublayanan memiliki definisi cakupan yang jelas. Konsultasi dianggap selesai ketika konsultan menandai sesi sebagai <em>closed</em> atau setelah durasi yang disepakati habis.</p>
          </div>
        </details>
      </div>

      <!-- ═══ KONSULTASI / CHAT ═══ -->
      <div class="faq-group" data-cat="chat">
        <h2 class="faq-group-label">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
          Konsultasi & Chat
        </h2>

        <details class="faq-item">
          <summary class="faq-q">
            Bagaimana cara memulai chat setelah pembayaran?
            <svg class="faq-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </summary>
          <div class="faq-a">
            <p>Setelah pembayaran dikonfirmasi oleh Midtrans, sesi chat otomatis terbuka. Anda dapat mengakses chat langsung dari:</p>
            <ul>
              <li>Dashboard pengguna → menu Konsultasi Saya</li>
              <li>Atau melalui tombol chat terapung (💬) di sudut kanan bawah halaman publik</li>
            </ul>
          </div>
        </details>

        <details class="faq-item">
          <summary class="faq-q">
            Apakah riwayat chat tersimpan?
            <svg class="faq-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </summary>
          <div class="faq-a">
            <p>Ya. Semua riwayat pesan tersimpan di database dan dapat diakses kapan saja dari halaman konsultasi Anda, bahkan setelah sesi berakhir. Chat yang sudah closed hanya bisa dibaca, tidak bisa dibalas.</p>
          </div>
        </details>

        <details class="faq-item">
          <summary class="faq-q">
            Bisakah saya melampirkan file atau gambar dalam chat?
            <svg class="faq-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </summary>
          <div class="faq-a">
            <p>Saat ini fitur chat mendukung teks. Untuk berbagi diagram, topologi, atau konfigurasi, Anda dapat menempelkan link eksternal (Google Drive, GitHub, dll) dalam pesan. Dukungan lampiran file sedang dalam roadmap pengembangan.</p>
          </div>
        </details>
      </div>

      <!-- ═══ TEKNIS ═══ -->
      <div class="faq-group" data-cat="technical">
        <h2 class="faq-group-label">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
          Teknis
        </h2>

        <details class="faq-item">
          <summary class="faq-q">
            Apakah data saya aman di Zeta?
            <svg class="faq-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </summary>
          <div class="faq-a">
            <p>Ya. Kami menerapkan beberapa lapisan keamanan:</p>
            <ul>
              <li><strong>Pembayaran</strong> — Diproses sepenuhnya oleh Midtrans. Data kartu/rekening tidak pernah menyentuh server Zeta.</li>
              <li><strong>Autentikasi</strong> — Session berbasis PHP dengan CSRF protection di setiap form yang mengubah data.</li>
              <li><strong>Middleware</strong> — Setiap endpoint dilindungi AuthMiddleware; akses admin diverifikasi AdminMiddleware.</li>
            </ul>
          </div>
        </details>

        <details class="faq-item">
          <summary class="faq-q">
            Browser apa yang didukung?
            <svg class="faq-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </summary>
          <div class="faq-a">
            <p>Zeta mendukung semua browser modern: Chrome 90+, Firefox 88+, Edge 90+, Safari 14+. Tidak direkomendasikan menggunakan Internet Explorer.</p>
          </div>
        </details>

        <details class="faq-item">
          <summary class="faq-q">
            Bagaimana sistem polling chat bekerja?
            <svg class="faq-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </summary>
          <div class="faq-a">
            <p>Saat sesi chat aktif, browser Anda secara otomatis memeriksa pesan baru setiap <strong>5 detik</strong> menggunakan long-polling ringan. Tidak diperlukan WebSocket atau koneksi persisten — halaman cukup dibiarkan terbuka.</p>
          </div>
        </details>
      </div>

      <!-- Empty state -->
      <div class="faq-no-results" id="faq-no-results" hidden>
        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <p>Tidak ada pertanyaan yang cocok dengan pencarian Anda.</p>
      </div>

    </div><!-- /.faq-list -->
  </section>

  <!-- ── CTA BOTTOM ── -->
  <section class="container faq-cta-wrap">
    <div class="faq-cta-band">
      <div class="faq-cta-glow" aria-hidden="true"></div>
      <div class="faq-cta-content">
        <div class="faq-cta-icon" aria-hidden="true">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        </div>
        <h2 class="faq-cta-title">Masih punya pertanyaan?</h2>
        <p class="faq-cta-desc">Hubungi kami langsung melalui sesi konsultasi — konsultan kami siap membantu masalah infrastruktur teknis Anda.</p>
        <div class="faq-cta-btns">
          <a class="btn-hero-primary" href="<?= e(url('/register')) ?>">
            Mulai Konsultasi
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </a>
          <a class="btn-hero-ghost" href="<?= e(url('/services')) ?>">
            Lihat Layanan
          </a>
          <a class="btn-hero-ghost" href="<?= e(url('/pricing')) ?>">
            Lihat Harga
          </a>
        </div>
      </div>
    </div>
  </section>

</main>

<script>
(function () {
  /* ── Category filter ── */
  const navItems = document.querySelectorAll('.faq-nav-item');
  const groups   = document.querySelectorAll('.faq-group');

  navItems.forEach(function (btn) {
    btn.addEventListener('click', function () {
      navItems.forEach(function (b) { b.classList.remove('is-active'); });
      btn.classList.add('is-active');

      const cat = btn.dataset.cat;
      groups.forEach(function (g) {
        g.hidden = cat !== 'all' && g.dataset.cat !== cat;
      });
      applySearch();
    });
  });

  /* ── Live search filter ── */
  const searchInput  = document.getElementById('faq-search');
  const noResults    = document.getElementById('faq-no-results');

  function applySearch() {
    const q = searchInput.value.trim().toLowerCase();
    let visibleCount = 0;

    document.querySelectorAll('.faq-item').forEach(function (item) {
      const group = item.closest('.faq-group');
      if (group && group.hidden) { item.hidden = true; return; }

      const text = item.textContent.toLowerCase();
      const match = !q || text.includes(q);
      item.hidden = !match;
      if (match) visibleCount++;
    });

    noResults.hidden = visibleCount > 0;
  }

  searchInput.addEventListener('input', applySearch);
})();
</script>

<?php require BASE_PATH . '/app/Views/layouts/public-footer.php'; ?>
