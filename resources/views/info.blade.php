<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Info Sekolah</title>
    @vite(['resources/css/info.css', 'resources/js/info.js'])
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
            <a href="{{ route('home') }}">Home</a>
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
<section class="artikel-section">
    <div class="section-title-wrapper">
        <h2 class="section-title">
            <i class="fa-solid fa-newspaper"></i> Artikel & Berita Sekolah
        </h2>
        <a href="https://www.google.com/search?q=sman+1+karangan&tbm=nws" class="lihat-semua">
            Lihat Semua <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>

    <div class="card-container">
        @php
            $artikels = [
                [
                    'img' => 'gambar1.jpg',
                    'label' => 'Artikel',
                    'title' => 'Hebat, Puluhan Siswa SMAN 1 Karangan Lolos SNBP-SNBT',
                    'desc' => 'Terbaru, puluhan siswa SMAN 1 Karangan, berhasil lolos seleksi nasional berdasarkan tes (SNBT) 2024.',
                    'date' => '27 Juli 2025',
                    'views' => 408,
                    'link' => 'https://radartulungagung.jawapos.com/trenggalek/764760929/hebat-puluhan-siswa-sman-1-karangan-lolos-snbp-snbt'
                ],
                [
                    'img' => 'gambar2.jpg',
                    'label' => 'Berita',
                    'title' => 'PPDB 2025 Resmi Dibuka',
                    'desc' => 'Pendaftaran dimulai 1 Juli melalui situs resmi sekolah.',
                    'date' => '23 Juni 2025',
                    'views' => 470,
                    'link' => 'https://wiki.stekom.ac.id/sekolah/informasi-ppdb-sman-1-karangan-2025/'
                ],
                [
                    'img' => 'gambar3.jpg',
                    'label' => 'Berita',
                    'title' => '18 Diantara Peserta Paskibra Karngan dari SMAN 1 Karangan',
                    'desc' => 'Paskibra Kecamatan Karangan Tahun 2024 sukses menjalankan tugas, 18 diantarnya dari SMAN 1 Karangan eskul Bripus.',
                    'date' => '23 Juni 2025',
                    'views' => 470,
                    'link' => 'https://www.sman1karangan.sch.id/index.php/pages/our-team/item/865-smaneska-trenggalek-masuk-kategori-sekolah-terfavorit'
                ],
                [
                    'img' => 'gambar4.jpg',
                    'label' => 'Berita',
                    'title' => 'SMANNESKA Raih Gelar Sekolah ADIWIYATA Nasional 2024',
                    'desc' => 'SMAN 1 Karangan Trenggalek Ditetapkan Menteri LHK sebagai sekolah ADIWIYATA 2024.',
                    'date' => '23 Juni 2025',
                    'views' => 470,
                    'link' => 'https://www.sman1karangan.sch.id/index.php/pages/our-team/item/1676-smaneska-raih-penghargaan-sekolah-adiwiyata-nasional-tahun-2024'
                ],
            ];
        @endphp

        @foreach ($artikels as $artikel)
        <div class="card">
            <div class="image-wrapper">
                <img src="{{ asset('images/'.$artikel['img']) }}" alt="{{ $artikel['title'] }}">
                <div class="label">{{ $artikel['label'] }}</div>
            </div>
            <div class="content">
                <h3>{{ $artikel['title'] }}</h3>
                <p>{{ $artikel['desc'] }}</p>
                <div class="meta"><i class="fas fa-calendar-alt"></i> {{ $artikel['date'] }}</div>
                <div class="views"><i class="fas fa-eye"></i> Views: {{ $artikel['views'] }}</div>
                <a href="{{ $artikel['link'] }}" class="btn-detail" target="_blank">Lihat Detail</a>
            </div>
        </div>
        @endforeach
    </div>
</section>

<section class="section-wrapper">
    <h2 class="section-title"><i class="fas fa-trophy"></i> Prestasi Siswa</h2>
    <div class="card-scroll">
        @php
            $prestasis = [
                [
                    'img' => 'prestasi1.jpg',
                    'title' => 'PRESTASI GEMILANG SMAN 1 KARANGAN DI FLS3N TAHUN 2025',
                    'desc' => 'SMAN 1 KARANGAN RAIH PRESTASI GEMILANG DI FLS3N KABUPATEN TRENGGALEK 2025.',
                    'date' => '12 Juni 2025',
                    'views' => 300,
                    'link' => 'https://www.sman1karangan.sch.id/index.php/pages/our-team/item/1905-prestasi-gemilang-sman-1-karangan-di-fls3n-2025'
                ],
                [
                    'img' => 'prestasi2.jpg',
                    'title' => 'Juara Futsal',
                    'desc' => 'Tim futsal meraih Juara 3 antar SMA se-Karesidenan.',
                    'date' => '18 Juni 2025',
                    'views' => 350,
                    'link' => 'https://www.sman1karangan.sch.id/index.php/pages/our-team/item/523-tim-futsal-putri-sman-1-karangan-trenggalek-raih-juara-3-smada-futsal-championship-ponorogo-2022-tingkat-sma-sederajat-se-karisidenan-madiun-dan-sekitarnya'
                ],
                [
                    'img' => 'prestasi3.jpg',
                    'title' => 'SMANESKA Masuk Kategori Sekolah Terfavorit Di Trenggalek',
                    'desc' => 'Atas prestasinya telah meraih peringkat ke-3 sekolah terfavorit Kabupaten Trenggalek.',
                    'date' => '23 Juni 2025',
                    'views' => 470,
                    'link' => 'https://www.sman1karangan.sch.id/index.php/pages/our-team/item/865-smaneska-trenggalek-masuk-kategori-sekolah-terfavorit'
                ],
                [
                    'img' => 'prestasi4.jpg',
                    'title' => 'Lomba Karate Festival & Open Turnamen Se-Jawa Bali',
                    'desc' => 'AIN PUTRICIA (X-H) RAIH JUARA 2 KATA PERORANGAN YUNIOR PUTRI.',
                    'date' => '06 Maret 2023',
                    'views' => 310,
                    'link' => 'https://www.sman1karangan.sch.id/index.php/pages/our-team/item/1008-ain-putricia-x-h-raih-juara-2-kata-perorangan-yunior-putri'
                ],
            ];
        @endphp

        @foreach ($prestasis as $prestasi)
        <div class="card">
            <div class="image-wrapper">
                <img src="{{ asset('images/'.$prestasi['img']) }}" alt="{{ $prestasi['title'] }}">
                <div class="label">Prestasi</div>
            </div>
            <div class="content">
                <h3>{{ $prestasi['title'] }}</h3>
                <p>{{ $prestasi['desc'] }}</p>
                <div class="meta"><i class="fas fa-calendar-alt"></i> {{ $prestasi['date'] }}</div>
                <div class="views"><i class="fas fa-eye"></i> Views: {{ $prestasi['views'] }}</div>
                <a href="{{ $prestasi['link'] }}" class="btn-detail" target="_blank">Lihat Detail</a>
            </div>
        </div>
        @endforeach
    </div>
</section>
@vite('resources/js/info.js')
</body>
</html>
