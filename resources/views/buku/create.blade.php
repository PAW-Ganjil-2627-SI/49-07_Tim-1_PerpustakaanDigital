@extends('layouts.app')

@section('title', 'Tambah Buku — Perpustakaan Digital')

@section('content')
  <section class="form-wrap">
    <a href="{{ route('buku.index') }}" class="back-link">&larr; Kembali ke Katalog</a>
    <h2>Tambah Buku Baru</h2>

    <form action="{{ route('buku.store') }}" method="post" class="form-tambah">
      @csrf
      @include('buku._form')
      <button type="submit">Simpan Buku</button>
    </form>
  </section>
@endsection
