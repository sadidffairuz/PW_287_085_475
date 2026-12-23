/* ExploreHub Frontend — Pertemuan 13 (Sprint 11)
 * Integrasi Fetch API + CORS + JWT Bearer Auth + FormData File Upload
 */

const STORAGE_TOKEN_KEY = 'explorehub_jwt_token';
const STORAGE_USER_KEY = 'explorehub_user';
const STORAGE_API_BASE_KEY = 'explorehub_api_base';

let apiBase = localStorage.getItem(STORAGE_API_BASE_KEY) || window.location.origin;
let jwtToken = localStorage.getItem(STORAGE_TOKEN_KEY) || '';
let currentUser = null;
let allPrograms = [];

try {
  currentUser = JSON.parse(localStorage.getItem(STORAGE_USER_KEY) || 'null');
} catch {
  currentUser = null;
}

// DOM Elements
const apiBaseInput = document.getElementById('apiBaseInput');
const saveApiBaseBtn = document.getElementById('saveApiBaseBtn');
const currentOriginEl = document.getElementById('currentOrigin');
const currentApiBaseEl = document.getElementById('currentApiBase');
const authBadge = document.getElementById('authBadge');
const logoutBtn = document.getElementById('logoutBtn');
const userInfoBox = document.getElementById('userInfoBox');
const userNameEl = document.getElementById('userName');
const userEmailEl = document.getElementById('userEmail');
const alertBox = document.getElementById('alertBox');

const loginForm = document.getElementById('loginForm');
const loginEmail = document.getElementById('loginEmail');
const loginPassword = document.getElementById('loginPassword');
const testNoTokenBtn = document.getElementById('testNoTokenBtn');
const testInvalidTokenBtn = document.getElementById('testInvalidTokenBtn');

const httpStatusBadge = document.getElementById('httpStatusBadge');
const lastEndpointEl = document.getElementById('lastEndpoint');
const responseOutput = document.getElementById('responseOutput');

const programForm = document.getElementById('programForm');
const editingIdInput = document.getElementById('editingId');
const formHeading = document.getElementById('formHeading');
const formSubheading = document.getElementById('formSubheading');
const imageReqLabel = document.getElementById('imageReqLabel');
const submitProgramBtn = document.getElementById('submitProgramBtn');
const cancelEditBtn = document.getElementById('cancelEditBtn');
const resetFormBtn = document.getElementById('resetFormBtn');
const progNama = document.getElementById('progNama');
const progDeskripsi = document.getElementById('progDeskripsi');
const progImage = document.getElementById('progImage');

const programGrid = document.getElementById('programGrid');
const programCount = document.getElementById('programCount');
const searchInput = document.getElementById('searchInput');
const refreshBtn = document.getElementById('refreshBtn');

// Utilities
function escapeHtml(text) {
  return String(text ?? '').replace(/[&<>"']/g, (ch) => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#39;',
  }[ch]));
}

function showAlert(message, type = 'success') {
  alertBox.textContent = message;
  alertBox.className = `alert ${type}`;
  alertBox.hidden = false;
}

function clearAlert() {
  alertBox.hidden = true;
}

function updateInspector(method, url, status, payload) {
  lastEndpointEl.textContent = `${method} ${url}`;
  responseOutput.textContent = typeof payload === 'string'
    ? payload
    : JSON.stringify(payload, null, 2);

  httpStatusBadge.textContent = status ? `HTTP ${status}` : 'ERROR';
  httpStatusBadge.className = 'status-badge ' + (
    status >= 200 && status < 300 ? 'online' : 'error'
  );
}

function updateAuthUI() {
  if (jwtToken) {
    authBadge.textContent = currentUser ? `Login: ${currentUser.name}` : 'Token Aktif';
    authBadge.className = 'status-badge online';
    logoutBtn.hidden = false;

    if (currentUser) {
      userNameEl.textContent = currentUser.name;
      userEmailEl.textContent = currentUser.email;
      userInfoBox.hidden = false;
    } else {
      userInfoBox.hidden = true;
    }
  } else {
    authBadge.textContent = 'Belum Login';
    authBadge.className = 'status-badge offline';
    logoutBtn.hidden = true;
    userInfoBox.hidden = true;
  }
}

function setApiBase(url) {
  apiBase = url.replace(/\/+$/, '');
  localStorage.setItem(STORAGE_API_BASE_KEY, apiBase);
  apiBaseInput.value = apiBase;
  currentApiBaseEl.textContent = apiBase;
}

