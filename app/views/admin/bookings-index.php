<?php /** @var Booking[] $bookings  @var string $status */ ?>
<div class="panel">
  <div class="panel__head">
    <div class="tabs" role="group" aria-label="Filter status">
      <a href="<?= e(url('/admin/booking')) ?>" class="<?= $status === '' ? 'is-active' : '' ?>">Semua</a>
      <?php foreach (booking_statuses() as $key => $label): ?>
        <a href="<?= e(url('/admin/booking?status=' . $key)) ?>" class="<?= $status === $key ? 'is-active' : '' ?>"><?= e($label) ?></a>
      <?php endforeach; ?>
    </div>
    <input type="search" class="table-search" placeholder="Cari di tabel…" data-table-search="#data-table" aria-label="Cari di tabel">
  </div>
  <?php if (!$bookings): ?>
    <p class="empty">Tidak ada booking pada filter ini.</p>
  <?php else: ?>
  <div class="table-wrap">
    <table id="data-table">
      <thead><tr><th>Kode</th><th>Nama</th><th>Paket</th><th>Tanggal</th><th>Jumlah</th><th>Total</th><th>Status</th></tr></thead>
      <tbody>
      <?php foreach ($bookings as $b): $pkg = $b->package(); ?>
        <tr>
          <td><a href="<?= e(url('/admin/booking/' . $b->id())) ?>"><?= e($b->get('code')) ?></a></td>
          <td><?= e($b->get('name')) ?></td>
          <td><?= e($pkg ? $pkg->get('name') : '(dihapus)') ?></td>
          <td class="nowrap"><?= e(format_tanggal($b->get('date'))) ?></td>
          <td><?= (int) $b->get('pax') ?></td>
          <td><?= e(rupiah((int) $b->get('total'))) ?></td>
          <td><span class="badge badge--<?= e($b->get('status')) ?>"><?= e($b->statusLabel()) ?></span></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>
