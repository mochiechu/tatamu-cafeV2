<?php require_once __DIR__ . '/includes/paths.php'; ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#edefdf">
  <meta name="description" content="Baca artikel Tatamu Cafe &amp; Gelato Purworejo.">
  <title>Artikel — Tatamu Cafe &amp; Gelato</title>
  <link rel="icon" type="image/png" href="<?= tatamu_url('assets/favicon.png') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= tatamu_url('css/site.css') ?>?v=<?= (int)filemtime(__DIR__ . '/css/site.css') ?>">
  <link rel="stylesheet" href="<?= tatamu_url('css/brand-pages.css') ?>?v=<?= (int)filemtime(__DIR__ . '/css/brand-pages.css') ?>">
  <style>
    .article-page .page-title { max-width: 1000px; padding: clamp(32px, 5vw, 56px) clamp(20px, 5vw, 56px) 80px; }
    .article-page .article-back {
      display: inline-flex;
      align-items: center;
      margin-bottom: 20px;
      padding: 9px 14px;
      border: 1px solid rgba(52, 43, 37, .1);
      border-radius: 999px;
      background: rgba(255, 255, 255, .72);
      font-size: 13px;
      transition: background .2s, transform .2s;
    }
    .article-page .article-back:hover { background: #fff; transform: translateX(-2px); }
    .article-page #article-content {
      max-width: 880px;
      margin: 0 auto;
      padding: clamp(24px, 5vw, 56px);
      border: 1px solid rgba(52, 43, 37, .07);
      border-radius: 22px;
      box-shadow: 0 12px 36px rgba(52, 43, 37, .06);
    }
    .article-page .article-cover { max-height: 460px; aspect-ratio: 16 / 9; margin-bottom: 36px; border-radius: 16px; }
    .article-page .post { max-width: 68ch; margin: 0 auto; }
    .article-page .post .kicker {
      width: fit-content;
      margin-bottom: 16px;
      padding: 6px 12px;
      border-radius: 999px;
      background: #f3efe8;
      color: #806c55;
      font-size: 11px;
      letter-spacing: .08em;
    }
    .article-page .post h2 { margin-bottom: 28px; font-size: clamp(30px, 4.5vw, 44px); line-height: 1.18; }
    .article-page .post h3 { margin: 36px 0 14px; font-size: clamp(21px, 3vw, 27px); line-height: 1.3; }
    .article-page .post p { color: #5f554c; font-size: 17px; line-height: 1.9; }
    .article-page .post p + p { margin-top: 18px; }
    .article-page .post .lead { color: var(--ink); font-size: 19px; line-height: 1.75; }
    .article-page .post-list { gap: 12px; margin-top: 18px; font-size: 16px; line-height: 1.8; }
    .article-page .post-note { padding: 18px 20px; border-left: 3px solid var(--pistachio); border-radius: 0 12px 12px 0; background: #f6f7ef; }
    @media (max-width: 600px) {
      .article-page .page-title { padding: 28px 12px 56px; }
      .article-page #article-content { padding: 22px 18px; border-radius: 16px; }
      .article-page .article-cover { margin-bottom: 26px; border-radius: 12px; }
      .article-page .post h2 { margin-bottom: 22px; }
      .article-page .post p { font-size: 16px; line-height: 1.85; }
    }
  </style>
</head>
<body>
  <svg class="sprite" aria-hidden="true" focusable="false">
    <symbol id="i-chat" viewBox="0 0 24 24"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></symbol>
    <symbol id="i-instagram" viewBox="0 0 24 24"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></symbol>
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

    <main id="isi" class="article-page">
      <section class="block inset page-title">
        <a class="article-back" href="<?= tatamu_url('blog.php') ?>">← Kembali ke semua artikel</a>
        <div id="article-content" aria-live="polite">
          <p class="lead">Memuat artikel…</p>
        </div>
      </section>
    </main>

    <footer class="footer">
      <div class="footer-brand">
        <a href="<?= tatamu_url('index.php') ?>" aria-label="TATAMU, ke beranda"><img src="<?= tatamu_url('assets/logo-tatamu-horizontal.webp') ?>" alt="TATAMU" width="170" height="46"></a>
        <p>Tatamu Cafe &amp; Gelato. Hangout space di Purworejo.</p>
      </div>
      <div class="footer-cols">
        <div><h4>Jelajahi</h4><ul><li><a href="<?= tatamu_url('index.php') ?>">Beranda</a></li><li><a href="<?= tatamu_url('menu.php') ?>">Menu</a></li><li><a href="<?= tatamu_url('blog.php') ?>">Blog</a></li></ul></div>
        <div><h4>Ikuti</h4><a class="icon-btn soft" href="https://www.instagram.com/tatamu.cafe/" target="_blank" rel="noopener" aria-label="Instagram TATAMU"><svg class="ico"><use href="#i-instagram"/></svg></a></div>
      </div>
    </footer>
    <p class="copyright">© 2026 TATAMU Cafe &amp; Gelato, Purworejo.</p>
  </div>
  <script src="<?= tatamu_url('api/supabase-config.php') ?>"></script>
  <script src="<?= tatamu_url('js/site/tatamu-data.js') ?>"></script>
  <script src="<?= tatamu_url('js/site/script.js') ?>"></script>
  <script src="<?= tatamu_url('js/site/article.js') ?>?v=<?= (int)filemtime(__DIR__ . '/js/site/article.js') ?>"></script>
</body>
</html>
