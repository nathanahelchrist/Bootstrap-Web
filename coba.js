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

// Grafik Doughnut About Section
const ctx = document.getElementById('aboutChart').getContext('2d');
const aboutChart = new Chart(ctx, {
  type: 'doughnut',
  data: {
    labels: ['Landscape', 'Urban', 'Portrait', 'Travel', 'Video'],
    datasets: [{
      label: 'Photography Interests',
      data: [5, 25, 40, 25, 5], // total harus 100%
      backgroundColor: [
        '#007bff',
        '#6610f2',
        '#6f42c1',
        '#e83e8c',
        '#20c997'
      ],
      borderWidth: 0
    }]
  },
  options: {
    plugins: {
      legend: {
        position: 'bottom',
        labels: {
          color: '#333',
          font: { size: 14 }
        }
      }
    },
    cutout: '70%', // ukuran lubang tengah (default 50%)
  }
});

// === Motivasi Dinamis ===
const quotes = [
  // Tema Arrounded 🌍
  "Every journey has its circle — where we return wiser, not the same.",
  "Life moves in circles — every ending is just a new beginning.",
  "Around the world, around the dreams — everything starts with a single step.",
  "Your circle defines your story.",
  "The world spins, and so do our stories — always finding new beginnings.",
  "Every turn brings a lesson, every loop brings growth.",
  "Around we go — not lost, just discovering new ways to be found.",
  "Life is not a straight line, it’s a circle of moments that shape who we are.",
  "Even when paths curve, your purpose remains the center.",
  "Arrounded — where every ending curves into another start.",
  "Keep moving around the dreams you build, and they’ll eventually surround you",
  
  // Tema Kreativitas & Inspirasi 💫
  "Create, evolve, repeat — the beauty of life is in the loop of learning.",
  "Don’t just go around — grow around.",
  "Design your path, define your circle.",
  "Stay curious. Stay moving.",
  "Keep spinning forward.",
  "Arrounded — where motion meets meaning.",
  "The circle of progress is drawn with small steps, not giant leaps.",
  "Grow through what you go through.",
  "Every loop back is a chance to move forward better.",
  "Keep turning, keep learning — life’s motion never ends.",
  "Surround yourself with people who inspire your next spin.",
  "here’s beauty in every cycle — even the ones that feel endless.",
  "You don’t need to start over, just start again — wiser this time."
];

let quoteIndex = 0;
const quoteElement = document.getElementById("quote");

function showQuote() {
  quoteElement.style.opacity = 0; // fade out
  setTimeout(() => {
    quoteElement.textContent = quotes[quoteIndex];
    quoteElement.style.opacity = 1; // fade in
    quoteIndex = (quoteIndex + 1) % quotes.length;
  }, 800);
}

showQuote();
setInterval(showQuote, 5000); // ganti kutipan setiap 6 detik

const sections = document.querySelectorAll("section[id]");
const navLinks = document.querySelectorAll(".nav-link");

window.addEventListener("scroll", () => {
  let scrollY = window.pageYOffset;

  sections.forEach(current => {
    const sectionHeight = current.offsetHeight;
    const sectionTop = current.offsetTop - 100;
    const sectionId = current.getAttribute("id");

    if (scrollY >= sectionTop && scrollY < sectionTop + sectionHeight) {
      navLinks.forEach(link => {
        link.classList.remove("active");
        if (link.getAttribute("href") === `#${sectionId}`) {
          link.classList.add("active");
        }
      });
    }
  });
});

// -------------------- ScrollSpy + Scroll Bawah ke Contact --------------------
window.addEventListener("scroll", () => {
  const sections = document.querySelectorAll("section, div[id], header");
  const scrollPos = window.scrollY + 150; // offset agar aktif di tengah layar
  const navLinks = document.querySelectorAll("nav ul li a");

  let foundActive = false;

  sections.forEach((section) => {
    if (!section.id) return;
    const sectionTop = section.offsetTop;
    const sectionHeight = section.offsetHeight;

    if (scrollPos >= sectionTop && scrollPos < sectionTop + sectionHeight) {
      navLinks.forEach((link) => {
        link.classList.remove("active");
        if (link.getAttribute("href") === `#${section.id}`) {
          link.classList.add("active");
          foundActive = true;
        }
      });
    }
  });

  // Jika sudah scroll mentok paling bawah, paksa active ke #contact
  if (window.innerHeight + window.scrollY >= document.body.offsetHeight - 10) {
    navLinks.forEach((link) => {
      link.classList.remove("active");
      if (link.getAttribute("href") === "#contact") {
        link.classList.add("active");
      }
    });
  } else if (!foundActive) {
    // Jika belum ada section terdeteksi, reset
    navLinks.forEach((link) => link.classList.remove("active"));
  }
});


