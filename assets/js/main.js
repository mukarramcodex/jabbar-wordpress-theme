/**
 * Jabber Theme — front-end interactions. Vanilla ES6+, ported from the
 * client-supplied design, with one change: form submission no longer shows
 * a frontend-only success state and stops — it builds a prefilled WhatsApp
 * message from the field values and opens wa.me with it.
 */
(() => {
  'use strict';

  const whatsappNumber = (window.jabberData && window.jabberData.whatsappNumber) || '';
  const messageTemplate = (window.jabberData && window.jabberData.messageTemplate) ||
    'طلب خدمة جديد من الموقع:\nالاسم: {name}\nرقم الجوال: {phone}\nنوع الخدمة: {service}\nتفاصيل الطلب: {message}';

  /* Footer year */
  const yearEl = document.getElementById('year');
  if (yearEl) yearEl.textContent = new Date().getFullYear();

  /* ===== Sticky header shadow on scroll ===== */
  const header = document.getElementById('siteHeader');
  if (header) {
    const onScrollHeader = () => header.classList.toggle('scrolled', window.scrollY > 12);
    document.addEventListener('scroll', onScrollHeader, { passive: true });
    onScrollHeader();
  }

  /* ===== Mobile navigation ===== */
  const navToggle = document.getElementById('navToggle');
  const mobileNav = document.getElementById('mobileNav');
  const mobileBackdrop = document.getElementById('mobileBackdrop');
  const navClose = document.getElementById('navClose');

  const openNav = () => {
    mobileNav.classList.add('open');
    mobileBackdrop.classList.add('open');
    navToggle.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
  };
  const closeNav = () => {
    mobileNav.classList.remove('open');
    mobileBackdrop.classList.remove('open');
    navToggle.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  };
  if (navToggle && mobileNav && mobileBackdrop && navClose) {
    navToggle.addEventListener('click', () => {
      mobileNav.classList.contains('open') ? closeNav() : openNav();
    });
    navClose.addEventListener('click', closeNav);
    mobileBackdrop.addEventListener('click', closeNav);
    mobileNav.querySelectorAll('a').forEach(link => link.addEventListener('click', closeNav));
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && mobileNav.classList.contains('open')) closeNav();
    });
  }

  /* ===== Active nav link highlighting ===== */
  const navLinks = document.querySelectorAll('.nav-link');
  const sections = [...document.querySelectorAll('main section[id], .hero[id]')];
  const setActiveLink = () => {
    let currentId = '';
    const scrollPos = window.scrollY + 140;
    sections.forEach(sec => {
      if (sec.offsetTop <= scrollPos) currentId = sec.id;
    });
    navLinks.forEach(link => {
      link.classList.toggle('active', link.getAttribute('href') === '#' + currentId);
    });
  };
  if (sections.length) {
    document.addEventListener('scroll', setActiveLink, { passive: true });
    setActiveLink();
  }

  /* ===== Scroll reveal ===== */
  const revealEls = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('in-view');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
    revealEls.forEach(el => io.observe(el));
  } else {
    revealEls.forEach(el => el.classList.add('in-view'));
  }

  /* ===== Back to top ===== */
  const backToTop = document.getElementById('backToTop');
  if (backToTop) {
    document.addEventListener('scroll', () => {
      backToTop.classList.toggle('visible', window.scrollY > 500);
    }, { passive: true });
    backToTop.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  /* ===== Request-service modal ===== */
  const modalOverlay = document.getElementById('modalOverlay');
  const modalClose = document.getElementById('modalClose');
  const openModalTriggers = document.querySelectorAll('[data-open-modal]');
  let lastFocusedEl = null;

  const openModal = () => {
    if (!modalOverlay) return;
    lastFocusedEl = document.activeElement;
    modalOverlay.classList.add('open');
    document.body.style.overflow = 'hidden';
    const firstInput = modalOverlay.querySelector('input, select, textarea');
    if (firstInput) firstInput.focus();
  };
  const closeModal = () => {
    if (!modalOverlay) return;
    modalOverlay.classList.remove('open');
    document.body.style.overflow = '';
    if (lastFocusedEl) lastFocusedEl.focus();
  };
  openModalTriggers.forEach(btn => btn.addEventListener('click', openModal));
  if (modalClose) modalClose.addEventListener('click', closeModal);
  if (modalOverlay) {
    modalOverlay.addEventListener('click', (e) => {
      if (e.target === modalOverlay) closeModal();
    });
  }
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modalOverlay && modalOverlay.classList.contains('open')) closeModal();
  });

  /* ===== Form validation (shared logic) ===== */
  const validators = {
    fullName: (val) => val.trim().length >= 3 ? '' : 'الرجاء إدخال الاسم الكامل (3 أحرف على الأقل)',
    phoneNumber: (val) => /^0\d{9}$/.test(val.trim()) ? '' : 'الرجاء إدخال رقم جوال سعودي صحيح (يبدأ بـ 0 ويتكون من 10 أرقام)',
    serviceType: (val) => val.trim() !== '' ? '' : 'الرجاء اختيار نوع الخدمة',
  };

  /**
   * Build a wa.me URL with a prefilled message from the form's field values.
   * @param {HTMLFormElement} form
   * @returns {string}
   */
  const buildWhatsappUrl = (form) => {
    const get = (name) => (form.elements[name] ? form.elements[name].value.trim() : '');
    const message = messageTemplate
      .replace('{name}', get('fullName'))
      .replace('{phone}', get('phoneNumber'))
      .replace('{service}', get('serviceType'))
      .replace('{message}', get('message') || '-');
    return `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(message)}`;
  };

  const setupForm = (formId, successId) => {
    const form = document.getElementById(formId);
    const successBox = document.getElementById(successId);
    if (!form) return;

    form.addEventListener('submit', (e) => {
      e.preventDefault();
      let isValid = true;

      Object.keys(validators).forEach((fieldName) => {
        const field = form.elements[fieldName];
        if (!field) return;
        const errorEl = form.querySelector(`#err-${fieldName}`) ||
          document.getElementById(`err-m${fieldName.charAt(0).toUpperCase()}${fieldName.slice(1)}`);
        const message = validators[fieldName](field.value);
        if (errorEl) errorEl.textContent = message;
        if (message) isValid = false;
      });

      if (!isValid) return;

      if (successBox) {
        successBox.classList.add('show');
        successBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      }

      const url = buildWhatsappUrl(form);

      // Give the person a moment to see the success message, then hand off
      // to WhatsApp in a new tab so the site stays open behind it.
      window.setTimeout(() => {
        window.open(url, '_blank', 'noopener,noreferrer');
        form.reset();
        if (successBox) {
          window.setTimeout(() => successBox.classList.remove('show'), 4000);
        }
      }, 500);
    });

    form.querySelectorAll('input, select, textarea').forEach((field) => {
      field.addEventListener('input', () => {
        const name = field.name;
        if (!validators[name]) return;
        const errorEl = form.querySelector(`#err-${name}`) ||
          document.getElementById(`err-m${name.charAt(0).toUpperCase()}${name.slice(1)}`);
        if (errorEl && errorEl.textContent) {
          errorEl.textContent = validators[name](field.value);
        }
      });
    });
  };

  setupForm('requestForm', 'formSuccess');
  setupForm('modalForm', 'modalFormSuccess');
})();
