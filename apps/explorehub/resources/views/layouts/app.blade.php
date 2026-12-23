<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Program Management') — ExploreHub (Laravel CRUD)</title>
  <meta name="description" content="ExploreHub Program Management berbasis Laravel, Migration, Eloquent ORM, dan CRUD.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/explorehub.css') }}">
</head>
<body>

  <header class="site-nav">
    <a class="brand" href="{{ route('home') }}">
      <span class="brand-mark">EH</span>
      <span>
        ExploreHub
        <span class="brand-sub">Laravel Full-Stack</span>
      </span>
    </a>

    <nav class="nav-links">
      <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
      <a href="{{ route('program.index') }}" class="{{ request()->routeIs('program.*') ? 'active' : '' }}">Program (CRUD)</a>
      <a href="{{ route('integrasi') }}" class="{{ request()->routeIs('integrasi') ? 'active' : '' }}">Integrasi API</a>
      <a href="{{ route('maps') }}" class="{{ request()->routeIs('maps') ? 'active' : '' }}">Peta</a>
      <a href="{{ route('booking') }}" class="{{ request()->routeIs('booking') ? 'active' : '' }}">Booking</a>
    </nav>

    <a class="nav-cta" href="{{ route('program.create') }}">+ Tambah Program</a>
  </header>

  @yield('hero')

  <main class="container">
    @if (session('success'))
      <div class="alert alert-success" role="status">
        <span>✓ {{ session('success') }}</span>
      </div>
    @endif

    @if ($errors->any())
      <div class="alert alert-error" role="alert">
        <div>
          <strong>Periksa kembali input Anda:</strong>
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      </div>
    @endif

    @yield('content')
  </main>

  <footer class="site-footer">
    <div class="footer-inner">
      <div><strong>ExploreHub</strong> · Proyek Terpadu Pemrograman Web (Week 1–7 + Week 9–13)</div>
      <div>Data disimpan &amp; dibaca langsung dari database (tabel <code>programs</code>)</div>
    </div>
  </footer>

</body>
</html>
