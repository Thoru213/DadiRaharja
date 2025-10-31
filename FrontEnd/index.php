<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dadi Raharja - Beranda</title>
<link rel="icon" type="image/png" href="/favicon.png">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- 🔹 NAVBAR -->
    <header>
    <nav class="navbar">
    <div class="logo">🌾 Agrowisata Dadi Raharja</div>
    <div class="hamburger" onclick="toggleMenu()">
      <span></span>
      <span></span>
      <span></span>
    </div>
    <ul class="nav-links" id="navLinks">
        <li><a href="/" class="active">Beranda</a></li>
        <li><a href="#tentang">Tentang Kami</a></li>
        <li><a href="#cakupan">Cakupan</a></li>
        <li><a href="#galeri">Galeri</a></li>
        <li><a href="#kontak">Kontak</a></li>
      </ul>
    </nav>
  </header>

  <!-- 🔹 HERO SECTION -->
  <section class="hero">
    <div class="hero-content">
      <h1>Selamat Datang di Agrowisata Dadi Raharja</h1>
      <p>Mewujudkan sinergi antara pertanian, wisata, dan UMKM lokal</p>
    </div>
  </section>

  <!-- 🔹 TENTANG KAMI -->
  <section id="tentang" class="tentang">
    <h2>Tentang Kami</h2>
    <p>
      Gugur Gunung merupakan wadah kolaborasi antara masyarakat lokal untuk mengembangkan potensi 
      pertanian, pariwisata, dan UMKM yang berkelanjutan.
    </p>
  </section>

  <!-- 🔹 CAKUPAN -->
  <section id="cakupan" class="cakupan">
    <h2>Cakupan</h2>
    <div class="cakupan-container">
      <a href="cakupan/pertanian" class="cakupan-item">
        <img src="assets/images/pertanian.jpg" alt="Pertanian" class="cakupan-item-img">
        <h3>Pertanian & Perkebunan</h3>
        <p>Pelajari lebih lanjut mengenai pengelolaan sumber daya alam dan pertanian lokal kami.</p>
      </a>
      <a href="cakupan/pariwisata" class="cakupan-item">
        <img src="assets/images/pariwisata.jpg" alt="Pariwisata" class="cakupan-item-img">
        <h3>Pariwisata</h3>
        <p>Jelajahi destinasi wisata alam dan budaya unggulan daerah kami.</p>
      </a>
      <a href="cakupan/umkm" class="cakupan-item">
        <img src="assets/images/umkm.jpg" alt="UMKM" class="cakupan-item-img">
        <h3>UMKM</h3>
        <p>Dukung produk dan inovasi UMKM masyarakat lokal.</p>
      </a>
    </div>
  </section>

  <!-- 🔹 GALERI -->
  <section id="galeri" class="galeri">
    <h2>Galeri Foto</h2>
    <h3 style="text-align: center; color: #2d6a4f; margin-bottom: 2rem;">Keindahan Agrowisata Kami</h3>
    <div class="galeri-grid">
      <?php
      // Get all facility data from database
      $pertanianData = \App\Models\Pertanian::latest()->get();
      $pariwisataData = \App\Models\Pariwisata::latest()->get();
      $umkmData = \App\Models\UMKM::latest()->get();
      
      // Display Pertanian images
      foreach($pertanianData as $item):
      ?>
        <div class="galeri-item">
          <img src="/<?php echo $item->gambar; ?>" alt="<?php echo $item->judul; ?>">
          <div class="galeri-caption"><?php echo $item->judul; ?></div>
        </div>
      <?php endforeach; ?>
      
      <?php
      // Display Pariwisata images
      foreach($pariwisataData as $item):
      ?>
        <div class="galeri-item">
          <img src="/<?php echo $item->gambar; ?>" alt="<?php echo $item->judul; ?>">
          <div class="galeri-caption"><?php echo $item->judul; ?></div>
        </div>
      <?php endforeach; ?>
      
      <?php
      // Display UMKM images
      foreach($umkmData as $item):
      ?>
        <div class="galeri-item">
          <img src="/<?php echo $item->gambar; ?>" alt="<?php echo $item->judul; ?>">
          <div class="galeri-caption"><?php echo $item->judul; ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- 🔹 KONTAK -->
  <section id="kontak" class="kontak">
    <h2 style="text-align: center; margin-bottom: 1rem;">Hubungi Kami</h2>
    <p style="text-align: center; color: #666; margin-bottom: 3rem;">
      Jika Anda memiliki pertanyaan atau ingin informasi lebih lanjut tentang agrowisata kami, jangan ragu untuk menghubungi kami.
    </p>
    
    <div class="kontak-container">
      <!-- Left: Google Maps -->
      <div class="kontak-map">
        <iframe 
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.5!2d107.123!3d-6.789!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwNDcnMjAuNCJTIDEwN8KwMDcnMjIuOCJF!5e0!3m2!1sen!2sid!4v1234567890"
          allowfullscreen=""
          loading="lazy"
          title="Lokasi Agrowisata Dadi Raharja">
        </iframe>
      </div>
      
      <!-- Right: Contact Info -->
      <div class="kontak-info">
        <div class="kontak-item">
          <div class="kontak-icon">📍</div>
          <div>
            <h3>Alamat</h3>
            <p>Kel. Margodadi, Kec. Seyegan, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55561</p>
          </div>
        </div>
        
        <div class="kontak-item">
          <div class="kontak-icon">📞</div>
          <div>
            <h3>Telepon</h3>
            <p>+62 123 4567 890</p>
          </div>
        </div>
        
        <div class="kontak-item">
          <div class="kontak-icon">✉️</div>
          <div>
            <h3>Email</h3>
            <p>info@agrowisata.com</p>
          </div>
        </div>
        
        <div class="kontak-item">
          <div class="kontak-icon">🕐</div>
          <div>
            <h3>Jam Operasional</h3>
            <p>Senin - Minggu: 08.00 - 17.00</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 🔹 FOOTER -->
  <footer>
    <p>© 2025 Gugur Gunung. All rights reserved.</p>
  </footer>

  <script>
    function toggleMenu() {
      const navLinks = document.getElementById('navLinks');
      navLinks.classList.toggle('active');
    }
    
    // Close menu when clicking on a link
    document.querySelectorAll('.nav-links a').forEach(link => {
      link.addEventListener('click', () => {
        document.getElementById('navLinks').classList.remove('active');
      });
    });
    
    // Change navbar background on scroll
    window.addEventListener('scroll', function() {
      const header = document.querySelector('header');
      if (window.scrollY > 50) {
        header.classList.add('scrolled');
      } else {
        header.classList.remove('scrolled');
      }
    });
  </script>

</body>
</html>
