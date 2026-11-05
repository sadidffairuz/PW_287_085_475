<?php
/** @var Package[] $featured  @var Article[] $articles */
$heroImage = setting('hero_image');

// Langkah-langkah trip rafting (array dilooping oleh PHP, lalu dikontrol JavaScript)
$steps = [
    ['Briefing & safety set', 'Peserta mendapat pengarahan dan dilengkapi safety set: pelampung, helm, dan dayung.'],
    ['Menuju titik start', 'Kendaraan pengangkut membawa rombongan ke titik awal pengarungan.'],
    ['Arung jeram 12 km', 'Susuri sungai grade 3 bersama guide berpengalaman dan tim rescue yang mengawal. Waktu di atas air sekitar 2–3 jam.'],
    ['Rest area', 'Berhenti sejenak untuk snack dan tea break di rest area.'],
    ['Selesai', 'Pengarungan selesai. Makan siang sudah termasuk dalam paket.'],
];
$faq = [
    ['Berapa lama arung jeram berlangsung?', 'Sekitar 2–3 jam di atas air untuk rute sepanjang 12 km di sungai bergrade 3.'],
    ['Apa saja yang termasuk di paket rafting?', 'Makan siang, rafting 12 km, safety set (pelampung, helm, dayung), guide berpengalaman, rescue team, snack dan tea break, serta kendaraan pengangkut.'],
    ['Berapa minimal peserta?', 'Berbeda untuk tiap paket. Paket rafting mulai 10 orang, paket outbound umumnya 25–30 orang. Cek detail di halaman paket.'],
    ['Bagaimana cara memesan?', 'Pilih paket, isi formulir pemesanan di halaman detail, atau hubungi kami lewat WhatsApp. Tim kami akan mengonfirmasi jadwal.'],
];
?>
<section class="hero">
  <div class="container hero__grid">
    <div class="hero__text">
      <h1>Arung jeram grade 3 sepanjang 12 km di Kota Batu</h1>
      <p class="lead">Dua sampai tiga jam di atas air bersama guide berpengalaman dan tim rescue. Cocok untuk gathering kantor, study tour, dan liburan bersama teman.</p>
      <div class="actions">
        <a class="btn btn--vest" href="<?= e(url('/paket')) ?>">Lihat paket</a>
        <a class="btn btn--ghost" href="<?= e(wa_link(setting('wa_booking'), 'Halo Batu Rafting, saya ingin booking.')) ?>" target="_blank" rel="noopener">Booking via WhatsApp</a>
      </div>
    </div>
    <div class="hero__visual">
      <?= media($heroImage, 'Rafting di Batu Rafting', 'rafting', 'hero__media') ?>
    </div>
  </div>
  <svg class="hero__wave" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true">
    <path d="M0 40c120 36 240 36 360 0s240-36 360 0 240 36 360 0 240-36 360 0v40H0z" fill="#fff"/>
  </svg>
</section>

<section class="container facts" aria-label="Fakta singkat">
  <p><strong>Sejak Mei 2013</strong> dibuka resmi untuk umum</p>
  <p><strong>Sungai grade 3</strong> favorit di Kota Batu</p>
  <p><strong>12 km</strong> rute pengarungan</p>
  <p><strong>2–3 jam</strong> di atas air</p>
</section>

<section class="section container" id="alur">
  <div class="section__head">
    <h2>Seperti apa alur trip rafting?</h2>
    <p>Klik setiap tahap untuk melihat apa yang terjadi. Urutan ini contoh gambaran umum dan bisa disesuaikan dengan jadwal rombongan.</p>
  </div>
  <div class="route" data-route>
    <ol class="route__steps">
      <?php foreach ($steps as $i => [$stepTitle, $stepText]): ?>
        <li>
          <button type="button" class="route__step<?= $i === 2 ? ' is-active' : '' ?>"
                  data-title="<?= e($stepTitle) ?>" data-text="<?= e($stepText) ?>" data-index="<?= $i + 1 ?>"
                  aria-pressed="<?= $i === 2 ? 'true' : 'false' ?>">
            <span class="route__dot"></span>
            <span><?= e($stepTitle) ?></span>
          </button>
        </li>
      <?php endforeach; ?>
    </ol>
    <div class="route__panel" aria-live="polite">
      <p class="route__count">Tahap <span data-route-index>3</span> dari <?= count($steps) ?></p>
      <h3 data-route-title><?= e($steps[2][0]) ?></h3>
      <p data-route-text><?= e($steps[2][1]) ?></p>
      <div class="meter" aria-hidden="true"><span data-route-meter style="width:60%"></span></div>
    </div>
  </div>
