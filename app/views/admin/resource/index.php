<?php /** @var Model[] $items  @var array $columns  @var string $segment  @var string $singular */ ?>
<div class="panel">
  <div class="panel__head">
    <input type="search" class="table-search" placeholder="Cari di tabel…" data-table-search="#data-table" aria-label="Cari di tabel">
    <a class="btn btn--primary" href="<?= e(url("/admin/$segment/baru")) ?>">Tambah <?= e(strtolower($singular)) ?></a>
  </div>
  <?php if (!$items): ?>
    <p class="empty">Belum ada data. Klik “Tambah <?= e(strtolower($singular)) ?>” untuk mengisi.</p>
  <?php else: ?>
  <div class="table-wrap">
    <table id="data-table">
      <thead>
        <tr>
          <?php foreach ($columns as $label): ?><th><?= e($label) ?></th><?php endforeach; ?>
          <th class="col-actions">Aksi</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($items as $item): ?>
        <tr>
          <?php foreach ($columns as $key => $label): ?>
            <td><?= e(truncate($item->display($key), 70)) ?></td>
          <?php endforeach; ?>
          <td class="col-actions">
            <a class="btn btn--sm" href="<?= e(url("/admin/$segment/{$item->id()}/ubah")) ?>">Ubah</a>
            <form method="post" action="<?= e(url("/admin/$segment/{$item->id()}/hapus")) ?>" data-confirm="Hapus data ini? Tindakan tidak bisa dibatalkan.">
              <?= csrf_field() ?>
              <button class="btn btn--sm btn--danger" type="submit">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>
