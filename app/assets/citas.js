/* BibliaversionAI · Citas bíblicas con ventana emergente
   Convierte «Juan 3:16», «Salmo 23», «Romanos 8:20-21» (y «v. 9» dentro del lector) en enlaces
   que muestran el versículo al pasar el mouse o al tocarlos. */
(() => {
  'use strict';
  const body = document.body;
  const BASE = body.dataset.base || '';
  const LIBROS = window.BV_LIBROS || {};
  const CAP = window.BV_CAP || null;
  const sinTildes = (t) => t.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase();
  const escRe = (t) => t.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
  const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

  // ---------- Nombres de los libros (con variantes sin tildes y singulares) ----------
  const mapa = {};
  Object.entries(LIBROS).forEach(([slug, nombre]) => { mapa[sinTildes(nombre)] = slug; });
  if (LIBROS.salmos) { mapa.salmo = 'salmos'; mapa.salmos = 'salmos'; }
  if (LIBROS.cantares) { mapa['cantar de los cantares'] = 'cantares'; }
  const nombres = new Set();
  Object.values(LIBROS).forEach((n) => { nombres.add(n); nombres.add(sinTildes(n)); });
  ['Salmo', 'Cantar de los Cantares', 'Cantar de los cantares'].forEach((n) => nombres.add(n));
  const lista = [...nombres].sort((a, b) => b.length - a.length).map((n) => escRe(n).replace(/\s+/g, '\\s+'));
  if (!lista.length) return;
  const RE_LIBRO = new RegExp('(?<![\\p{L}\\d])(' + lista.join('|') + ')\\s+(\\d{1,3})(?:\\s*:\\s*(\\d{1,3})(?:\\s*[–—-]\\s*(\\d{1,3}))?((?:\\s*,\\s*\\d{1,3}(?:\\s*[–—-]\\s*\\d{1,3})?)*))?(?![\\p{L}\\d]|:\\d)', 'giu');
  const RE_VERSO = /(?<![\p{L}\d])(vv?)\.\s*(\d{1,3})(?:\s*[–—-]\s*(\d{1,3}))?((?:\s*,\s*\d{1,3}(?:\s*[–—-]\s*\d{1,3})?)*)(?![\p{L}\d])/gu;

  const urlCita = (r) => BASE + '/leer.php?libro=' + r.libro + '&cap=' + r.cap + '&modo=corrido' + (r.v ? '#v' + r.v : '');

  // ---------- Convertir el texto en enlaces ----------
  const SALTAR = 'a, button, script, style, textarea, input, select, nav, h1, sup, .texto-biblico, .v-int, .ref-pop, .verso-cita, [data-sin-citas], .orig-palabras, .hist-indice, .hist-top, .t-portada, .corrido-cab, .pj-cab-fila, .pj-donde-tit, .chip, .paginacion, .final-corrido';
  function enlazar(raiz) {
    if (!raiz) return;
    const nodos = [];
    const w = document.createTreeWalker(raiz, NodeFilter.SHOW_TEXT, {
      acceptNode: (n) => (!n.nodeValue || !/\d/.test(n.nodeValue) || (n.parentElement && n.parentElement.closest(SALTAR))) ? NodeFilter.FILTER_REJECT : NodeFilter.FILTER_ACCEPT,
    });
    while (w.nextNode()) nodos.push(w.currentNode);
    const enLector = !!(CAP && raiz.closest && !raiz.closest('.pj-ficha'));
    const agregarConExtras = (trozos, ini, txt, libro, cap, v, vf, extra) => {
      const lenBase = txt.length - (extra ? extra.length : 0);
      trozos.push({ i: ini, f: ini + lenBase, r: { libro, cap, v, vf } });
      if (extra) {
        const reEx = /(\s*,\s*)(\d{1,3})(?:\s*[–—-]\s*(\d{1,3}))?/g;
        let em;
        while ((em = reEx.exec(extra))) {
          const iEx = ini + lenBase + em.index + em[1].length;
          const fEx = ini + lenBase + em.index + em[0].length;
          trozos.push({ i: iEx, f: fEx, r: { libro, cap, v: +em[2], vf: em[3] ? +em[3] : 0 } });
        }
      }
    };
    nodos.forEach((n) => {
      const texto = n.nodeValue;
      const trozos = [];
      RE_LIBRO.lastIndex = 0;
      let m;
      while ((m = RE_LIBRO.exec(texto))) {
        const slug = mapa[sinTildes(m[1]).replace(/\s+/g, ' ')];
        if (!slug) continue;
        agregarConExtras(trozos, m.index, m[0], slug, +m[2], m[3] ? +m[3] : 0, m[4] ? +m[4] : 0, m[5] || '');
      }
      if (enLector) {
        RE_VERSO.lastIndex = 0;
        while ((m = RE_VERSO.exec(texto))) {
          if (trozos.some((t) => m.index < t.f && m.index + m[0].length > t.i)) continue;
          agregarConExtras(trozos, m.index, m[0], CAP.libro, +CAP.cap, +m[2], m[3] ? +m[3] : 0, m[4] || '');
        }
      }
      if (!trozos.length) return;
      trozos.sort((a, b) => a.i - b.i);
      const frag = document.createDocumentFragment();
      let pos = 0;
      trozos.forEach((t) => {
        if (t.i < pos) return;
        frag.appendChild(document.createTextNode(texto.slice(pos, t.i)));
        const a = document.createElement('a');
        a.className = 'ref-biblica';
        a.href = urlCita(t.r);
        a.dataset.ref = [t.r.libro, t.r.cap, t.r.v, t.r.vf].join('|');
        a.textContent = texto.slice(t.i, t.f);
        frag.appendChild(a);
        pos = t.f;
      });
      frag.appendChild(document.createTextNode(texto.slice(pos)));
      n.parentNode.replaceChild(frag, n);
    });
  }

  function refDe(a) {
    if (a.dataset.ref) { const [libro, cap, v, vf] = a.dataset.ref.split('|'); return { libro, cap: +cap, v: +v, vf: +vf }; }
    try {
      const u = new URL(a.href, location.href);
      return { libro: u.searchParams.get('libro'), cap: +u.searchParams.get('cap'), v: +(u.hash.replace('#v', '') || 0), vf: 0 };
    } catch (e) { return null; }
  }

  // ---------- Ventana emergente ----------
  const pop = document.createElement('div');
  pop.className = 'ref-pop';
  pop.id = 'ref-pop';
  pop.setAttribute('role', 'dialog');
  pop.setAttribute('aria-label', 'Cita bíblica');
  pop.hidden = true;
  const conPopover = typeof pop.showPopover === 'function';
  if (conPopover) pop.setAttribute('popover', 'manual');
  body.appendChild(pop);

  const cache = new Map();
  async function traer(r) {
    const k = [r.libro, r.cap, r.v, r.vf].join('|');
    if (!cache.has(k)) {
      cache.set(k, fetch(BASE + '/api/verso.php?libro=' + encodeURIComponent(r.libro) + '&cap=' + r.cap + (r.v ? '&v=' + r.v : '') + (r.vf ? '&vf=' + r.vf : ''), { credentials: 'same-origin' })
        .then((x) => x.ok ? x.json() : null).catch(() => null));
    }
    return cache.get(k);
  }

  let ancla = null, porHover = false, tCerrar = 0, tAbrir = 0;
  function colocar() {
    if (!ancla || pop.hidden) return;
    if (matchMedia('(max-width: 640px)').matches) { pop.classList.add('ref-pop-hoja'); pop.style.left = pop.style.top = ''; return; }
    pop.classList.remove('ref-pop-hoja');
    const r = ancla.getBoundingClientRect();
    const ancho = Math.min(380, innerWidth - 24);
    pop.style.width = ancho + 'px';
    let x = Math.min(Math.max(12, r.left + r.width / 2 - ancho / 2), innerWidth - ancho - 12);
    const alto = pop.offsetHeight;
    let y = r.bottom + 10;
    if (y + alto > innerHeight - 12 && r.top - alto - 10 > 12) y = r.top - alto - 10;
    pop.style.left = x + 'px'; pop.style.top = Math.max(12, y) + 'px';
  }
  function mostrar() {
    // Dentro de una hoja abierta (diálogo modal) la ventana debe vivir en la hoja; si no, quedaría bloqueada
    const padre = (ancla && ancla.closest('dialog[open]')) || body;
    if (pop.parentNode !== padre) { if (conPopover) { try { pop.hidePopover(); } catch (e) {} } padre.appendChild(pop); }
    pop.hidden = false;
    if (conPopover) { try { pop.hidePopover(); } catch (e) {} try { pop.showPopover(); } catch (e) {} }
    colocar();
  }
  function cerrar() {
    clearTimeout(tAbrir);
    if (pop.hidden) return;
    pop.hidden = true;
    if (conPopover) { try { pop.hidePopover(); } catch (e) {} }
    if (ancla) ancla.setAttribute('aria-expanded', 'false');
    ancla = null;
  }
  async function abrir(a, hover) {
    const r = refDe(a);
    if (!r || !r.libro || !r.cap) return;
    clearTimeout(tCerrar);
    if (ancla && ancla !== a) ancla.setAttribute('aria-expanded', 'false');
    ancla = a; porHover = hover;
    a.setAttribute('aria-expanded', 'true');
    pop.innerHTML = '<div class="ref-pop-cab"><strong>' + esc(a.textContent) + '</strong></div><p class="ref-pop-cargando">Cargando…</p>';
    mostrar();
    const d = await traer(r);
    if (ancla !== a) return;
    if (!d || !d.ok) {
      pop.innerHTML = '<div class="ref-pop-cab"><strong>' + esc(a.textContent) + '</strong><button type="button" class="ref-pop-x" aria-label="Cerrar">×</button></div><p class="ref-pop-cargando">Este pasaje todavía no está disponible.</p>';
      colocar(); return;
    }
    const versos = d.versos.map(([n, t]) => '<sup>' + n + '</sup>' + esc(t)).join(' ');
    pop.innerHTML = '<div class="ref-pop-cab"><strong>' + esc(d.ref) + '</strong><button type="button" class="ref-pop-x" aria-label="Cerrar">×</button></div>'
      + (d.titulo ? '<p class="ref-pop-tit">' + esc(d.titulo) + '</p>' : '')
      + '<p class="ref-pop-texto">' + versos + (d.mas ? ' …' : '') + '</p>'
      + '<a class="ref-pop-ir" href="' + esc(d.url) + '">' + (r.v ? 'Leer en su capítulo' : 'Leer el capítulo completo') + ' →</a>';
    colocar();
  }

  // Clic o toque: abre la ventana (no navega)
  document.addEventListener('click', (ev) => {
    const a = ev.target.closest && ev.target.closest('a.ref-biblica');
    if (a) {
      ev.preventDefault();
      if (ancla === a && !pop.hidden && !porHover) { cerrar(); return; }
      abrir(a, false);
      return;
    }
    if (ev.target.closest && ev.target.closest('.ref-pop-x')) { cerrar(); return; }
    if (!pop.hidden && !(ev.target.closest && ev.target.closest('.ref-pop'))) cerrar();
  }, true);

  // Mouse: abre al pasar por encima (solo en pantallas con puntero)
  const conMouse = matchMedia('(hover: hover) and (pointer: fine)').matches;
  if (conMouse) {
    document.addEventListener('mouseover', (ev) => {
      const a = ev.target.closest && ev.target.closest('a.ref-biblica');
      if (a) { clearTimeout(tCerrar); if (ancla !== a) { clearTimeout(tAbrir); tAbrir = setTimeout(() => abrir(a, true), 250); } return; }
      if (ev.target.closest && ev.target.closest('.ref-pop')) { clearTimeout(tCerrar); porHover = false; }
    });
    document.addEventListener('mouseout', (ev) => {
      const a = ev.target.closest && ev.target.closest('a.ref-biblica, .ref-pop');
      if (!a) return;
      const hacia = ev.relatedTarget;
      if (hacia && hacia.closest && (hacia.closest('.ref-pop') || hacia === ancla)) return;
      clearTimeout(tAbrir);
      if (porHover) tCerrar = setTimeout(cerrar, 250);
    });
  }
  document.addEventListener('keydown', (ev) => { if (ev.key === 'Escape' && !pop.hidden) { cerrar(); } });
  addEventListener('resize', colocar);
  addEventListener('scroll', () => { if (!pop.hidden && !pop.classList.contains('ref-pop-hoja')) { porHover ? cerrar() : colocar(); } }, { passive: true, capture: true });
  // Cerrar la ventana si se cierra la hoja en la que estaba la cita
  document.addEventListener('close', () => cerrar(), true);

  // ---------- Arranque ----------
  enlazar(document.querySelector('main'));
  window.bvEnlazarCitas = enlazar;
})();
