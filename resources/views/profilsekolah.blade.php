<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Profil Sekolah</title>
    @vite(['resources/css/home.css', 'resources/css/profilsekolah.css', 'resources/js/profilsekolah.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>

<!-- Header/Navbar -->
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
            <a href="{{ route('info') }}">Info ▾</a>
            <a href="{{ route('contact') }}">Contact</a>
        </nav>
    </header>
</div>

<!-- Slideshow -->
<div class="slideshow-container">
    <img class="slide" src="{{ asset('images/gambar-sekolah.jpg') }}" alt="Slide 1" />
    <img class="slide" src="{{ asset('images/gambar-sekolah2.jpeg') }}" alt="Slide 2" />
    <img class="slide" src="{{ asset('images/gambar-sekolah.jpg') }}" alt="Slide 3" />
</div>

<!-- Konten Profil Sekolah -->
<section class="profilsekolah">
    <div class="profil-container">
        <h1><i class="fas fa-school"></i> Sejarah Sekolah</h1>
        <p>
            <strong>SMA Negeri 1 Karangan</strong> atau <strong>SMANESKA</strong> merupakan salah satu sekolah menengah atas negeri yang terletak di Jl. Raya Trenggalek – Ponorogo Km. 3, Kecamatan Karangan, Kabupaten Trenggalek, Jawa Timur.
        </p>
        <p>
            Sekolah ini berdiri sejak <strong>1 Juli 1991</strong> sebagai hasil alih fungsi SPG Negeri Trenggalek, seiring program pemerintah peningkatan kualitas tenaga kependidikan.
        </p>
        <p>
            Secara administratif, SMAN 1 Karangan berstatus sekolah negeri di bawah Pemerintah Daerah Trenggalek dan Dinas Pendidikan Provinsi Jawa Timur. Terakreditasi <strong>A</strong> dengan Kurikulum Merdeka.
        </p>
        <p>
            Luas lahan ~<strong>32.000 m²</strong>, dilengkapi fasilitas ruang kelas, laboratorium komputer & IPA, perpustakaan, ruang olahraga, dan internet untuk pembelajaran digital.
        </p>
        <p>
            Sekolah mulai menerapkan <strong>digitalisasi administrasi</strong>. SMAN 1 Karangan menunjukkan prestasi membanggakan akademik dan non-akademik.
        </p>
    </div>
</section>
</body>
</html>
