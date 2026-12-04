// Public articles are managed from the admin panel.
(function () {
  const box = document.querySelector('#daftar .cards');
  const teaser = document.querySelector('#blog .teaser');
  if (!box && !teaser) return;
  const categoryFilter = document.getElementById('blog-category-filter');
  const searchInput = document.getElementById('blog-search');
  const pagination = document.getElementById('blog-pagination');
  const PAGE_SIZE = 6;
  let selectedCategory = '';
  let currentPage = 1;
  const filterStatus = document.getElementById('blog-filter-status');
  const emptyMessage = document.getElementById('blog-empty');
  const teaserEmpty = document.getElementById('blog-teaser-empty');
  const PH = ['ph-pistachio', 'ph-berry', 'ph-latte'];
  const esc = window.tatamuEsc;

  function categoryOf(card) {
    return (card.dataset.category || card.querySelector('.tag')?.textContent || '').trim();
  }

  function applyFilters() {
    if (!categoryFilter || !box) return;
    const cards = [...box.querySelectorAll('[data-post]')];
    const selected = selectedCategory.toLocaleLowerCase();
    const query = searchInput ? searchInput.value.trim().toLocaleLowerCase() : '';
    const matchingCards = [];
    const hiddenCards = [];
    cards.forEach(card => {
      const matchesCategory = !selected || categoryOf(card).toLocaleLowerCase() === selected;
      const matchesSearch = !query || (card.dataset.search || card.textContent).toLocaleLowerCase().includes(query);
      (matchesCategory && matchesSearch ? matchingCards : hiddenCards).push(card);
    });
    const visible = matchingCards.length;
    const pageCount = Math.max(1, Math.ceil(visible / PAGE_SIZE));
    currentPage = Math.min(currentPage, pageCount);
    const firstItem = (currentPage - 1) * PAGE_SIZE;
    matchingCards.forEach((card, index) => {
      card.hidden = index < firstItem || index >= firstItem + PAGE_SIZE;
    });
    hiddenCards.forEach(card => { card.hidden = true; });
    categoryFilter.querySelectorAll('[role="tab"]').forEach(button => {
      const active = button.dataset.categoryFilter.toLocaleLowerCase() === selected;
      button.classList.toggle('is-active', active);
      button.setAttribute('aria-selected', String(active));
    });
    if (filterStatus) {
      const lastItem = Math.min(firstItem + PAGE_SIZE, visible);
      filterStatus.textContent = visible
        ? 'Menampilkan ' + (firstItem + 1) + '–' + lastItem + ' dari ' + visible + ' artikel'
        : '0 artikel';
    }
    if (emptyMessage) {
      emptyMessage.hidden = visible > 0;
      if (!visible) emptyMessage.textContent = cards.length
        ? 'Tidak ada artikel yang cocok. Coba kata kunci atau kategori lain.'
        : 'Belum ada artikel yang diterbitkan.';
    }
    renderPagination(pageCount);
  }

  function renderPagination(pageCount) {
    if (!pagination) return;
    pagination.hidden = pageCount <= 1;
    if (pagination.hidden) {
      pagination.innerHTML = '';
      return;
    }
    const startPage = Math.max(1, Math.min(currentPage - 2, pageCount - 4));
    const endPage = Math.min(pageCount, startPage + 4);
    const pageButtons = [];
    for (let page = startPage; page <= endPage; page++) {
      const current = page === currentPage;
      pageButtons.push(`<button class="page-button" type="button" data-page="${page}" aria-label="Halaman ${page}"${current ? ' aria-current="page"' : ''}>${page}</button>`);
    }
    pagination.innerHTML = `<button class="page-button" type="button" data-page="${currentPage - 1}" aria-label="Halaman sebelumnya"${currentPage === 1 ? ' disabled' : ''}>‹</button>` +
      pageButtons.join('') +
      `<button class="page-button" type="button" data-page="${currentPage + 1}" aria-label="Halaman berikutnya"${currentPage === pageCount ? ' disabled' : ''}>›</button>`;
  }

  function updateCategories() {
    if (!categoryFilter || !box) return;
    const categories = [...new Set([...box.querySelectorAll('[data-post]')]
      .map(categoryOf).filter(Boolean))].sort((a, b) => a.localeCompare(b, 'id'));
    if (!categories.some(category => category.toLocaleLowerCase() === selectedCategory.toLocaleLowerCase())) {
      selectedCategory = '';
    }
    categoryFilter.innerHTML = [{ label: 'Semua', value: '' }, ...categories.map(category => ({ label: category, value: category }))]
      .map(category => `<button class="tab${category.value.toLocaleLowerCase() === selectedCategory.toLocaleLowerCase() ? ' is-active' : ''}" type="button" role="tab" data-category-filter="${esc(category.value)}" aria-selected="${category.value.toLocaleLowerCase() === selectedCategory.toLocaleLowerCase()}">${esc(category.label)}</button>`)
      .join('');
    applyFilters();
  }

  if (categoryFilter) {
    categoryFilter.addEventListener('click', event => {
      const button = event.target.closest('[role="tab"]');
      if (!button || !categoryFilter.contains(button)) return;
      selectedCategory = button.dataset.categoryFilter || '';
      currentPage = 1;
      applyFilters();
    });
  }
  if (searchInput) {
    searchInput.addEventListener('input', () => {
      currentPage = 1;
      applyFilters();
    });
  }
  if (pagination) {
    pagination.addEventListener('click', event => {
      const button = event.target.closest('[data-page]');
      if (!button || button.disabled) return;
      currentPage = Number(button.dataset.page);
      applyFilters();
      document.getElementById('daftar')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  }
  updateCategories();
  if (!window.tatamuFetch) return;

  tatamuFetch('posts?select=*&terbit=eq.true&order=created_at.desc').then(rows => {
    if (box) box.innerHTML = rows.map((p, i) => `
      <a class="card post-card" href="artikel.php?slug=${encodeURIComponent(p.slug)}" data-post="post-${esc(p.slug)}" data-category="${esc(p.kategori || '')}" data-search="${esc([p.judul, p.ringkasan, p.kategori].filter(Boolean).join(' '))}">
        <div class="card-photo ${PH[i % 3]}">
          ${p.foto ? `<img class="photo" data-photo loading="lazy" alt="${esc(p.judul)}" src="${esc(p.foto)}" onerror="this.classList.add('is-broken')">` : ''}
          ${p.kategori ? `<span class="tag">${esc(p.kategori)}</span>` : ''}
        </div>
        <div class="card-body">
          <h3>${esc(p.judul)}</h3>
          ${p.ringkasan ? `<p>${esc(p.ringkasan)}</p>` : ''}
          <div class="card-foot"><span>${p.menit_baca ? esc(p.menit_baca) + ' menit baca' : 'Artikel'}</span><span class="read">Baca artikel</span></div>
        </div>
      </a>`).join('');

    if (teaser) teaser.innerHTML = rows.slice(0, 3).map((post, index) => `
      <a class="teaser-item" href="artikel.php?slug=${encodeURIComponent(post.slug)}">
        <span class="teaser-thumb ${PH[index % PH.length]}">
          ${post.foto ? `<img class="photo" loading="lazy" alt="" src="${esc(post.foto)}">` : ''}
        </span>
        <span class="teaser-text"><small>${esc(post.kategori || 'Blog')}</small><b>${esc(post.judul)}</b></span>
        <svg class="ico"><use href="#i-arrow"/></svg>
      </a>`).join('');
    if (teaserEmpty) teaserEmpty.hidden = rows.length > 0;
    updateCategories();
  }).catch(() => {
    if (filterStatus) filterStatus.textContent = 'Artikel belum dapat dimuat. Silakan coba lagi nanti.';
    if (emptyMessage) {
      emptyMessage.hidden = false;
      emptyMessage.textContent = 'Artikel belum dapat dimuat. Silakan coba lagi nanti.';
    }
    if (teaserEmpty) teaserEmpty.textContent = 'Artikel belum dapat dimuat. Silakan coba lagi nanti.';
  });
})();
