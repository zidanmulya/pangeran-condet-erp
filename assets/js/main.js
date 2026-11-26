document.addEventListener('DOMContentLoaded', () => { document.querySelectorAll('.toast').forEach(el => setTimeout(() => el.remove(), 4500)); document.querySelectorAll('img').forEach(img => img.addEventListener('error', () => { const fallback = img.dataset.fallback; if (fallback && img.src !== fallback) img.src = fallback }, { once: true })); });
document.addEventListener("DOMContentLoaded", function () {
  const nav = document.querySelector(".site-nav");
  if (!nav) return;
  function updateNavbar() {
    if (window.scrollY > 20) {
      nav.classList.add("scrolled");
    } else {
      nav.classList.remove("scrolled");
    }
  }
  updateNavbar();
  window.addEventListener("scroll", updateNavbar);
});
/* =========================================================
    HERO CAROUSEL
   ========================================================= */

document.addEventListener('DOMContentLoaded', function () {

  const slides = document.querySelectorAll('.hero-slide');
  const dots = document.querySelectorAll('.hero-dot');

  if (!slides.length || !dots.length) return;

  let currentSlide = 0;
  let autoSlide;

  function showSlide(index) {

    if (index >= slides.length) {
      index = 0;
    }

    if (index < 0) {
      index = slides.length - 1;
    }

    currentSlide = index;

    slides.forEach((slide, i) => {
      slide.classList.toggle('active', i === currentSlide);
    });

    dots.forEach((dot, i) => {
      dot.classList.toggle('active', i === currentSlide);
    });
  }


  function startAutoSlide() {

    clearInterval(autoSlide);

    autoSlide = setInterval(() => {
      showSlide(currentSlide + 1);
    }, 7000);

  }


  dots.forEach((dot, index) => {

    dot.addEventListener('click', function () {

      showSlide(index);

      startAutoSlide();

    });

  });


  showSlide(0);

  startAutoSlide();

});

/* =========================================================
    ACCOUNT DROPDOWN (navbar)
   ========================================================= */
document.addEventListener('DOMContentLoaded', function () {
  const toggle = document.getElementById('accountToggle');
  const dropdown = document.getElementById('accountDropdown');
  if (!toggle || !dropdown) return;

  toggle.addEventListener('click', function (e) {
    e.preventDefault();
    e.stopPropagation();
    const open = dropdown.hasAttribute('hidden');
    if (open) {
      dropdown.removeAttribute('hidden');
      toggle.setAttribute('aria-expanded', 'true');
    } else {
      dropdown.setAttribute('hidden', '');
      toggle.setAttribute('aria-expanded', 'false');
    }
  });

  document.addEventListener('click', function (e) {
    if (!dropdown.contains(e.target) && !toggle.contains(e.target)) {
      dropdown.setAttribute('hidden', '');
      toggle.setAttribute('aria-expanded', 'false');
    }
  });
});