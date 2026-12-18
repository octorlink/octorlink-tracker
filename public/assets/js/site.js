/* OctorLink Tracker - interações do site público (sem dependências) */
(function () {
  'use strict';

  // Menu no celular
  var toggle = document.querySelector('.nav-toggle');
  var nav = document.getElementById('menu-principal');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    nav.addEventListener('click', function (e) {
      if (e.target.tagName === 'A') { nav.classList.remove('is-open'); toggle.setAttribute('aria-expanded', 'false'); }
    });
  }

  // Banner rotativo
  var slider = document.querySelector('[data-slider]');
  if (slider) {
    var slides = slider.querySelectorAll('.hero-slide');
    var dots = slider.querySelectorAll('[data-slide]');
    var current = 0, timer = null;
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var go = function (i) {
      slides[current].classList.remove('is-active'); slides[current].setAttribute('aria-hidden', 'true');
      if (dots[current]) dots[current].classList.remove('is-active');
      current = (i + slides.length) % slides.length;
      slides[current].classList.add('is-active'); slides[current].removeAttribute('aria-hidden');
      if (dots[current]) dots[current].classList.add('is-active');
    };
    var start = function () { if (slides.length > 1 && !reduce) timer = setInterval(function () { go(current + 1); }, 6500); };
    dots.forEach(function (d) { d.addEventListener('click', function () { clearInterval(timer); go(+d.getAttribute('data-slide')); start(); }); });
    start();
  }

  // Leva os parâmetros de campanha (utm_*) e a origem da visita para os links de WhatsApp,
  // para que o relatório de cliques mostre de onde veio cada contato.
  try {
    var params = new URLSearchParams(location.search);
    ['utm_source', 'utm_medium', 'utm_campaign'].forEach(function (k) {
      if (params.get(k)) sessionStorage.setItem(k, params.get(k).slice(0, 100));
    });
    if (!sessionStorage.getItem('ref') && document.referrer) {
      var host = new URL(document.referrer).hostname;
      if (host && host !== location.hostname) sessionStorage.setItem('ref', host.slice(0, 200));
    }
    document.querySelectorAll('a[data-wa]').forEach(function (a) {
      var url = new URL(a.getAttribute('href'), location.origin);
      ['utm_source', 'utm_medium', 'utm_campaign', 'ref'].forEach(function (k) {
        var v = sessionStorage.getItem(k); if (v) url.searchParams.set(k, v);
      });
      a.setAttribute('href', url.pathname + url.search);
      a.setAttribute('target', '_blank');
      a.setAttribute('rel', 'nofollow noopener');
    });
  } catch (e) { /* navegadores antigos: links continuam funcionando */ }
})();
