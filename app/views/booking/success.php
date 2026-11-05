<?php /** @var Booking $booking  @var Package|null $package */
$waText = "Halo Batu Rafting, saya sudah memesan dengan kode {$booking->get('code')}. Mohon konfirmasi jadwalnya.";
?>
<section class="container narrow success">
  <h1>Pemesanan diterima</h1>
  <p class="lead">Terima kasih, <?= e($booking->get('name')) ?>. Simpan kode pemesananmu dan hubungi kami lewat WhatsApp untuk konfirmasi jadwal.</p>

  <dl class="summary">
    <div><dt>Kode pemesanan</dt><dd class="code"><?= e($booking->get('code')) ?></dd></div>
    <div><dt>Paket</dt><dd><?= e($package ? $package->get('name') : '-') ?></dd></div>
    <div><dt>Tanggal</dt><dd><?= e(format_tanggal($booking->get('date'))) ?></dd></div>
    <div><dt>Jumlah</dt><dd><?= (int) $booking->get('pax') ?> <?= e($package ? $package->unitLabel() : '') ?></dd></div>
    <div><dt>Estimasi total</dt><dd><?= e(rupiah((int) $booking->get('total'))) ?></dd></div>
    <div><dt>Status</dt><dd><?= e($booking->statusLabel()) ?></dd></div>
  </dl>

  <div class="actions">
    <a class="btn btn--vest" target="_blank" rel="noopener" href="<?= e(wa_link(setting('wa_booking'), $waText)) ?>">Konfirmasi via WhatsApp</a>
    <a class="btn btn--ghost" href="<?= e(url('/paket')) ?>">Lihat paket lain</a>
  </div>
</section>
