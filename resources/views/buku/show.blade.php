@extends('layouts.app')

@section('title', $buku->judul . ' — Perpustakaan Digital')

@section('content')
  <main class="detail-wrap">
    <a href="{{ route('buku.index') }}" class="back-link">&larr; Kembali ke Katalog</a>

    <article class="detail-card">
      <div class="cover-block">{{ $buku->judul }}</div>

      <div class="detail-info">
        <span class="kategori">{{ $buku->kategori }}</span>
        <h1>{{ $buku->judul }}</h1>
        <p class="penulis">oleh {{ $buku->penulis }}</p>

        <table class="spec-table">
          <tr><th>ISBN</th><td>{{ $buku->isbn ?? '-' }}</td></tr>
          <tr><th>Penerbit</th><td>{{ $buku->penerbit ?? '-' }}</td></tr>
          <tr><th>Tahun Terbit</th><td>{{ $buku->tahun ?? '-' }}</td></tr>
          <tr><th>Jumlah Halaman</th><td>{{ $buku->halaman ? $buku->halaman . ' halaman' : '-' }}</td></tr>
          <tr><th>Status</th><td class="status-tersedia">Tersedia</td></tr>
        </table>

        <p class="deskripsi">{{ $buku->deskripsi }}</p>

        <div class="aksi">
          <a href="{{ route('buku.edit', $buku) }}" class="btn">Edit</a>

          <form action="{{ route('buku.destroy', $buku) }}" method="post"
                onsubmit="return confirm('Yakin hapus buku ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-hapus">Hapus</button>
          </form>
        </div>
      </div>
    </article>
  </main>
@endsection