async function apiFetch(path, options = {}, overrideToken = undefined) {
  const url = `${apiBase}${path}`;
  const method = (options.method || 'GET').toUpperCase();
  const headers = {
    Accept: 'application/json',
    ...(options.headers || {}),
  };

  const tokenToUse = overrideToken === undefined ? jwtToken : overrideToken;
  if (tokenToUse) {
    headers.Authorization = `Bearer ${tokenToUse}`;
  }

  try {
    const response = await fetch(url, { ...options, method, headers });
    let data;
    const text = await response.text();
    try {
      data = text ? JSON.parse(text) : {};
    } catch {
      data = { raw: text };
    }
    updateInspector(method, url, response.status, data);
    return { ok: response.ok, status: response.status, data };
  } catch (err) {
    updateInspector(method, url, 0, {
      error: 'Gagal terhubung ke server API atau diblokir CORS.',
      detail: err.message,
      tip: 'Pastikan `php artisan serve` aktif dan origin frontend terdaftar di config/cors.php.',
    });
    return { ok: false, status: 0, data: { message: err.message } };
  }
}

function extractErrorMessage(data, fallback = 'Permintaan gagal.') {
  if (data && data.errors) {
    const list = Object.values(data.errors).flat();
    if (list.length) return list.join(' ');
  }
  return (data && data.message) || fallback;
}

// Render Programs (Task 02 — Dynamic from JSON API)
function renderPrograms(items) {
  programCount.textContent = items.length;

  if (!items.length) {
    programGrid.innerHTML = `
      <div class="empty-state">
        <h3>Tidak Ada Program Ditampilkan</h3>
        <p>${jwtToken
          ? 'Belum ada data program yang cocok dengan pencarian Anda.'
          : 'Login terlebih dahulu untuk memuat daftar program dari /api/programs.'}</p>
      </div>
    `;
    return;
  }

  programGrid.innerHTML = items.map((program) => {
    const imgUrl = program.image ? `${apiBase}/storage/${encodeURI(program.image)}` : '';
    const mediaHtml = imgUrl
      ? `<img class="program-thumb" src="${imgUrl}" alt="Foto program petualangan ${escapeHtml(program.nama)} — ExploreHub" width="320" height="165" loading="lazy" decoding="async">`
      : `<div class="program-thumb-empty">Belum ada gambar</div>`;

    return `
      <article class="program-card">
        ${mediaHtml}
        <div class="program-body">
          <span class="program-id">ID: #${program.id}</span>
          <h3>${escapeHtml(program.nama)}</h3>
          <p>${escapeHtml(program.deskripsi)}</p>
          <div class="program-actions">
            <button type="button" class="btn btn-primary btn-sm" data-action="edit" data-id="${program.id}">Edit</button>
            <button type="button" class="btn btn-danger btn-sm" data-action="delete" data-id="${program.id}">Hapus</button>
          </div>
        </div>
      </article>
    `;
  }).join('');
}

function applySearchFilter() {
  const q = searchInput.value.trim().toLowerCase();
  if (!q) {
    renderPrograms(allPrograms);
    return;
  }
  const filtered = allPrograms.filter((item) =>
    (item.nama || '').toLowerCase().includes(q) ||
    (item.deskripsi || '').toLowerCase().includes(q)
  );
  renderPrograms(filtered);
}

// API Operations (Task 02 & Task 03)
async function loadPrograms() {
  const res = await apiFetch('/api/programs');
  if (res.ok) {
    allPrograms = Array.isArray(res.data.data) ? res.data.data : [];
    applySearchFilter();
  } else {
    allPrograms = [];
    renderPrograms([]);
    showAlert(`GET /api/programs gagal (${res.status || 'Network/CORS'}): ${extractErrorMessage(res.data)}`, 'error');
  }
}

function resetProgramForm() {
  editingIdInput.value = '';
  programForm.reset();
  formHeading.textContent = '2. Tambah Program Baru (POST /api/programs)';
  formSubheading.innerHTML = 'Mengirim <code>FormData</code> (nama, deskripsi, image) beserta JWT Bearer Token.';
  imageReqLabel.textContent = '(Wajib saat tambah)';
  submitProgramBtn.textContent = 'Simpan Program';
  cancelEditBtn.hidden = true;
}

