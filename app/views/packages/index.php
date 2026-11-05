<?php $pageScript = 'packages.js'; ?>
<section class="page-head">
  <div class="container">
    <h1>Paket wisata</h1>
    <p>Pilih kategori atau cari nama paket. Data dimuat langsung dari API <code>/api/packages</code>.</p>
  </div>
</section>

<section class="container section section--flush">
  <div class="toolbar">
    <div class="chips" role="group" aria-label="Filter kategori" id="category-filter">
      <button type="button" class="chip-btn is-active" data-category="">Semua</button>
      <?php foreach (categories() as $key => $label): ?>
        <button type="button" class="chip-btn" data-category="<?= e($key) ?>"><?= e($label) ?></button>
      <?php endforeach; ?>
    </div>
    <label class="search">
      <span class="sr-only">Cari paket</span>
      <input type="search" id="package-search" placeholder="Cari paket…" autocomplete="off">
    </label>
  </div>

  <p class="result-count" id="result-count" aria-live="polite"></p>
  <div class="grid grid--3" id="package-list" data-api="<?= e(url('/api/packages')) ?>">
    <p class="empty">Memuat paket…</p>
  </div>
  <noscript><p class="alert alert--warn">Aktifkan JavaScript untuk melihat daftar paket.</p></noscript>
</section>
