<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Hal Masuk Sekolah</title>
    @vite('resources/css/masuk.css')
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

<!-- Konten Hal Masuk Sekolah -->
<div class="tabel-perilaku">
    <h3>HAL MASUK SEKOLAH</h3>
    <ol>
        <li>
            Bel masuk dibunyikan
            <table>
                <thead>
                    <tr>
                        <th>Hari</th>
                        <th>Kelas</th>
                        <th>Pukul</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Senin</td><td>Seluruh Kelas</td><td>06.30 WIB</td></tr>
                    <tr><td>Selasa</td><td>Senam Pagi</td><td>06.45 WIB</td></tr>
                    <tr><td></td><td>Kelas Lainnya</td><td>07.00 WIB</td></tr>
                    <tr><td>Rabu</td><td>Senam Pagi</td><td>06.45 WIB</td></tr>
                    <tr><td></td><td>Kelas Lainnya</td><td>07.00 WIB</td></tr>
                    <tr><td>Kamis</td><td>Senam Pagi</td><td>06.45 WIB</td></tr>
                    <tr><td></td><td>Kelas Lainnya</td><td>07.00 WIB</td></tr>
                    <tr><td>Jum'at</td><td>Seluruh Kelas</td><td>06.45 WIB</td></tr>
                </tbody>
            </table>
            <h4>(Catatan: Kelas yang melaksanakan Senam Pagi diatur secara bergiliran)</h4>
        </li>

        <li>
            Sebelum memulai pembelajaran semua murid berdoa bersama, dilanjutkan menyanyikan lagu Indonesia Raya dengan sikap sempurna. Jika pada saat berdoa dan menyanyikan lagu Kebangsaan Indonesia Raya warga sekolah ada di luar kelas, maka segera menghentikan segala aktifitasnya dan mengambil sikap siap sampai lagu Indonesia Raya selesai.
        </li>

        <li>
            Jam belajar dimulai:
            <div class="jam-belajar">
                <div class="baris">
                    <div class="kolom hari">Senin</div>
                    <div class="kolom titik">:</div>
                    <div class="kolom waktu">Pukul 07.30 – 15.45 (Jam I s.d. X)</div>
                </div>
                <div class="baris">
                    <div class="kolom hari">Selasa s.d Kamis</div>
                    <div class="kolom titik">:</div>
                    <div class="kolom waktu">Pukul 07.00 – 15.15 (Jam I s.d. X)</div>
                </div>
                <div class="baris">
                    <div class="kolom hari">Jum’at</div>
                    <div class="kolom titik">:</div>
                    <div class="kolom waktu">Pukul 06.45 – 11.30 (Jam I s.d. VI)</div>
                </div>
            </div>
        </li>

        <li>Murid yang datang terlambat wajib lapor pada petugas piket/tatib pada gerbang utama sekolah.</li>
        <li>Pintu gerbang utama akan ditutup setelah bel masuk sekolah dibunyikan.</li>
        <li>Murid yang tidak masuk sekolah karena sakit atau keperluan penting lain wajib memberi surat izin tertulis dari orang tua/wali murid dengan format dari BK. Jika tidak, dicatat alfa. Pada situasi darurat, bisa menginformasikan ke wali kelas dan wajib mengirimkan surat izin pada hari itu juga.</li>
        <li>Murid tidak boleh meninggalkan kelas selama jam pelajaran berlangsung sebelum mendapat izin guru.</li>
        <li>Murid tidak boleh meninggalkan sekolah selama jam pelajaran berlangsung sebelum mendapat izin guru, guru piket, atau wakil kepala sekolah.</li>
        <li>Kegiatan pembelajaran diakhiri dengan berdoa bersama.</li>
    </ol>
</div>

</body>
</html>
