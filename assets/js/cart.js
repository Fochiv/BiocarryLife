/**
 * BiocarryLife — Gestion du panier (localStorage)
 */
(function () {
  'use strict';

  const CART_KEY = 'biocarry_cart';

  const Cart = {
    /* ---- Données ---- */
    load() {
      try { return JSON.parse(localStorage.getItem(CART_KEY)) || []; }
      catch { return []; }
    },
    save(items) {
      localStorage.setItem(CART_KEY, JSON.stringify(items));
    },

    add(product) {
      const items = this.load();
      const idx = items.findIndex(i => i.id === product.id);
      if (idx >= 0) {
        items[idx].qty += product.qty || 1;
      } else {
        items.push({ ...product, qty: product.qty || 1 });
      }
      this.save(items);
      this.render();
      this.showToast(product.name);
    },

    remove(id) {
      const items = this.load().filter(i => i.id !== id);
      this.save(items);
      this.render();
    },

    updateQty(id, delta) {
      const items = this.load();
      const idx = items.findIndex(i => i.id === id);
      if (idx < 0) return;
      items[idx].qty = Math.max(1, items[idx].qty + delta);
      this.save(items);
      this.render();
    },

    clear() { this.save([]); this.render(); },

    total() {
      return this.load().reduce((sum, i) => sum + i.price * i.qty, 0);
    },

    count() {
      return this.load().reduce((sum, i) => sum + i.qty, 0);
    },

    /* ---- Rendu ---- */
    render() {
      const items = this.load();
      const count = this.count();
      const total = this.total();
      const lang  = window.BioI18n ? BioI18n.current() : 'fr';

      // Badge compteur
      document.querySelectorAll('.cart-count').forEach(el => {
        el.textContent = count;
        el.style.display = count > 0 ? 'inline-flex' : 'none';
      });

      // Liste dans l'offcanvas
      const listEl = document.getElementById('cart-items-list');
      const emptyEl = document.getElementById('cart-empty-msg');
      const totalEl = document.getElementById('cart-total-amount');
      const actionsEl = document.getElementById('cart-actions');

      if (!listEl) return;

      if (items.length === 0) {
        listEl.innerHTML = '';
        if (emptyEl) emptyEl.style.display = 'block';
        if (totalEl) totalEl.textContent = '0 FCFA';
        if (actionsEl) actionsEl.style.display = 'none';
        return;
      }

      if (emptyEl) emptyEl.style.display = 'none';
      if (actionsEl) actionsEl.style.display = 'block';

      listEl.innerHTML = items.map(item => `
        <div class="cart-item">
          <img src="${escHtml(item.image)}" alt="${escHtml(item.name)}" onerror="this.src='/assets/img/no-image.png'">
          <div class="cart-item-info">
            <div class="cart-item-name">${escHtml(item.name)}</div>
            <div class="d-flex align-items-center gap-2 my-1">
              <button class="btn-qty" onclick="Cart.updateQty(${item.id}, -1)"><i class="bi bi-dash"></i></button>
              <span class="qty-val">${item.qty}</span>
              <button class="btn-qty" onclick="Cart.updateQty(${item.id}, 1)"><i class="bi bi-plus"></i></button>
            </div>
            <div class="cart-item-price">${formatFCFA(item.price * item.qty)}</div>
          </div>
          <button class="cart-item-remove" onclick="Cart.remove(${item.id})" title="Supprimer">
            <i class="bi bi-trash"></i>
          </button>
        </div>
      `).join('');

      if (totalEl) totalEl.textContent = formatFCFA(total);
    },

    showToast(name) {
      const toast = document.getElementById('cart-toast');
      const msg   = document.getElementById('cart-toast-msg');
      if (!toast) return;
      if (msg) msg.textContent = `« ${name} » ajouté au panier`;
      const bsToast = bootstrap.Toast.getOrCreateInstance(toast);
      bsToast.show();
    },

    /* ---- Commande WhatsApp ---- */
    buildWhatsappMessage(clientName, clientPhone, clientCity) {
      const items = this.load();
      const lang  = window.BioI18n ? BioI18n.current() : 'fr';
      let msg = `🌿 *Commande BiocarryLife*\n`;
      if (clientName)  msg += `👤 Nom: ${clientName}\n`;
      if (clientPhone) msg += `📞 Tél: ${clientPhone}\n`;
      if (clientCity)  msg += `📍 Ville: ${clientCity}\n`;
      msg += `\n📦 *Produits:*\n`;
      items.forEach(i => {
        msg += `• ${i.name} x${i.qty} — ${formatFCFA(i.price * i.qty)}\n`;
      });
      msg += `\n💰 *Total: ${formatFCFA(this.total())}*`;
      return msg;
    },

    async sendOrder(clientName, clientPhone, clientCity) {
      const items = this.load();
      if (!items.length) return;

      // 1. Enregistrer en base
      try {
        await fetch('/api/orders.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ items, client_name: clientName, client_phone: clientPhone, client_city: clientCity, total: this.total() })
        });
      } catch (e) { /* continuer même si l'API échoue */ }

      // 2. Rediriger vers WhatsApp
      const msg = this.buildWhatsappMessage(clientName, clientPhone, clientCity);
      const url = `https://wa.me/237690316041?text=${encodeURIComponent(msg)}`;
      window.open(url, '_blank');
      this.clear();

      // Fermer l'offcanvas
      const oc = document.getElementById('cart-offcanvas');
      if (oc) bootstrap.Offcanvas.getOrCreateInstance(oc).hide();
    }
  };

  function formatFCFA(n) {
    return Number(n).toLocaleString('fr-FR') + ' FCFA';
  }
  function escHtml(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }

  // Exposition globale
  window.Cart = Cart;

  document.addEventListener('DOMContentLoaded', () => {
    Cart.render();

    // Bouton vider
    document.getElementById('btn-clear-cart')?.addEventListener('click', () => {
      if (confirm('Vider le panier ?')) Cart.clear();
    });

    // Formulaire commande
    document.getElementById('order-form')?.addEventListener('submit', async e => {
      e.preventDefault();
      const f = e.target;
      await Cart.sendOrder(
        f.querySelector('[name=client_name]')?.value || '',
        f.querySelector('[name=client_phone]')?.value || '',
        f.querySelector('[name=client_city]')?.value || ''
      );
    });
  });
})();
