@extends('layouts.app')
@section('title', 'Katalog Buku — Perpustakaan Digital')
@section('content')
  <section class="hero">
    <h1>Katalog Koleksi Buku</h1>
    <p>
      Modul ini mengelola master data buku pada Sistem Manajemen Perpustakaan
      Digital. Klik salah satu buku untuk melihat halaman detailnya.
    </p>
  </section>
  <form action="{{ route('buku.index') }}" method="get" class="search-bar">
    <input type="search" name="q" value="{{ $q ?? '' }}" placeholder="Cari judul atau pengarang...">
    <button type="submit" class="btn">Cari</button>
    <a href="{{ route('buku.create') }}" class="btn btn-aksen">+ Tambah Buku</a>
  </form>

  <main class="catalog-grid">
    @forelse ($buku as $b)
      <article class="book-card">
        <span class="kategori">{{ $b->kategori }}</span>
        <h2>{{ $b->judul }}</h2>
        <p class="penulis">{{ $b->penulis }}</p>
        <p class="meta">ISBN {{ $b->isbn ?? '-' }} &middot; {{ $b->tahun ?? '-' }}</p>
        
        <div style="margin-top: 15px; display: flex; gap: 8px; align-items: center;">
          <a href="{{ route('buku.show', $b) }}" class="lihat-detail">Lihat detail</a>
          <a href="{{ route('buku.edit', $b) }}" class="lihat-detail" style="background-color: #f39c12; color: white;">Edit</a>
          
          @if(Auth::check() && Auth::user()->role == 'admin')
            <form action="{{ route('buku.destroy', $b) }}" method="POST" style="margin: 0;">
                @csrf
                @method('DELETE')
                <button type="submit" class="lihat-detail" style="background-color: #e74c3c; color: white; border: none; cursor: pointer;" onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</button>
            </form>
          @endif
        </div>
      </article>
    @empty
      <p>Belum ada buku.</p>
    @endforelse
  </main>
@endsection