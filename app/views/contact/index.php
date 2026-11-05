<?php /** @var array $errors  @var array $values */
$val = fn(string $key) => $values[$key] ?? '';
?>
<section class="page-head">
  <div class="container">
    <h1>Kontak</h1>
    <p>Tanyakan jadwal, paket khusus rombongan, atau kebutuhan lainnya.</p>
  </div>
</section>
<section class="container section section--flush contact">
  <div class="contact__info">
    <h2 class="h3">Hubungi langsung</h2>
    <ul class="plain-list">
      <li>WhatsApp CS: <a href="<?= e(wa_link(setting('phone'))) ?>" target="_blank" rel="noopener"><?= e(setting('phone')) ?></a></li>
      <li><a href="<?= e(wa_link(setting('wa_booking'), 'Halo Batu Rafting, saya ingin booking.')) ?>" target="_blank" rel="noopener">WhatsApp booking</a></li>
      <?php if (setting('email') !== ''): ?><li>Email: <?= e(setting('email')) ?></li><?php endif; ?>
      <?php if (setting('address') !== ''): ?><li><?= e(setting('address')) ?></li><?php endif; ?>
    </ul>
  </div>

  <form class="form-card" id="form" method="post" action="<?= e(url('/kontak')) ?>" novalidate>
    <?= csrf_field() ?>
    <h2 class="h3">Kirim pesan</h2>
    <div class="field">
      <label for="c-name">Nama</label>
      <input id="c-name" name="name" value="<?= e($val('name')) ?>" required>
      <p class="error"><?= e($errors['name'] ?? '') ?></p>
    </div>
    <div class="field">
      <label for="c-email">Email</label>
      <input id="c-email" name="email" type="email" value="<?= e($val('email')) ?>" required>
      <p class="error"><?= e($errors['email'] ?? '') ?></p>
    </div>
    <div class="field">
      <label for="c-message">Pesan</label>
      <textarea id="c-message" name="message" rows="5" required><?= e($val('message')) ?></textarea>
      <p class="error"><?= e($errors['message'] ?? '') ?></p>
    </div>
    <button class="btn btn--vest" type="submit">Kirim pesan</button>
  </form>
</section>
