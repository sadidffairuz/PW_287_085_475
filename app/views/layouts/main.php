<?php
/** @var string $content */
$siteName = setting('site_name', 'Batu Rafting');
$pageTitle = !empty($title) ? $title . ' | ' . $siteName : $siteName . ': ' . setting('tagline');
$nav = ['/' => 'Beranda', '/paket' => 'Paket', '/galeri' => 'Galeri', '/artikel' => 'Artikel', '/kontak' => 'Kontak'];
$waBooking = wa_link(setting('wa_booking'), 'Halo ' . $siteName . ', saya ingin tanya paket wisata.');
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($description ?? setting('tagline')) ?>">
  <meta name="base-url" content="<?= e(url('/')) ?>">
  <link rel="icon" href="<?= e(asset('img/favicon.svg')) ?>" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700&family=Public+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body>
<a class="skip-link" href="#konten">Lewati ke konten</a>

<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="<?= e(url('/')) ?>" aria-label="<?= e($siteName) ?>, ke beranda">
      <svg viewBox="0 0 32 32" width="34" height="34" aria-hidden="true">
        <rect width="32" height="32" rx="9" fill="#0A4D5C"/>
        <path d="M5 13c3-4 5-4 8 0s5 4 8 0 4-3 6-1M5 20c3-4 5-4 8 0s5 4 8 0 4-3 6-1" fill="none" stroke="#FF7A1A" stroke-width="2.4" stroke-linecap="round"/>
      </svg>
      <span><?= e($siteName) ?></span>
    </a>

    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="Buka menu">
      <span></span><span></span><span></span>
    </button>

    <nav id="site-nav" class="site-nav" aria-label="Menu utama">
      <ul>
        <?php foreach ($nav as $href => $label): ?>
          <li><a href="<?= e(url($href)) ?>"<?= is_active_nav($href) ? ' class="is-active" aria-current="page"' : '' ?>><?= e($label) ?></a></li>
        <?php endforeach; ?>
      </ul>
      <a class="btn btn--vest btn--sm" href="<?= e($waBooking) ?>" target="_blank" rel="noopener">Tanya via WhatsApp</a>
    </nav>
  </div>
</header>

<main id="konten">
  <?php if ($msg = flash('success')): ?>
    <div class="container"><p class="alert alert--ok" role="status"><?= e($msg) ?></p></div>
  <?php endif; ?>
  <?= $content ?>
</main>

<footer class="site-footer">
  <div class="container footer-grid">
    <div>
      <p class="footer-brand"><?= e($siteName) ?></p>
      <p><?= e(setting('tagline')) ?></p>
      <p class="muted-on-dark"><?= e(setting('address')) ?></p>
    </div>
    <div>
      <p class="footer-title">Jelajahi</p>
      <ul>
        <?php foreach ($nav as $href => $label): ?>
          <li><a href="<?= e(url($href)) ?>"><?= e($label) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div>
      <p class="footer-title">Hubungi kami</p>
      <ul>
        <li><a href="<?= e(wa_link(setting('phone'))) ?>" target="_blank" rel="noopener">WhatsApp CS: <?= e(setting('phone')) ?></a></li>
        <li><a href="<?= e($waBooking) ?>" target="_blank" rel="noopener">WhatsApp booking</a></li>
        <?php if (setting('email') !== ''): ?><li><?= e(setting('email')) ?></li><?php endif; ?>
      </ul>
    </div>
  </div>
  <div class="container footer-bottom">
    <p>&copy; <?= date('Y') ?> <?= e($siteName) ?>. Re-engineering untuk tugas Pemrograman Web.</p>
    <a href="<?= e(url('/admin')) ?>">Admin</a>
  </div>
</footer>

<dialog id="lightbox" class="lightbox" aria-label="Pratinjau foto">
  <form method="dialog"><button class="lightbox__close" aria-label="Tutup">&times;</button></form>
  <img alt="" src="">
  <p></p>
</dialog>

<script src="<?= e(asset('js/app.js')) ?>" defer></script>
<?php if (!empty($pageScript)): ?><script src="<?= e(asset('js/' . $pageScript)) ?>" defer></script><?php endif; ?>
</body>
</html>
