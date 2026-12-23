<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ExploreHub — Jelajahi Indonesia</title>
  <meta name="description" content="ExploreHub: Platform eksplorasi wisata dan petualangan Indonesia berbasis Laravel (Week 9–13).">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
  <style>
    .db-catalog-section{background:var(--cream);padding:96px 7vw}
    .db-catalog-head{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:24px;margin-bottom:42px}
    .db-catalog-head h2{font:800 clamp(34px,4.5vw,58px)/1.02 Manrope,sans-serif;letter-spacing:-.05em;color:var(--forest);margin:0}
    .db-catalog-head h2 em{font-family:Georgia,serif;font-weight:400;color:var(--sand-dark)}
    .db-catalog-head p{max-width:460px;line-height:1.7;color:#516056;margin:10px 0 0;font-size:15px}
    .db-catalog-actions{display:flex;flex-wrap:wrap;gap:10px}
    .db-btn-forest{background:var(--forest);color:#fff;padding:12px 20px;border-radius:999px;font-weight:700;font-size:13px}
    .db-btn-sand{background:var(--sand);color:#fff;padding:12px 20px;border-radius:999px;font-weight:700;font-size:13px}
    .db-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
    .db-card{background:var(--paper);border:1px solid var(--line);border-radius:18px;overflow:hidden;display:flex;flex-direction:column;transition:transform .2s,box-shadow .2s}
    .db-card:hover{transform:translateY(-3px);box-shadow:0 18px 40px rgba(12,22,18,.12)}
    .db-card-media{height:200px;background:linear-gradient(135deg,#e5ddcb,#d7cdb5);overflow:hidden;display:grid;place-items:center;color:#627167;font-size:12px;font-weight:700}
    .db-card-media img{width:100%;height:100%;object-fit:cover;display:block}
    .db-card-body{padding:20px 22px;display:flex;flex-direction:column;gap:8px;flex:1}
    .db-card-id{font-family:Consolas,monospace;font-size:11px;font-weight:700;color:var(--sand-dark)}
    .db-card-body h3{margin:0;font:800 19px Manrope,sans-serif;color:var(--forest);line-height:1.25}
    .db-card-body p{margin:0;color:#4f5e54;font-size:14px;line-height:1.6;flex:1}
    .db-card-foot{display:flex;justify-content:space-between;align-items:center;padding-top:14px;border-top:1px solid var(--line);margin-top:6px;font-size:13px;font-weight:700}
    .db-card-foot a{color:var(--forest)}
    .db-card-foot a:hover{color:var(--sand-dark)}
    @media(max-width:1024px){.db-grid{grid-template-columns:repeat(2,1fr)}}
    @media(max-width:640px){.db-grid{grid-template-columns:1fr}.site-nav nav{flex-wrap:wrap;gap:14px}}
  </style>
</head>
<body class="landing-page">
  <header class="site-nav">
    <a class="brand" href="{{ route('home') }}">
      <span class="brand-mark">EH</span>
      <span>Explore<span>Hub</span></span>
    </a>
    <nav>
      <a href="{{ route('home') }}">Beranda</a>
      <a href="#katalog-db">Katalog</a>
      <a href="{{ route('program.index') }}">Program (CRUD)</a>
      <a href="{{ route('integrasi') }}">Integrasi API</a>
      <a href="{{ route('maps') }}">Peta</a>
      <a href="{{ route('booking') }}">Booking</a>
    </nav>
    <div class="nav-actions">
      <a class="nav-button" href="{{ route('program.index') }}">Kelola Program</a>
    </div>
  </header>

  <main>
    <section class="hero-sand" id="jelajah">
      <div class="hero-overlay"></div>
      <div class="hero-content">
        <p class="eyebrow">INDONESIA · EXPLOREHUB LARAVEL FULL-STACK</p>
        <h1>Temukan Indonesia,<br><em>satu petualangan</em><br>setiap perjalanan.</h1>
        <p class="hero-copy">Dari arung jeram di Jawa sampai laut biru di Nusa Tenggara. Kini seluruh katalog program terhubung langsung ke database Laravel, RESTful API, autentikasi JWT, dan file upload.</p>
        <div class="hero-actions">
          <a class="button button-light" href="#katalog-db">Lihat Katalog Database <span>↗</span></a>
          <a class="text-link light-link" href="{{ route('integrasi') }}">Buka Integrasi API (JWT) →</a>
        </div>
      </div>
      <div class="hero-cards" aria-label="Destinasi pilihan">
        <article class="hero-card hero-card-main">
          <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1100&q=80" alt="Pemandangan sawah terasering tropis di Ubud, Bali" width="450" height="310" fetchpriority="high" decoding="async">
          <div><small>BALI · UBUD</small><strong>Tenang di tengah tropis.</strong></div>
        </article>
        <article class="hero-card hero-card-small">
          <img src="https://images.unsplash.com/photo-1539367628448-4bc5c9d171c8?auto=format&fit=crop&w=700&q=80" alt="Pantai biru jernih di Kepulauan Nusa Tenggara" width="220" height="170" loading="lazy" decoding="async">
          <div><small>NUSA TENGGARA</small><strong>Laut yang menunggu dijelajahi.</strong></div>
        </article>
      </div>
      <div class="scroll-cue"><span></span> Geser untuk menjelajah</div>
    </section>

    <section class="green-discovery" id="pengalaman">
      <div class="section-head">
        <div>
          <p class="eyebrow dark">PILIH CARA BERTUALANG</p>
          <h2>Bukan sekadar tempat.<br><em>Ini pengalamanmu.</em></h2>
        </div>
        <p class="section-intro">Cari sesuatu yang cocok dengan mood perjalananmu. Mau basah-basahan, naik gunung, menikmati alam, atau sekadar mencari tempat baru?</p>
      </div>

      <div class="experience-grid">
        <a class="experience-feature" href="{{ route('booking', ['activity' => 'Rafting']) }}">
          <img src="https://images.unsplash.com/photo-1530866495561-507c1c9b4b4f?auto=format&fit=crop&w=1300&q=80" alt="Peserta arung jeram melintasi sungai berarus di Indonesia" width="760" height="570" loading="lazy" decoding="async">
          <div class="experience-caption">
            <span>01 / AIR</span>
            <h3>Rafting &amp; Water</h3>
            <p>Arus deras, sungai jernih, dan cerita yang dibawa pulang.</p>
          </div>
        </a>

        <div class="experience-stack">
          <a class="experience-card" href="{{ route('booking', ['activity' => 'Camping']) }}">
            <img src="https://images.unsplash.com/photo-1475483768296-6163e08872a1?auto=format&fit=crop&w=900&q=80" alt="Tenda camping di alam terbuka pegunungan Indonesia" width="380" height="276" loading="lazy" decoding="async">
            <div><span>02 / ALAM</span><h3>Camping</h3></div>
          </a>
          <a class="experience-card" href="{{ route('booking', ['activity' => 'Offroad']) }}">
            <img src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=900&q=80" alt="Jalur petualangan offroad di kawasan pegunungan" width="380" height="276" loading="lazy" decoding="async">
            <div><span>03 / ADRENALIN</span><h3>Offroad &amp; Adventure</h3></div>
          </a>
        </div>

        <div class="experience-list">
          <div class="list-label">FITUR LARAVEL (WEEK 9–13)</div>
          <a href="{{ route('program.index') }}">Program CRUD &amp; Upload <span>↗</span></a>
          <a href="{{ route('program.create') }}">Tambah Program Baru <span>↗</span></a>
          <a href="{{ route('integrasi') }}">Fetch API + JWT + CORS <span>↗</span></a>
          <a href="{{ route('maps') }}">Peta Lokasi Interaktif <span>↗</span></a>
          <a href="{{ route('booking') }}">Formulir Booking <span>↗</span></a>
        </div>
      </div>
    </section>

    <section class="db-catalog-section" id="katalog-db">
      <div class="db-catalog-head">
        <div>
          <p class="eyebrow dark">WEEK 9–12 · REAL DATABASE &amp; STORAGE</p>
          <h2>Katalog Program<br><em>Dari Database Laravel.</em></h2>
          <p>Menampilkan <strong>{{ $programs->count() }} program</strong> yang dibaca langsung melalui Eloquent ORM (<code>Program::all()</code>) tanpa data hard-code.</p>
        </div>
        <div class="db-catalog-actions">
          <a class="db-btn-sand" href="{{ route('program.create') }}">+ Tambah Program</a>
          <a class="db-btn-forest" href="{{ route('program.index') }}">Kelola CRUD →</a>
        </div>
      </div>

      @if ($programs->isEmpty())
        <div style="background:var(--paper);border:1px dashed rgba(23,36,29,.25);border-radius:16px;padding:48px 20px;text-align:center;">
          <h3 style="margin:0 0 8px;color:var(--forest);font:800 20px Manrope;">Belum Ada Program</h3>
          <p style="margin:0 0 18px;color:#5c6c62;">Tambahkan program pertama Anda untuk menampilkannya di sini.</p>
          <a class="db-btn-forest" href="{{ route('program.create') }}">+ Tambah Program</a>
        </div>
      @else
        <div class="db-grid">
          @foreach ($programs as $program)
            <article class="db-card">
              <div class="db-card-media">
                @if ($program->image)
                  <img src="{{ asset('storage/' . $program->image) }}" alt="{{ $program->nama }}" loading="lazy">
                @else
                  <span>Belum ada gambar</span>
                @endif
              </div>
              <div class="db-card-body">
                <span class="db-card-id">ID: #{{ $program->id }}</span>
                <h3>{{ $program->nama }}</h3>
                <p>{{ \Illuminate\Support\Str::limit($program->deskripsi, 130) }}</p>
                <div class="db-card-foot">
                  <a href="{{ route('program.show', $program->id) }}">Lihat Detail →</a>
                  <a href="{{ route('booking', ['activity' => $program->nama]) }}">Pesan ↗</a>
                </div>
              </div>
            </article>
          @endforeach
        </div>
      @endif
    </section>

    <section class="map-teaser">
      <div class="map-teaser-copy">
        <p class="eyebrow dark">LIHAT DI SEKITARMU</p>
        <h2>Indonesia terlalu luas<br>untuk dicari <em>sendirian.</em></h2>
        <p>Aktifkan lokasi dan temukan pengalaman yang tersedia di dekatmu. Atau pilih kota tujuanmu sendiri.</p>
        <a class="button button-dark" href="{{ route('maps') }}">Jelajahi Peta <span>→</span></a>
      </div>
      <div class="map-art" aria-hidden="true">
        <div class="map-lines"></div>
        <span class="map-pin pin-a">✦</span>
        <span class="map-pin pin-b">●</span>
        <span class="map-pin pin-c">●</span>
        <span class="map-label label-a">Malang</span>
        <span class="map-label label-b">Bali</span>
        <span class="map-label label-c">Lombok</span>
      </div>
    </section>

    <section class="booking-preview">
      <div class="booking-photo">
        <img src="https://images.unsplash.com/photo-1526772662000-3f88f10405ff?auto=format&fit=crop&w=1200&q=80" alt="Wisatawan menikmati panorama pegunungan Indonesia" width="760" height="650" loading="lazy" decoding="async">
      </div>
      <div class="booking-copy">
        <p class="eyebrow">SIAP BERANGKAT?</p>
        <h2>Temukan tanggal.<br><em>Pesan tempatnya.</em></h2>
        <p>Lihat jadwal yang tersedia, pilih jumlah peserta, lalu hubungi penyedia wisata untuk konfirmasi. Sederhana, jelas, tanpa tebak-tebakan.</p>
        <a class="button button-light" href="{{ route('booking') }}">Cari Jadwal &amp; Booking →</a>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="footer-brand"><span class="brand-mark">EH</span><strong>ExploreHub</strong></div>
    <p>Jelajahi Indonesia. Temukan ceritamu.</p>
    <div class="footer-links">
      <a href="{{ route('home') }}">Beranda</a>
      <a href="{{ route('program.index') }}">Program (CRUD)</a>
      <a href="{{ route('integrasi') }}">Integrasi API</a>
      <a href="{{ route('maps') }}">Peta</a>
      <a href="{{ route('booking') }}">Booking</a>
    </div>
    <small>© {{ date('Y') }} ExploreHub · Proyek Pemrograman Web (Week 1–7 + Week 9–13 Terpadu)</small>
  </footer>
</body>
</html>
