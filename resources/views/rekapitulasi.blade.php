<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Rekapitulasi</title>
  @vite(['resources/css/rekapitulasi.css', 'resources/css/home.css', 'resources/js/rekapitulasi.js'])
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">

  <!-- jsPDF -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>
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
      <a href="{{ route('rekapitulasi') }}" class="active">Rekap Pelanggaran</a>
      <a href="{{ route('info') }}">Info ▾</a>
      <a href="{{ route('contact') }}">Contact</a>
    </nav>
  </header>
</div>

<div class="main-content">
  <div class="header">
    <h2>REKAPITULASI PELANGGARAN TATA TERTIB SISWA</h2>
    <div class="action-button">
        <button id="addBtn">+ Add Data</button>
        <button id="logoutBtn">+ Logout</button>
    </div>
  </div>

  <div id="rekapArea">
    <table id="tabelHasil">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>Kelas</th>
          <th>Tanggal</th>
          <th>Pelanggaran</th>
          <th>Skor</th>
          <th>Kategori</th>
          <th>Tindakan</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($rekapData as $index => $data)
            @php
                $tanggalTerakhir = collect($data['tanggal'])->max() ?? '-';
                $skor = $data['total_skor'];

                // Tentukan tindakan
                if ($skor <= 35) $tindakan = "Peringatan I";
                elseif ($skor <= 55) $tindakan = "Peringatan II";
                elseif ($skor <= 75) $tindakan = "Panggilan OT I";
                elseif ($skor <= 95) $tindakan = "Panggilan OT II";
                elseif ($skor <= 150) $tindakan = "Panggilan OT III";
                elseif ($skor <= 249) $tindakan = "Surat Pernyataan";
                else $tindakan = "Dikembalikan ke Orang Tua";

                // Tentukan kategori skor
                if ($skor <= 35) $kategoriSkor = '<span class="badge ringan">Ringan</span>';
                elseif ($skor <= 75) $kategoriSkor = '<span class="badge sedang">Sedang</span>';
                elseif ($skor <= 249) $kategoriSkor = '<span class="badge berat">Berat</span>';
                else $kategoriSkor = '<span class="badge sangat-berat">Sangat Berat</span>';
            @endphp
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $data['nama'] }}</td>
                <td>{{ $data['kelas'] }}</td>
                <td>{{ $tanggalTerakhir }}</td>
                <td>{!! implode('<br>', $data['pelanggaran']) !!}</td>
                <td>{{ $skor }}</td>
                <td>{!! $kategoriSkor !!}</td>
                <td>{{ $tindakan }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="8" style="text-align:center;">Belum ada data pelanggaran</td>
            </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <button id="downloadPDF" style="margin-top:16px;">Download PDF</button>

  {{-- Empty state hanya muncul jika tidak ada data --}}
  @if(count($rekapData) === 0)
  <div id="emptyState">
    <img src="https://cdn-icons-png.flaticon.com/512/4076/4076508.png" width="150" alt="Empty illustration">
    <p>Belum ada data pelanggaran.<br>Silakan klik tombol <b>+ Add Data</b> untuk menambahkan.</p>
  </div>
  @endif
</div>


<!-- Modal Form -->
<div id="modalForm" class="modal">
  <div class="modal-content">
    <div id="formSection">
      <label for="jenjang">Jenjang:</label>
      <select id="jenjang">
        <option value="">-- Pilih Jenjang --</option>
      </select>

      <label for="kelasSiswa">Kelas:</label>
      <select id="kelasSiswa" disabled>
        <option value="">-- Pilih Kelas --</option>
      </select>

      <label for="namaSiswa">Nama Siswa:</label>
      <select id="namaSiswa" required>
        <option value="">-- Pilih Nama --</option>
      </select>

      <label for="tanggal">Tanggal:</label>
      <input type="date" id="tanggal">

      <label for="kategoriSelect">Kategori Pelanggaran:</label>
      <select id="kategoriSelect">
        <option value="">-- Pilih Kategori --</option>
        <option value="sikap">Sikap Perilaku</option>
        <option value="kedisiplinan">Kedisiplinan</option>
        <option value="kerapian">Kerapian</option>
      </select>

      <label for="pelanggaranSelect">Jenis Pelanggaran:</label>
      <select id="pelanggaranSelect">
        <option value="">-- Pilih Pelanggaran --</option>
      </select>
      <div class="action-button">
        <button id="btnTambah">Tambah Pelanggaran</button>
        <button class="close">Batal</button> 
      </div>
    </div>
  </div>
</div>

<!-- Hidden Logout Form -->
<form id="logoutForm" method="POST" action="{{ route('logout') }}" style="display:none;">
  @csrf
</form>

<script>
  window.routes = {
    pelanggaranStore: "{{ route('pelanggaran.store') }}"
  };

  document.getElementById('logoutBtn').addEventListener('click', function() {
    document.getElementById('logoutForm').submit();
  });
</script>
</body>
</html>
