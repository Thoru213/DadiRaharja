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
      <ul class="nav-links">
  <li><a href="../index.html">Beranda</a></li>

  <li class="dropdown">
    <a href="#">Cakupan ▾</a>
    <div class="dropdown-content">
      <a href="../cakupan/pertanian.html">Pertanian & Perkebunan</a>
      <a href="../cakupan/pariwisata.html">Pariwisata</a>
      <a href="../cakupan/umkm.html">UMKM</a>
    </div>
  </li>
</ul>
</header>

  <!-- 🔹 TOMBOL KEMBALI -->
  <div class="back-btn-container">
    <a href="../index.html" class="back-btn">← Kembali ke Beranda</a>
  </div>

<?php
// Get data from database (Laravel is already bootstrapped)
$pariwisataData = \App\Models\Pariwisata::latest()->get();
?>

    <!-- 🔹 ISI HALAMAN -->
  <section>
    <h2>Pariwisata</h2>
    
    <?php if($pariwisataData->count() > 0): ?>
        <?php foreach($pariwisataData as $item): ?>
            <div style="margin-bottom: 2rem; padding: 1rem; background: #f8f9fa; border-radius: 8px;">
                <?php if($item->gambar): ?>
                    <img src="/<?php echo $item->gambar; ?>" alt="<?php echo htmlspecialchars($item->judul); ?>" class="cakupan-img">
                <?php endif; ?>
                <h3><?php echo htmlspecialchars($item->judul); ?></h3>
                <p><?php echo nl2br(htmlspecialchars($item->deskripsi)); ?></p>
                <small style="color: #666;">Ditambahkan: <?php echo $item->created_at->format('d M Y'); ?></small>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <img src="../assets/images/pariwisata.jpg" alt="Pariwisata" class="cakupan-img">
        <p>
          Destinasi wisata di Gugur Gunung menawarkan keindahan alam yang masih asri, 
          mulai dari kebun kopi, area camping ground, hingga kegiatan edukatif seperti wisata tani dan petik buah.
          Kami berkomitmen menjaga keseimbangan antara wisata dan kelestarian alam.
        </p>
    <?php endif; ?>
  </section>

  <!-- 🔹 FOOTER -->
  <footer>
    <p>© 2025 Gugur Gunung. All rights reserved.</p>
  </footer>

</body>
</html>
