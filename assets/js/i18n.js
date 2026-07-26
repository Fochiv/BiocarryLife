/**
 * BiocarryLife — Système i18n (FR/EN)
 * Chargement des traductions et application sur les éléments [data-i18n]
 */
(function () {
  'use strict';

  const CACHE = {};

  async function loadLang(lang) {
    if (CACHE[lang]) return CACHE[lang];
    try {
      const res = await fetch(`/assets/lang/${lang}.json`);
      CACHE[lang] = await res.json();
    } catch (e) {
      CACHE[lang] = {};
    }
    return CACHE[lang];
  }

  async function applyLang(lang) {
    const t = await loadLang(lang);
    document.querySelectorAll('[data-i18n]').forEach(el => {
      const key = el.dataset.i18n;
      if (t[key] !== undefined) {
        if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') {
          el.placeholder = t[key];
        } else {
          el.textContent = t[key];
        }
      }
    });
    document.querySelectorAll('[data-i18n-title]').forEach(el => {
      const key = el.dataset.i18nTitle;
      if (t[key] !== undefined) el.title = t[key];
    });
    document.documentElement.lang = lang;
  }

  window.BioI18n = {
    current: () => localStorage.getItem('biocarry_lang') || 'fr',

    switch(lang) {
      localStorage.setItem('biocarry_lang', lang);
      document.cookie = `lang=${lang};path=/;max-age=31536000`;
      applyLang(lang);
      document.querySelectorAll('.lang-btn').forEach(b => {
        b.classList.toggle('active', b.dataset.lang === lang);
      });
    },

    init() {
      const lang = this.current();
      applyLang(lang);
      document.querySelectorAll('.lang-btn').forEach(btn => {
        btn.addEventListener('click', () => this.switch(btn.dataset.lang));
        btn.classList.toggle('active', btn.dataset.lang === lang);
      });
    },

    t(key) {
      return (CACHE[this.current()] || {})[key] || key;
    }
  };

  document.addEventListener('DOMContentLoaded', () => BioI18n.init());
})();
