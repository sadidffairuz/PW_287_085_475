<?php
/** @var string $content  @var int $unread */
$menu = [
    '/admin'            => ['Dashboard', 'M3 12l9-8 9 8M5 10v10h14V10'],
    '/admin/booking'    => ['Booking', 'M7 3h10a2 2 0 012 2v16l-7-4-7 4V5a2 2 0 012-2z'],
    '/admin/paket'      => ['Paket', 'M3 7l9-4 9 4-9 4-9-4zM3 12l9 4 9-4M3 17l9 4 9-4'],
    '/admin/artikel'    => ['Artikel', 'M5 4h14v16H5zM8 9h8M8 13h8M8 17h5'],
    '/admin/galeri'     => ['Galeri', 'M4 5h16v14H4zM4 15l5-5 4 4 3-3 4 4'],
    '/admin/pesan'      => ['Pesan', 'M4 6h16v12H4zM4 7l8 6 8-6'],
    '/admin/pengaturan' => ['Pengaturan', 'M12 8a4 4 0 100 8 4 4 0 000-8zM12 3v3M12 18v3M3 12h3M18 12h3'],
];
$current = request_path();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'Admin') ?> | Admin <?= e(setting('site_name')) ?></title>
  <link rel="icon" href="<?= e(asset('img/favicon.svg')) ?>" type="image/svg+xml">
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700&family=Public+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>">
</head>
<body>
<div class="shell">
  <aside class="sidebar" id="sidebar">
    <a class="sidebar__brand" href="<?= e(url('/admin')) ?>">
      <svg viewBox="0 0 32 32" width="30" height="30" aria-hidden="true"><rect width="32" height="32" rx="9" fill="#FF7A1A"/><path d="M5 13c3-4 5-4 8 0s5 4 8 0 4-3 6-1M5 20c3-4 5-4 8 0s5 4 8 0 4-3 6-1" fill="none" stroke="#0A4D5C" stroke-width="2.4" stroke-linecap="round"/></svg>
      <span>Admin</span>
    </a>
    <nav aria-label="Menu admin">
      <ul>
        <?php foreach ($menu as $href => [$label, $icon]): ?>
          <?php $active = $href === '/admin' ? $current === '/admin' : strpos($current, $href) === 0; ?>
          <li>
            <a href="<?= e(url($href)) ?>" class="<?= $active ? 'is-active' : '' ?>"<?= $active ? ' aria-current="page"' : '' ?>>
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="<?= e($icon) ?>"/></svg>
              <?= e($label) ?>
              <?php if ($href === '/admin/pesan' && !empty($unread)): ?><span class="count"><?= (int) $unread ?></span><?php endif; ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>
    <div class="sidebar__foot">
      <a href="<?= e(url('/')) ?>" target="_blank" rel="noopener">Lihat website</a>
      <form method="post" action="<?= e(url('/admin/logout')) ?>"><?= csrf_field() ?><button type="submit">Keluar</button></form>
    </div>
  </aside>

  <div class="main">
    <header class="topbar">
      <button class="menu-btn" type="button" id="menu-btn" aria-label="Buka menu" aria-expanded="false" aria-controls="sidebar">&#9776;</button>
      <h1><?= e($title ?? '') ?></h1>
    </header>
    <div class="content">
      <?php if ($msg = flash('success')): ?><p class="alert alert--ok" role="status"><?= e($msg) ?></p><?php endif; ?>
      <?= $content ?>
    </div>
  </div>
</div>
<script src="<?= e(asset('js/admin.js')) ?>" defer></script>
</body>
</html>
