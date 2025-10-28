<!-- File: pertanian.html -->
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
  <title>Pertanian & Perkebunan - Gugur Gunung</title>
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
    </nav>
  </header>

  <!-- 🔹 TOMBOL KEMBALI -->
  <div class="back-btn-container">
    <a href="../index.html" class="back-btn">← Kembali ke Beranda</a>
  </div>

<?php
// Get data from database (Laravel is already bootstrapped)
$pertanianData = \App\Models\Pertanian::latest()->get();
?>

<section>
    <h2>Pertanian & Perkebunan</h2>
    
    <?php if($pertanianData->count() > 0): ?>
        <?php foreach($pertanianData as $item): ?>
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
        <img src="../assets/images/pertanian.jpg" alt="Pertanian" class="cakupan-img">
        <p>
          Gugur Gunung mengembangkan berbagai kegiatan pertanian yang berfokus pada hasil alam lokal seperti padi, kopi, sayuran organik, 
          dan tanaman buah musiman.  
          Kami juga mendorong inovasi di bidang pertanian berkelanjutan melalui pelatihan dan kolaborasi masyarakat.
        </p>
    <?php endif; ?>
  </section>

  <!-- 🔹 FOOTER -->
  <footer>
    <p>© 2025 Gugur Gunung. All rights reserved.</p>
  </footer>

</body>
</html>