<?php /** @var array $fields  @var array $values  @var array $errors */ ?>
<div class="two-col two-col--wide">
  <form class="panel form" method="post" action="<?= e(url('/admin/pengaturan')) ?>" novalidate>
    <?= csrf_field() ?>
    <div class="panel__head"><h2>Informasi situs</h2></div>
    <?php foreach ($fields as $name => $field): ?>
      <div class="field<?= isset($errors[$name]) ? ' has-error' : '' ?>">
        <label for="s-<?= e($name) ?>"><?= e($field['label']) ?><?php if (!empty($field['required'])): ?> <span class="req">*</span><?php endif; ?></label>
        <input id="s-<?= e($name) ?>" name="<?= e($name) ?>" value="<?= e($values[$name] ?? '') ?>"
               <?= ($field['type'] ?? '') === 'url' ? 'data-preview="#prev-' . e($name) . '" placeholder="https://"' : '' ?>>
        <?php if (($field['type'] ?? '') === 'url'): ?><img id="prev-<?= e($name) ?>" class="preview" alt="Pratinjau gambar" hidden><?php endif; ?>
        <?php if (!empty($field['help'])): ?><p class="help"><?= e($field['help']) ?></p><?php endif; ?>
        <?php if (isset($errors[$name])): ?><p class="error"><?= e($errors[$name]) ?></p><?php endif; ?>
      </div>
    <?php endforeach; ?>
    <div class="form__actions"><button class="btn btn--primary" type="submit">Simpan pengaturan</button></div>
  </form>

  <section class="panel">
    <div class="panel__head"><h2>Data dummy</h2></div>
    <p>Semua data disimpan sebagai file JSON di <code>storage/data/</code>, tanpa database. Kembalikan ke data dummy awal jika ingin mengulang dari nol.</p>
    <form method="post" action="<?= e(url('/admin/pengaturan/reset')) ?>" data-confirm="Semua data (paket, artikel, booking, dll) akan dikembalikan ke data awal. Lanjutkan?">
      <?= csrf_field() ?>
      <button class="btn btn--danger" type="submit">Reset ke data dummy</button>
    </form>
  </section>
</div>
