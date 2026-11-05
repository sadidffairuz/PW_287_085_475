<?php /** @var string|null $error */ ?>
<main class="login">
  <form class="login__card" method="post" action="<?= e(url('/admin/login')) ?>">
    <?= csrf_field() ?>
    <h1>Masuk admin</h1>
    <p class="muted">Akun demo: <code>admin</code> / <code>admin123</code></p>
    <?php if ($error): ?><p class="alert alert--err" role="alert"><?= e($error) ?></p><?php endif; ?>
    <div class="field">
      <label for="username">Username</label>
      <input id="username" name="username" autocomplete="username" required autofocus>
    </div>
    <div class="field">
      <label for="password">Password</label>
      <input id="password" name="password" type="password" autocomplete="current-password" required>
    </div>
    <button class="btn btn--primary btn--block" type="submit">Masuk</button>
    <p class="back"><a href="<?= e(url('/')) ?>">Kembali ke website</a></p>
  </form>
</main>
