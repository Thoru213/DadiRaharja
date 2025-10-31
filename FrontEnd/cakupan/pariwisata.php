<!-- File: pariwisata.html -->
<?php
// Prevent browser caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pariwisata - Gugur Gunung</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <nav class="navbar">
      <div class="logo">🌾 Gugur Gunung</div>
      <div class="hamburger" onclick="toggleMenu()">
        <span></span>
        <span></span>
        <span></span>
      </div>
      <ul class="nav-links" id="navLinks">
  <li><a href="/">Beranda</a></li>

  <li class="dropdown">
    <a href="#">Cakupan ▾</a>
    <div class="dropdown-content">
      <a href="/cakupan/pertanian">Pertanian & Perkebunan</a>
      <a href="/cakupan/pariwisata">Pariwisata</a>
      <a href="/cakupan/umkm">UMKM</a>
    </div>
  </li>
</ul>
</header>

  <!-- 🔹 TOMBOL KEMBALI -->
  <div class="back-btn-container">
    <a href="/" class="back-btn">← Kembali ke Beranda</a>
  </div>

<?php
// Get data from database (Laravel is already bootstrapped)
$pariwisataData = \App\Models\Pariwisata::latest()->get();
?>

    <!-- 🔹 ISI HALAMAN -->
  <section>
    <h2 style="text-align: center; margin-bottom: 2rem;">Pariwisata</h2>
    
    <img src="../assets/images/pariwisata.jpg" alt="Pariwisata" class="cakupan-img">
    
    <p style="text-align: center; max-width: 800px; margin: 0 auto 3rem; line-height: 1.8; color: #555;">
      Destinasi wisata di Gugur Gunung menawarkan keindahan alam yang masih asri,
      mulai dari kebun kopi, area camping ground, hingga kegiatan edukatif seperti wisata tani dan petik buah.
      Kami berkomitmen menjaga keseimbangan antara wisata dan kelestarian alam.
    </p>
    
    <?php if($pariwisataData->count() > 0): ?>
        <h3 style="text-align: center; color: #2d6a4f; margin-bottom: 2rem;">Yang Dapat Anda Nikmati</h3>
        <h2 style="text-align: center; color: #2d6a4f; font-size: 2.5rem; margin-bottom: 3rem;">Fasilitas Kami</h2>
        
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; max-width: 1400px; margin: 0 auto; padding: 0 2rem;">
            <?php foreach($pariwisataData as $item): ?>
                <div class="facility-card">
                    <?php if($item->gambar): ?>
                        <img src="/<?php echo $item->gambar; ?>" alt="<?php echo htmlspecialchars($item->judul); ?>" style="width: 100%; height: 250px; object-fit: cover; border-radius: 10px 10px 0 0;">
                    <?php endif; ?>
                    <div style="padding: 1.5rem;">
                        <h3 style="color: #2d6a4f; margin-bottom: 1rem;"><?php echo htmlspecialchars($item->judul); ?></h3>
                        <p style="color: #666; line-height: 1.6; text-align: justify;"><?php echo nl2br(htmlspecialchars($item->deskripsi)); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
  </section>

<style>
.facility-card {
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    overflow: hidden;
}

.facility-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
}

.facility-card img {
    width: 100%;
    height: 250px;
    object-fit: contain;
    object-position: center;
    border-radius: 10px 10px 0 0;
    display: block;
    background: #f8f9fa;
}

@media (max-width: 1024px) {
    section > div {
        grid-template-columns: repeat(2, 1fr) !important;
    }
}

@media (max-width: 768px) {
    section > div {
        grid-template-columns: 1fr !important;
    }
}
</style>

  <!-- 🔹 FOOTER -->
  <footer>
    <p>© 2025 Gugur Gunung. All rights reserved.</p>
  </footer>

  <script>
    function toggleMenu() {
      const navLinks = document.getElementById('navLinks');
      navLinks.classList.toggle('active');
    }
    
    document.querySelectorAll('.nav-links a').forEach(link => {
      link.addEventListener('click', () => {
        document.getElementById('navLinks').classList.remove('active');
      });
    });
  </script>

</body>
</html>
