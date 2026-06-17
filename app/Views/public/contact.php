<?php
$title = 'Contact — Zeta Infrastructure Consultation';
$bodyClass = 'public-page';
require BASE_PATH . '/app/Views/layouts/public-header.php';
?>

<main class="contact-stage">

  <!-- ── PAGE HERO ── -->
  <section class="contact-hero container">
    <div class="contact-hero-inner">
      <span class="contact-badge">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
        Hubungi Kami
      </span>
      <h1 class="contact-title">Kami siap membantu<br>infrastruktur teknis Anda</h1>
      <p class="contact-subtitle">Punya pertanyaan sebelum memulai konsultasi? Atau ingin berdiskusi lebih lanjut? Tim kami tersedia untuk Anda.</p>
    </div>
  </section>

  <!-- ── CONTACT INFO STRIP ── -->
  <section class="container contact-strip">
    <div class="contact-strip-grid">

      <a class="contact-info-card" href="mailto:hello@zeta-infra.id">
        <div class="contact-info-icon contact-info-icon--blue">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
        </div>
        <div>
          <div class="contact-info-label">Email</div>
          <div class="contact-info-value">hello@zeta-infra.id</div>
          <div class="contact-info-sub">Balasan dalam 1×24 jam kerja</div>
        </div>
      </a>

      <div class="contact-info-card">
        <div class="contact-info-icon contact-info-icon--cyan">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.77 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 17z"/></svg>
        </div>
        <div>
          <div class="contact-info-label">WhatsApp Business</div>
          <div class="contact-info-value">+62 812-3456-7890</div>
          <div class="contact-info-sub">Senin–Jumat, 09.00–17.00 WIB</div>
        </div>
      </div>

      <div class="contact-info-card">
        <div class="contact-info-icon contact-info-icon--purple">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
        </div>
        <div>
          <div class="contact-info-label">Kantor</div>
          <div class="contact-info-value">Jakarta Selatan, DKI Jakarta</div>
          <div class="contact-info-sub">Jl. Sudirman No. 52, Indonesia</div>
        </div>
      </div>

      <div class="contact-info-card">
        <div class="contact-info-icon contact-info-icon--green">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div>
          <div class="contact-info-label">Jam Operasional</div>
          <div class="contact-info-value">Senin — Jumat</div>
          <div class="contact-info-sub">09.00 – 17.00 WIB</div>
        </div>
      </div>

    </div>
  </section>

  <!-- ── MAIN CONTENT: FORM + MAP ── -->
  <section class="container contact-main">

    <!-- LEFT: Contact Form -->
    <div class="contact-form-col">
      <div class="contact-form-header">
        <h2 class="contact-form-title">Kirim Pesan</h2>
        <p class="contact-form-desc">Isi formulir di bawah dan tim kami akan menghubungi Anda segera.</p>
      </div>

      <form class="contact-form" id="contact-form" novalidate>
        <div class="cf-row cf-row--2">
          <div class="cf-field">
            <label class="cf-label" for="cf-name">Nama Lengkap <span aria-hidden="true">*</span></label>
            <input class="cf-input" id="cf-name" name="name" type="text" placeholder="John Doe" required autocomplete="name">
          </div>
          <div class="cf-field">
            <label class="cf-label" for="cf-email">Email <span aria-hidden="true">*</span></label>
            <input class="cf-input" id="cf-email" name="email" type="email" placeholder="john@company.com" required autocomplete="email">
          </div>
        </div>

        <div class="cf-row cf-row--2">
          <div class="cf-field">
            <label class="cf-label" for="cf-company">Perusahaan / Organisasi</label>
            <input class="cf-input" id="cf-company" name="company" type="text" placeholder="PT. Example Tbk" autocomplete="organization">
          </div>
          <div class="cf-field">
            <label class="cf-label" for="cf-topic">Topik</label>
            <select class="cf-input cf-select" id="cf-topic" name="topic">
              <option value="">Pilih topik…</option>
              <option value="network">Network Architecture</option>
              <option value="database">Database Architecture</option>
              <option value="server">Web Server & Virtualization</option>
              <option value="pricing">Pertanyaan Harga</option>
              <option value="billing">Tagihan & Pembayaran</option>
              <option value="other">Lainnya</option>
            </select>
          </div>
        </div>

        <div class="cf-field">
          <label class="cf-label" for="cf-message">Pesan <span aria-hidden="true">*</span></label>
          <textarea class="cf-input cf-textarea" id="cf-message" name="message" rows="5" placeholder="Ceritakan masalah teknis atau pertanyaan yang ingin Anda diskusikan…" required></textarea>
          <span class="cf-counter" id="cf-counter">0 / 1500</span>
        </div>

        <!-- Honeypot anti-spam -->
        <input type="text" name="_hp" style="display:none" tabindex="-1" autocomplete="off">

        <div class="cf-notice" id="cf-notice" hidden></div>

        <button class="cf-submit" id="cf-submit" type="submit">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
          Kirim Pesan
        </button>
      </form>
    </div>

    <!-- RIGHT: Map + Social -->
    <div class="contact-map-col">
      <div class="contact-map-header">
        <h2 class="contact-form-title">Lokasi Kami</h2>
        <p class="contact-form-desc">Kunjungi kantor kami di Jakarta Selatan.</p>
      </div>

      <!-- Google Maps embed — Sudirman, Jakarta -->
      <div class="contact-map-wrap">
        <iframe
          class="contact-map-iframe"
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.2154569965513!2d106.81795057499098!3d-6.224004093762637!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e6a2c7c535%3A0x8c4e93d10e1a4f90!2sJl.%20Jend.%20Sudirman%2C%20Karet%20Semanggi%2C%20Setiabudi%2C%20South%20Jakarta%20City%2C%20Jakarta!5e0!3m2!1sen!2sid!4v1718000000000!5m2!1sen!2sid"
          width="100%"
          height="100%"
          style="border:0;"
          allowfullscreen=""
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          title="Lokasi Kantor Zeta — Jl. Sudirman, Jakarta Selatan"
        ></iframe>
        <div class="map-overlay-badge">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          <span>Jl. Sudirman, Jakarta Selatan</span>
          <a class="map-gmaps-link" href="https://goo.gl/maps/Sudirman" target="_blank" rel="noopener noreferrer">
            Buka di Maps →
          </a>
        </div>
      </div>

      <!-- Social / quick links -->
      <div class="contact-socials">
        <a class="contact-social-btn" href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.77 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 17z"/></svg>
          WhatsApp
        </a>
        <a class="contact-social-btn" href="mailto:hello@zeta-infra.id" aria-label="Email">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
          Email
        </a>
        <a class="contact-social-btn" href="https://linkedin.com" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
          LinkedIn
        </a>
        <a class="contact-social-btn" href="https://github.com" target="_blank" rel="noopener noreferrer" aria-label="GitHub">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"/></svg>
          GitHub
        </a>
      </div>
    </div>

  </section>

  <!-- ── BOTTOM CTA ── -->
  <section class="container contact-cta-wrap">
    <div class="contact-cta-band">
      <div class="contact-cta-glow" aria-hidden="true"></div>
      <div class="contact-cta-content">
        <h2 class="contact-cta-title">Lebih cepat lewat platform kami</h2>
        <p class="contact-cta-desc">Buat akun, pilih layanan, dan mulai konsultasi langsung dengan konsultan domain pilihan — tanpa perlu menunggu balasan email.</p>
        <div class="contact-cta-btns">
          <a class="btn-hero-primary" href="<?= e(url('/register')) ?>">
            Mulai Konsultasi
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </a>
          <a class="btn-hero-ghost" href="<?= e(url('/services')) ?>">Lihat Layanan</a>
          <a class="btn-hero-ghost" href="<?= e(url('/pricing')) ?>">Lihat Harga</a>
        </div>
      </div>
    </div>
  </section>

