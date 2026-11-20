@extends('layouts.app')

@section('title', 'Edit Buku — Perpustakaan Digital')

@section('content')
  <section class="form-wrap">
    <a href="{{ route('buku.show', $buku) }}" class="back-link">&larr; Kembali ke Detail</a>
    <h2>Edit Buku</h2>

    <form action="{{ route('buku.update', $buku) }}" method="post" class="form-tambah">
      @csrf
      @method('PUT')
      @include('buku._form')
      <button type="submit">Simpan Perubahan</button>
    </form>
  </section>
@endsection
