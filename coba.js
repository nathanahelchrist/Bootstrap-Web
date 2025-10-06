// Filter gallery
const filterButtons = document.querySelectorAll('.filter-btn');
const items = document.querySelectorAll('.portfolio-item');

filterButtons.forEach(btn => {
  btn.addEventListener('click', () => {
    const category = btn.getAttribute('data-category');

    items.forEach(item => {
      if (category === 'all' || item.classList.contains(category)) {
        item.classList.add('active');
      } else {
        item.classList.remove('active');
      }
    });
  });
});

// Lightbox custom
const lightbox = document.getElementById("lightbox");
const lightboxImg = document.getElementById("lightbox-img");
const closeBtn = document.querySelector(".lightbox .close");

// Klik gambar gallery
document.querySelectorAll(".gallery-img").forEach(img => {
  img.addEventListener("click", function() {
    lightbox.style.display = "block";
    lightboxImg.src = this.src;
  });
});

// Tombol close
closeBtn.onclick = function() {
  lightbox.style.display = "none";
}

// Klik background untuk close
lightbox.onclick = function(e) {
  if (e.target === lightbox) {
    lightbox.style.display = "none";
  }
}
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function(e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute('href'));
    target.scrollIntoView({
      behavior: 'smooth',
      block: 'start'
    });
  });
});