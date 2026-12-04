<?php require_once __DIR__ . '/includes/paths.php'; ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#edefdf">
  <meta name="description" content="Cerita, tips, dan info seputar Tatamu Cafe &amp; Gelato Purworejo: menu, gelato, dan suasana tempat kerja.">
  <title>Blog — Tatamu Cafe &amp; Gelato</title>
  <link rel="icon" type="image/png" href="<?= tatamu_url('assets/favicon.png') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= tatamu_url('css/site.css') ?>?v=<?= (int)filemtime(__DIR__ . '/css/site.css') ?>">
  <link rel="stylesheet" href="<?= tatamu_url('css/brand-pages.css') ?>?v=<?= (int)filemtime(__DIR__ . '/css/brand-pages.css') ?>">
  <style>
    .blog-page .page-title {
      width: calc(100% - 32px);
      margin: clamp(12px, 1.5vw, 18px) auto 0;
      padding: clamp(16px, 2.4vw, 26px) clamp(24px, 6vw, 68px);
      border: 1px solid rgba(52, 43, 37, .08);
      border-radius: 24px;
      background: radial-gradient(circle at 90% 12%, rgba(216, 194, 162, .42), transparent 30%), linear-gradient(135deg, #fffdfa, #eee8de);
    }
    .blog-page .page-title .kicker {
      display: inline-flex;
      padding: 7px 12px;
      border: 1px solid rgba(52, 43, 37, .1);
      border-radius: 999px;
      background: rgba(255, 255, 255, .72);
    }
    .blog-page .page-title h1 { max-width: 13ch; margin: 8px 0 10px; font-size: clamp(32px, 4.4vw, 46px); }
    .blog-page .page-title .lead { font-size: 14px; }
    .blog-page #daftar { max-width: 1280px; padding: clamp(18px, 2.5vw, 26px) clamp(20px, 5vw, 64px) 40px; }
    .blog-page #daftar .blog-filter-bar {
      margin-bottom: 24px;
      padding: 16px 18px;
      border: 1px solid rgba(52, 43, 37, .08);
      border-radius: 16px;
      background: rgba(255, 255, 255, .72);
    }
    .blog-page .blog-filter-field { width: auto; flex: 1; min-width: 0; }
    .blog-page .tabs { flex-wrap: wrap; }
    .blog-page .blog-search { width: min(320px, 100%); }
    .blog-page #blog-filter-status { align-self: flex-end; margin-left: auto; }
    .blog-page .cards { gap: clamp(14px, 2vw, 22px); }
    .blog-page .cards [hidden] { display: none; }
    .blog-page .cards .card {
      overflow: hidden;
      padding: 8px;
      border: 1px solid rgba(52, 43, 37, .08);
      border-radius: 18px;
      box-shadow: 0 6px 20px rgba(52, 43, 37, .05);
      transition: box-shadow .25s, transform .25s;
    }
    .blog-page .cards .card:hover { transform: translateY(-4px); box-shadow: 0 16px 32px rgba(52, 43, 37, .12); }
    .blog-page .cards .card-photo { height: auto; aspect-ratio: 1.55; border-radius: 12px; }
    .blog-page .cards .card-body { padding: 18px 12px 12px; }
    .blog-page .cards .card-body h3 { font-size: clamp(19px, 2vw, 22px); }
    .blog-page .blog-empty { border: 1px solid rgba(52, 43, 37, .08); border-radius: 16px; }
    .blog-page .blog-pagination { display: flex; justify-content: center; flex-wrap: wrap; gap: 6px; margin-top: 20px; }
    .blog-page .blog-pagination[hidden] { display: none; }
    .blog-page .page-button {
      display: inline-flex;
      min-width: 38px;
      min-height: 38px;
      align-items: center;
      justify-content: center;
      padding: 0 12px;
      border: 1px solid var(--line);
      border-radius: 999px;
      background: #fff;
      color: var(--ink);
      font: inherit;
      font-size: 13px;
      cursor: pointer;
    }
    .blog-page .page-button:hover:not(:disabled),
    .blog-page .page-button[aria-current="page"] { border-color: var(--ink); background: var(--ink); color: #fff; }
    .blog-page .page-button:disabled { cursor: not-allowed; opacity: .5; }
    @media (max-width: 768px) {
      .blog-page .blog-search { width: 100%; }
    }
    @media (max-width: 650px) {
      .blog-page .page-title { width: calc(100% - 24px); padding: 18px 20px; border-radius: 18px; }
      .blog-page #daftar { padding-top: 18px; }
      .blog-page #daftar .blog-filter-bar { padding: 14px; border-radius: 14px; }
      .blog-page #blog-filter-status { align-self: flex-start; margin-left: 0; }
    }
  </style>
</head>
<body>

  <svg class="sprite" aria-hidden="true" focusable="false">
    <symbol id="i-coffee" viewBox="0 0 24 24"><path d="M10 2v2"/><path d="M14 2v2"/><path d="M16 8a1 1 0 0 1 1 1v8a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1h14a4 4 0 1 1 0 8h-1"/><path d="M6 2v2"/></symbol>
    <symbol id="i-gelato" viewBox="0 0 24 24"><path d="m7 11 4.08 10.35a1 1 0 0 0 1.84 0L17 11"/><path d="M17 7A5 5 0 0 0 7 7"/><path d="M17 7a2 2 0 0 1 0 4H7a2 2 0 0 1 0-4"/></symbol>
    <symbol id="i-laptop" viewBox="0 0 24 24"><path d="M20 16V7a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v9m16 0H4m16 0 1.28 2.55a1 1 0 0 1-.9 1.45H3.62a1 1 0 0 1-.9-1.45L4 16"/></symbol>
    <symbol id="i-pin" viewBox="0 0 24 24"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></symbol>
    <symbol id="i-calendar" viewBox="0 0 24 24"><path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/></symbol>
    <symbol id="i-down" viewBox="0 0 24 24"><path d="M12 5v14"/><path d="m19 12-7 7-7-7"/></symbol>
    <symbol id="i-clock" viewBox="0 0 24 24"><path d="M12 6v6l4 2"/><circle cx="12" cy="12" r="10"/></symbol>
    <symbol id="i-chat" viewBox="0 0 24 24"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></symbol>
    <symbol id="i-instagram" viewBox="0 0 24 24"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></symbol>
    <symbol id="i-check" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></symbol>
    <symbol id="i-arrow" viewBox="0 0 24 24"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></symbol>
    <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></symbol>
    <symbol id="i-utensils" viewBox="0 0 24 24"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/></symbol>
  </svg>

  <a class="skip" href="#isi">Lewati ke isi</a>
  <div class="page">
    <header class="subhead">
      <nav class="nav" aria-label="Navigasi utama">
        <a class="nav-logo" href="<?= tatamu_url('index.php') ?>" aria-label="TATAMU, ke beranda"><img src="<?= tatamu_url('assets/logo-tatamu-horizontal-espresso.webp') ?>" alt="TATAMU" width="170" height="46"></a>
        <ul class="nav-pill">
          <li><a href="<?= tatamu_url('index.php') ?>">Beranda</a></li>
          <li><a href="<?= tatamu_url('menu.php') ?>">Menu</a></li>
          <li><a href="<?= tatamu_url('blog.php') ?>" aria-current="page">Blog</a></li>
          <li><a href="<?= tatamu_url('index.php#kunjungi') ?>">Lokasi</a></li>
        </ul>
        <div class="nav-actions">
          <a class="cta cta-sm cta-dark" href="#" data-wa><span>Chat WhatsApp</span><span class="cta-dot"><svg class="ico"><use href="#i-chat"/></svg></span></a>
        </div>
        <button class="nav-toggle" type="button" aria-label="Buka navigasi" aria-expanded="false" aria-controls="nav-sheet"><i></i><i></i></button>
        <div class="nav-sheet" id="nav-sheet">
          <a href="<?= tatamu_url('index.php') ?>">Beranda</a>
          <a href="<?= tatamu_url('menu.php') ?>">Menu</a>
          <a href="<?= tatamu_url('blog.php') ?>" aria-current="page">Blog</a>
          <a href="<?= tatamu_url('index.php#kunjungi') ?>">Lokasi</a>
          <a href="#" data-wa class="sheet-cta">Chat WhatsApp</a>
        </div>
      </nav>
    </header>

    <main id="isi" class="blog-page">
      <section class="block inset page-title">
        <span class="kicker">Blog</span>
        <h1>Cerita dari Tatamu</h1>
        <p class="lead">Cerita dan kabar terbaru dari Tatamu.</p>
      </section>

      <section class="block-sm inset" id="daftar">
      <div class="blog-filter-bar">
        <div class="blog-filter-field">
          <span>Kategori artikel</span>
          <div class="tabs" id="blog-category-filter" role="tablist" aria-label="Kategori artikel"></div>
        </div>
        <label class="search blog-search">
          <svg class="ico" aria-hidden="true"><use href="#i-search"/></svg>
          <input type="search" id="blog-search" placeholder="Cari artikel" aria-label="Cari artikel">
        </label>
        <p id="blog-filter-status" aria-live="polite"></p>
      </div>
      <div class="cards"></div>
      <p class="blog-empty" id="blog-empty" hidden>Belum ada artikel yang diterbitkan.</p>
      <nav class="blog-pagination" id="blog-pagination" aria-label="Halaman artikel" hidden></nav>
      </section>
    </main>

    <footer class="footer">
      <div class="footer-brand">
        <a href="<?= tatamu_url('index.php') ?>" aria-label="TATAMU, ke beranda"><img src="<?= tatamu_url('assets/logo-tatamu-horizontal.webp') ?>" alt="TATAMU" width="170" height="46"></a>
        <p>Tatamu Cafe &amp; Gelato. Hangout space di Purworejo.</p>
      </div>
      <div class="footer-cols">
        <div>
          <h4>Jelajahi</h4>
          <ul>
            <li><a href="<?= tatamu_url('index.php') ?>">Beranda</a></li>
            <li><a href="<?= tatamu_url('menu.php') ?>">Menu</a></li>
            <li><a href="<?= tatamu_url('blog.php') ?>">Blog</a></li>
          </ul>
        </div>
        <div>
          <h4>Ikuti</h4>
          <a class="icon-btn soft" href="https://www.instagram.com/tatamu.cafe/" target="_blank" rel="noopener" aria-label="Instagram TATAMU"><svg class="ico"><use href="#i-instagram"/></svg></a>
        </div>
      </div>
    </footer>
    <p class="copyright">© 2026 TATAMU Cafe &amp; Gelato, Purworejo.</p>
  </div>

  <script src="<?= tatamu_url('api/supabase-config.php') ?>"></script>
  <script src="<?= tatamu_url('js/site/tatamu-data.js') ?>"></script>
  <script src="<?= tatamu_url('js/site/script.js') ?>"></script>
  <script src="<?= tatamu_url('js/site/blog.js') ?>?v=<?= (int)filemtime(__DIR__ . '/js/site/blog.js') ?>"></script>
</body>
</html>
