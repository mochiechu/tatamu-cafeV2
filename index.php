<?php require_once __DIR__ . '/includes/paths.php'; ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f7f3ec">
  <meta name="description" content="Tatamu Cafe &amp; Gelato di Purworejo: gelato homemade, kopi, makanan, dan ruang kerja dalam satu atap.">
  <title>Tatamu Cafe &amp; Gelato — Hangout Space di Purworejo</title>
  <link rel="icon" type="image/png" href="<?= tatamu_url('assets/favicon.png') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= tatamu_url('css/home.css') ?>">
</head>
<body>
  <header class="site-header">
    <a class="brand" href="#home" aria-label="Tatamu, ke beranda">
      <img src="<?= tatamu_url('assets/logo-tatamu-horizontal-espresso.webp') ?>" alt="Tatamu Cafe &amp; Gelato">
    </a>

    <button class="menu-toggle" id="menuToggle" type="button" aria-label="Buka navigasi" aria-expanded="false" aria-controls="nav">
      ☰
    </button>

    <nav class="nav" id="nav" aria-label="Navigasi utama">
      <a href="#about">Tentang</a>
      <a href="<?= tatamu_url('menu.php') ?>">Menu</a>
      <a href="<?= tatamu_url('blog.php') ?>">Blog</a>
      <a href="#kunjungi">Lokasi</a>
    </nav>

    <a class="header-cta" href="#" data-wa>Chat WhatsApp <span>↗</span></a>
  </header>

  <main>
    <section class="hero" id="home">
      <div class="hero-copy">
        <p class="eyebrow"><span></span> CAFE · GELATO · WORKSPACE</p>
        <h1>Mampir sebentar,<br>betah <em>lama-lama.</em></h1>
        <p class="hero-description">
          Tatamu Cafe &amp; Gelato di Purworejo: gelato homemade, kopi,
          makanan, dan ruang kerja dalam satu atap. Pilih duduk di indoor
          ber-AC atau outdoor.
        </p>
        <div class="hero-actions">
          <a class="button button-dark" href="<?= tatamu_url('menu.php') ?>">Lihat Menu <span>↗</span></a>
          <a class="text-link" href="#about">Cerita kami <span>→</span></a>
        </div>
        <div class="hero-note">
          <span class="note-icon">✳</span>
          <span>GELATO HOMEMADE · KOPI · WORKSPACE</span>
        </div>
      </div>

      <div class="hero-visual">
        <img data-photo fetchpriority="high" src="<?= tatamu_url('assets/tatamu-background.webp') ?>" alt="Suasana Tatamu Cafe &amp; Gelato">
        <div class="floating-card">
          <span class="sparkle">✳</span>
          <div><strong>Tempat untuk</strong><br><em>duduk lebih lama</em></div>
        </div>
        <div class="vertical-label">TATAMU CAFE &amp; GELATO · PURWOREJO</div>
      </div>
    </section>

    <section class="intro-strip" aria-label="Tentang Tatamu">
      <span>GELATO HOMEMADE</span><span class="strip-flower">✳</span>
      <span>RUANG KERJA NYAMAN</span><span class="strip-flower">✳</span>
      <span>BUKA SETIAP HARI</span>
    </section>

    <section class="about section" id="about">
      <div class="section-kicker">01 — CERITA KAMI</div>
      <div class="about-grid">
        <div class="about-images">
          <img class="about-main" data-photo loading="lazy" src="<?= tatamu_url('assets/tatamu-gelato2.webp') ?>" alt="Gelato Tatamu">
          <img class="about-small" data-photo loading="lazy" src="<?= tatamu_url('assets/tatamu-minuman.webp') ?>" alt="Minuman Tatamu">
          <span class="round-stamp">CAFE<br>GELATO<br>WORKSPACE ✳</span>
        </div>
        <div class="about-copy">
          <p class="eyebrow">LEBIH DARI SEKADAR CAFE</p>
          <h2>Tempat yang enak<br>untuk <em>duduk lama.</em></h2>
          <p class="lead">
            Tatamu dibuka di Purworejo sejak 7 Januari 2024 sebagai hangout
            space: ada gelato, kopi, makanan, dan meja yang nyaman untuk
            bekerja atau ngobrol.
          </p>
          <p>
            Datang sendiri, bareng teman, atau bawa laptop. Lokasinya dekat
            alun-alun dan kampus, jadi gampang dijangkau. Kami menyebut para
            pengunjung setia sebagai Tamunian. Yuk jadi salah satunya.
          </p>
          <a class="text-link" href="#kunjungi">Temukan Tatamu <span>→</span></a>
        </div>
      </div>
    </section>

    <section class="menu-section section" id="menu">
      <div class="section-kicker">02 — MENU PILIHAN</div>
      <div class="section-heading">
        <div>
          <p class="eyebrow">DIBUAT UNTUK DINIKMATI</p>
          <h2>Menu <em>Tatamu.</em></h2>
        </div>
        <p>Gelato homemade, minuman, dan makanan.<br>Kisaran Rp25–50 ribu per orang.</p>
      </div>
      <div class="menu-filters" id="menuFilters" aria-label="Filter kategori menu">
        <button class="filter active" type="button" data-category="all">Semua</button>
      </div>
      <div class="menu-grid" id="menuGrid" aria-live="polite"></div>
      <p class="menu-status" id="menuStatus">Memuat menu pilihan...</p>
      <a class="text-link" href="<?= tatamu_url('menu.php') ?>">Lihat menu lengkap <span>→</span></a>
    </section>

    <section class="quote-band">
      <span class="quote-mark">“</span>
      <p>Gelato, kopi, makanan,<br>dan tempat untuk <em>menetap sejenak.</em></p>
      <span class="quote-sub">HANGOUT SPACE DI PURWOREJO</span>
    </section>

    <section class="gallery section" id="kenapa">
      <div class="section-kicker">03 — KENAPA MAMPIR</div>
      <div class="section-heading">
        <div>
          <p class="eyebrow">BUKAN CUMA TEMPAT NGOPI</p>
          <h2>Nyaman untuk<br><em>berlama-lama.</em></h2>
        </div>
        <p>Tatamu dibuat sebagai tempat yang enak<br>untuk ditinggali lebih lama.</p>
      </div>
      <div class="why-grid">
        <article class="why-card">
          <span class="note-icon">✳</span>
          <h3>Indoor atau outdoor</h3>
          <p>Pilih ruang sejuk ber-AC yang tenang, atau area terbuka yang lebih santai.</p>
        </article>
        <article class="why-card">
          <span class="note-icon">✳</span>
          <h3>Gelato homemade</h3>
          <p>Dibuat sendiri dan jadi salah satu alasan pengunjung datang kembali.</p>
        </article>
        <article class="why-card">
          <span class="note-icon">✳</span>
          <h3>Cocok untuk work from cafe</h3>
          <p>Ruang yang luas untuk belajar, bekerja, atau diskusi santai.</p>
        </article>
      </div>
    </section>

    <section class="blog-section section" id="blog">
      <div class="section-kicker">04 — CERITA &amp; KABAR</div>
      <div class="section-heading">
        <div>
          <p class="eyebrow">DARI TATAMU</p>
          <h2>Dari blog <em>kami.</em></h2>
        </div>
        <p>Cerita, tips, dan info terbaru<br>seputar Tatamu.</p>
      </div>
      <div class="teaser"></div>
      <p class="blog-teaser-empty" id="blog-teaser-empty">Belum ada artikel yang diterbitkan.</p>
      <a class="text-link" href="<?= tatamu_url('blog.php') ?>">Lihat semua artikel <span>→</span></a>
    </section>

    <section class="contact-section section" id="kunjungi">
      <div class="section-kicker">05 — KUNJUNGI KAMI</div>
      <div class="contact-grid">
        <div>
          <p class="eyebrow">KAMI MENUNGGU KEDATANGANMU</p>
          <h2>Sampai jumpa<br>di <em>Tatamu.</em></h2>
          <p class="contact-lead">Buka setiap hari. Langsung datang, atau tanya dulu lewat WhatsApp.</p>
          <div class="contact-details">
            <div>
              <span>ALAMAT</span>
              <p>Jl. Kemuning, Kepatihan,<br>Kec. Purworejo, Jawa Tengah 54151</p>
            </div>
            <div>
              <span>JAM BUKA</span>
              <p>Setiap hari, 10.00–23.00 WIB</p>
              <p class="status" id="open-status" data-state="open"><i></i><span>Buka sekarang</span></p>
            </div>
            <div>
              <span>KISARAN HARGA</span>
              <p>Rp25–50 ribu per orang</p>
            </div>
            <div>
              <span>WHATSAPP</span>
              <p>0821-3750-5030</p>
            </div>
          </div>
          <div class="contact-actions">
            <a class="button button-dark" href="https://maps.app.goo.gl/Vu6qVxcz3rU4at5N7" target="_blank" rel="noopener">Petunjuk arah ↗</a>
            <a class="button button-outline" href="#" data-wa>Chat WhatsApp ↗</a>
          </div>
          <p class="contact-instagram"><a href="https://www.instagram.com/tatamu.cafe/" target="_blank" rel="noopener">@tatamu.cafe di Instagram ↗</a></p>
        </div>
        <div class="contact-card map-card">
          <div class="contact-card-top"><span>TEMUKAN KAMI DI PURWOREJO</span><span>✳</span></div>
          <h3>Datang <em>berkunjung.</em></h3>
          <iframe
            src="https://www.google.com/maps?q=Jl.%20Kemuning%2C%20Kepatihan%2C%20Purworejo%2C%20Jawa%20Tengah%2054151&output=embed"
            width="100%" height="350" style="border:0;display:block;border-radius:4px"
            allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"
            title="Lokasi Tatamu Cafe &amp; Gelato"></iframe>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer">
    <a class="brand footer-brand" href="#home">
      <img src="<?= tatamu_url('assets/logo-tatamu-horizontal.webp') ?>" alt="Tatamu Cafe &amp; Gelato">
    </a>
    <p>Tatamu Cafe &amp; Gelato. Hangout space di Purworejo.</p>
    <div>
      <a href="#about">Tentang</a>
      <a href="<?= tatamu_url('menu.php') ?>">Menu</a>
      <a href="<?= tatamu_url('blog.php') ?>">Blog</a>
      <a href="#kunjungi">Lokasi</a>
      <a href="https://www.instagram.com/tatamu.cafe/" target="_blank" rel="noopener">Instagram</a>
    </div>
    <small>© <span id="year"></span> Tatamu Cafe &amp; Gelato, Purworejo.</small>
  </footer>

  <script src="<?= tatamu_url('api/supabase-config.php') ?>"></script>
  <script src="<?= tatamu_url('js/site/tatamu-data.js') ?>"></script>
  <script src="<?= tatamu_url('js/site/script.js') ?>"></script>
  <script src="<?= tatamu_url('js/site/blog.js') ?>?v=<?= (int)filemtime(__DIR__ . '/js/site/blog.js') ?>"></script>
  <script src="<?= tatamu_url('js/site/home.js') ?>?v=<?= (int)filemtime(__DIR__ . '/js/site/home.js') ?>"></script>
</body>
</html>
