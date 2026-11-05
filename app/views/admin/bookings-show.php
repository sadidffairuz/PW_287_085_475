<?php /** @var Booking $booking  @var Package|null $package */
$waText = "Halo {$booking->get('name')}, kami dari Batu Rafting. Terkait pemesanan {$booking->get('code')}";
?>
<div class="two-col two-col--wide">
  <section class="panel">
    <div class="panel__head">
      <h2><?= e($booking->get('code')) ?></h2>
      <span class="badge badge--<?= e($booking->get('status')) ?>"><?= e($booking->statusLabel()) ?></span>
    </div>
    <dl class="details">
      <div><dt>Nama</dt><dd><?= e($booking->get('name')) ?></dd></div>
      <div><dt>WhatsApp</dt><dd><a href="<?= e(wa_link($booking->get('phone'), $waText)) ?>" target="_blank" rel="noopener"><?= e($booking->get('phone')) ?></a></dd></div>
      <div><dt>Email</dt><dd><?= e($booking->get('email') ?: '-') ?></dd></div>
      <div><dt>Paket</dt><dd><?= e($package ? $package->get('name') : '(paket dihapus)') ?></dd></div>
      <div><dt>Tanggal kegiatan</dt><dd><?= e(format_tanggal($booking->get('date'))) ?></dd></div>
      <div><dt>Jumlah</dt><dd><?= (int) $booking->get('pax') ?> <?= e($package ? $package->unitLabel() : '') ?></dd></div>
      <div><dt>Total</dt><dd><?= e(rupiah((int) $booking->get('total'))) ?></dd></div>
      <div><dt>Catatan</dt><dd><?= e($booking->get('note') ?: '-') ?></dd></div>
      <div><dt>Dibuat</dt><dd><?= e(format_tanggal($booking->get('created_at'))) ?></dd></div>
    </dl>
  </section>

  <section class="panel">
    <div class="panel__head"><h2>Ubah status</h2></div>
    <form method="post" action="<?= e(url('/admin/booking/' . $booking->id() . '/status')) ?>" class="form">
      <?= csrf_field() ?>
      <div class="field">
        <label for="status">Status</label>
        <select id="status" name="status">
          <?php foreach (booking_statuses() as $key => $label): ?>
            <option value="<?= e($key) ?>"<?= $booking->get('status') === $key ? ' selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button class="btn btn--primary" type="submit">Simpan status</button>
    </form>
    <hr>
    <form method="post" action="<?= e(url('/admin/booking/' . $booking->id() . '/hapus')) ?>" data-confirm="Hapus booking ini?">
      <?= csrf_field() ?>
      <button class="btn btn--danger" type="submit">Hapus booking</button>
    </form>
    <p><a href="<?= e(url('/admin/booking')) ?>">&larr; Kembali ke daftar</a></p>
  </section>
</div>
