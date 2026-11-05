<?php /** @var Article $article  @var Article[] $others */ ?>
<article class="container narrow article">
  <nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="<?= e(url('/artikel')) ?>">Artikel</a> <span aria-hidden="true">/</span> <span><?= e(truncate($article->get('title'), 40)) ?></span>
  </nav>
  <h1><?= e($article->get('title')) ?></h1>
  <p class="meta"><?= e(format_tanggal($article->get('published_at'))) ?></p>
  <?= media($article->get('image'), $article->get('title'), 'rafting', 'detail__media') ?>
  <?php foreach ($article->paragraphs() as $paragraph): ?>
    <p><?= nl2br(e($paragraph)) ?></p>
  <?php endforeach; ?>
</article>

<?php if ($others): ?>
<section class="container section">
  <h2 class="h3">Artikel lainnya</h2>
  <ul class="plain-list">
    <?php foreach ($others as $other): ?>
      <li><a href="<?= e(url('/artikel/' . $other->get('slug'))) ?>"><?= e($other->get('title')) ?></a></li>
    <?php endforeach; ?>
  </ul>
</section>
<?php endif; ?>
