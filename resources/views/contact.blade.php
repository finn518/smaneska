<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hubungi Kami</title>
  @vite(['resources/css/contact.css', 'resources/css/home.css'])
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
        <a href="{{ route('info') }}">Info ▾</a>
        <a href="{{ route('contact') }}" class="active">Contact</a>
      </nav>
    </header>
  </div>
  <div class="main-content">
    <h2 class="contact-title">Contact Us</h2>

    <div class="contact-container">
      <div class="contact-form">
        <form action="{{ route('contact.send') }}" method="POST">
          @csrf
          <label for="nama">Nama:</label>
          <input type="text" id="nama" name="nama" required>

          <label for="email">Email:</label>
          <input type="email" id="email" name="email" required>

          <label for="pesan">Pesan:</label>
          <textarea id="pesan" name="pesan" rows="5" required></textarea>

          <button type="submit">Kirim Pesan</button>
        </form>
      </div>
      <div class="contact-info">
        <h2>Get in Touch</h2>
        <table class="info-table">
          <tr>
            <td><i class="fas fa-phone"></i> Phone</td>
            <td>+62 813-3166-8390</td>
          </tr>
          <tr>
            <td><i class="fas fa-envelope"></i> Email</td>
            <td>sman1karangan@email.sch.id</td>
          </tr>
          <tr>
            <td><i class="fas fa-map-marker-alt"></i> Location</td>
            <td>Jl. Raya Karangan No. 45, Trenggalek, Jawa Timur</td>
          </tr>
          <tr>
            <td><i class="fas fa-share-alt"></i> Sosial Media</td>
            <td class="social-icons">
              <a href="https://www.instagram.com/smaneska_trenggalek/?hl=en" target="_blank"><i class="fab fa-instagram"></i></a>
              <a href="https://twitter.com/smaneska/status/487132718195802112" target="_blank"><i class="fab fa-twitter"></i></a>
              <a href="https://www.facebook.com/SMANegeri1Karangan/" target="_blank"><i class="fab fa-facebook"></i></a>
            </td>
          </tr>
        </table>
      </div>
    </div>
    <h2 class="contact-title">Lokasi Sekolah</h2>
    <div class="map-container">
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3950.446294172647!2d111.68526827500791!3d-8.055875391971641!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e791ab52df161a3%3A0xf3fbb3d363f340f7!2sSMAN%201%20Karangan!5e0!3m2!1sen!2sid!4v1753287633795!5m2!1sen!2sid"
        allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
    <div class="user-header">
      @php
        $users = [
          ['nama'=>'Melina Dyah Anggraini Puspitasari','email'=>'melinapuspita11@student.ub.ac.id','foto'=>'foto-melina.jpeg','ig'=>'https://www.instagram.com/melinadyahh','tw'=>'https://twitter.com/user1','fb'=>'https://facebook.com/user1'],
          ['nama'=>'Choirul Nisa Akhiri Hartanto','email'=>'choirulnisa31@student.ub.ac.id','foto'=>'foto-choirul.jpg','ig'=>'https://www.instagram.com/choirulnissaa','tw'=>'https://twitter.com/user1','fb'=>'https://facebook.com/user1'],
          ['nama'=>'Sinta Nuria Prawansyah','email'=>'sintanuria334@student.ub.ac.id','foto'=>'foto-sinta.jpg','ig'=>'https://www.instagram.com/sintaannr','tw'=>'https://twitter.com/user1','fb'=>'https://facebook.com/user1']
        ];
      @endphp

      @foreach ($users as $user)
        <div class="user">
          <img src="{{ asset('images/'.$user['foto']) }}" alt="{{ $user['nama'] }}">
          <div class="user-info">
            <strong>{{ $user['nama'] }}</strong>
            <span>{{ $user['email'] }}</span>
            <div class="social-icons">
              <a href="{{ $user['ig'] }}" target="_blank"><i class="fab fa-instagram"></i></a>
              <a href="{{ $user['tw'] }}" target="_blank"><i class="fab fa-twitter"></i></a>
              <a href="{{ $user['fb'] }}" target="_blank"><i class="fab fa-facebook"></i></a>
            </div>
          </div>
        </div>
      @endforeach
    </div>

  </div>
</body>
</html>
