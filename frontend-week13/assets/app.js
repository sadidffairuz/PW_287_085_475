(() => {
  const $ = (selector) => document.querySelector(selector);
  const state = { base: 'http://127.0.0.1:8000', token: localStorage.getItem('explorehub_week13_token') || '', programs: [], categories: [], destinations: [] };
  const money = (value) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(Number(value || 0));
  const escapeHtml = (value = '') => String(value).replace(/[&<>"']/g, (char) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[char]));
  const apiUrl = (path) => `${state.base.replace(/\/$/, '')}${path}`;
  const setNotice = (message, type = '') => { const el = $('#notice'); el.textContent = message; el.className = `notice ${type}`.trim(); };
  const setConnection = (online, label) => { $('#connection').textContent = label; $('#connection').classList.toggle('online', online); };
  const parseResponse = async (response) => {
    const text = await response.text(); let data = {};
    try { data = text ? JSON.parse(text) : {}; } catch { data = { message: text || 'Respons server tidak dapat dibaca.' }; }
    if (!response.ok) { const errors = data.errors ? Object.values(data.errors).flat().join(' ') : ''; throw new Error(errors || data.message || `HTTP ${response.status}`); }
    return data;
  };
  async function request(path, options = {}) {
    const headers = new Headers(options.headers || {});
    headers.set('Accept', 'application/json');
    if (state.token) headers.set('Authorization', `Bearer ${state.token}`);
    const response = await fetch(apiUrl(path), { ...options, headers });
    if (response.status === 401 && state.token) { state.token = ''; localStorage.removeItem('explorehub_week13_token'); updateAuthUI(); }
    return parseResponse(response);
  }
  function unwrapList(json) {
    if (Array.isArray(json)) return json;
    if (Array.isArray(json.data)) return json.data;
    if (Array.isArray(json.data?.data)) return json.data.data;
    return [];
  }
  function renderPrograms() {
    const query = $('#searchInput').value.trim().toLowerCase();
    const list = state.programs.filter(p => `${p.title || ''} ${p.description || ''} ${p.destination?.name || ''}`.toLowerCase().includes(query));
    const grid = $('#programGrid');
    if (!list.length) { grid.innerHTML = `<div class="empty">${state.programs.length ? 'Tidak ada program yang cocok dengan pencarian.' : 'Belum ada data program pada database.'}</div>`; return; }
    grid.innerHTML = list.map(p => {
      const image = p.image_url || p.destination?.image || 'https://images.unsplash.com/photo-1475483768296-6163e08872a1?auto=format&fit=crop&w=900&q=80';
      return `<article class="program-card"><img src="${escapeHtml(image)}" alt="${escapeHtml(p.title)}" onerror="this.src='https://images.unsplash.com/photo-1475483768296-6163e08872a1?auto=format&fit=crop&w=900&q=80'"><div class="program-body"><div class="program-meta">${escapeHtml(p.category?.name || 'ExploreHub')} · ${escapeHtml(p.destination?.name || p.destination?.region || 'Indonesia')}</div><h3>${escapeHtml(p.title)}</h3><p>${escapeHtml(p.description || '')}</p><div class="price">${money(p.price)}</div><div class="card-bottom"><span class="tag">${escapeHtml(p.duration || 'Petualangan')} · ${escapeHtml(p.difficulty || '-')}</span><div class="card-actions">${state.token ? `<button class="mini-btn" data-edit="${p.id}">Edit</button><button class="mini-btn delete" data-delete="${p.id}">Hapus</button>` : ''}</div></div></div></article>`;
    }).join('');
  }
  async function loadLookups() {
    const [categories, destinations] = await Promise.all([request('/api/categories'), request('/api/destinations')]);
    state.categories = unwrapList(categories); state.destinations = unwrapList(destinations);
    $('#categorySelect').innerHTML = '<option value="">Pilih kategori</option>' + state.categories.map(x => `<option value="${x.id}">${escapeHtml(x.name)}</option>`).join('');
    $('#destinationSelect').innerHTML = '<option value="">Pilih destinasi</option>' + state.destinations.map(x => `<option value="${x.id}">${escapeHtml(x.name)}</option>`).join('');
  }
  async function loadPrograms() {
    setNotice('Mengambil data dari Laravel API...');
    const json = await request('/api/adventure-programs');
    state.programs = unwrapList(json); renderPrograms();
    setConnection(true, 'API terhubung'); setNotice(`${state.programs.length} program berhasil dimuat dari Laravel API.`, 'success');
  }
  async function connect() {
    state.base = $('#apiBase').value.trim().replace(/\/$/, '');
    if (!/^https?:\/\//i.test(state.base)) { setNotice('Base URL harus diawali http:// atau https://', 'error'); return; }
    try { await loadPrograms(); await loadLookups(); $('#addBtn').disabled = !state.token; }
    catch (error) { setConnection(false, 'Koneksi gagal'); setNotice(`${error.message}. Periksa Laravel, URL API, dan konfigurasi CORS.`, 'error'); }
  }
  function updateAuthUI() {
    $('#logoutBtn').hidden = !state.token; $('#authPanel').classList.toggle('hidden', !!state.token); $('#addBtn').disabled = !state.token; renderPrograms();
  }
  $('#connectBtn').addEventListener('click', connect);
  $('#refreshBtn').addEventListener('click', () => loadPrograms().catch(e => setNotice(e.message, 'error')));
  $('#searchInput').addEventListener('input', renderPrograms);
  $('#loginForm').addEventListener('submit', async (event) => {
    event.preventDefault(); const form = new FormData(event.currentTarget); const message = $('#loginMessage'); message.textContent = 'Memeriksa akun...'; message.className = 'message';
    try {
      const result = await request('/api/auth/login', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ email: form.get('email'), password: form.get('password') }) });
      state.token = result.token; localStorage.setItem('explorehub_week13_token', state.token); message.textContent = 'Login berhasil. JWT diterima dari Laravel.'; message.classList.add('success'); updateAuthUI(); await loadPrograms();
    } catch (error) { message.textContent = error.message; }
  });
  $('#logoutBtn').addEventListener('click', async () => {
    try { await request('/api/auth/logout', { method: 'POST' }); } catch (_) { /* token tetap dihapus di sisi client */ }
    state.token = ''; localStorage.removeItem('explorehub_week13_token'); updateAuthUI(); setNotice('Logout berhasil. Token dihapus dari browser.', 'success');
  });
  const dialog = $('#programDialog');
  function openDialog(program = null) {
    const form = $('#programForm'); form.reset(); form.elements.id.value = program?.id || '';
    $('#dialogTitle').textContent = program ? 'Edit program' : 'Tambah program'; $('#imageRequired').textContent = program ? '(opsional saat edit)' : '(wajib)';
    if (program) {
      for (const key of ['title','slug','category_id','destination_id','price','duration','difficulty','status','daily_quota','description']) if (form.elements[key]) form.elements[key].value = program[key] ?? '';
      form.elements.facilities_text.value = Array.isArray(program.facilities) ? program.facilities.join(', ') : '';
    }
    $('#formMessage').textContent = ''; dialog.showModal();
  }
  $('#addBtn').addEventListener('click', () => openDialog());
  $('#closeDialog').addEventListener('click', () => dialog.close()); $('#cancelDialog').addEventListener('click', () => dialog.close());
  $('#programGrid').addEventListener('click', async (event) => {
    const editId = event.target.dataset.edit; const deleteId = event.target.dataset.delete;
    if (editId) { const p = state.programs.find(x => String(x.id) === String(editId)); if (p) openDialog(p); }
    if (deleteId && confirm('Yakin ingin menghapus program ini?')) {
      try { await request(`/api/adventure-programs/${deleteId}`, { method: 'DELETE' }); await loadPrograms(); setNotice('Program berhasil dihapus.', 'success'); }
      catch (error) { setNotice(error.message, 'error'); }
    }
  });
  $('#programForm').addEventListener('submit', async (event) => {
    event.preventDefault(); const form = event.currentTarget; const id = form.elements.id.value; const payload = new FormData();
    for (const key of ['title','slug','category_id','destination_id','price','duration','difficulty','status','daily_quota','description']) payload.append(key, form.elements[key].value);
    const facilities = form.elements.facilities_text.value.split(',').map(x => x.trim()).filter(Boolean); facilities.forEach((value, index) => payload.append(`facilities[${index}]`, value));
    const image = form.elements.image.files[0]; if (image) payload.append('image', image);
    if (!id && !image) { $('#formMessage').textContent = 'Pilih gambar untuk program baru.'; return; }
    const button = $('#saveBtn'); button.disabled = true; button.textContent = 'Menyimpan...'; $('#formMessage').textContent = '';
    try {
      if (id) { payload.append('_method', 'PUT'); await request(`/api/adventure-programs/${id}`, { method: 'POST', body: payload }); }
      else await request('/api/adventure-programs', { method: 'POST', body: payload });
      dialog.close(); await loadPrograms(); setNotice(id ? 'Program berhasil diperbarui.' : 'Program baru berhasil ditambahkan.', 'success');
    } catch (error) { $('#formMessage').textContent = error.message; }
    finally { button.disabled = false; button.textContent = 'Simpan program'; }
  });
  updateAuthUI(); connect().catch(() => {});
})();