</main>

<script>
(function () {
  /* ── Character counter ── */
  const textarea = document.getElementById('cf-message');
  const counter  = document.getElementById('cf-counter');
  const MAX      = 1500;

  if (textarea && counter) {
    textarea.addEventListener('input', function () {
      const len = textarea.value.length;
      counter.textContent = len + ' / ' + MAX;
      counter.style.color = len > MAX * 0.9 ? '#f87171' : '#475569';
      if (len > MAX) textarea.value = textarea.value.slice(0, MAX);
    });
  }

  /* ── Form submit (demo: show success notice) ── */
  const form   = document.getElementById('contact-form');
  const notice = document.getElementById('cf-notice');
  const submit = document.getElementById('cf-submit');

  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();

      const name    = form.querySelector('#cf-name').value.trim();
      const email   = form.querySelector('#cf-email').value.trim();
      const message = form.querySelector('#cf-message').value.trim();

      if (!name || !email || !message) {
        showNotice('error', 'Nama, email, dan pesan wajib diisi.');
        return;
      }
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        showNotice('error', 'Format email tidak valid.');
        return;
      }

      /* Simulate sending (replace with real fetch/API call) */
      submit.disabled = true;
      submit.textContent = 'Mengirim…';

      setTimeout(function () {
        showNotice('success', '✓ Pesan berhasil dikirim! Kami akan membalas dalam 1×24 jam kerja.');
        form.reset();
        if (counter) counter.textContent = '0 / ' + MAX;
        submit.disabled = false;
        submit.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg> Kirim Pesan';
      }, 1200);
    });
  }

  function showNotice(type, msg) {
    if (!notice) return;
    notice.hidden = false;
    notice.className = 'cf-notice cf-notice--' + type;
    notice.textContent = msg;
    notice.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }
})();
</script>

<?php require BASE_PATH . '/app/Views/layouts/public-footer.php'; ?>
