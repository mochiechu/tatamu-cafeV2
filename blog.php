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
    .site-header {
      position: sticky;
      top: 0;
      z-index: 20;
      display: flex;
      align-items: center;
      justify-content: space-between;
      height: 84px;
      padding: 0 7%;
      border-bottom: 1px solid rgba(212, 200, 184, .65);
      background: rgba(247, 243, 236, .96);
      backdrop-filter: blur(14px);
    }
    .site-header .brand { display: flex; flex: none; align-items: center; }
    .site-header .brand img { display: block; width: 130px; height: 60px; object-fit: contain; }
    .site-header .nav {
      position: static;
      z-index: auto;
      display: flex;
      align-items: center;
      justify-content: flex-start;
      gap: clamp(18px, 2.4vw, 34px);
      padding: 0;
    }
    .site-header .nav a { font-size: 12px; font-weight: 600; transition: color .2s; }
    .site-header .nav a:hover,
    .site-header .nav a[aria-current="page"] { color: #89674e; }
    .site-header .header-cta {
      border-bottom: 1px solid var(--ink);
      padding: 8px 0;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: .3px;
    }
    .site-header .header-cta span { margin-left: 12px; }
    .site-header .menu-toggle { display: none; border: 0; background: transparent; color: var(--ink); font-size: 24px; cursor: pointer; }
    .blog-page .page-title {
      width: calc(100% - 32px);
      margin: clamp(28px, 5vw, 56px) auto 0;
      padding: clamp(36px, 6vw, 68px) clamp(24px, 7vw, 80px);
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
    .blog-page .page-title h1 { max-width: 13ch; margin: 14px 0 16px; font-size: clamp(40px, 6vw, 64px); }
    .blog-page .page-title .lead { font-size: 15px; }
    .blog-page #daftar { padding-top: clamp(28px, 4vw, 44px); }
    .blog-page #daftar .blog-filter-bar {
      margin-bottom: 24px;
      padding: 16px 18px;
      border: 1px solid rgba(52, 43, 37, .08);
      border-radius: 16px;
      background: rgba(255, 255, 255, .72);
    }
    .blog-page .blog-filter-field { width: auto; flex: 1; min-width: 0; }
    .blog-page .category-chips { display: flex; flex-wrap: wrap; gap: 8px; }
    .blog-page .category-chip {
      min-height: 38px;
      padding: 8px 14px;
      border: 1px solid rgba(52, 43, 37, .14);
      border-radius: 999px;
      background: #fff;
      color: var(--muted);
      font: inherit;
      font-size: 13px;
      cursor: pointer;
      transition: background .2s, color .2s, border-color .2s;
    }
    .blog-page .category-chip:hover { border-color: var(--ink); color: var(--ink); }
    .blog-page .category-chip[aria-pressed="true"] { border-color: var(--ink); background: var(--ink); color: #fff; }
    .blog-page #blog-filter-status { align-self: flex-end; margin-left: auto; }
    .blog-page .cards { gap: clamp(16px, 2.4vw, 28px); }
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
    @media (max-width: 900px) {
      .site-header { padding-inline: 5%; }
    }
    @media (max-width: 650px) {
      .site-header { height: 72px; padding-inline: 5%; }
      .site-header .menu-toggle { display: block; order: 3; }
      .site-header .header-cta { display: none; }
      .site-header .nav {
        position: absolute;
        top: 72px;
        left: 0;
        right: 0;
        display: none;
        flex-direction: column;
        align-items: flex-start;
        gap: 18px;
        padding: 22px 7%;
        border-bottom: 1px solid var(--line);
        background: var(--bg);
      }
      .site-header .nav.open { display: flex; }
      .site-header .nav a { font-size: 14px; }
      .blog-page .page-title { width: calc(100% - 24px); padding: 34px 24px; border-radius: 18px; }
      .blog-page #daftar { padding-top: 24px; }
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
    <header class="site-header">
      <a class="brand" href="<?= tatamu_url('index.php') ?>" aria-label="Tatamu, ke beranda">
        <img src="<?= tatamu_url('assets/logo-tatamu-horizontal-espresso.webp') ?>" alt="Tatamu Cafe &amp; Gelato">
      </a>
      <button class="menu-toggle" id="menuToggle" type="button" aria-label="Buka navigasi" aria-expanded="false" aria-controls="nav">☰</button>
      <nav class="nav" id="nav" aria-label="Navigasi utama">
        <a href="<?= tatamu_url('index.php#about') ?>">Tentang</a>
        <a href="<?= tatamu_url('menu.php') ?>">Menu</a>
        <a href="<?= tatamu_url('blog.php') ?>" aria-current="page">Blog</a>
        <a href="<?= tatamu_url('index.php#kunjungi') ?>">Lokasi</a>
      </nav>
      <a class="header-cta" href="#" data-wa>Chat WhatsApp <span>↗</span></a>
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
          <div class="category-chips" id="blog-category-filter" role="group" aria-label="Filter artikel berdasarkan kategori">
            <button class="category-chip" type="button" data-category-filter="" aria-pressed="true">Semua</button>
          </div>
        </div>
        <p id="blog-filter-status" aria-live="polite"></p>
      </div>
      <div class="cards"></div>
      <p class="blog-empty" id="blog-empty" hidden>Belum ada artikel yang diterbitkan.</p>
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
