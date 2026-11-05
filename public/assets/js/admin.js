/** admin.js: interaksi kecil di panel admin. */
(() => {
  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];

  // Konfirmasi sebelum menghapus / mereset
  document.addEventListener('submit', (event) => {
    const form = event.target.closest('form[data-confirm]');
    if (form && !window.confirm(form.dataset.confirm)) event.preventDefault();
  });

  // Cari cepat di tabel
  $$('[data-table-search]').forEach((input) => {
    input.addEventListener('input', () => {
      const query = input.value.trim().toLowerCase();
      $$(`${input.dataset.tableSearch} tbody tr`).forEach((row) => {
        row.hidden = query !== '' && !row.textContent.toLowerCase().includes(query);
      });
    });
  });

  // Pratinjau gambar dari URL
  $$('[data-preview]').forEach((input) => {
    const image = $(input.dataset.preview);
    if (!image) return;
    const update = () => {
      const value = input.value.trim();
      if (/^https?:\/\//.test(value)) {
        image.src = value;
        image.hidden = false;
      } else {
        image.hidden = true;
      }
    };
    image.addEventListener('error', () => (image.hidden = true));
    input.addEventListener('input', update);
    update();
  });

  // Menu sidebar di layar kecil
  const button = $('#menu-btn');
  const sidebar = $('#sidebar');
  if (button && sidebar) {
    button.addEventListener('click', () => {
      const open = sidebar.classList.toggle('is-open');
      button.setAttribute('aria-expanded', String(open));
    });
  }
})();
