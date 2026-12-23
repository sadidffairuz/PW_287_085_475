@extends('layouts.app')

@section('title', 'Tambah Program')

@section('content')
  <section class="form-card">
    <h2>Tambah Program Baru</h2>
    <p class="subtitle">
      Lengkapi data dan unggah gambar program. File disimpan ke <code>storage/app/public/programs</code>
      dan path-nya disimpan di kolom <code>image</code>.
    </p>

    <form action="{{ route('program.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="form-group">
        <label for="nama">Nama Program</label>
        <input
          type="text"
          id="nama"
          name="nama"
          value="{{ old('nama') }}"
          placeholder="Contoh: Tandem Paragliding Gunung Banyak"
          required
        >
        <small style="display:block;color:#66776c;font-size:12px;margin-top:6px;">Wajib diisi, maksimal 100 karakter.</small>
        @error('nama')
          <div class="field-error">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-group">
        <label for="deskripsi">Deskripsi Program</label>
        <textarea
          id="deskripsi"
          name="deskripsi"
          placeholder="Jelaskan pengalaman, lokasi, durasi, atau keunggulan program ini..."
          required
        >{{ old('deskripsi') }}</textarea>
        @error('deskripsi')
          <div class="field-error">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-group">
        <label for="image">Gambar Program</label>
        <input
          type="file"
          id="image"
          name="image"
          accept="image/*"
          required
        >
        <small style="display:block;color:#66776c;font-size:12px;margin-top:6px;">
          Wajib diunggah · Format gambar (JPG, PNG, WebP, GIF) · Maksimal 2048 KB (2 MB).
        </small>
        @error('image')
          <div class="field-error">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary">Simpan Program</button>
        <a href="{{ route('program.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </section>
@endsection
