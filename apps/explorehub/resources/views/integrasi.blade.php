<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Integrasi API &amp; JWT — ExploreHub</title>
  <meta name="description" content="Halaman integrasi Fetch API, JWT Authentication, FormData CRUD, dan CORS untuk ExploreHub.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/integrasi.css') }}">
  <style>
    .top-nav-links{display:flex;align-items:center;gap:20px;font-size:13px;font-weight:600}
    .top-nav-links a{color:rgba(255,255,255,.85);text-decoration:none}
    .top-nav-links a:hover,.top-nav-links a.active{color:var(--lime)}
    @media(max-width:900px){.top-nav-links{flex-wrap:wrap;gap:12px}}
  </style>
</head>
<body>

  <header class="site-nav">
    <a class="brand" href="{{ route('home') }}" style="color:#fff;text-decoration:none">
      <span class="brand-mark">EH</span>
      <div>
        ExploreHub
        <span class="brand-sub">Fetch API · JWT · CORS</span>
      </div>
    </a>

    <nav class="top-nav-links">
      <a href="{{ route('home') }}">Beranda</a>
      <a href="{{ route('program.index') }}">Program (CRUD)</a>
      <a href="{{ route('integrasi') }}" class="active">Integrasi API</a>
      <a href="{{ route('maps') }}">Peta</a>
      <a href="{{ route('booking') }}">Booking</a>
    </nav>

    <div class="nav-status">
      <span id="authBadge" class="status-badge offline">Belum Login</span>
      <button id="logoutBtn" class="btn btn-outline-light btn-sm" type="button" hidden>Logout</button>
    </div>
  </header>

  <section class="hero">
    <div class="hero-inner">
      <div>
        <span class="hero-badge">Week 11–13 · REST API, JWT, Upload &amp; CORS</span>
        <h1>Integrasi API<br><em>ExploreHub</em></h1>
        <p>
          Halaman ini memanggil endpoint REST API Laravel secara live menggunakan <strong>Fetch API</strong>,
          <strong>JWT Bearer Token</strong>, dan <strong>FormData</strong>. CORS tetap aktif di <code>config/cors.php</code>
          bila diakses dari origin lain seperti <code>localhost:3000</code>.
        </p>
      </div>

      <div class="hero-config-card">
        <label for="apiBaseInput">Base URL Laravel API</label>
        <div class="config-row">
          <input id="apiBaseInput" type="url" value="" placeholder="http://127.0.0.1:8000">
          <button id="saveApiBaseBtn" class="btn btn-lime btn-sm" type="button">Pakai</button>
        </div>
        <div class="config-meta">
          <span>Origin Halaman: <code id="currentOrigin">-</code></span>
          <span>Target API: <code id="currentApiBase">-</code></span>
        </div>
      </div>
    </div>
  </section>

  <main class="container">
    <div id="alertBox" class="alert" role="status" hidden></div>

    <div class="top-grid">
      <section class="card">
        <div class="card-head">
          <div>
            <h2>1. Autentikasi JWT</h2>
            <p>Login ke <code>POST /api/login</code> untuk mendapatkan Bearer Token.</p>
          </div>
          <span class="step-pill">Auth</span>
        </div>

        <form id="loginForm">
          <div class="form-group">
            <label for="loginEmail">Email</label>
            <input id="loginEmail" type="email" value="user@example.com" required>
          </div>
          <div class="form-group">
            <label for="loginPassword">Password</label>
            <input id="loginPassword" type="password" value="password" required>
          </div>
          <div class="btn-row">
            <button type="submit" class="btn btn-primary">Login &amp; Ambil JWT</button>
            <button id="testNoTokenBtn" type="button" class="btn btn-secondary">Uji Tanpa Token (401)</button>
            <button id="testInvalidTokenBtn" type="button" class="btn btn-secondary">Uji Token Invalid (401)</button>
          </div>
        </form>

        <div id="userInfoBox" class="user-info" hidden>
          <strong>Login aktif sebagai:</strong> <span id="userName"></span> (<span id="userEmail"></span>)
          <small>Token tersimpan di <code>localStorage</code> dan dikirim via header <code>Authorization: Bearer ...</code></small>
        </div>
      </section>

      <section class="card inspector-card">
        <div class="card-head">
          <div>
            <h2>Inspector Request &amp; Response</h2>
            <p>Bukti live status HTTP dan JSON dari Laravel API.</p>
          </div>
          <span id="httpStatusBadge" class="status-badge neutral">Siap</span>
        </div>
        <div class="inspector-endpoint">
          <code id="lastEndpoint">Belum ada request dikirim.</code>
        </div>
        <pre id="responseOutput" class="code-box">{
  "info": "Klik 'Login & Ambil JWT' untuk mulai mengakses /api/programs."
}</pre>
      </section>
    </div>

    <section class="card form-section">
      <div class="card-head">
        <div>
          <h2 id="formHeading">2. Tambah Program Baru (POST /api/programs)</h2>
          <p id="formSubheading">Mengirim <code>FormData</code> (nama, deskripsi, image) beserta JWT Bearer Token.</p>
        </div>
        <button id="cancelEditBtn" type="button" class="btn btn-secondary btn-sm" hidden>Batal Edit</button>
      </div>

      <form id="programForm">
        <input id="editingId" type="hidden" value="">
        <div class="form-grid">
          <div class="form-group">
            <label for="progNama">Nama Program</label>
            <input id="progNama" type="text" maxlength="120" placeholder="Contoh: Island Hopping Karimunjawa" required>
            <small class="hint">Wajib diisi, maksimal 100 karakter (validasi server).</small>
          </div>

          <div class="form-group">
            <label for="progImage">Gambar Program <span id="imageReqLabel">(Wajib saat tambah)</span></label>
            <input id="progImage" type="file" accept="image/*">
            <small class="hint">Format gambar (JPG, PNG, WebP, GIF) · Maksimal 2048 KB.</small>
          </div>
        </div>

        <div class="form-group">
          <label for="progDeskripsi">Deskripsi Program</label>
          <textarea id="progDeskripsi" placeholder="Tuliskan detail pengalaman petualangan..." required></textarea>
        </div>

        <div class="btn-row">
          <button id="submitProgramBtn" type="submit" class="btn btn-accent">Simpan Program</button>
          <button id="resetFormBtn" type="button" class="btn btn-secondary">Reset Form</button>
        </div>
      </form>
    </section>

    <section class="card list-section">
      <div class="card-head">
        <div>
          <h2>3. Daftar Program dari REST API</h2>
          <p><span id="programCount">0</span> program dirender dinamis dari <code>GET /api/programs</code> (tanpa hard-code).</p>
        </div>

        <div class="toolbar">
          <input id="searchInput" type="text" placeholder="Cari program...">
          <button id="refreshBtn" type="button" class="btn btn-primary btn-sm">Muat Ulang API</button>
        </div>
      </div>

      <div id="programGrid" class="program-grid">
        <div class="empty-state">
          <h3>Belum Memuat Data API</h3>
          <p>Silakan login terlebih dahulu atau klik <strong>Muat Ulang API</strong> untuk memanggil <code>GET /api/programs</code>.</p>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="footer-inner">
      <strong>ExploreHub</strong>
      <span>Proyek Terpadu · Week 1–7 + Week 9–13 (Laravel Full-Stack)</span>
    </div>
  </footer>

  <script src="{{ asset('js/integrasi.js') }}"></script>
</body>
</html>
