<?php include 'koneksi.php';?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Arrounded</title>
  <!-- Bootstrap 4 -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="mystyle.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="img/logo.png" alt="Arrounded Logo" width="40" height="40" class="mr-2">
      <span>Arrounded</span>
      </a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
          <li class="nav-item"><a class="nav-link" href="#videos">Videos</a></li>
          <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section dengan Video Background -->
  <header id="home" class="hero d-flex align-items-center text-center text-white">
    <video autoplay muted loop playsinline class="hero-video">
      <source src="video/1080.mp4" type="video/mp4">
    </video>
    <div class="overlay"></div>
    <div class="container hero-content">
      <h1 class="display-4">Arrounded</h1>
      <p class="lead">“Arrounded — where every ending curves into another start”</p>
      <a href="#gallery" class="btn btn-primary btn-lg">View Gallery</a>
    </div>
  </header>

<!-- Gallery Section -->
<section id="gallery" class="py-5">
  <div class="container">
    <h2 class="text-center mb-4">Photo Gallery</h2>

    <!-- Filter Buttons -->
    <div class="text-center mb-4">
      <button class="btn btn-outline-primary m-1 filter-btn" data-category="all">All</button>
      <button class="btn btn-outline-primary m-1 filter-btn" data-category="Landscape">Landscape</button>
      <button class="btn btn-outline-primary m-1 filter-btn" data-category="Food">Food</button>
      <button class="btn btn-outline-primary m-1 filter-btn" data-category="Travel">Travel</button>
    </div>

    <!-- Container Galeri -->
    <div class="row" id="gallery-container">
      <!-- Data akan di-load lewat AJAX -->
    </div>
  </div>
</section>
<div id="lightbox" class="lightbox">
  <span class="close">&times;</span>
  <img class="lightbox-content" id="lightbox-img" alt="">
</div>

<script>
let activeCategory = 'all'; // default

function loadGallery() {
  const xhr = new XMLHttpRequest();
  xhr.onload = function () {
    document.getElementById("gallery-container").innerHTML = this.responseText;
    applyFilter(activeCategory);
    initLightbox();

    // 🟢 Reinit scrollspy setiap kali gallery diperbarui
    $('body').scrollspy('dispose'); 
    $('body').scrollspy({
      target: '.navbar',
      offset: 100
    });
  };
  xhr.open("GET", "load_gallery.php");
  xhr.send();
}

function applyFilter(category) {
  const items = document.querySelectorAll(".portfolio-item");
  activeCategory = category;
  items.forEach(item => {
    item.style.display = (category === "all" || item.classList.contains(category)) ? "block" : "none";
  });
}

document.querySelectorAll(".filter-btn").forEach(btn => {
  btn.addEventListener("click", function () {
    const category = this.getAttribute("data-category");
    applyFilter(category);
  });
});

function initLightbox() {
  const images = document.querySelectorAll(".portfolio-item img");
  const lightbox = document.getElementById("lightbox");
  const lightboxImg = document.getElementById("lightbox-img");
  const closeBtn = document.querySelector(".lightbox .close");

  images.forEach(img => {
    img.onclick = function () {
      lightbox.style.display = "flex";
      lightboxImg.src = this.src;
    };
  });

  closeBtn.onclick = function () {
    lightbox.style.display = "none";
  };

  lightbox.onclick = function (e) {
    if (e.target === lightbox) {
      lightbox.style.display = "none";
    }
  };
}

document.addEventListener("DOMContentLoaded", function () {
  $('body').scrollspy({
    target: '.navbar',
    offset: 200
  });
});

loadGallery();
setInterval(loadGallery, 2000);
</script>


  <!-- Video Section -->
  <section id="videos" class="bg-light py-5">
    <div class="container">
      <h2 class="text-center mb-4">Video Collection</h2>
      <div class="row">
        <div class="col-md-8 mx-auto">
          <div class="embed-responsive embed-responsive-16by9 shadow-sm rounded">
            <video autoplay muted loop playsinline controls class="w-100 rounded">
              <source src="video/Bromo.mp4" type="video/mp4">
            </video>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- About Section -->
<section id="about" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-4">About</h2>
    <p class="lead text-center mb-5">
      <strong>Arrounded</strong> adalah representasi dari perjalanan yang terus berputar — menangkap momen, tempat, dan suasana yang membentuk cerita visual.
    </p>

    <div class="row align-items-center">
      <!-- Foto Profil -->
<div class="col-md-3 text-center mb-4 mb-md-0">
  <img src="img/profil.JPG"
       alt="Profile Photo"
       class="about-photo shadow"
       style="cursor:pointer;"
       data-toggle="modal"
       data-target="#profileModal">
</div>

<!-- Modal -->
<div class="modal fade" id="profileModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content bg-transparent border-0">
      <div class="modal-body text-center p-0">
        <img src="img/profil.JPG" class="img-fluid rounded shadow-lg" alt="Profile Photo Large">
      </div>
    </div>
  </div>
