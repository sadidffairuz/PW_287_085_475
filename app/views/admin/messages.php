<?php /** @var Message[] $messages */ ?>
<div class="panel">
  <?php if (!$messages): ?><p class="empty">Belum ada pesan masuk.</p><?php endif; ?>
  <ul class="messages">
    <?php foreach ($messages as $m): ?>
      <li class="<?= $m->isRead() ? '' : 'is-unread' ?>">
        <div class="messages__head">
          <strong><?= e($m->get('name')) ?></strong>
          <a href="mailto:<?= e($m->get('email')) ?>"><?= e($m->get('email')) ?></a>
          <span class="muted"><?= e(format_tanggal($m->get('created_at'))) ?></span>
        </div>
        <p><?= nl2br(e($m->get('message'))) ?></p>
        <div class="messages__actions">
          <?php if (!$m->isRead()): ?>
            <form method="post" action="<?= e(url('/admin/pesan/' . $m->id() . '/baca')) ?>"><?= csrf_field() ?><button class="btn btn--sm" type="submit">Tandai dibaca</button></form>
          <?php endif; ?>
          <form method="post" action="<?= e(url('/admin/pesan/' . $m->id() . '/hapus')) ?>" data-confirm="Hapus pesan ini?"><?= csrf_field() ?><button class="btn btn--sm btn--danger" type="submit">Hapus</button></form>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
</div>
