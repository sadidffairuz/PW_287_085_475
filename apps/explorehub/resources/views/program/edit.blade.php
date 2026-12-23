@extends('layouts.app')

@section('title', 'Edit Program — ' . $program->nama)

@section('content')
  <section class="form-card">
    <h2>Edit Program</h2>
    <p class="subtitle">Memperbarui data ID <code>#{{ $program->id }}</code> di tabel <code>programs</code> melalui Eloquent ORM.</p>

    <form action="{{ route('program.update', $program->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="form-group">
        <label for="nama">Nama Program</label>
        <input
          type="text"
          id="nama"
          name="nama"
          value="{{ old('nama', $program->nama) }}"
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
          required
        >{{ old('deskripsi', $program->deskripsi) }}</textarea>
        @error('deskripsi')
          <div class="field-error">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-group">
        <label for="image">Ganti Gambar Program (Opsional)</label>
        <input
          type="file"
          id="image"
          name="image"
          accept="image/*"
        >
        <small style="display:block;color:#66776c;font-size:12px;margin-top:6px;">
          Kosongkan jika tidak ingin mengganti gambar · Format gambar · Maksimal 2048 KB (2 MB).
        </small>
        @error('image')
          <div class="field-error">{{ $message }}</div>
        @enderror

        @if ($program->image)
          <div class="image-preview-box">
            <img src="{{ asset('storage/' . $program->image) }}" alt="{{ $program->nama }}">
            <div>
              <small style="display:block;font-size:10px;font-weight:800;letter-spacing:0.08em;text-transform:uppercase;color:#66776c;">Gambar Saat Ini</small>
              <code>{{ $program->image }}</code>
            </div>
          </div>
        @endif
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary">Update Program</button>
        <a href="{{ route('program.index') }}" class="btn btn-secondary">Kembali</a>
      </div>
    </form>
  </section>
@endsection
