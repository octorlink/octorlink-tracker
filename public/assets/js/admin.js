/* OctorLink Tracker - interações do painel administrativo (sem dependências) */
(function () {
  'use strict';
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
  var csrf = ($('meta[name="csrf-token"]') || {}).content || '';

  // Menu lateral no celular ------------------------------------------------
  $$('[data-toggle-sidebar]').forEach(function (b) {
    b.addEventListener('click', function () { document.body.classList.toggle('sidebar-open'); });
  });

  // Confirmação antes de excluir --------------------------------------------
  $$('button[data-confirm]').forEach(function (b) {
    b.addEventListener('click', function (e) { if (!window.confirm(b.getAttribute('data-confirm'))) e.preventDefault(); });
  });
  $$('form[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (e) { if (!window.confirm(f.getAttribute('data-confirm'))) e.preventDefault(); });
  });

  // Aviso de alterações não salvas -----------------------------------------
  var dirty = false;
  $$('form[data-dirty-check]').forEach(function (f) {
    f.addEventListener('input', function () { dirty = true; });
    f.addEventListener('change', function () { dirty = true; });
    f.addEventListener('submit', function () { dirty = false; });
  });
  window.addEventListener('beforeunload', function (e) { if (dirty) { e.preventDefault(); e.returnValue = ''; } });

  // Arrastar e soltar (linhas de tabela e itens de lista) ---------------------
  function makeSortable(container, itemSelector, onDrop) {
    var dragging = null;
    container.addEventListener('dragstart', function (e) {
      var item = e.target.closest(itemSelector);
      if (!item) return;
      dragging = item; item.classList.add('dragging');
      e.dataTransfer.effectAllowed = 'move';
      try { e.dataTransfer.setData('text/plain', ''); } catch (err) {}
    });
    container.addEventListener('dragover', function (e) {
      if (!dragging) return;
      e.preventDefault();
      var over = e.target.closest(itemSelector);
      if (!over || over === dragging || over.parentNode !== dragging.parentNode) return;
      var rect = over.getBoundingClientRect();
      var after = (e.clientY - rect.top) > rect.height / 2;
      over.parentNode.insertBefore(dragging, after ? over.nextSibling : over);
    });
    container.addEventListener('dragend', function () {
      if (!dragging) return;
      dragging.classList.remove('dragging'); dragging = null;
      if (onDrop) onDrop();
    });
  }

  $$('table[data-sortable]').forEach(function (table) {
    var tbody = $('tbody', table);
    makeSortable(tbody, 'tr', function () {
      var fd = new FormData();
      fd.append('_csrf', csrf);
      $$('tr[data-id]', tbody).forEach(function (tr) { fd.append('ids[]', tr.getAttribute('data-id')); });
      fetch(table.getAttribute('data-sortable'), { method: 'POST', body: fd, headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-Token': csrf }, credentials: 'same-origin' })
        .then(function (r) { return r.json(); })
        .then(function (j) { toast(j.ok ? 'Ordem salva. O site já foi atualizado.' : 'Não foi possível salvar a ordem.', j.ok); })
        .catch(function () { toast('Não foi possível salvar a ordem.', false); });
    });
  });

  function toast(msg, ok) {
    var t = document.createElement('div');
    t.className = 'toast ' + (ok ? 'toast-ok' : 'toast-error');
    t.textContent = msg;
    document.body.appendChild(t);
    setTimeout(function () { t.classList.add('hide'); }, 2600);
    setTimeout(function () { t.remove(); }, 3200);
  }

  // Lista de benefícios ----------------------------------------------------
  $$('[data-list-field]').forEach(function (ul) {
    var name = ul.getAttribute('data-name');
    var grip = $('.grip', ul) ? $('.grip', ul).innerHTML : '⋮⋮';
    var add = ul.nextElementSibling;
    var newItem = function (value) {
      var li = document.createElement('li');
      li.setAttribute('draggable', 'true');
      var g = document.createElement('span'); g.className = 'grip'; g.title = 'Arraste para ordenar'; g.innerHTML = grip;
      var input = document.createElement('input'); input.type = 'text'; input.name = name; input.maxLength = 255; input.value = value || '';
      var rm = document.createElement('button'); rm.type = 'button'; rm.className = 'icon-btn'; rm.setAttribute('data-list-remove', ''); rm.title = 'Remover'; rm.textContent = '×';
      li.appendChild(g); li.appendChild(input); li.appendChild(rm);
      ul.appendChild(li);
      return input;
    };
    if (add && add.hasAttribute('data-list-add')) add.addEventListener('click', function () { newItem('').focus(); });
    ul.addEventListener('click', function (e) {
      var b = e.target.closest('[data-list-remove]');
      if (b) { b.closest('li').remove(); dirty = true; }
    });
    ul.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' && e.target.tagName === 'INPUT') { e.preventDefault(); newItem('').focus(); }
    });
    makeSortable(ul, 'li', function () { dirty = true; });
    if (!$('li', ul)) newItem('');
  });

  // Campos de imagem + biblioteca ------------------------------------------
  var dialog = $('[data-media-dialog]');
  var currentField = null;
  var library = null;
  function setPreview(field, url) {
    var prev = $('[data-image-preview]', field);
    prev.innerHTML = '';
    if (url) { var img = document.createElement('img'); img.src = url; img.alt = ''; prev.appendChild(img); prev.classList.remove('is-empty'); }
    else { var s = document.createElement('span'); s.textContent = 'Sem imagem'; prev.appendChild(s); prev.classList.add('is-empty'); }
    $('[data-image-clear]', field).hidden = !url;
  }
  $$('[data-image-field]').forEach(function (field) {
    var file = $('[data-image-file]', field);
    file.addEventListener('change', function () {
      if (file.files && file.files[0]) {
        setPreview(field, URL.createObjectURL(file.files[0]));
        $('[data-image-alt]', field).hidden = false;
      }
    });
    $('[data-image-clear]', field).addEventListener('click', function () {
      $('[data-image-id]', field).value = ''; file.value = ''; $('[data-image-alt]', field).hidden = true; setPreview(field, ''); dirty = true;
    });
    $('[data-media-pick]', field).addEventListener('click', function () {
      if (!dialog) return;
      currentField = field;
      dialog.showModal();
      if (library) return;
      fetch('/admin/imagens/json', { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
        .then(function (r) { return r.json(); })
        .then(function (rows) {
          library = rows;
          var grid = $('[data-media-grid]', dialog);
          grid.innerHTML = '';
          if (!rows.length) { grid.innerHTML = '<p class="muted">Nenhuma imagem na biblioteca. Use "Enviar nova".</p>'; return; }
          rows.forEach(function (m) {
            var b = document.createElement('button'); b.type = 'button'; b.className = 'media-pick';
            var img = document.createElement('img'); img.src = m.url; img.alt = m.alt_text || ''; img.loading = 'lazy';
            var cap = document.createElement('span'); cap.textContent = m.alt_text || 'sem texto alternativo';
            b.appendChild(img); b.appendChild(cap);
            b.addEventListener('click', function () {
              $('[data-image-id]', currentField).value = m.id;
              $('[data-image-file]', currentField).value = '';
              $('[data-image-alt]', currentField).hidden = true;
              setPreview(currentField, m.url); dirty = true;
              dialog.close();
            });
            grid.appendChild(b);
          });
        });
    });
  });
  if (dialog) {
    $('[data-media-close]', dialog).addEventListener('click', function () { dialog.close(); });
    dialog.addEventListener('click', function (e) { if (e.target === dialog) dialog.close(); });
  }

  // Editor de conteúdo (HTML simples) -----------------------------------------
  $$('.editor').forEach(function (ed) {
    var ta = $('textarea', ed), prev = $('.editor-preview', ed);
    var wrap = function (open, close, placeholder) {
      var s = ta.selectionStart, e = ta.selectionEnd, sel = ta.value.slice(s, e) || placeholder;
      ta.setRangeText(open + sel + close, s, e, 'end'); ta.focus(); dirty = true;
    };
    $$('[data-wrap]', ed).forEach(function (b) {
      b.addEventListener('click', function () { var t = b.getAttribute('data-wrap'); wrap('<' + t + '>', '</' + t + '>' + (t === 'strong' || t === 'em' ? '' : '\n'), 'texto'); });
    });
    $$('[data-list]', ed).forEach(function (b) {
      b.addEventListener('click', function () {
        var s = ta.selectionStart, e = ta.selectionEnd, sel = ta.value.slice(s, e) || 'Item 1\nItem 2';
        var items = sel.split('\n').filter(function (l) { return l.trim(); }).map(function (l) { return '<li>' + l.trim() + '</li>'; }).join('\n');
        ta.setRangeText('<ul>\n' + items + '\n</ul>\n', s, e, 'end'); ta.focus(); dirty = true;
      });
    });
    $$('[data-link]', ed).forEach(function (b) {
      b.addEventListener('click', function () {
        var url = window.prompt('Endereço do link (ex.: /como-funciona/ ou https://...)');
        if (url && /^(\/|https?:\/\/|mailto:|tel:)/i.test(url)) wrap('<a href="' + url.replace(/"/g, '') + '">', '</a>', 'texto do link');
      });
    });
    $$('[data-preview]', ed).forEach(function (b) {
      b.addEventListener('click', function () {
        var show = prev.hidden;
        if (show) {
          // Pré-visualização segura: o HTML é interpretado em um documento inerte e só tags de texto são mantidas
          var doc = new DOMParser().parseFromString(ta.value, 'text/html');
          $$('script,style,iframe,object,embed,form', doc).forEach(function (n) { n.remove(); });
          $$('*', doc.body).forEach(function (n) { Array.prototype.slice.call(n.attributes).forEach(function (a) { if (/^on/i.test(a.name) || /javascript:/i.test(a.value)) n.removeAttribute(a.name); }); });
          prev.innerHTML = doc.body.innerHTML;
        }
        prev.hidden = !show; ta.hidden = show;
        b.textContent = show ? 'Editar' : 'Visualizar';
      });
    });
  });

  // Contadores de caracteres -------------------------------------------------
  $$('[data-counter]').forEach(function (inp) {
    var ideal = +inp.getAttribute('data-counter');
    var c = document.createElement('span'); c.className = 'counter';
    inp.parentNode.insertBefore(c, inp.nextSibling);
    var upd = function () {
      var n = inp.value.length;
      c.textContent = n + ' / ' + ideal + ' caracteres';
      c.classList.toggle('over', n > ideal);
    };
    inp.addEventListener('input', upd); upd();
  });

  // Prévia do Google ---------------------------------------------------------
  var serp = $('[data-serp]');
  if (serp) {
    var form = serp.closest('form');
    var get = function (n) { var el = form.querySelector('[name="' + n + '"]'); return el ? el.value.trim() : ''; };
    var upd = function () {
      var title = get('seo_title') || ((get('title') || get('name')) + serp.getAttribute('data-suffix'));
      var slug = get('slug');
      var prefix = serp.getAttribute('data-prefix') || '';
      if (slug && prefix) slug = prefix.replace(/\/$/, '') + '/' + slug;
      $('.serp-url', serp).textContent = serp.getAttribute('data-base').replace(/^https?:\/\//, '') + (slug ? ' › ' + slug.split('/').join(' › ') : '');
      $('.serp-title', serp).textContent = title.length > 62 ? title.slice(0, 60) + '…' : title;
      var d = get('meta_description') || get('intro') || get('excerpt') || get('description');
      $('.serp-desc', serp).textContent = d.length > 160 ? d.slice(0, 158) + '…' : d;
    };
    form.addEventListener('input', upd); upd();
  }

  // Sugestões de etiqueta ---------------------------------------------------
  $$('[data-fill]').forEach(function (b) {
    b.addEventListener('click', function () { var t = document.getElementById(b.getAttribute('data-fill')); t.value = b.getAttribute('data-value'); t.dispatchEvent(new Event('input', { bubbles: true })); });
  });

  // URL amigável: sugere a partir do nome (só em páginas novas) ----------------
  var slug = $('[data-slug]');
  if (slug && !slug.value && !slug.readOnly) {
    var titleInput = slug.form.querySelector('[name="title"]') || slug.form.querySelector('[name="name"]');
    var touched = false;
    slug.addEventListener('input', function () { touched = true; });
    if (titleInput) titleInput.addEventListener('input', function () {
      if (touched) return;
      slug.value = titleInput.value.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    });
  }

  // Copiar endereço / enviar ao escolher arquivo -------------------------------
  $$('[data-copy]').forEach(function (b) {
    b.addEventListener('click', function () {
      var inp = b.previousElementSibling; inp.select();
      if (navigator.clipboard) navigator.clipboard.writeText(inp.value);
      b.textContent = 'Copiado!'; setTimeout(function () { b.textContent = 'Copiar'; }, 1500);
    });
  });
  $$('[data-autosubmit]').forEach(function (i) { i.addEventListener('change', function () { if (i.files.length) i.form.submit(); }); });
})();
