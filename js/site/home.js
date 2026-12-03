(function () {
  const year = document.getElementById('year');
  if (year) year.textContent = new Date().getFullYear();

  const grid = document.getElementById('menuGrid');
  const filters = document.getElementById('menuFilters');
  const status = document.getElementById('menuStatus');
  if (!grid || !filters || !status) return;

  let items = [];
  let activeCategory = 'all';

  function formatPrice(item) {
    const format = value => 'Rp ' + Number(value).toLocaleString('id-ID');
    const regular = Number(item.harga) || 0;
    const ice = Number(item.harga_ice) || 0;
    if (regular && ice) return 'Hot ' + format(regular) + ' · Ice ' + format(ice);
    if (ice) return 'Ice ' + format(ice);
    return regular ? format(regular) : 'Tanyakan';
  }

  function safeImageUrl(value) {
    if (!value) return '';
    try {
      const url = new URL(value, window.location.href);
      return url.protocol === 'https:' || url.origin === window.location.origin ? url.href : '';
    } catch (_) {
      return '';
    }
  }

  function render() {
    const categories = [...new Set(items.map(item => item.kategori).filter(Boolean))];
    if (activeCategory !== 'all' && !categories.includes(activeCategory)) activeCategory = 'all';

    filters.replaceChildren();
    [['all', 'Semua'], ...categories.map(category => [category, category])].forEach(([value, label]) => {
      const button = document.createElement('button');
      button.type = 'button';
      button.className = 'filter' + (value === activeCategory ? ' active' : '');
      button.dataset.category = value;
      button.textContent = label;
      filters.appendChild(button);
    });

    grid.replaceChildren();
    const shown = items.filter(item => activeCategory === 'all' || item.kategori === activeCategory);
    shown.forEach(item => {
      const card = document.createElement('article');
      card.className = 'menu-card';

      const imageFrame = document.createElement('div');
      imageFrame.className = 'menu-card-image';
      const imageUrl = safeImageUrl(item.foto);
      if (imageUrl) {
        const image = document.createElement('img');
        image.src = imageUrl;
        image.alt = item.nama || 'Menu Tatamu';
        image.loading = 'lazy';
        image.addEventListener('error', () => image.remove());
        imageFrame.appendChild(image);
      }

      const info = document.createElement('div');
      info.className = 'menu-card-info';
      const details = document.createElement('div');
      const category = document.createElement('span');
      category.className = 'menu-category';
      category.textContent = item.kategori || 'MENU';
      const name = document.createElement('h3');
      name.textContent = item.nama || 'Menu Tatamu';
      details.append(category, name);

      const price = document.createElement('span');
      price.className = 'menu-price';
      price.textContent = formatPrice(item);
      info.append(details, price);
      card.append(imageFrame, info);
      grid.appendChild(card);
    });

    status.textContent = shown.length
      ? 'Menu pilihan resmi Tatamu. Harga dan ketersediaan dapat berubah.'
      : items.length
        ? 'Tidak ada menu pada kategori ini.'
        : 'Menu pilihan belum tersedia. Silakan lihat menu lengkap atau hubungi kami.';
  }

  filters.addEventListener('click', event => {
    const button = event.target.closest('button[data-category]');
    if (!button) return;
    activeCategory = button.dataset.category;
    render();
  });

  if (!window.tatamuFetch) {
    status.textContent = 'Menu belum dapat dimuat karena konfigurasi Supabase belum tersedia.';
    return;
  }

  window.tatamuFetch('menu_items?select=*&tersedia=eq.true&order=urutan.asc,id.asc&limit=4')
    .then(rows => {
      if (!Array.isArray(rows)) throw new Error('Respons menu Supabase tidak valid.');
      items = rows;
      render();
    })
    .catch(error => {
      console.error('Menu beranda gagal dimuat:', error);
      status.textContent = 'Menu belum dapat dimuat. Silakan coba lagi nanti atau hubungi kami lewat WhatsApp.';
    });
})();
