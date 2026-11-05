<?php
/** @var Package $package  @var array $errors  @var array $values */
$min = (int) $package->get('min_pax');
$val = fn(string $key, $default = '') => $values[$key] ?? $default;
$waText = 'Halo Batu Rafting, saya ingin booking ' . $package->get('name') . '.';
?>
<section class="container detail">
  <nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="<?= e(url('/paket')) ?>">Paket</a> <span aria-hidden="true">/</span> <span><?= e($package->get('name')) ?></span>
  </nav>

  <div class="detail__grid">
    <div class="detail__main">
      <?= media($package->get('image'), $package->get('name'), $package->get('category'), 'detail__media') ?>
      <p class="chip chip--<?= e($package->get('category')) ?>"><?= e($package->categoryLabel()) ?></p>
      <h1><?= e($package->get('name')) ?></h1>
      <p class="lead"><?= e($package->get('summary')) ?></p>

      <h2 class="h3">Yang kamu dapatkan</h2>
      <ul class="checklist">
        <?php foreach ($package->facilities() as $facility): ?>
          <li><?= e($facility) ?></li>
        <?php endforeach; ?>
      </ul>
      <?php if ($package->get('note')): ?>
        <p class="note"><?= e($package->get('note')) ?></p>
      <?php endif; ?>
    </div>

    <aside class="detail__side" id="pesan">
      <form class="booking" id="booking-form" method="post" action="<?= e(url('/booking')) ?>" novalidate
            data-price="<?= $package->currentPrice() ?>" data-min="<?= $min ?>" data-unit="<?= e($package->unitLabel()) ?>"
            data-package="<?= e($package->get('name')) ?>" data-wa="<?= e(wa_number(setting('wa_booking'))) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="package_id" value="<?= $package->id() ?>">

        <p class="price price--lg">
          <?php if ($package->hasPromo()): ?><s><?= e(rupiah((int) $package->get('price'))) ?></s><?php endif; ?>
          <strong><?= e(rupiah($package->currentPrice())) ?></strong>
          <span>/<?= e($package->unitLabel()) ?></span>
        </p>
        <p class="muted">Minimal pemesanan <?= $min ?> <?= e($package->unitLabel()) ?>.</p>

        <?php if ($errors): ?>
          <p class="alert alert--err" role="alert">Periksa kembali isian formulir di bawah.</p>
        <?php endif; ?>

        <div class="field">
          <label for="b-name">Nama lengkap</label>
          <input id="b-name" name="name" value="<?= e($val('name')) ?>" autocomplete="name" required>
          <p class="error" data-error-for="name"><?= e($errors['name'] ?? '') ?></p>
        </div>
        <div class="field">
          <label for="b-phone">Nomor WhatsApp</label>
          <input id="b-phone" name="phone" type="tel" value="<?= e($val('phone')) ?>" placeholder="0812…" autocomplete="tel" required>
          <p class="error" data-error-for="phone"><?= e($errors['phone'] ?? '') ?></p>
        </div>
        <div class="field">
          <label for="b-email">Email <span class="optional">(opsional)</span></label>
          <input id="b-email" name="email" type="email" value="<?= e($val('email')) ?>" autocomplete="email">
          <p class="error" data-error-for="email"><?= e($errors['email'] ?? '') ?></p>
        </div>
        <div class="field-row">
          <div class="field">
            <label for="b-date">Tanggal</label>
            <input id="b-date" name="date" type="date" min="<?= date('Y-m-d') ?>" value="<?= e($val('date')) ?>" required>
            <p class="error" data-error-for="date"><?= e($errors['date'] ?? '') ?></p>
          </div>
          <div class="field">
            <label for="b-pax">Jumlah <?= e($package->unitLabel()) ?></label>
            <input id="b-pax" name="pax" type="number" min="<?= $min ?>" value="<?= e($val('pax', $min)) ?>" required>
            <p class="error" data-error-for="pax"><?= e($errors['pax'] ?? '') ?></p>
          </div>
        </div>
        <div class="field">
          <label for="b-note">Catatan <span class="optional">(opsional)</span></label>
          <textarea id="b-note" name="note" rows="2"><?= e($val('note')) ?></textarea>
        </div>

        <p class="total">Estimasi total <strong id="total-price"><?= e(rupiah($package->total((int) $val('pax', $min)))) ?></strong></p>

        <button class="btn btn--vest btn--block" type="submit">Kirim pemesanan</button>
        <button class="btn btn--ghost btn--block" type="button" id="wa-button" data-text="<?= e($waText) ?>">Tanya via WhatsApp</button>
      </form>
    </aside>
  </div>
</section>