</section>

<section class="section section--tint">
  <div class="container">
    <div class="section__head section__head--row">
      <div>
        <h2>Paket pilihan</h2>
        <p>Harga per orang kecuali disebutkan lain. Minimal peserta berbeda untuk tiap paket.</p>
      </div>
      <a class="link-arrow" href="<?= e(url('/paket')) ?>">Semua paket</a>
    </div>
    <div class="grid grid--4">
      <?php if (count($featured) === 0): ?>
        <p class="empty">Belum ada paket unggulan. Tandai paket di halaman admin.</p>
      <?php endif; ?>
      <?php foreach ($featured as $package): ?>
        <?php partial('package-card', ['package' => $package]); ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section container">
  <div class="section__head">
    <h2>Pilih sesuai rombonganmu</h2>
  </div>
  <div class="audience">
    <a href="<?= e(url('/paket?kategori=outbound')) ?>">
      <h3>Kantor & komunitas</h3>
      <p>Outbound, training motivasi, dan gabungan outbound + rafting untuk memperkuat kerja sama tim.</p>
    </a>
    <a href="<?= e(url('/paket?kategori=rafting')) ?>">
      <h3>Teman & keluarga</h3>
      <p>Paket rafting 12 km dengan guide dan rescue team, mulai dari 10 orang.</p>
    </a>
    <a href="<?= e(url('/paket?kategori=outbound')) ?>">
      <h3>Anak & sekolah</h3>
      <p>Paket outbound anak dengan permainan yang dipandu instruktur berpengalaman.</p>
    </a>
  </div>
</section>

<?php if (count($articles) > 0): ?>
<section class="section section--tint">
  <div class="container">
    <div class="section__head section__head--row">
      <h2>Artikel terbaru</h2>
      <a class="link-arrow" href="<?= e(url('/artikel')) ?>">Semua artikel</a>
    </div>
    <div class="grid grid--3">
      <?php foreach ($articles as $article): ?>
        <article class="card">
          <a class="card__media" href="<?= e(url('/artikel/' . $article->get('slug'))) ?>" tabindex="-1" aria-hidden="true">
            <?= media($article->get('image'), $article->get('title'), 'rafting') ?>
          </a>
          <div class="card__body">
            <p class="meta"><?= e(format_tanggal($article->get('published_at'))) ?></p>
            <h3><a href="<?= e(url('/artikel/' . $article->get('slug'))) ?>"><?= e($article->get('title')) ?></a></h3>
            <p class="card__text"><?= e(truncate($article->get('excerpt'), 110)) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section container faq">
  <div class="section__head"><h2>Pertanyaan yang sering diajukan</h2></div>
  <?php foreach ($faq as [$question, $answer]): ?>
    <details>
      <summary><?= e($question) ?></summary>
      <p><?= e($answer) ?></p>
    </details>
  <?php endforeach; ?>
</section>

<section class="cta">
  <div class="container cta__inner">
    <h2>Rencanakan trip rombonganmu</h2>
    <p>Ceritakan jumlah peserta dan tanggal yang kamu inginkan. Kami bantu pilihkan paket yang pas.</p>
    <a class="btn btn--vest" href="<?= e(wa_link(setting('wa_booking'), 'Halo Batu Rafting, saya ingin booking.')) ?>" target="_blank" rel="noopener">Chat via WhatsApp</a>
  </div>
</section>
