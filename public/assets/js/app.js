/**
 * app.js: interaksi halaman publik (Week 3: JavaScript + DOM + Event).
 *
 * Setiap blok di bawah mengikuti pola:
 *   1) SELECT  : ambil elemen dengan document.querySelector
 *   2) EVENT   : pasang addEventListener (click / input / submit)
 *   3) CHANGE  : ubah DOM (teks, class, atribut, style)
 */
(() => {
  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
  const rupiah = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');

  // ---------- 1. Menu mobile (event: click) ----------
  const toggle = $('.nav-toggle');
  const nav = $('#site-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const open = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', String(open));
      toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
    });
  }

  // ---------- 2. Bayangan header saat scroll (event: scroll) ----------
  const header = $('.site-header');
  const onScroll = () => header && header.classList.toggle('is-scrolled', window.scrollY > 8);
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // ---------- 3. Alur trip rafting (event: click, ubah teks + class + style) ----------
  const route = $('[data-route]');
  if (route) {
    const steps = $$('.route__step', route);
    const titleEl = $('[data-route-title]', route);
    const textEl = $('[data-route-text]', route);
    const indexEl = $('[data-route-index]', route);
    const meterEl = $('[data-route-meter]', route);

    const select = (button) => {
      steps.forEach((step) => {
        const active = step === button;
        step.classList.toggle('is-active', active);
        step.setAttribute('aria-pressed', String(active));
      });
      titleEl.textContent = button.dataset.title;
      textEl.textContent = button.dataset.text;
      indexEl.textContent = button.dataset.index;
      meterEl.style.width = (Number(button.dataset.index) / steps.length) * 100 + '%';
    };
    steps.forEach((step) => step.addEventListener('click', () => select(step)));
  }

  // ---------- 4. Form pemesanan (event: input + submit) ----------
  const form = $('#booking-form');
  if (form) {
    const price = Number(form.dataset.price);
    const min = Number(form.dataset.min);
    const unit = form.dataset.unit;
    const totalEl = $('#total-price');

    const showError = (name, message) => {
      const holder = $(`[data-error-for="${name}"]`, form);
      if (holder) holder.textContent = message;
      const input = form.elements[name];
      if (input) input.setAttribute('aria-invalid', message ? 'true' : 'false');
    };

    // Hitung estimasi total secara langsung saat pengguna mengetik jumlah
    const updateTotal = () => {
      const qty = parseInt(form.elements.pax.value, 10) || 0;
      totalEl.textContent = rupiah(price * Math.max(qty, 0));
      showError('pax', qty > 0 && qty < min ? `Minimal ${min} ${unit}.` : '');
    };
    form.elements.pax.addEventListener('input', updateTotal);

    // Validasi sisi klien (server tetap memvalidasi ulang)
    const validate = () => {
      const f = form.elements;
      const today = new Date().toLocaleDateString('en-CA');
      const rules = {
        name: f.name.value.trim().length >= 3 ? '' : 'Nama minimal 3 karakter.',
        phone: /^\+?[0-9\s-]{8,18}$/.test(f.phone.value.trim()) ? '' : 'Nomor WhatsApp tidak valid.',
        email: !f.email.value || /^\S+@\S+\.\S+$/.test(f.email.value) ? '' : 'Format email tidak valid.',
        date: f.date.value && f.date.value >= today ? '' : 'Pilih tanggal hari ini atau setelahnya.',
        pax: parseInt(f.pax.value, 10) >= min ? '' : `Minimal ${min} ${unit}.`,
      };
      Object.entries(rules).forEach(([name, message]) => showError(name, message));
      return Object.keys(rules).find((name) => rules[name] !== '');
    };

    form.addEventListener('submit', (event) => {
      const firstInvalid = validate();
      if (firstInvalid) {
        event.preventDefault();
        form.elements[firstInvalid].focus();
      }
    });

    // Tombol WhatsApp: susun pesan dari isi form
    $('#wa-button').addEventListener('click', (event) => {
      const f = form.elements;
      const parts = [event.currentTarget.dataset.text];
      if (f.name.value.trim()) parts.push(`Nama: ${f.name.value.trim()}.`);
      if (f.date.value) parts.push(`Tanggal: ${f.date.value}.`);
      if (f.pax.value) parts.push(`Jumlah: ${f.pax.value} ${unit}.`);
      window.open(`https://wa.me/${form.dataset.wa}?text=${encodeURIComponent(parts.join(' '))}`, '_blank', 'noopener');
    });
  }

  // ---------- 5. Lightbox galeri (event: click) ----------
  const lightbox = $('#lightbox');
  if (lightbox && typeof lightbox.showModal === 'function') {
    const image = $('img', lightbox);
    const caption = $('p', lightbox);
    $$('.gallery__item').forEach((item) => {
      item.addEventListener('click', () => {
        image.src = item.dataset.full;
        image.alt = item.dataset.caption;
        caption.textContent = item.dataset.caption;
        lightbox.showModal();
      });
    });
    lightbox.addEventListener('click', (event) => {
      if (event.target === lightbox) lightbox.close();
    });
  }
})();
