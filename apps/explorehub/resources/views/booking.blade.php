<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Booking — ExploreHub</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body class="booking-page">
  <header class="booking-nav">
    <a class="brand light-brand" href="{{ route('home') }}"><span class="brand-mark">EH</span><span>Explore<span>Hub</span></span></a>
    <nav>
      <a href="{{ route('home') }}">Beranda</a>
      <a href="{{ route('program.index') }}">Program (CRUD)</a>
      <a href="{{ route('integrasi') }}">Integrasi API</a>
      <a href="{{ route('maps') }}">Peta</a>
      <a href="{{ route('booking') }}">Booking</a>
    </nav>
    <a class="whatsapp-top" href="https://wa.me/6281234567890?text=Halo%20ExploreHub%2C%20saya%20ingin%20bertanya%20tentang%20booking." target="_blank" rel="noopener">◉ WhatsApp</a>
  </header>

  <main class="booking-main">
    <section class="booking-intro">
      <p class="eyebrow">RESERVASI PENGALAMAN</p>
      <h1>Rencanakan perjalanan<br><em>tanpa ribet.</em></h1>
      <p>Pilih destinasi, tanggal, dan jumlah peserta. Setelah itu kamu bisa menghubungi penyedia untuk konfirmasi ketersediaan.</p>
      <div class="booking-trust"><span>01 Pilih</span><span>02 Cek jadwal</span><span>03 Konfirmasi</span></div>
    </section>

    <section class="booking-card">
      <div class="booking-card-top">
        <div><small>EXPLOREHUB BOOKING</small><h2>Mulai reservasi</h2></div>
        <span class="status-pill">● Jadwal real-time*</span>
      </div>

      <form id="bookingForm">
        <div class="form-group full">
          <label for="activity">Pengalaman</label>
          <select id="activity" required>
            <option value="">Pilih pengalaman</option>
            <option>Rafting</option><option>Camping</option><option>Offroad</option>
            <option>Trekking</option><option>Diving &amp; Snorkeling</option><option>Paralayang</option>
            <option>Outbound</option><option>Wisata Alam</option>
          </select>
        </div>

        <div class="form-grid">
          <div class="form-group">
            <label for="destination">Destinasi</label>
            <input id="destination" type="text" placeholder="Kota / daerah" required>
          </div>
          <div class="form-group">
            <label for="date">Tanggal</label>
            <input id="date" type="date" required>
          </div>
          <div class="form-group">
            <label for="people">Jumlah peserta</label>
            <input id="people" type="number" min="1" value="2" required>
          </div>
          <div class="form-group">
            <label for="name">Nama pemesan</label>
            <input id="name" type="text" placeholder="Nama lengkap" required>
          </div>
          <div class="form-group">
            <label for="phone">Nomor WhatsApp</label>
            <input id="phone" type="tel" placeholder="08xxxxxxxxxx" required>
          </div>
          <div class="form-group">
            <label for="notes">Catatan <span>(opsional)</span></label>
            <input id="notes" type="text" placeholder="Contoh: butuh jemputan">
          </div>
        </div>

        <button class="submit-booking" type="submit">Cek Ketersediaan &amp; Lanjut →</button>
        <p class="form-note">* Pada tahap prototype ini, data booking belum tersimpan ke database.</p>
      </form>

      <div id="bookingSuccess" class="booking-success" hidden>
        <span class="success-icon">✓</span>
        <div>
          <small>PERMINTAAN SIAP</small>
          <h3 id="successTitle">Booking berhasil disiapkan.</h3>
          <p id="successText"></p>
          <a id="waLink" class="button button-green" target="_blank" rel="noopener">Konfirmasi via WhatsApp →</a>
        </div>
      </div>
    </section>
  </main>

  <script>
    const params = new URLSearchParams(window.location.search);
    const activitySelect = document.getElementById('activity');
    const destInput = document.getElementById('destination');
    const paramAct = params.get('activity');
    const paramDest = params.get('destination');

    if (paramAct) {
      const match = [...activitySelect.options].find(o => o.text.toLowerCase() === paramAct.toLowerCase());
      if (match) {
        match.selected = true;
      } else {
        const opt = document.createElement('option');
        opt.textContent = paramAct;
        opt.value = paramAct;
        opt.selected = true;
        activitySelect.appendChild(opt);
      }
    }
    if (paramDest) destInput.value = paramDest;

    document.getElementById('bookingForm').addEventListener('submit', (e) => {
      e.preventDefault();
      const activity = activitySelect.value;
      const dest = destInput.value.trim();
      const date = document.getElementById('date').value;
      const people = document.getElementById('people').value;
      const name = document.getElementById('name').value.trim();
      const phone = document.getElementById('phone').value.trim();
      const notes = document.getElementById('notes').value.trim();

      const msg = `Halo ExploreHub! Saya ${name} (${phone}) ingin booking:\n- Aktivitas: ${activity}\n- Destinasi: ${dest}\n- Tanggal: ${date}\n- Peserta: ${people} orang${notes ? `\n- Catatan: ${notes}` : ''}`;
      document.getElementById('successTitle').textContent = `Booking ${activity} siap dikirim.`;
      document.getElementById('successText').textContent = `${name} · ${dest} · ${date} · ${people} peserta`;
      document.getElementById('waLink').href = `https://wa.me/6281234567890?text=${encodeURIComponent(msg)}`;
      document.getElementById('bookingSuccess').hidden = false;
      document.getElementById('bookingSuccess').scrollIntoView({ behavior: 'smooth', block: 'center' });
    });
  </script>
</body>
</html>
