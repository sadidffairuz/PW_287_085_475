<?php /** @var int $code  @var string $message */ ?>
<section class="container narrow error-page">
  <p class="error-code"><?= (int) $code ?></p>
  <h1><?= e($message) ?></h1>
  <p><a class="btn btn--vest" href="<?= e(url('/')) ?>">Kembali ke beranda</a></p>
</section>
