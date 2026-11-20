<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Perpustakaan Digital')</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

  <header class="site-header">
    <div class="header-inner">
      <div class="brand">
        Perpustakaan Digital
        <span>Modul Katalog &amp; Buku</span>
      </div>
      <nav class="main-nav" style="display: flex; align-items: center; gap: 15px;">
        
        @auth
          <div style="background: rgba(255,255,255,0.2); padding: 5px 10px; border-radius: 4px; font-size: 0.9em; color: white;">
            Halo, <strong>{{ Auth::user()->name }}</strong> | Role: <span style="text-transform: uppercase; font-weight: bold; color: #ffeb3b;">{{ Auth::user()->role }}</span>
          </div>
        @endauth

        <a href="{{ route('buku.index') }}">Katalog</a>
        <a href="{{ route('buku.create') }}">Tambah Buku</a>
        
        @auth
          <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
            @csrf
            <button type="submit" style="background: transparent; color: white; border: 1px solid white; padding: 5px 10px; border-radius: 4px; cursor: pointer;">Logout</button>
          </form>
        @else
          <a href="{{ route('login') }}" style="border: 1px solid white; padding: 5px 10px; border-radius: 4px;">Login</a>
        @endauth
      </nav>
    </div>
  </header>

  @if (session('sukses'))
    <div class="flash-wrap">
      <p class="pesan-sukses">{{ session('sukses') }}</p>
    </div>
  @endif

  @yield('content')

  <footer class="site-footer">
    <div class="footer-inner">
      <div class="identitas">
        <strong>Abizard Avantgarda Pratama</strong> &middot; NIM 102022500337<br>
        Kelas SI4907 &middot; Kelompok 1 &middot; Modul: Katalog &amp; Buku
      </div>
      <div>Tugas Pekan 9 — Pengembangan Aplikasi Web (PAW)</div>
    </div>
  </footer>

</body>
</html>