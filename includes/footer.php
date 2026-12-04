<footer class="footer">
  <div class="footer-inner">
    <div class="footer-brand">
      <a href="<?= tatamu_url('index.php') ?>" aria-label="Tatamu, ke beranda">
        <img src="<?= tatamu_url('assets/logo-tatamu-horizontal.webp') ?>" alt="Tatamu Cafe &amp; Gelato" width="180" height="49">
      </a>
      <p>Tatamu Cafe &amp; Gelato. Hangout space di Purworejo.</p>
    </div>
    <nav class="footer-nav" aria-label="Navigasi footer">
      <div class="footer-group">
        <h2>Jelajahi</h2>
        <ul>
          <li><a href="<?= tatamu_url('index.php') ?>">Beranda</a></li>
          <li><a href="<?= tatamu_url('index.php#about') ?>">Tentang</a></li>
          <li><a href="<?= tatamu_url('menu.php') ?>">Menu</a></li>
          <li><a href="<?= tatamu_url('blog.php') ?>">Blog</a></li>
          <li><a href="<?= tatamu_url('index.php#kunjungi') ?>">Lokasi</a></li>
        </ul>
      </div>
      <div class="footer-group">
        <h2>Ikuti kami</h2>
        <ul>
          <li><a href="https://www.instagram.com/tatamu.cafe/" target="_blank" rel="noopener">Instagram ↗</a></li>
        </ul>
      </div>
    </nav>
  </div>
  <div class="footer-bottom">
    <p class="copyright">© <?= date('Y') ?> Tatamu Cafe &amp; Gelato, Purworejo.</p>
  </div>
</footer>
