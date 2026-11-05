<?php /** @var Package $package */ ?>
<article class="card package-card">
  <a class="card__media" href="<?= e(url('/paket/' . $package->get('slug'))) ?>" tabindex="-1" aria-hidden="true">
    <?= media($package->get('image'), $package->get('name'), $package->get('category')) ?>
  </a>
  <div class="card__body">
    <p class="chip chip--<?= e($package->get('category')) ?>"><?= e($package->categoryLabel()) ?></p>
    <h3><a href="<?= e(url('/paket/' . $package->get('slug'))) ?>"><?= e($package->get('name')) ?></a></h3>
    <p class="card__text"><?= e($package->get('summary')) ?></p>
    <div class="card__foot">
      <p class="price">
        <?php if ($package->hasPromo()): ?><s><?= e(rupiah((int) $package->get('price'))) ?></s><?php endif; ?>
        <strong><?= e(rupiah($package->currentPrice())) ?></strong>
        <span>/<?= e($package->unitLabel()) ?> · min. <?= (int) $package->get('min_pax') ?></span>
      </p>
    </div>
  </div>
</article>
