<?php /** @var GalleryItem[] $items */ ?>
<section class="page-head">
  <div class="container">
    <h1>Galeri</h1>
    <p>Klik foto untuk memperbesar.</p>
  </div>
</section>
<section class="container section section--flush">
  <div class="gallery">
    <?php if (!$items): ?><p class="empty">Belum ada foto.</p><?php endif; ?>
    <?php foreach ($items as $item): ?>
      <button type="button" class="gallery__item" data-full="<?= e($item->get('image')) ?>" data-caption="<?= e($item->get('title')) ?>">
        <?= media($item->get('image'), $item->get('title'), $item->get('category')) ?>
        <span><?= e($item->get('title')) ?></span>
      </button>
    <?php endforeach; ?>
  </div>
</section>
