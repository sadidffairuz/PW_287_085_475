/**
 * packages.js: halaman Paket yang digerakkan data API (Week 4).
 *
 * Alur data:  fetch('/api/packages') -> response.json() -> render ke DOM
 * State UI :  loading (skeleton) | error (pesan + tombol coba lagi) | kosong | berhasil
 *
 * Coba di browser:
 *   /paket?delay=2000   -> memperlama respons, supaya loading terlihat
 *   /paket?error=1      -> API mengembalikan HTTP 500, supaya error handling terlihat
 */
(() => {
  const list = document.querySelector('#package-list');
  if (!list) return;

  const countEl = document.querySelector('#result-count');
  const searchEl = document.querySelector('#package-search');
  const chips = [...document.querySelectorAll('#category-filter .chip-btn')];
  const pageParams = new URLSearchParams(location.search);

  const state = { all: [], category: pageParams.get('kategori') || '', query: '' };

  const esc = (value) =>
    String(value ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const rupiah = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');

  const icons = {
    rafting: '<path d="M3 9c2-3 4-3 6 0s4 3 6 0 4-3 6 0M3 15c2-3 4-3 6 0s4 3 6 0 4-3 6 0"/>',
    outbound: '<path d="M6 21V4m0 0h11l-2.5 4L17 12H6"/>',
    paintball: '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="4.5"/><circle cx="12" cy="12" r="1"/>',
    offroad: '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="2.5"/><path d="M12 3v6.5M12 14.5V21M3 12h6.5M14.5 12H21"/>',
  };

  // Template kartu (struktur sama dengan partial PHP package-card.php)
  const cardHtml = (p) => `
    <article class="card package-card">
      <a class="card__media" href="${esc(p.url)}" tabindex="-1" aria-hidden="true">
        <div class="media media--${esc(p.category)}">
          <span class="media__icon"><svg viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${icons[p.category] || icons.rafting}</svg></span>
          ${p.image ? `<img src="${esc(p.image)}" alt="${esc(p.name)}" loading="lazy" referrerpolicy="no-referrer" onerror="this.remove()">` : ''}
        </div>
      </a>
      <div class="card__body">
        <p class="chip chip--${esc(p.category)}">${esc(p.category_label)}</p>
        <h3><a href="${esc(p.url)}">${esc(p.name)}</a></h3>
        <p class="card__text">${esc(p.summary)}</p>
        <div class="card__foot">
          <p class="price">
            ${p.has_promo ? `<s>${rupiah(p.price)}</s>` : ''}
            <strong>${rupiah(p.price_now)}</strong>
            <span>/${esc(p.unit)} · min. ${p.min_pax}</span>
          </p>
        </div>
      </div>
    </article>`;

  // ----- State: loading -----
  const renderLoading = () => {
    list.setAttribute('aria-busy', 'true');
    countEl.textContent = '';
    list.innerHTML = Array.from({ length: 6 }, () => `
      <div class="card skeleton-card" aria-hidden="true">
        <div class="skeleton skeleton--media"></div>
        <div class="card__body">
          <div class="skeleton skeleton--line"></div>
          <div class="skeleton skeleton--line skeleton--short"></div>
        </div>
      </div>`).join('');
  };

  // ----- State: error -----
  const renderError = (message) => {
    list.setAttribute('aria-busy', 'false');
    countEl.textContent = '';
    list.innerHTML = `
      <div class="state state--error" role="alert">
        <p><strong>Paket belum bisa dimuat.</strong></p>
        <p>${esc(message)}</p>
        <button type="button" class="btn btn--vest btn--sm" id="retry-button">Coba lagi</button>
      </div>`;
    document.querySelector('#retry-button').addEventListener('click', load);
  };

  // ----- State: berhasil / kosong -----
  const render = () => {
    const q = state.query.trim().toLowerCase();
    const items = state.all.filter(
      (p) => (!state.category || p.category === state.category) && (!q || (p.name + ' ' + p.summary).toLowerCase().includes(q))
    );
    list.setAttribute('aria-busy', 'false');
    countEl.textContent = `${items.length} paket ditemukan`;
    list.innerHTML = items.length
      ? items.map(cardHtml).join('')
      : '<p class="empty">Tidak ada paket yang cocok. Ubah kategori atau kata kunci pencarian.</p>';
  };

  // ----- Ambil data dari API -----
  async function load() {
    renderLoading();
    try {
      const passthrough = ['delay', 'error'].filter((k) => pageParams.has(k)).map((k) => `${k}=${encodeURIComponent(pageParams.get(k))}`);
      const response = await fetch(list.dataset.api + (passthrough.length ? '?' + passthrough.join('&') : ''));
      if (!response.ok) throw new Error(`Server menjawab dengan kode ${response.status}.`);
      const json = await response.json();
      state.all = json.data;
      render();
    } catch (error) {
      console.error(error);
      renderError(error instanceof TypeError ? 'Tidak dapat terhubung ke server.' : error.message);
    }
  }

  // ----- Event: filter kategori & pencarian -----
  const markActiveChip = () =>
    chips.forEach((chip) => {
      const active = chip.dataset.category === state.category;
      chip.classList.toggle('is-active', active);
      chip.setAttribute('aria-pressed', String(active));
    });

  chips.forEach((chip) =>
    chip.addEventListener('click', () => {
      state.category = chip.dataset.category;
      markActiveChip();
      const url = new URL(location.href);
      state.category ? url.searchParams.set('kategori', state.category) : url.searchParams.delete('kategori');
      history.replaceState(null, '', url);
      render();
    })
  );
  searchEl.addEventListener('input', () => {
    state.query = searchEl.value;
    render();
  });

  markActiveChip();
  load();
})();
