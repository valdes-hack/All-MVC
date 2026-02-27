/* =============================================
   SmartTech – JavaScript principal
   ============================================= */

// ── Slider Hero ──────────────────────────────
let cur = 0;

function initSlider() {
  const slides = document.querySelectorAll('.k-slide');
  const dots   = document.querySelectorAll('.k-dot');
  if (!slides.length) return;

  window._slides = slides;
  window._dots   = dots;

  setInterval(() => changeSlide(1), 5000);
}

function goSlide(n) {
  const slides = window._slides;
  const dots   = window._dots;
  if (!slides) return;
  slides[cur].classList.remove('active');
  dots[cur].classList.remove('active');
  cur = (n + slides.length) % slides.length;
  slides[cur].classList.add('active');
  dots[cur].classList.add('active');
}

function changeSlide(d) { goSlide(cur + d); }

// ── Wishlist toggle ───────────────────────────
function toggleWish(el) {
  const svg = el.querySelector('svg');
  if (el.dataset.active) {
    svg.style.fill   = 'none';
    svg.style.stroke = '#ccc';
    delete el.dataset.active;
  } else {
    svg.style.fill   = '#E63228';
    svg.style.stroke = '#E63228';
    el.dataset.active = '1';
  }
}

// ── Ajouter au panier ─────────────────────────
function addCart(btn) {
  const orig = btn.textContent;
  btn.textContent    = '✓ Ajouté !';
  btn.style.background = '#16a34a';
  setTimeout(() => {
    btn.textContent    = orig;
    btn.style.background = '';
  }, 1600);
}

// ── Init au chargement ────────────────────────
document.addEventListener('DOMContentLoaded', function () {
  initSlider();
});
