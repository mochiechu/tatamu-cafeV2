(async function () {
  const content = document.getElementById('article-content');
  if (!content) return;

  const params = new URLSearchParams(location.search);
  if (params.get('preview') === '1') {
    showPreview();
    return;
  }

  const slug = params.get('slug') || '';
  if (!/^[a-z0-9]+(?:-[a-z0-9]+)*$/.test(slug)) {
    showNotFound();
    return;
  }

  if (window.tatamuFetch) {
    try {
      const rows = await tatamuFetch('posts?select=*&slug=eq.' + encodeURIComponent(slug) + '&terbit=eq.true&limit=1');
      if (rows.length) {
        renderPost(rows[0]);
        return;
      }
    } catch (error) {
      content.innerHTML = '<h1>Artikel belum dapat dimuat</h1><p class="lead">Silakan coba lagi nanti.</p>';
      document.title = 'Artikel belum dapat dimuat — Tatamu Cafe & Gelato';
      return;
    }
  }

  showNotFound();

  function showPreview() {
    if (!window.opener || window.opener === window) {
      content.innerHTML = '<h1>Pratinjau tidak tersedia</h1><p class="lead">Buka pratinjau melalui editor artikel di admin.</p>';
      document.title = 'Pratinjau tidak tersedia — Tatamu Cafe & Gelato';
      return;
    }

    content.innerHTML = '<p class="lead">Menunggu pratinjau dari editor…</p>';
    document.title = 'Pratinjau artikel — Tatamu Cafe & Gelato';
    const notice = document.createElement('p');
    notice.className = 'article-preview-notice';
    notice.textContent = 'Pratinjau memakai perubahan terbaru dari editor. Simpan artikel untuk menerapkannya di situs.';
    content.before(notice);

    const announceReady = () => {
      if (!window.opener.closed) {
        window.opener.postMessage({ type: 'tatamu-article-preview-ready' }, location.origin);
      }
    };
    const readyTimer = window.setInterval(announceReady, 250);
    const timeout = window.setTimeout(() => {
      window.clearInterval(readyTimer);
      window.removeEventListener('message', receivePreview);
      content.innerHTML = '<h1>Pratinjau tidak diterima</h1><p class="lead">Tutup tab ini dan buka kembali pratinjau dari admin.</p>';
    }, 30000);
    function receivePreview(event) {
      if (event.origin !== location.origin || event.source !== window.opener
        || event.data?.type !== 'tatamu-article-preview') return;
      const post = event.data.post;
      if (!post || typeof post.judul !== 'string' || typeof post.isi !== 'string') return;
      window.clearInterval(readyTimer);
      window.clearTimeout(timeout);
      window.removeEventListener('message', receivePreview);
      renderPost(post);
    }
    window.addEventListener('message', receivePreview);
    announceReady();
  }

  function renderPost(post) {
    content.innerHTML = window.tatamuRenderPost(post);
    prependCover(post.foto || '', post.judul || 'Foto artikel');
    updateMetadata(post.judul || '');
  }

  function prependCover(source, title) {
    if (!source) return;
    try {
      const imageUrl = new URL(source, location.href);
      if (imageUrl.protocol !== 'https:' && imageUrl.protocol !== 'http:') return;
      const image = document.createElement('img');
      image.className = 'article-cover';
      image.src = imageUrl.href;
      image.alt = title || 'Foto artikel';
      image.loading = 'eager';
      image.addEventListener('error', () => image.remove(), { once: true });
      content.prepend(image);
    } catch (error) {
      console.error('Foto artikel memiliki URL yang tidak valid.', error);
    }
  }

  function updateMetadata(title) {
    if (title) document.title = title + ' — Tatamu Cafe & Gelato';
    const description = content.querySelector('.lead')?.textContent.trim();
    if (description) document.querySelector('meta[name="description"]')?.setAttribute('content', description);
  }

  function showNotFound() {
    content.innerHTML = '<h1>Artikel tidak ditemukan</h1><p class="lead">Artikel ini tidak tersedia atau belum diterbitkan.</p><a class="cta cta-dark" href="blog.php">Kembali ke blog</a>';
    document.title = 'Artikel tidak ditemukan — Tatamu Cafe & Gelato';
  }
})();