</div>


      <!-- Deskripsi -->
      <div class="col-md-5">
        <h4 class="font-weight-bold">Tentang Saya</h4>
          <ul class="list-unstyled text-left mt-3">
            <li><strong>Nama:</strong> Nathanahel</li>
            <li><strong>Domisili:</strong> Solo, Indonesia</li>
            <li><strong>Bidang:</strong> Fotografi Alam & Desain Visual</li>
            <li><strong>Hobi:</strong> Menjelajahi tempat baru, dokumentasi visual, dan eksplorasi urban</li>
          </ul>
        <p>
          Saya adalah seorang penggemar fotografi dan desain visual yang suka mengabadikan 
          keindahan dalam keseharian. Minat saya meliputi <strong>fotografi alam</strong>, 
          <strong>urban exploration</strong>, dan <strong>videografi</strong>.
        </p>
        <p>
          Melalui <em>Arrounded</em>, saya ingin berbagi perjalanan yang berputar — dari tempat ke tempat, dari momen ke momen.
        </p>
      </div>

      <!-- Grafik -->
      <div class="col-md-4">
        <canvas id="aboutChart" width="300" height="200"></canvas>
      </div>
    </div>
  </div>
</section>


    <!-- Modal untuk gambar -->
  <div class="modal fade" id="imageModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content bg-transparent border-0">
        <div class="modal-body p-0 text-center">
          <img id="modalImage" src="" class="img-fluid rounded">
        </div>
      </div>
    </div>
  </div>
  
 <!-- Contact Section -->
<section id="contact" class="py-5">
  <div class="container text-center">
    <h2>Contact Me</h2>
    <p>Feel free to reach out for collaborations or inquiries.</p>

    <!-- Kontak yang sudah ada -->
    <div class="d-flex flex-column align-items-center mb-4">
      <p><i class="fas fa-envelope text-primary mr-2"></i>
        <a href="mailto:nathanahel.christian@gmail.com" class="text-dark">nathanahel.christian@gmail.com</a>
      </p>
      <p><i class="fab fa-instagram text-danger mr-2"></i>
        <a href="https://www.instagram.com/nathanahel_c" target="_blank" class="text-dark">nathanahel_c</a>
      </p>
      <p><i class="fab fa-x-twitter text-dark mr-2"></i>
        <a href="https://twitter.com/@Than_Thans" target="_blank" class="text-dark">@Than_Thans</a>
      </p>
      <p><i class="fas fa-phone text-success mr-2"></i>
        <a href="tel:+6282117502561" class="text-dark">+62 821-1750-2561</a>
      </p>
    </div>

    <!-- Form kirim pesan -->
    <h5 class="mt-5">Or send me a direct message</h5>
    <form id="contactForm" class="mt-3" method="POST" action="save_contact.php" style="max-width:600px;margin:auto;">
      <div class="form-row">
        <div class="form-group col-md-6">
          <input type="text" name="nama" class="form-control" placeholder="Your Name" required>
        </div>
        <div class="form-group col-md-6">
          <input type="email" name="email" class="form-control" placeholder="Your Email" required>
        </div>
      </div>
      <div class="form-group">
        <input type="text" name="subjek" class="form-control" placeholder="Subject (optional)">
      </div>
      <div class="form-group">
        <textarea name="pesan" class="form-control" rows="4" placeholder="Write your message..." required></textarea>
      </div>
      <button type="submit" class="btn btn-primary btn-block">Send Message</button>
    </form>

    <div id="contactResponse" class="mt-3"></div>
  </div>
</section>

<script>
document.getElementById('contactForm').addEventListener('submit', function(e) {
  e.preventDefault();

  const formData = new FormData(this);
  const responseBox = document.getElementById('contactResponse');

  fetch('save_contact.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.text())
  .then(data => {
    responseBox.innerHTML = data;
    document.getElementById('contactForm').reset();

    // 🕒 Hapus pesan setelah 5 detik
    setTimeout(() => {
      responseBox.innerHTML = '';
    }, 5000);
  })
  .catch(err => {
    responseBox.innerHTML =
      '<div class="alert alert-danger">An error occurred. Please try again.</div>';
    
    // 🕒 Hapus pesan error juga setelah 5 detik
    setTimeout(() => {
      responseBox.innerHTML = '';
    }, 5000);
  });
});
</script>

  <!-- Motivation Section -->
  <section id="motivation" class="py-5 text-center text-white">
    <div class="container">
      <h2 class="mb-4">💫Quote of the day💫</h2>
      <p id="quote" class="lead"></p>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-dark text-white py-3 text-center">
    <p>&copy; 2025 Arrounded. All Rights Reserved.</p>
  </footer>

  <!-- Scripts -->
   <!-- Lightbox JS -->
  <!-- Lightbox Custom -->
   <!-- Lightbox Custom -->
<div id="lightbox" class="lightbox">
  <span class="close">&times;</span>
  <img class="lightbox-content" id="lightbox-img" alt="">
</div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      $('body').scrollspy({ target: '.navbar', offset: 80 });
    </script>
    <script src="coba.js"></script>
</script>
</body>
</html>
