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
    // Parâmetros de campanha também vão junto com o formulário de contato
    document.querySelectorAll('[data-lead-form]').forEach(function (f) {
      ['utm_source', 'utm_medium', 'utm_campaign'].forEach(function (k) {
        var v = sessionStorage.getItem(k); if (v && f.elements[k]) f.elements[k].value = v;
      });
    });
  } catch (e) { /* navegadores antigos: links continuam funcionando */ }

  // ------------------------------------------------------------------
  // Eventos de conversão (Google Analytics 4 / Google Tag Manager).
  // Os eventos vão para o dataLayer (GTM) e, se o GA4 estiver instalado
  // direto pelo painel, também para o gtag. Sem ID configurado, nada é enviado.
  // ------------------------------------------------------------------
  window.dataLayer = window.dataLayer || [];
  var track = function (name, params) {
    params = params || {};
    params.page_path = location.pathname;
    try {
      if (typeof window.gtag === 'function') window.gtag('event', name, params);
      else window.dataLayer.push(Object.assign({ event: name }, params));
    } catch (e) { /* ignora */ }
  };
  document.addEventListener('click', function (e) {
    var a = e.target.closest ? e.target.closest('a') : null;
    if (!a) return;
    var origem = '';
    try { origem = new URL(a.href, location.origin).searchParams.get('origem') || ''; } catch (err) { /* ignora */ }
    if (a.hasAttribute('data-contract')) {
      track('plan_contract_click', { plan_name: a.getAttribute('data-plan') || '', link_type: a.hasAttribute('data-wa') ? 'whatsapp' : 'link' });
    }
    if (a.hasAttribute('data-wa')) {
      track('whatsapp_click', { click_location: origem, plan_name: a.getAttribute('data-plan') || '' });
    } else if (/^tel:/i.test(a.getAttribute('href') || '')) {
      track('phone_click', { click_location: a.closest('footer') ? 'rodape' : 'contato' });
    }
  });
  var plans = document.querySelector('[data-plans-section]');
  if (plans && 'IntersectionObserver' in window) {
    var seen = false;
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting && !seen) { seen = true; track('view_plans', {}); io.disconnect(); }
      });
    }, { threshold: 0.25 });
    io.observe(plans);
  }
  // Formulário enviado com sucesso (a página volta com ?contato=enviado)
  if (document.querySelector('[data-lead-ok]')) {
    track('generate_lead', { form_name: 'contato' });
  }
})();
