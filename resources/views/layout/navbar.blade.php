<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/">STMIK Banjarbaru</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link" href="/">Beranda</a>
        </li>

        {{-- MENU HANYA MUNCUL JIKA LOGIN --}}
        @if(session('login') === true)

        <li class="nav-item">
          <a class="nav-link" href="/admin/pendaftar">Pendaftar</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="/admin/statistik">Statistik</a>
        </li>

        @endif
      </ul>

      {{-- TOMBOL LOGIN / LOGOUT --}}
      @if(session('login') === true)
        <a href="/logout" class="btn btn-light">Logout</a>
      @else
        <a href="/login" class="btn btn-light">Login</a>
      @endif

    </div>
  </div>
</nav>
