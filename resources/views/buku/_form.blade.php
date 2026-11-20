{{-- Form dipakai bersama oleh create & edit --}}
@if ($errors->any())
  <div class="pesan-error">
    <ul>
      @foreach ($errors->all() as $e)
        <li>{{ $e }}</li>
      @endforeach
    </ul>
  </div>
@endif

<input type="text" name="judul" placeholder="Judul" value="{{ old('judul', $buku->judul ?? '') }}" required>
<input type="text" name="penulis" placeholder="Penulis" value="{{ old('penulis', $buku->penulis ?? '') }}" required>
<input type="text" name="kategori" placeholder="Kategori (mis. Fiksi)" value="{{ old('kategori', $buku->kategori ?? '') }}" required>
<input type="text" name="isbn" placeholder="ISBN (mis. 978-602-424-694-5)" value="{{ old('isbn', $buku->isbn ?? '') }}">
<input type="number" name="tahun" placeholder="Tahun terbit (mis. 2017)" value="{{ old('tahun', $buku->tahun ?? '') }}">
<input type="text" name="penerbit" placeholder="Penerbit" value="{{ old('penerbit', $buku->penerbit ?? '') }}">
<input type="number" name="halaman" placeholder="Jumlah halaman" value="{{ old('halaman', $buku->halaman ?? '') }}">
<textarea name="deskripsi" placeholder="Deskripsi singkat">{{ old('deskripsi', $buku->deskripsi ?? '') }}</textarea>
