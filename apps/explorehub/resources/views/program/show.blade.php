@extends('layouts.app')

@section('title', $program->nama)

@section('content')
  <section class="form-card">
    <span style="display:inline-block;background:rgba(215,107,45,0.14);color:var(--sand-dark);padding:5px 12px;border-radius:999px;font-size:11px;font-weight:800;letter-spacing:0.1em;text-transform:uppercase;margin-bottom:12px;">
      Detail Program · Program::find({{ $program->id }})
    </span>

    <h2>{{ $program->nama }}</h2>

    @if ($program->image)
      <div class="detail-image-wrap">
        <img src="{{ asset('storage/' . $program->image) }}" alt="{{ $program->nama }}">
        <div class="detail-image-caption">
          Path database: <code>{{ $program->image }}</code> · URL publik: <code>/storage/{{ $program->image }}</code>
        </div>
      </div>
    @else
      <div class="detail-image-wrap" style="padding:26px;text-align:center;color:#66776c;font-size:13px;">
        Belum ada gambar untuk program ini. Klik <strong>Edit Program</strong> untuk mengunggah gambar.
      </div>
    @endif

    <div class="detail-meta">
      <div>
        <small>ID Record</small>
        <strong>#{{ $program->id }}</strong>
      </div>
      <div>
        <small>Dibuat (created_at)</small>
        <strong>{{ $program->created_at ? $program->created_at->format('d M Y, H:i') : '-' }}</strong>
      </div>
      <div>
        <small>Diperbarui (updated_at)</small>
        <strong>{{ $program->updated_at ? $program->updated_at->format('d M Y, H:i') : '-' }}</strong>
      </div>
    </div>

    <div class="detail-body">{{ $program->deskripsi }}</div>

    <div class="form-actions">
      <a href="{{ route('program.edit', $program->id) }}" class="btn btn-primary">Edit Program</a>
      <form action="{{ route('program.destroy', $program->id) }}" method="POST"
            data-name="{{ $program->nama }}"
            onsubmit="return confirm('Yakin ingin menghapus program ' + this.dataset.name + '?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Hapus Program</button>
      </form>
      <a href="{{ route('program.index') }}" class="btn btn-secondary">← Kembali ke Daftar</a>
    </div>
  </section>
@endsection
