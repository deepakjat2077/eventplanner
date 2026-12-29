/* ==========================================================
   Front-end behaviour: nav, hero slider, FAQ, lightbox, reveal
   ========================================================== */
(function () {
  'use strict';

  /* ---------------------------------------------------- mobile navigation */
  var burger = document.getElementById('burger');
  var nav = document.getElementById('nav');

  if (burger && nav) {
    burger.addEventListener('click', function () {
      var open = nav.classList.toggle('is-open');
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
      document.body.style.overflow = open ? 'hidden' : '';
    });

    nav.addEventListener('click', function (e) {
      if (e.target.tagName === 'A') {
        nav.classList.remove('is-open');
        burger.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
      }
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && nav.classList.contains('is-open')) {
        burger.click();
      }
    });
  }

  /* ------------------------------------------------------ sticky shadow */
  var head = document.getElementById('siteHead');
  if (head) {
    var onScroll = function () {
      head.classList.toggle('is-stuck', window.scrollY > 10);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* -------------------------------------------------------- hero slider */
  var slides = Array.prototype.slice.call(document.querySelectorAll('.hero-slide'));
  var dots = Array.prototype.slice.call(document.querySelectorAll('.hero-dots button'));

  if (slides.length > 1) {
    var index = 0;
    var timer = null;

    var show = function (i) {
      index = (i + slides.length) % slides.length;
      slides.forEach(function (s, n) { s.classList.toggle('is-on', n === index); });
      dots.forEach(function (d, n) { d.classList.toggle('is-on', n === index); });
    };

    var start = function () {
      stop();
      timer = window.setInterval(function () { show(index + 1); }, 6500);
    };
    var stop = function () { if (timer) { window.clearInterval(timer); timer = null; } };

    dots.forEach(function (d, n) {
      d.addEventListener('click', function () { show(n); start(); });
    });

    document.addEventListener('visibilitychange', function () {
      document.hidden ? stop() : start();
    });

    show(0);
    start();
  }

  /* ----------------------------------------------------------------- FAQ */
  document.querySelectorAll('.faq-q').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var item = btn.closest('.faq-item');
      var isOpen = item.classList.contains('is-open');
      item.parentElement.querySelectorAll('.faq-item').forEach(function (i) {
        i.classList.remove('is-open');
        var q = i.querySelector('.faq-q');
        if (q) { q.setAttribute('aria-expanded', 'false'); }
      });
      if (!isOpen) {
        item.classList.add('is-open');
        btn.setAttribute('aria-expanded', 'true');
      }
    });
  });

  /* ------------------------------------------------------------ lightbox */
  var items = Array.prototype.slice.call(document.querySelectorAll('[data-lightbox]'));

  if (items.length) {
    var box = document.createElement('div');
    box.className = 'lightbox';
    box.setAttribute('role', 'dialog');
    box.setAttribute('aria-modal', 'true');
    box.innerHTML =
      '<button class="lightbox-close" type="button" aria-label="Close">&times;</button>' +
      '<button class="lightbox-nav lightbox-nav--prev" type="button" aria-label="Previous">&#8249;</button>' +
      '<img alt="">' +
      '<button class="lightbox-nav lightbox-nav--next" type="button" aria-label="Next">&#8250;</button>';
    document.body.appendChild(box);

    var pic = box.querySelector('img');
    var at = 0;

    var open = function (i) {
      at = (i + items.length) % items.length;
      pic.src = items[at].getAttribute('data-lightbox');
      pic.alt = items[at].getAttribute('data-caption') || '';
      box.classList.add('is-open');
      document.body.style.overflow = 'hidden';
    };
    var close = function () {
      box.classList.remove('is-open');
      document.body.style.overflow = '';
      pic.removeAttribute('src');
    };

    items.forEach(function (el, i) {
      el.addEventListener('click', function (e) { e.preventDefault(); open(i); });
    });

    box.querySelector('.lightbox-close').addEventListener('click', close);
    box.querySelector('.lightbox-nav--prev').addEventListener('click', function () { open(at - 1); });
    box.querySelector('.lightbox-nav--next').addEventListener('click', function () { open(at + 1); });
    box.addEventListener('click', function (e) { if (e.target === box) { close(); } });

    document.addEventListener('keydown', function (e) {
      if (!box.classList.contains('is-open')) { return; }
      if (e.key === 'Escape') { close(); }
      if (e.key === 'ArrowLeft') { open(at - 1); }
      if (e.key === 'ArrowRight') { open(at + 1); }
    });
  }

  /* ----------------------------------------------------- reveal on scroll */
  var reveals = document.querySelectorAll('.reveal');
  if (reveals.length && 'IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) {
          en.target.classList.add('is-in');
          io.unobserve(en.target);
        }
      });
    }, { threshold: 0.12 });
    reveals.forEach(function (el) { io.observe(el); });
  } else {
    reveals.forEach(function (el) { el.classList.add('is-in'); });
  }

  /* ------------------------------------- stop past dates in the date field */
  document.querySelectorAll('input[type="date"][data-future]').forEach(function (inp) {
    inp.min = new Date().toISOString().slice(0, 10);
  });
})();
