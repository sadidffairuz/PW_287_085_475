<?php /** @var array $stats  @var Booking[] $recent  @var array $perPackage */
$max = $perPackage ? max($perPackage) : 1;
?>
<div class="stats">
  <div class="stat"><p>Paket aktif</p><strong><?= (int) $stats['packages'] ?></strong></div>
  <div class="stat stat--hot"><p>Booking baru</p><strong><?= (int) $stats['new'] ?></strong></div>
  <div class="stat"><p>Total booking</p><strong><?= (int) $stats['bookings'] ?></strong></div>
  <div class="stat"><p>Estimasi pendapatan (terkonfirmasi + selesai)</p><strong><?= e(rupiah((int) $stats['revenue'])) ?></strong></div>
</div>

<div class="two-col">
  <section class="panel">
    <div class="panel__head"><h2>Booking terbaru</h2><a href="<?= e(url('/admin/booking')) ?>">Lihat semua</a></div>
    <?php if (!$recent): ?><p class="empty">Belum ada booking.</p><?php else: ?>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Kode</th><th>Nama</th><th>Tanggal</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($recent as $b): ?>
          <tr>
            <td><a href="<?= e(url('/admin/booking/' . $b->id())) ?>"><?= e($b->get('code')) ?></a></td>
            <td><?= e($b->get('name')) ?></td>
            <td class="nowrap"><?= e(format_tanggal($b->get('date'))) ?></td>
            <td><span class="badge badge--<?= e($b->get('status')) ?>"><?= e($b->statusLabel()) ?></span></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </section>

  <section class="panel">
    <div class="panel__head"><h2>Booking per paket</h2></div>
    <?php if (!$perPackage): ?><p class="empty">Belum ada data.</p><?php endif; ?>
    <ul class="bars">
      <?php foreach ($perPackage as $name => $count): ?>
        <li>
          <span class="bars__label"><?= e($name) ?></span>
          <span class="bars__track"><span style="width: <?= round($count / $max * 100) ?>%"></span></span>
          <span class="bars__value"><?= (int) $count ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
    <p class="muted small">Tidak termasuk booking yang dibatalkan.</p>
  </section>
</div>
