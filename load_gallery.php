<?php
include 'koneksi.php';

$category = isset($_GET['category']) ? $_GET['category'] : 'all';

if ($category == 'all') {
  $sql = "SELECT * FROM galeri ORDER BY id DESC";
} else {
  $sql = "SELECT * FROM galeri WHERE kategori='$category' ORDER BY id DESC";
}

$result = $conn->query($sql);

if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {

    // Normalisasi folder dan nama file
    $folder = ucfirst(strtolower($row['kategori']));
    $filename = $row['gambar'];
    $basePath = "img/$folder/";

    // Buat versi huruf kecil untuk antisipasi case mismatch
    $normalized = strtolower($filename);
    $path = $basePath . $normalized;

    // Jika file tidak ditemukan, coba cari versi lain tanpa memperhatikan huruf besar/kecil
    if (!file_exists($path)) {
      $files = glob($basePath . '*');
      foreach ($files as $f) {
        if (strcasecmp(basename($f), $filename) == 0) {
          $path = $f;
          break;
        }
      }
    }

    // Jika tetap tidak ditemukan, tampilkan placeholder default
    if (!file_exists($path)) {
      $path = "img/placeholder.png"; // pastikan file ini ada
    }

    // Tampilkan galeri
    $alt = htmlspecialchars($row['keterangan']);
    echo '<div class="col-md-4 mb-4 portfolio-item ' . $row['kategori'] . ' active">';
    echo '  <div class="position-relative">';
    echo '    <img src="' . $path . '" class="img-fluid rounded shadow-sm gallery-img" alt="' . $alt . '">';
    if (!empty($row['keterangan'])) {
      echo '    <div class="overlay-text">' . $row['keterangan'] . '</div>';
    }
    echo '  </div>';
    echo '</div>';
  }
} else {
  echo '<p class="text-center">Belum ada foto di galeri.</p>';
}

$conn->close();
?>