function startEditProgram(program) {
  editingIdInput.value = String(program.id);
  progNama.value = program.nama || '';
  progDeskripsi.value = program.deskripsi || '';
  progImage.value = '';
  formHeading.textContent = `2. Edit Program #${program.id} (PUT /api/programs/${program.id})`;
  formSubheading.innerHTML = 'Mengirim <code>FormData</code> (<code>_method=PUT</code>). Kosongkan file jika tidak ingin mengganti gambar.';
  imageReqLabel.textContent = '(Opsional saat edit)';
  submitProgramBtn.textContent = 'Update Program';
  cancelEditBtn.hidden = false;
  programForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

// Event Listeners
saveApiBaseBtn.addEventListener('click', () => {
  const val = apiBaseInput.value.trim();
  if (!val) return;
  setApiBase(val);
  showAlert(`Base URL API diubah ke ${apiBase}.`, 'success');
  if (jwtToken) loadPrograms();
});

loginForm.addEventListener('submit', async (e) => {
  e.preventDefault();
  clearAlert();

  const res = await apiFetch('/api/login', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      email: loginEmail.value.trim(),
      password: loginPassword.value,
    }),
  }, null);

  if (res.ok && res.data.access_token) {
    jwtToken = res.data.access_token;
    currentUser = res.data.user || null;
    localStorage.setItem(STORAGE_TOKEN_KEY, jwtToken);
    localStorage.setItem(STORAGE_USER_KEY, JSON.stringify(currentUser));
    updateAuthUI();
    showAlert('Login JWT berhasil! Memuat daftar program dari API...', 'success');
    await loadPrograms();
  } else {
    showAlert(`Login gagal (${res.status}): ${extractErrorMessage(res.data)}`, 'error');
  }
});

logoutBtn.addEventListener('click', () => {
  jwtToken = '';
  currentUser = null;
  allPrograms = [];
  localStorage.removeItem(STORAGE_TOKEN_KEY);
  localStorage.removeItem(STORAGE_USER_KEY);
  updateAuthUI();
  renderPrograms([]);
  clearAlert();
  showAlert('Token JWT dihapus (logout).', 'success');
});

testNoTokenBtn.addEventListener('click', async () => {
  clearAlert();
  const res = await apiFetch('/api/programs', { method: 'GET' }, null);
  showAlert(`Uji tanpa token: HTTP ${res.status} — ${res.data.message || 'Ditolak'}`, res.ok ? 'success' : 'error');
});

testInvalidTokenBtn.addEventListener('click', async () => {
  clearAlert();
  const res = await apiFetch('/api/programs', { method: 'GET' }, 'invalidtoken');
  showAlert(`Uji token invalid: HTTP ${res.status} — ${res.data.message || 'Ditolak'}`, res.ok ? 'success' : 'error');
});

programForm.addEventListener('submit', async (e) => {
  e.preventDefault();
  clearAlert();

  if (!jwtToken) {
    showAlert('Silakan login terlebih dahulu untuk mendapatkan JWT Bearer Token.', 'error');
    return;
  }

  const editingId = editingIdInput.value;
  const formData = new FormData();
  formData.append('nama', progNama.value.trim());
  formData.append('deskripsi', progDeskripsi.value.trim());
  if (progImage.files[0]) {
    formData.append('image', progImage.files[0]);
  }

  // Untuk UPDATE dengan FormData di Laravel, gunakan POST + _method=PUT
  // Jangan atur Content-Type manual agar browser menambahkan boundary multipart otomatis.
  let path = '/api/programs';
  if (editingId) {
    path = `/api/programs/${editingId}`;
    formData.append('_method', 'PUT');
  }

  const res = await apiFetch(path, {
    method: 'POST',
    body: formData,
  });

  if (res.ok) {
    showAlert(res.data.message || 'Data program berhasil disimpan!', 'success');
    resetProgramForm();
    await loadPrograms();
  } else {
    showAlert(`Gagal menyimpan (${res.status}): ${extractErrorMessage(res.data)}`, 'error');
  }
});

programGrid.addEventListener('click', async (e) => {
  const btn = e.target.closest('button[data-action]');
  if (!btn) return;

  const id = Number(btn.dataset.id);
  const action = btn.dataset.action;
  const program = allPrograms.find((item) => Number(item.id) === id);
  if (!program) return;

  if (action === 'edit') {
    startEditProgram(program);
    return;
  }

  if (action === 'delete') {
    if (!confirm(`Yakin ingin menghapus program "${program.nama}"?`)) return;
    clearAlert();
    const res = await apiFetch(`/api/programs/${id}`, { method: 'DELETE' });
    if (res.ok) {
      showAlert(res.data.message || 'Program berhasil dihapus.', 'success');
      if (editingIdInput.value === String(id)) resetProgramForm();
      await loadPrograms();
    } else {
      showAlert(`Gagal menghapus (${res.status}): ${extractErrorMessage(res.data)}`, 'error');
    }
  }
});

cancelEditBtn.addEventListener('click', resetProgramForm);
resetFormBtn.addEventListener('click', resetProgramForm);
searchInput.addEventListener('input', applySearchFilter);
refreshBtn.addEventListener('click', () => {
  clearAlert();
  loadPrograms();
});

// Initialize
currentOriginEl.textContent = window.location.origin;
setApiBase(apiBase);
updateAuthUI();
if (jwtToken) {
  loadPrograms();
}

