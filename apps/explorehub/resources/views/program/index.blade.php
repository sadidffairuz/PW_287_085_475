@extends('layouts.app')

@section('title', 'Program Management')

@section('hero')
  <section class="hero">
    <div class="hero-inner">
      <div>
        <span class="hero-badge">Sprint 10 · File Upload, Storage &amp; Display</span>
        <h1>Manajemen Program<br><em>ExploreHub</em></h1>
        <p>
          Kelola program petualangan lengkap dengan unggahan gambar yang divalidasi
          (<code>required|image|max:2048</code>), disimpan pada <code>storage/app/public/programs</code>,
          dan ditampilkan langsung menggunakan path dari database.
        </p>
      </div>

      <div class="hero-meta-card">
        <small>Arsitektur Terintegrasi</small>
        <div class="hero-meta-row">
          <span>Storage Disk</span>
          <code>public / programs</code>
        </div>
        <div class="hero-meta-row">
          <span>Kolom DB</span>
          <code>programs.image</code>
        </div>
        <div class="hero-meta-row">
          <span>Protected API</span>
          <code>/api/programs (JWT)</code>
        </div>
        <div class="hero-meta-row">
          <span>Controller</span>
          <code>ProgramController</code>
        </div>
      </div>
    </div>
  </section>
@endsection

@section('content')
  <section class="stats-strip">
    <div class="stat-card">
      <small>Total Program (Database)</small>
      <strong>{{ $totalPrograms }} Program</strong>
    </div>
    <div class="stat-card">
      <small>Sumber Data &amp; Aset</small>
      <span class="stat-pill"><span class="stat-dot"></span> DB + Public Storage</span>
    </div>
    <div class="stat-card">
      <small>Pembaruan Terakhir</small>
      <strong style="font-size: 16px;">
        {{ $latestUpdated ? \Carbon\Carbon::parse($latestUpdated)->format('d M Y, H:i') : 'Belum ada data' }}
      </strong>
    </div>
  </section>

  <section class="panel">
    <div class="panel-header">
      <div class="panel-title">
        <h2>Daftar Program ExploreHub</h2>
        <p>Menampilkan {{ $programs->count() }} program dari tabel <code>programs</code> beserta gambar dari storage.</p>
      </div>

      <div class="toolbar-actions">
        <form class="search-form" method="GET" action="{{ route('program.index') }}">
          <input type="text" name="q" placeholder="Cari nama atau deskripsi..." value="{{ $q }}">
          <button class="btn btn-secondary btn-sm" type="submit">Cari</button>
          @if ($q !== '')
            <a class="btn btn-secondary btn-sm" href="{{ route('program.index') }}">Reset</a>
          @endif
        </form>

        <a class="btn btn-accent btn-sm" href="{{ route('program.create') }}">+ Tambah Program</a>
      </div>
    </div>

    @if ($programs->isEmpty())
      <div class="empty-state">
        <h3>Belum Ada Data Program</h3>
        <p>
          @if ($q !== '')
            Tidak ditemukan program dengan kata kunci "<strong>{{ $q }}</strong>".
          @else
            Database tabel <code>programs</code> masih kosong. Tambahkan program pertama Anda.
          @endif
        </p>
        <a class="btn btn-primary" href="{{ route('program.create') }}">+ Tambah Program Pertama</a>
      </div>
    @else
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>No</th>
              <th>Gambar</th>
              <th>Nama Program</th>
              <th>Deskripsi</th>
              <th>Dibuat</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($programs as $index => $program)
              <tr>
                <td class="row-num">{{ $index + 1 }}</td>
                <td>
                  @if ($program->image)
                    <img
                      class="prog-thumb"
                      src="{{ asset('storage/' . $program->image) }}"
                      alt="{{ $program->nama }}"
                      loading="lazy"
                    >
                  @else
                    <div class="prog-thumb-empty">Belum ada<br>gambar</div>
                  @endif
                </td>
                <td>
                  <a class="prog-name" href="{{ route('program.show', $program->id) }}">{{ $program->nama }}</a>
                  <span class="prog-id">
                    ID: #{{ $program->id }}
                    @if ($program->image)
                      · <code>{{ \Illuminate\Support\Str::limit($program->image, 26) }}</code>
                    @endif
                  </span>
                </td>
                <td class="prog-desc">{{ \Illuminate\Support\Str::limit($program->deskripsi, 120) }}</td>
                <td class="prog-date">
                  {{ $program->created_at ? $program->created_at->format('d M Y') : '-' }}
                </td>
                <td>
                  <div class="action-group">
                    <a class="btn btn-secondary btn-sm" href="{{ route('program.show', $program->id) }}">Lihat</a>
                    <a class="btn btn-primary btn-sm" href="{{ route('program.edit', $program->id) }}">Edit</a>
                    <form action="{{ route('program.destroy', $program->id) }}" method="POST"
                          data-name="{{ $program->nama }}"
                          onsubmit="return confirm('Yakin ingin menghapus program ' + this.dataset.name + '?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </section>
@endsection
