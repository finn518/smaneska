<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>HomePage</title>
       @vite(entrypoints: ['resources/css/home.css'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>

    <div class="header-wrapper">
        <header class="navbar">
            <div class="logo">
                {{-- Menggunakan helper asset() untuk memanggil gambar dari folder public/images --}}
                <img src="{{ asset('images/image.png') }}" alt="Logo" />
                <span>SMAN 1 KARANGAN</span>
            </div>
            <nav class="nav-links">
                {{-- Menggunakan helper url() untuk routing ke halaman lain --}}
                <a href="{{ url('/home') }}" class="active">Home</a>
                <a href="{{ url('/list-pelanggaran') }}">List Pelanggaran</a>
                <a href="{{ url('/rekapitulasi') }}">Rekap Pelanggaran</a>
                <a href="{{ url('/info') }}">Info ▾</a>
                <a href="{{ url('/contact') }}">Contact</a>
            </nav>
        </header>
    </div>

    <section class="hero">
        <div class="container-hero">
            <div class="hero-text">
                <h1>Selamat Datang di Sistem Rekap Pelanggaran</h1>
                <p>Kelola pelanggaran siswa secara efisien dan terstruktur sesuai tata tertib sekolah.</p>
                <a href="{{ url('/rekapitulasi') }}" class="btn-hero">Tambah Pelanggaran</a>
            </div>
            <div class="hero-image">
                <img src="{{ asset('images/gambar-siswa.png') }}" alt="Ilustrasi Siswa">
            </div>
        </div>
    </section>

    <section class="dasar-hukum">
        <div class="card-hukum">
            <h3>DASAR HUKUM</h3>
            <p>1. Undang-undang Nomor 20 Tahun 2003 tentang Sistem Pendidikan Nasional</p>
            <p>2. Peraturan Pemerintah Republik Indonesia Nomor 32 Tahun 2013 Tentang Perubahan Atas Peraturan Pemerintah Nomor 19 Tahun 2005 tentang Standar Nasional Pendidikan</p>
            <p>3. Peraturan Menteri Pendidikan, Kebudayaan, Riset, dan Teknologi Nomor 50 Tahun 2022 tentang Pakaian Seragam Sekolah bagi Peserta Didik Jenjang Pendidikan Dasar dan Pendidikan Menengah</p>
            <p>4. Undang-undang Nomor 24 Tahun 2009 tentang Bendera, Bahasa, dan lambang Negara</p>
            <p>5. Peraturan Menteri Pendidikan Dasar Dan Menengah Republik Indonesia Nomor 10 Tahun 2025 Tentang Standar Kompetensi Lulusan Pada Pendidikan Anak Usia Dini, Jenjang Pendidikan Dasar, Dan Jenjang Pendidikan Menengah</p>
        </div>
    </section>

    <div class="container">
        <div class="card">
            <h3>Hal Masuk Sekolah</h3>
            <p>Aturan masuk sekolah mencakup jadwal kedatangan, tata tertib sebelum dan selama pelajaran, serta prosedur izin dan kedisiplinan siswa.</p>
            <a href="{{ url('/masuk') }}" class="learn-more">Learn more →</a>
        </div>
        <div class="card">
            <h3>Kewajiban Murid</h3>
            <p>Kewajiban murid mencakup sikap hormat, kedisiplinan, kepedulian terhadap lingkungan, kepatuhan terhadap aturan berpakaian dan penampilan, serta aktif dalam kegiatan sekolah dan menjaga nama baik sekolah.</p>
            <a href="{{ url('/kewajiban') }}" class="learn-more">Learn more →</a>
        </div>
        <div class="card">
            <h3>Larangan Bagi Murid</h3>
            <p>Larangan bagi murid mencakup tindakan yang melanggar norma, membawa barang terlarang, berpakaian tidak sesuai aturan, menyebarkan konten negatif, serta merusak atau menyalahgunakan fasilitas sekolah.</p>
            <a href="{{ url('/larangan') }}" class="learn-more">Learn more →</a>
        </div>
    </div>

    <section class="fitur-aplikasi">
        <div class="fitur-container">
            <div class="fitur-kiri">
                <h2>Hak Murid</h2>
                <div class="fitur-box">
                    <div><h4>1. Hadir dan mengikuti proses pembelajaran</h4></div>
                </div>
                <div class="fitur-box">
                    <div><h4>2. Menggunakan sarana dan prasarana sekolah setelah mendapat izin sekolah</h4></div>
                </div>
                <div class="fitur-box">
                    <div><h4>3. Mendapat perlakuan yang sama</h4></div>
                </div>
                <div class="fitur-box">
                    <div><h4>4. Mengikuti kegiatan ekstrakurikuler</h4></div>
                </div>
                <div class="fitur-box">
                    <div><h4>5. Mendapatkan pelajaran agama sesuai yang dianutnya</h4></div>
                </div>
            </div>
        </div>
    </section>

    <div class="fitur-container">
        <div class="fitur-kiri">
            <h2>Lain-Lain</h2>
            <div class="stats-container">
                <div class="stat-box">
                    <p>Penempatan kendaraan di tempat parkir yang disediakan.</p>
                </div>
                <div class="stat-box">
                    <p>Helm harus dibawa kelas dan diatur yang rapi. Kehilangan helm di tempat parkir bukan tanggung jawab sekolah.</p>
                </div>
                <div class="stat-box">
                    <p>Hal-hal lain yang tidak tercantum dalam tata tertib ini akan diatur kemudian.</p>
                </div>
                <div class="stat-box">
                    <p>Tata tertib ini mulai berlaku sejak tanggal ditetapkan.</p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>