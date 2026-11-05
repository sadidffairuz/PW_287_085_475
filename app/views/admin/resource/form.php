<?php /** @var array $fields  @var array $values  @var array $errors  @var string $action  @var string $segment */ ?>
<form class="panel form" method="post" action="<?= e(url($action)) ?>" novalidate>
  <?= csrf_field() ?>
  <?php if ($errors): ?><p class="alert alert--err" role="alert">Ada isian yang perlu diperbaiki.</p><?php endif; ?>

  <?php foreach ($fields as $name => $field):
      $type  = $field['type'] ?? 'text';
      $value = $values[$name] ?? '';
      $id    = 'f-' . $name;
  ?>
    <div class="field<?= isset($errors[$name]) ? ' has-error' : '' ?>">
      <?php if ($type === 'checkbox'): ?>
        <label class="check"><input type="checkbox" name="<?= e($name) ?>" value="1"<?= $value ? ' checked' : '' ?>> <?= e($field['label']) ?></label>
      <?php else: ?>
        <label for="<?= e($id) ?>"><?= e($field['label']) ?><?php if (!empty($field['required'])): ?> <span class="req">*</span><?php endif; ?></label>
        <?php if ($type === 'textarea' || $type === 'lines'): ?>
          <textarea id="<?= e($id) ?>" name="<?= e($name) ?>" rows="<?= (int) ($field['rows'] ?? ($type === 'lines' ? 7 : 3)) ?>"><?= e(is_array($value) ? implode("\n", $value) : $value) ?></textarea>
        <?php elseif ($type === 'select'): ?>
          <select id="<?= e($id) ?>" name="<?= e($name) ?>">
            <?php foreach ($field['options'] as $optValue => $optLabel): ?>
              <option value="<?= e($optValue) ?>"<?= (string) $value === (string) $optValue ? ' selected' : '' ?>><?= e($optLabel) ?></option>
            <?php endforeach; ?>
          </select>
        <?php else: ?>
          <input id="<?= e($id) ?>" name="<?= e($name) ?>" value="<?= e($value) ?>"
                 type="<?= $type === 'number' ? 'number' : ($type === 'date' ? 'date' : 'text') ?>"
                 <?= isset($field['min']) ? 'min="' . (int) $field['min'] . '"' : '' ?>
                 <?= $type === 'url' ? 'data-preview="#prev-' . e($name) . '" inputmode="url" placeholder="https://"' : '' ?>>
          <?php if ($type === 'url'): ?><img id="prev-<?= e($name) ?>" class="preview" alt="Pratinjau gambar" hidden><?php endif; ?>
        <?php endif; ?>
      <?php endif; ?>
      <?php if (!empty($field['help'])): ?><p class="help"><?= e($field['help']) ?></p><?php endif; ?>
      <?php if (isset($errors[$name])): ?><p class="error"><?= e($errors[$name]) ?></p><?php endif; ?>
    </div>
  <?php endforeach; ?>

  <div class="form__actions">
    <button class="btn btn--primary" type="submit">Simpan</button>
    <a class="btn" href="<?= e(url("/admin/$segment")) ?>">Batal</a>
  </div>
</form>
