<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Profil Sekolah - Struktur Organisasi</title>
  @vite(['resources/css/home.css', 'resources/css/struktur.css', 'resources/js/info.js'])
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>

  <div class="header-wrapper">
    <header class="navbar">
      <div class="logo">
        <img src="{{ asset('images/image.png') }}" alt="Logo" />
        <span>SMAN 1 KARANGAN</span>
      </div>
      <nav class="nav-links">
        <a href="{{ route('home') }}" class="active">Home</a>
        <a href="{{ route('list-pelanggaran') }}">List Pelanggaran</a>
        <a href="{{ route('rekapitulasi') }}">Rekap Pelanggaran</a>
        <div class="dropdown">
                <span class="dropdown-toggle">Info </span>
                <div class="dropdown-menu">
                    <a href="{{ route('profilsekolah') }}">Profil Sekolah</a>
                    <a href="{{ route('visi-misi') }}">Visi & Misi</a>
                    <a href="{{ route('struktur') }}">Struktur Organisasi</a>
                </div>
            </div>
        <a href="{{ route('contact') }}">Contact</a>
      </nav>
    </header>
  </div>
  <div class="content">
    <div class="judul-struktur">
      <h1>SUSUNAN ANGGOTA LEMBAGA</h1>
      <h2>SMA NEGERI 1 KARANGAN<br>TAHUN AJARAN 2025/2026</h2>
    </div>

    <div class="struktur-container">
      <div class="struktur-box">
        <h3 class="box-title">Struktur Organisasi Resmi 2025/2026</h3>
        <img src="{{ asset('images/struktur-organisasi.png') }}" 
             alt="Struktur Organisasi SMA Negeri 1 Karangan" 
             class="struktur-img">
      </div>
    </div>

    <div class="download-button">
      <a href="{{ asset('images/struktur-organisasi.png') }}" download class="btn-download">
        <i class="fas fa-download"></i> Unduh Gambar
      </a>
    </div>
  </div>

</body>
</html>
