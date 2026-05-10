/**
 * WP Starter Theme — main.js
 * Vanilla JS, no dependencies required.
 */

(function () {
  'use strict';

  // ── Mobile menu toggle ─────────────────────────────────────────────────────

  const menuToggle = document.getElementById('menu-toggle');
  const primaryNav = document.getElementById('primary-nav');

  if (menuToggle && primaryNav) {
    menuToggle.addEventListener('click', () => {
      const isOpen = primaryNav.classList.toggle('is-open');
      menuToggle.setAttribute('aria-expanded', String(isOpen));
    });

    // Close menu when clicking outside
    document.addEventListener('click', (e) => {
      if (!menuToggle.contains(e.target) && !primaryNav.contains(e.target)) {
        primaryNav.classList.remove('is-open');
        menuToggle.setAttribute('aria-expanded', 'false');
      }
    });

    // Close on Escape
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        primaryNav.classList.remove('is-open');
        menuToggle.setAttribute('aria-expanded', 'false');
        menuToggle.focus();
      }
    });
  }

  // ── Sticky header scroll behaviour ────────────────────────────────────────

  const header = document.querySelector('.site-header');
  if (header) {
    let lastScroll = 0;
    window.addEventListener('scroll', () => {
      const currentScroll = window.scrollY;
      header.classList.toggle('scrolled', currentScroll > 10);
      header.classList.toggle('scroll-up', currentScroll < lastScroll && currentScroll > 80);
      header.classList.toggle('scroll-down', currentScroll > lastScroll && currentScroll > 80);
      lastScroll = currentScroll;
    }, { passive: true });
  }

  // ── Smooth scroll for anchor links ────────────────────────────────────────

  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener('click', (e) => {
      const target = document.querySelector(anchor.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  // ── Lazy load images ──────────────────────────────────────────────────────

  if ('IntersectionObserver' in window) {
    const lazyImages = document.querySelectorAll('img[loading="lazy"]');
    const imageObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('loaded');
          imageObserver.unobserve(entry.target);
        }
      });
    });
    lazyImages.forEach((img) => imageObserver.observe(img));
  }

  // ── Simple quantity input for WooCommerce ─────────────────────────────────

  document.querySelectorAll('.quantity').forEach((wrapper) => {
    const input = wrapper.querySelector('input[type="number"]');
    if (!input) return;

    const minus = document.createElement('button');
    minus.type = 'button';
    minus.textContent = '−';
    minus.className = 'qty-btn qty-minus';
    minus.setAttribute('aria-label', 'Decrease quantity');

    const plus = document.createElement('button');
    plus.type = 'button';
    plus.textContent = '+';
    plus.className = 'qty-btn qty-plus';
    plus.setAttribute('aria-label', 'Increase quantity');

    wrapper.insertBefore(minus, input);
    wrapper.appendChild(plus);

    minus.addEventListener('click', () => {
      const val = parseInt(input.value, 10);
      const min = parseInt(input.min || '1', 10);
      if (val > min) input.value = val - 1;
      input.dispatchEvent(new Event('change', { bubbles: true }));
    });

    plus.addEventListener('click', () => {
      const val = parseInt(input.value, 10);
      const max = parseInt(input.max || '999', 10);
      if (val < max) input.value = val + 1;
      input.dispatchEvent(new Event('change', { bubbles: true }));
    });
  });

  // ── Dismiss notices ───────────────────────────────────────────────────────

  document.querySelectorAll('[data-dismiss]').forEach((btn) => {
    btn.addEventListener('click', () => {
      btn.closest('[data-notice]')?.remove();
    });
  });

})();
