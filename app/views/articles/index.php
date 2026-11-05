<?php /** @var Article[] $articles */ ?>
<section class="page-head">
  <div class="container">
    <h1>Artikel</h1>
    <p>Tips, panduan, dan ide wisata di Malang Raya.</p>
  </div>
</section>
<section class="container section section--flush">
  <div class="grid grid--3">
    <?php if (!$articles): ?><p class="empty">Belum ada artikel.</p><?php endif; ?>
    <?php foreach ($articles as $article): ?>
      <article class="card">
        <a class="card__media" href="<?= e(url('/artikel/' . $article->get('slug'))) ?>" tabindex="-1" aria-hidden="true">
          <?= media($article->get('image'), $article->get('title'), 'rafting') ?>
        </a>
        <div class="card__body">
          <p class="meta"><?= e(format_tanggal($article->get('published_at'))) ?></p>
          <h3><a href="<?= e(url('/artikel/' . $article->get('slug'))) ?>"><?= e($article->get('title')) ?></a></h3>
          <p class="card__text"><?= e($article->get('excerpt')) ?></p>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>
