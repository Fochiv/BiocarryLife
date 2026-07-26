/**
 * BiocarryLife — Script principal
 */
document.addEventListener('DOMContentLoaded', function () {
  'use strict';

  /* ---- Mode clair/sombre ---- */
  const THEME_KEY = 'biocarry_theme';
  const htmlEl    = document.documentElement;
  const themeBtn  = document.getElementById('theme-toggle');

  function applyTheme(theme) {
    htmlEl.setAttribute('data-theme', theme);
    localStorage.setItem(THEME_KEY, theme);
    if (themeBtn) {
      const icon  = themeBtn.querySelector('i');
      const label = themeBtn.querySelector('.theme-label');
      if (theme === 'dark') {
        if (icon)  icon.className  = 'bi bi-sun-fill';
        if (label) label.textContent = 'Mode clair';
      } else {
        if (icon)  icon.className  = 'bi bi-moon-fill';
        if (label) label.textContent = 'Mode sombre';
      }
    }
  }

  // Appliquer dès le chargement (éviter le flash)
  applyTheme(localStorage.getItem(THEME_KEY) || 'light');

  themeBtn?.addEventListener('click', () => {
    const current = htmlEl.getAttribute('data-theme') || 'light';
    applyTheme(current === 'dark' ? 'light' : 'dark');
  });

  /* ---- Bouton retour en haut ---- */
  const backTopBtn = document.getElementById('btn-back-top');
  window.addEventListener('scroll', () => {
    backTopBtn?.classList.toggle('show', window.scrollY > 300);
  }, { passive: true });
  backTopBtn?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

  /* ---- AOS ---- */
  if (typeof AOS !== 'undefined') {
    AOS.init({ duration: 700, once: true, offset: 80 });
  }

  /* ---- Filtre produits ---- */
  const filterBtns   = document.querySelectorAll('.filter-chip[data-filter]');
  const productCards = document.querySelectorAll('.product-col');
  const sortSelect   = document.getElementById('sort-select');
  const searchInput  = document.getElementById('search-input');
  let   currentFilter = 'all';
  let   searchTerm    = '';

  function applyFilters() {
    const grid = document.getElementById('products-grid');
    if (!grid) return;

    let cards = [...productCards];

    // Recherche AJAX si dispo, sinon filtre local
    cards.forEach(col => {
      const card = col.querySelector('[data-category]');
      if (!card) return;
      const cat      = card.dataset.category || '';
      const popular  = card.dataset.popular === '1';
      const promo    = card.dataset.promo === '1';
      const name     = (col.dataset.name || '').toLowerCase();

      let show = true;
      if (searchTerm && !name.includes(searchTerm.toLowerCase())) show = false;
      if (currentFilter === 'popular' && !popular) show = false;
      if (currentFilter === 'promo'   && !promo)   show = false;
      if (currentFilter !== 'all' && currentFilter !== 'popular' && currentFilter !== 'promo') {
        if (cat !== currentFilter) show = false;
      }

      col.style.display = show ? '' : 'none';
    });
  }

  filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      filterBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      currentFilter = btn.dataset.filter;
      applyFilters();
    });
  });

  searchInput?.addEventListener('input', function () {
    searchTerm = this.value.trim();
    // Débounce basique
    clearTimeout(this._t);
    this._t = setTimeout(() => {
      // Recherche AJAX
      if (searchTerm.length >= 2) {
        fetch(`/api/products.php?q=${encodeURIComponent(searchTerm)}&lang=${BioI18n.current()}`)
          .then(r => r.json())
          .then(data => renderSearchResults(data.products))
          .catch(() => applyFilters());
      } else {
        productCards.forEach(c => c.style.display = '');
        applyFilters();
      }
    }, 300);
  });

  function renderSearchResults(products) {
    const grid = document.getElementById('products-grid');
    if (!grid) return;
    if (!products) { applyFilters(); return; }
    productCards.forEach(col => {
      const id = parseInt(col.dataset.id || '0');
      col.style.display = products.find(p => p.id == id) ? '' : 'none';
    });
  }

  /* ---- Tri produits ---- */
  sortSelect?.addEventListener('change', function () {
    const grid = document.getElementById('products-grid');
    if (!grid) return;
    const cols = [...grid.querySelectorAll('.product-col:not([style*="none"])')];
    cols.sort((a, b) => {
      const pa = parseFloat(a.dataset.price || 0);
      const pb = parseFloat(b.dataset.price || 0);
      const va = parseInt(a.dataset.views || 0);
      const vb = parseInt(b.dataset.views || 0);
      switch (this.value) {
        case 'price_asc':  return pa - pb;
        case 'price_desc': return pb - pa;
        case 'popular':    return vb - va;
        default:           return (parseInt(a.dataset.sort||0) - parseInt(b.dataset.sort||0));
      }
    });
    cols.forEach(c => grid.appendChild(c));
  });

  /* ---- Ajout panier depuis bouton ---- */
  document.querySelectorAll('.btn-add-to-cart').forEach(btn => {
    btn.addEventListener('click', function () {
      const card = this.closest('[data-product-id]');
      const qtyEl = card?.querySelector('.qty-val');
      const qty = qtyEl ? parseInt(qtyEl.textContent) : 1;
      Cart.add({
        id:    parseInt(this.dataset.id),
        name:  this.dataset.name,
        price: parseFloat(this.dataset.price),
        image: this.dataset.image,
        qty
      });
    });
  });

  /* ---- Contrôleurs de quantité ---- */
  document.querySelectorAll('.btn-qty-minus').forEach(btn => {
    btn.addEventListener('click', function () {
      const wrap = this.closest('.qty-wrap');
      const val  = wrap.querySelector('.qty-val');
      val.textContent = Math.max(1, parseInt(val.textContent) - 1);
    });
  });
  document.querySelectorAll('.btn-qty-plus').forEach(btn => {
    btn.addEventListener('click', function () {
      const wrap = this.closest('.qty-wrap');
      const val  = wrap.querySelector('.qty-val');
      val.textContent = parseInt(val.textContent) + 1;
    });
  });

  /* ---- Formulaire de contact ---- */
  const contactForm = document.getElementById('contact-form');
  contactForm?.addEventListener('submit', async function (e) {
    e.preventDefault();
    const btn = this.querySelector('[type=submit]');
    btn.disabled = true;
    try {
      const data = Object.fromEntries(new FormData(this));
      const res  = await fetch('/api/contact.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
      });
      const json = await res.json();
      if (json.success) {
        showAlert('contact-alert', 'success', '✓ Message envoyé avec succès !');
        this.reset();
      } else {
        showAlert('contact-alert', 'danger', json.error || 'Une erreur est survenue.');
      }
    } catch {
      showAlert('contact-alert', 'danger', 'Erreur de connexion.');
    }
    btn.disabled = false;
  });

  function showAlert(id, type, msg) {
    const el = document.getElementById(id);
    if (!el) return;
    el.className = `alert alert-${type}`;
    el.textContent = msg;
    el.style.display = 'block';
    setTimeout(() => el.style.display = 'none', 5000);
  }

  /* ---- Formulaire avis ---- */
  const reviewForm = document.getElementById('review-form');
  reviewForm?.addEventListener('submit', async function (e) {
    e.preventDefault();
    const btn = this.querySelector('[type=submit]');
    btn.disabled = true;
    try {
      const data = Object.fromEntries(new FormData(this));
      const res  = await fetch('/api/reviews.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
      });
      const json = await res.json();
      if (json.success) {
        showAlert('review-alert', 'success', '✓ Avis envoyé, merci ! Il sera affiché après modération.');
        this.reset();
        document.querySelectorAll('.star-rating input').forEach(r => r.checked = false);
      } else {
        showAlert('review-alert', 'danger', json.error || 'Erreur.');
      }
    } catch {
      showAlert('review-alert', 'danger', 'Erreur de connexion.');
    }
    btn.disabled = false;
  });
});
