/* BibliaversionAI · comportamiento del sitio */
(() => {
  'use strict';
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const body = document.body;
  const BASE = body.dataset.base || '';
  const LOGUEADO = body.dataset.sesion === '1';
  const CSRF = ($('meta[name="csrf"]') || {}).content || '';
  const CAP = window.BV_CAP || null;
  const PLAN = window.BV_PLAN || [];
  const LIBROS = window.BV_LIBROS || {};
  const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const animado = () => body.dataset.animaciones === '1' && !matchMedia('(prefers-reduced-motion: reduce)').matches;

  // ---------- Almacenamiento local seguro ----------
  const local = {
    get(k, d) { try { const v = localStorage.getItem('bv_' + k); return v === null ? d : JSON.parse(v); } catch (e) { return d; } },
    set(k, v) { try { localStorage.setItem('bv_' + k, JSON.stringify(v)); } catch (e) { /* sin almacenamiento */ } },
  };

  // ---------- API ----------
  async function api(ruta, opciones = {}) {
    const op = { method: 'GET', credentials: 'same-origin', headers: { 'Accept': 'application/json' }, ...opciones };
    if (op.body && typeof op.body !== 'string') { op.body = JSON.stringify(op.body); op.headers['Content-Type'] = 'application/json'; }
    if (op.method !== 'GET') op.headers['X-CSRF-Token'] = CSRF;
    const r = await fetch(BASE + '/api/' + ruta, op);
    let datos = null;
    try { datos = await r.json(); } catch (e) { datos = { ok: false, error: 'Respuesta inválida del servidor' }; }
    if (!r.ok && datos && datos.ok !== false) datos.ok = false;
    return datos;
  }

  // ---------- Preferencias de lectura ----------
  function aplicarPref(p) {
    if (p.tamano) body.dataset.tamano = p.tamano;
    if (p.tema) body.dataset.tema = p.tema;
    if (p.animaciones !== undefined) body.dataset.animaciones = p.animaciones ? '1' : '0';
    if (p.ilustraciones !== undefined) body.dataset.ilustraciones = p.ilustraciones ? '1' : '0';
    else if (!body.dataset.ilustraciones) body.dataset.ilustraciones = '0';
    if (p.fondo) body.dataset.fondo = p.fondo;
    else if (!body.dataset.fondo) body.dataset.fondo = 'neutro';
    $$('[data-tamano]', document).forEach((b) => b.tagName === 'BUTTON' && b.setAttribute('aria-pressed', String(b.dataset.tamano === body.dataset.tamano)));
    $$('button[data-tema]').forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.tema === body.dataset.tema)));
    $$('button[data-fondo]').forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.fondo === body.dataset.fondo)));
    const t = $('[data-animaciones-toggle]');
    if (t) t.textContent = body.dataset.animaciones === '1' ? 'Animaciones: activadas' : 'Animaciones: reducidas';
    const ti = $('[data-ilustraciones-toggle]');
    if (ti) {
      const vis = body.dataset.ilustraciones !== '0';
      ti.textContent = vis ? 'Ilustración de fondo: visible' : 'Ilustración de fondo: oculta';
      ti.setAttribute('aria-pressed', String(vis));
    }
  }
  function guardarPref() {
    const p = { tamano: +body.dataset.tamano, tema: body.dataset.tema, animaciones: body.dataset.animaciones === '1' ? 1 : 0, ilustraciones: body.dataset.ilustraciones === '1' ? 1 : 0, fondo: body.dataset.fondo || 'neutro' };
    local.set('pref', p);
    if (LOGUEADO) api('preferencias.php', { method: 'POST', body: p });
  }
  {
    const p = local.get('pref', null);
    if (p) aplicarPref(LOGUEADO ? { ilustraciones: p.ilustraciones, fondo: p.fondo } : p);
    else aplicarPref({});
  }
  document.addEventListener('click', (ev) => {
    const b = ev.target.closest('button');
    if (!b) return;
    if (b.matches('button[data-tamano]')) { body.dataset.tamano = b.dataset.tamano; aplicarPref({}); guardarPref(); }
    else if (b.matches('button[data-tema]')) { body.dataset.tema = b.dataset.tema; aplicarPref({}); guardarPref(); window.bvActualizarHist && window.bvActualizarHist(); }
    else if (b.matches('button[data-fondo]')) { body.dataset.fondo = b.dataset.fondo; aplicarPref({}); guardarPref(); window.bvActualizarHist && window.bvActualizarHist(); }
    else if (b.matches('[data-animaciones-toggle]')) { body.dataset.animaciones = body.dataset.animaciones === '1' ? '0' : '1'; aplicarPref({}); guardarPref(); }
    else if (b.matches('[data-ilustraciones-toggle]')) { body.dataset.ilustraciones = body.dataset.ilustraciones === '0' ? '1' : '0'; aplicarPref({}); guardarPref(); }
  });

  // ---------- Diálogos ----------
  function abrir(id) { const d = document.getElementById(id); if (d && !d.open) { d.showModal(); if (id === 'dlg-arbol') { if (window.bvInitArbol) window.bvInitArbol(); else if (window.bvDibujarArboles) requestAnimationFrame(window.bvDibujarArboles); } } return d; }
  document.addEventListener('click', (ev) => {
    const a = ev.target.closest('[data-abrir]');
    if (a) { ev.preventDefault(); abrir(a.dataset.abrir); }
  });
  $$('dialog').forEach((d) => d.addEventListener('click', (ev) => { if (ev.target === d && d.matches(':modal')) d.close(); }));

  // Hojas: botón X para cerrar y, en el celular, deslizar hacia abajo
  const iconoX = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>';
  $$('dialog.hoja').forEach((d) => {
    let x = d.querySelector('.hoja-cerrar');
    if (!x) {
      x = document.createElement('button');
      x.type = 'button'; x.className = 'hoja-cerrar'; x.setAttribute('aria-label', 'Cerrar'); x.innerHTML = iconoX;
      d.prepend(x);
    }
    x.addEventListener('click', () => d.close());
    // Hoja que abre a media altura y se puede agrandar (solo celular)
    const expandible = () => d.classList.contains('hoja-expandible') && window.matchMedia('(max-width: 699px)').matches;
    d.addEventListener('scroll', () => { if (expandible() && !d.classList.contains('expandida') && d.scrollTop > 24) d.classList.add('expandida'); }, { passive: true });
    let y0 = null, dy = 0, t0 = 0, arrastrando = false, haciaArriba = false;
    d.addEventListener('touchstart', (ev) => {
      if (ev.touches.length !== 1) { y0 = null; return; }
      const enTirador = ev.target.closest('.hoja-tirador, .verso-cab');
      if (!enTirador && (d.scrollTop > 0 || ev.target.closest('input, textarea, select, canvas, [contenteditable], .orig-palabras, .verso-cita'))) { y0 = null; return; }
      y0 = ev.touches[0].clientY; dy = 0; t0 = Date.now(); arrastrando = false; haciaArriba = !!enTirador;
    }, { passive: true });
    d.addEventListener('touchmove', (ev) => {
      if (y0 === null) return;
      dy = ev.touches[0].clientY - y0;
      if (!arrastrando) {
        if (dy < 0) {
          // Arrastrar la cabecera hacia arriba agranda la hoja
          if (haciaArriba && dy < -40 && expandible() && !d.classList.contains('expandida')) { d.classList.add('expandida'); y0 = null; }
          else if (!haciaArriba) y0 = null;       // dejar que haga scroll
          return;
        }
        if (dy < 10) return;
        arrastrando = true;
        d.style.transition = 'none';
      }
      if (ev.cancelable) ev.preventDefault();
      d.style.transform = 'translateY(' + Math.max(0, dy) + 'px)';
    }, { passive: false });
    const soltar = () => {
      if (y0 === null) return;
      y0 = null;
      if (!arrastrando) return;
      arrastrando = false;
      const rapido = dy / Math.max(1, Date.now() - t0) > 0.6;
      d.style.transition = 'transform .22s ease';
      if ((dy > 110 || (rapido && dy > 40)) && expandible() && d.classList.contains('expandida')) {
        d.style.transform = ''; d.classList.remove('expandida'); d.scrollTop = 0;
        setTimeout(() => { d.style.transition = ''; }, 260);
      } else if (dy > 110 || (rapido && dy > 40)) {
        d.style.transform = 'translateY(100%)';
        setTimeout(() => { d.close(); d.style.transform = ''; d.style.transition = ''; }, 210);
      } else {
        d.style.transform = '';
        setTimeout(() => { d.style.transition = ''; }, 230);
      }
    };
    d.addEventListener('touchend', soltar);
    d.addEventListener('touchcancel', soltar);
  });

  // ---------- Progreso ----------
  const clave = (l, c) => l + ':' + c;
  let leidos = local.get('leidos', {});
  function marcarChips() {
    $$('.chip-cap[data-k], .cap-item[data-k]').forEach((a) => { if (leidos[a.dataset.k]) a.classList.add('leido'); });
    // Progreso por libro (tarjetas de libros y portada de cada libro)
    $$('[data-libro-barra]').forEach((b) => {
      const l = b.dataset.libroBarra; const total = +b.dataset.total || 1;
      const n = Object.keys(leidos).filter((k) => k.startsWith(l + ':')).length;
      b.style.width = Math.min(100, n / total * 100).toFixed(1) + '%';
      const t = $('[data-libro-leidos="' + l + '"]'); if (t) t.textContent = n ? ' · ' + n + ' leídos' : '';
    });
    // Progreso por etapa de la gran historia
    $$('[data-etapa-ini]').forEach((t) => {
      const caps = PLAN.slice(+t.dataset.etapaIni, +t.dataset.etapaFin);
      const n = caps.filter((k) => leidos[k]).length;
      const b = $('[data-etapa-barra]', t); if (b) b.style.width = (caps.length ? n / caps.length * 100 : 0).toFixed(1) + '%';
      const x = $('[data-etapa-leidos]', t); if (x) x.textContent = n ? ' · ' + n + ' leídos' : '';
    });
    // Botón «Continuar» de un libro
    $$('[data-continuar-libro]').forEach((a) => {
      const l = a.dataset.libro; const caps = a.dataset.caps.split(',').filter(Boolean);
      if (!caps.length) return;
      const pend = caps.find((c) => !leidos[clave(l, c)]);
      const c = pend || caps[0];
      a.href = urlCap(clave(l, c));
      $('[data-etiqueta]', a).textContent = !pend ? 'Volver a leer desde el capítulo ' + c : (c === caps[0] ? 'Empezar a leer' : 'Continuar en el capítulo ' + c);
    });
  }
  function siguienteNoLeido() {
    for (const k of PLAN) if (!leidos[k]) return k;
    return PLAN[PLAN.length - 1] || null;
  }
  function urlCap(k, extra = '') { const [l, c] = k.split(':'); return BASE + '/leer.php?libro=' + encodeURIComponent(l) + '&cap=' + c + extra; }
  function inicioSemana() { const d = new Date(); const dia = (d.getDay() + 6) % 7; d.setHours(0, 0, 0, 0); d.setDate(d.getDate() - dia); return d; }
  function diasEstaSemana() {
    const ini = inicioSemana(); const dias = new Set();
    Object.values(leidos).forEach((f) => { const d = new Date(f); if (d >= ini) dias.add(d.toDateString()); });
    return dias.size;
  }
  function pintarInicio() {
    const sem = $('#semana');
    if (sem) {
      const n = Math.min(5, diasEstaSemana());
      $('[data-semana]', sem).textContent = diasEstaSemana();
      $$('[data-puntos] i', sem).forEach((p, i) => p.classList.toggle('lleno', i < n));
    }
    const cont = $('#continuar');
    if (cont && cont.dataset.servidor !== '1') {
      const k = siguienteNoLeido();
      if (k && Object.keys(leidos).length) {
        const [l, c] = k.split(':');
        cont.href = urlCap(k);
        $('[data-dia]', cont).textContent = PLAN.indexOf(k) + 1;
        $('[data-titulo]', cont).textContent = (LIBROS[l] || l) + ' ' + c;
        $('[data-sub]', cont).textContent = '';
        $('[data-barra]', cont).style.width = (Object.keys(leidos).length / Math.max(1, PLAN.length) * 100).toFixed(1) + '%';
      }
    }
    $$('[data-pj-caps]').forEach((el) => {
      let caps = []; try { caps = JSON.parse(el.dataset.pjCaps) || []; } catch (e) { caps = []; }
      if (!caps.length) return;
      const n = caps.filter((k) => leidos[k]).length;
      const t = $('[data-pj-leidos]', el); if (t) t.textContent = (n || el.classList.contains('pj-avance')) ? n + ' de ' + caps.length + ' capítulos leídos' : caps.length + (caps.length === 1 ? ' capítulo' : ' capítulos');
      const b = $('[data-pj-barra]', el); if (b) b.style.width = (n / caps.length * 100).toFixed(1) + '%';
      const a = $('[data-pj-leer]', el); if (a) { const pend = caps.find((k) => !leidos[k]); if (pend) a.href = urlCap(pend) + (el.dataset.pjId ? '&personaje=' + encodeURIComponent(el.dataset.pjId) : ''); }
    });
    $$('.pj-momentos a[data-k]').forEach((a) => a.classList.toggle('leido', !!leidos[a.dataset.k]));
    const lk = $('[data-continuar]');
    if (lk) { const k = siguienteNoLeido(); if (k) lk.href = urlCap(k); }
    marcarChips();
  }
  // ---------- Árbol genealógico (conectores SVG) ----------
  let estadoArbol = null;
  function dibujarArboles() {
    $$('[data-pj-arbol]').forEach((arbol) => {
      const svg = $('.pj-arbol-svg', arbol); if (!svg) return;
      const z = parseFloat(arbol.dataset.zoom || '1') || 1;
      const rA = arbol.getBoundingClientRect();
      svg.setAttribute('viewBox', '0 0 ' + Math.max(1, arbol.scrollWidth) + ' ' + Math.max(1, arbol.scrollHeight));
      const nodos = {};
      $$('.pj-arbol-nodo[data-key]', arbol).forEach((n) => { nodos[n.dataset.key] = n; });
      const dibujados = new Set();
      let paths = '';
      // Líneas horizontales entre parejas en cualquier generación
      const parejaCon = {};
      if (estadoArbol) {
        Object.keys(estadoArbol.niveles).forEach((g) => {
          (estadoArbol.niveles[g] || []).forEach((n) => {
            if (n.extra === 'pj-arbol-pareja' && n.de) (parejaCon[n.de] = parejaCon[n.de] || []).push(n.key);
          });
        });
      }
      const act = $('.pj-arbol-actual', arbol);
      const par0 = $('.pj-arbol-pareja[data-gen="0"]', arbol);
      if (act && par0) parejaCon[act.dataset.key] = [par0.dataset.key];
      Object.keys(parejaCon).forEach((k1) => {
        const p1 = nodos[k1]; if (!p1) return;
        parejaCon[k1].forEach((k2) => {
          const p2 = nodos[k2]; if (!p2) return;
          const r1 = p1.getBoundingClientRect(), r2 = p2.getBoundingClientRect();
          if (Math.abs(r1.top - r2.top) < 20) {
            const yM = (r1.top + r1.height / 2 - rA.top) / z;
            const x1 = (r1.right - rA.left) / z, x2 = (r2.left - rA.left) / z;
            if (x2 > x1) paths += '<path d="M' + x1.toFixed(1) + ',' + yM.toFixed(1) + ' L' + x2.toFixed(1) + ',' + yM.toFixed(1) + '"/>';
          }
        });
      });
      const elbow = (x1, y1, x2, y2) => {
        const my = (y1 + y2) / 2;
        return Math.abs(x1 - x2) < 2
          ? 'M' + x1.toFixed(1) + ',' + y1.toFixed(1) + ' L' + x2.toFixed(1) + ',' + y2.toFixed(1)
          : 'M' + x1.toFixed(1) + ',' + y1.toFixed(1) + ' L' + x1.toFixed(1) + ',' + my.toFixed(1) + ' L' + x2.toFixed(1) + ',' + my.toFixed(1) + ' L' + x2.toFixed(1) + ',' + y2.toFixed(1);
      };
      $$('.pj-arbol-nodo[data-enlaces]', arbol).forEach((n) => {
        let enlaces = []; try { enlaces = JSON.parse(n.dataset.enlaces) || []; } catch (e) {}
        const padres = enlaces.map((k) => nodos[k]).filter(Boolean);
        if (!padres.length) return;
        const rN = n.getBoundingClientRect();
        const xN = (rN.left - rA.left + rN.width / 2) / z;
        if (padres.length >= 2) {
          const r1 = padres[0].getBoundingClientRect(), r2 = padres[1].getBoundingClientRect();
          if (Math.abs(r1.top - r2.top) < 20) {
            const kPar = [padres[0].dataset.key, padres[1].dataset.key, n.dataset.key].sort().join('|');
            if (dibujados.has(kPar)) return;
            dibujados.add(kPar);
            const pArriba = r1.top < rN.top;
            const xP = ((r1.left + r1.width / 2 + r2.left + r2.width / 2) / 2 - rA.left) / z;
            const yP = ((pArriba ? r1.bottom : r1.top) - rA.top) / z;
            const yN = ((pArriba ? rN.top : rN.bottom) - rA.top) / z;
            paths += '<path d="' + elbow(xP, yP, xN, yN) + '"/>';
            return;
          }
        }
        padres.forEach((p) => {
          const par = [p.dataset.key, n.dataset.key].sort().join('|');
          if (dibujados.has(par)) return;
          dibujados.add(par);
          const rP = p.getBoundingClientRect();
          const pArriba = rP.top < rN.top;
          const xP = (rP.left - rA.left + rP.width / 2) / z;
          const yP = ((pArriba ? rP.bottom : rP.top) - rA.top) / z;
          const yN = ((pArriba ? rN.top : rN.bottom) - rA.top) / z;
          paths += '<path d="' + elbow(xP, yP, xN, yN) + '"/>';
        });
      });
      svg.innerHTML = paths;
    });
  }
  window.bvDibujarArboles = dibujarArboles;
  if ($('[data-pj-arbol]')) {
    dibujarArboles();
    window.addEventListener('resize', dibujarArboles);
  }
  const dlgArbol = $('#dlg-arbol');
  if (dlgArbol) {
    dlgArbol.addEventListener('click', (ev) => { if (ev.target === dlgArbol) dlgArbol.close(); });
    const raizId = dlgArbol.dataset.arbolInicial || '';
    const cacheArbol = {};
    const posManual = {}; // { [key]: { dx, dy } }
    const ocultos = new Set();
    let zoomArbol = 1;
    let autoAjustado = false;
    let recienArrastrado = false;
    let expandidos = new Set([raizId]);
    let expandidosHijos = new Set();
    function aplicarZoom(z) {
      zoomArbol = Math.max(0.08, Math.min(1.5, Math.round(z * 100) / 100));
      const arb = $('[data-pj-arbol]', dlgArbol);
      const cuerpo = $('[data-arbol-cuerpo]', dlgArbol);
      if (arb) {
        arb.dataset.zoom = String(zoomArbol);
        arb.style.transform = zoomArbol === 1 ? '' : 'scale(' + zoomArbol + ')';
        if (cuerpo) {
          // Centrar el árbol cuando cabe y quitar el espacio sobrante que deja la escala
          const sw = parseFloat(arb.style.width) || arb.scrollWidth || 1;
          const sh = parseFloat(arb.style.height) || arb.scrollHeight || 1;
          const z = zoomArbol;
          const ml = Math.max(0, Math.floor((cuerpo.clientWidth - sw * z) / 2));
          const mt = Math.max(0, Math.floor((cuerpo.clientHeight - sh * z) / 2));
          arb.style.marginLeft = ml > 0 ? ml + 'px' : '';
          arb.style.marginTop = mt > 0 ? mt + 'px' : '';
          arb.style.marginRight = z < 1 ? -Math.floor(sw * (1 - z)) + 'px' : '';
          arb.style.marginBottom = z < 1 ? -Math.floor(sh * (1 - z)) + 'px' : '';
        }
      }
      const pct = $('[data-arbol-zoom-pct]', dlgArbol);
      if (pct) pct.textContent = Math.round(zoomArbol * 100) + '%';
      requestAnimationFrame(dibujarArboles);
    }
    // Llevar al protagonista (o al personaje en foco) al centro de la vista
    function centrarRaiz() {
      const cuerpo = $('[data-arbol-cuerpo]', dlgArbol);
      const arb = $('[data-pj-arbol]', dlgArbol);
      if (!cuerpo || !arb) return;
      const foco = (estadoArbol && estadoArbol.foco) || raizId;
      const el = $$('.pj-arbol-nodo[data-key]', arb).find((n) => n.dataset.key === foco) || $('.pj-arbol-actual', arb);
      if (!el) return;
      const z = zoomArbol;
      const ml = parseFloat(arb.style.marginLeft) || 0, mt = parseFloat(arb.style.marginTop) || 0;
      const cx = ml + (el.offsetLeft + el.offsetWidth / 2) * z;
      const cy = mt + (el.offsetTop + el.offsetHeight / 2) * z;
      cuerpo.scrollTo({ left: Math.max(0, cx - cuerpo.clientWidth / 2), top: Math.max(0, cy - cuerpo.clientHeight / 2), behavior: 'auto' });
    }
    // Vista al abrir: todo el árbol si se lee bien; si no, un tamaño legible centrado en el protagonista
    function vistaInicial() {
      const cuerpo = $('[data-arbol-cuerpo]', dlgArbol);
      const arb = $('[data-pj-arbol]', dlgArbol);
      if (!cuerpo || !arb) return;
      arb.style.transform = ''; arb.style.margin = '';
      const sw = parseFloat(arb.style.width) || arb.scrollWidth || 1;
      const sh = parseFloat(arb.style.height) || arb.scrollHeight || 1;
      const fit = Math.min(1, (cuerpo.clientWidth - 8) / sw, (cuerpo.clientHeight - 8) / sh);
      const minLegible = window.innerWidth < 700 ? 0.75 : 0.8;
      aplicarZoom(fit >= minLegible ? fit : Math.min(1, minLegible));
      centrarRaiz();
    }
    function ajustarArbol() {
      const cuerpo = $('[data-arbol-cuerpo]', dlgArbol);
      const arb = $('[data-pj-arbol]', dlgArbol);
      if (!cuerpo || !arb) return;
      arb.style.transform = '';
      arb.style.marginLeft = '';
      arb.dataset.zoom = '1';
      const sw = parseFloat(arb.style.width) || arb.scrollWidth || 1;
      const sh = parseFloat(arb.style.height) || arb.scrollHeight || 1;
      const cw = Math.max(200, cuerpo.clientWidth - 8);
      const ch = Math.max(200, cuerpo.clientHeight - 8);
      const fit = Math.floor(Math.min(1, cw / sw, ch / sh) * 100) / 100;
      aplicarZoom(fit);
      cuerpo.scrollTo(0, 0);
    }
    const etqGen = (g) => {
      if (g < 0) return ({ '-1': 'Padres / Antepasados', '-2': 'Abuelos / Anteriores', '-3': 'Bisabuelos / Anteriores' })[String(g)] || ('Generación -' + Math.abs(g));
      if (g > 0) return ({ '1': 'Hijos / Descendientes', '2': 'Nietos / Posteriores', '3': 'Bisnietos / Posteriores' })[String(g)] || ('Generación +' + g);
      return 'Protagonista';
    };
    const ETAPAS_ARBOL = (() => { try { return JSON.parse(dlgArbol.dataset.etapas || '{}') || {}; } catch (e) { return {}; } })();
    const estiloEtapa = (n) => { const e = ETAPAS_ARBOL[n.etapa]; return e ? '--et:' + e.color + ';--et-t:' + e.texto + ';' : ''; };
    const renderNodoJs = (n, extra, dir, gen) => {
      const abierto = expandidos.has(n.key) && n.key !== raizId;
      const esRamaAsc = gen < 0 && dir !== 'desc';
      const tieneDir = esRamaAsc ? n.mas_asc : (gen > 0 || dir === 'desc' ? n.mas_desc : (n.mas_asc || n.mas_desc));
      const exp = !expandidos.has(n.key) && tieneDir;
      const pm = posManual[n.key];
      const estilo = (pm ? 'transform:translate(' + pm.dx + 'px,' + pm.dy + 'px);' : '') + estiloEtapa(n);
      const st = estilo ? ' style="' + esc(estilo) + '"' : '';
      const attrs = 'class="pj-arbol-nodo' + (extra ? ' ' + extra : '') + (abierto ? ' pj-arbol-foco' : '') + '" data-key="' + esc(n.key) + '" data-gen="' + gen + '"' + (exp ? ' data-mas="1"' : '') + (n.enlaces && n.enlaces.length ? ' data-enlaces="' + esc(JSON.stringify(n.enlaces)) + '" data-dir="' + dir + '"' : '') + st;
      const tieneOtrosHijos = esRamaAsc && (n.num_desc > 1 || expandidosHijos.has(n.key));
      const badge = abierto && tieneDir ? '<span class="pj-arbol-mas" aria-label="Ocultar">−</span>' : (exp ? '<span class="pj-arbol-mas" aria-label="Mostrar">+</span>' : '');
      const btnHijos = tieneOtrosHijos ? '<span class="pj-arbol-hijos-btn" role="button" tabindex="0" data-ver-hijos="' + esc(n.key) + '" aria-pressed="' + String(expandidosHijos.has(n.key)) + '" title="Mostrar u ocultar otros hijos">⌄</span>' : '';
      const btnOcultar = n.key !== raizId ? '<span class="pj-arbol-ocultar" role="button" tabindex="0" data-ocultar-nodo="' + esc(n.key) + '" title="Ocultar del gráfico" aria-label="Ocultar ' + esc(n.nombre) + '">×</span>' : '';
      const relTxt = [n.rel, n.cita].filter(Boolean).join(' · ');
      const inner = '<span class="pj-avatar pj-avatar-chico" aria-hidden="true">' + esc(n.inicial) + '</span><span class="pj-arbol-txt"><b>' + esc(n.nombre) + '</b>' + (relTxt ? '<small data-sin-citas>' + esc(relTxt) + '</small>' : '') + (n.aparece ? '<small class="pj-arbol-aparece" data-sin-citas>Aparece: ' + esc(n.aparece.ref) + '</small>' : '') + '</span>' + badge + btnHijos + btnOcultar;
      return n.url ? '<a href="' + esc(n.url) + '" ' + attrs + '>' + inner + '</a>' : ((tieneDir || tieneOtrosHijos) ? '<button type="button" ' + attrs + '>' + inner + '</button>' : '<span ' + attrs + '>' + inner + '</span>');
    };
    function agregarNodo(gen, n, dir, enlaceDesde) {
      if (ocultos.has(n.key)) return;
      if (!estadoArbol.niveles[gen]) estadoArbol.niveles[gen] = [];
      if (estadoArbol.vistos.has(n.key)) {
        const gEx = estadoArbol.pos[n.key];
        const arrEx = estadoArbol.niveles[gEx] || [];
        const idxEx = arrEx.findIndex((x) => x.key === n.key);
        const ex = idxEx >= 0 ? arrEx[idxEx] : null;
        if (ex && enlaceDesde && !ex.enlaces.includes(enlaceDesde)) ex.enlaces.push(enlaceDesde);
        // Si es un ancestro (gen < 0) descubierto más arriba que su posición previa, subirlo encima de su hijo
        if (ex && gen < 0 && gen < gEx) {
          arrEx.splice(idxEx, 1);
          estadoArbol.pos[n.key] = gen;
          estadoArbol.niveles[gen].push(ex);
          return true;
        }
        return false;
      }
      estadoArbol.vistos.add(n.key);
      estadoArbol.pos[n.key] = gen;
      estadoArbol.niveles[gen].push({
        key: n.key, id: n.id, nombre: n.nombre, inicial: n.inicial,
        rel: n.rel || '', cita: n.cita || null, url: n.url || null, dir, de: n.de || null,
        mas_asc: !!n.mas_asc, mas_desc: !!n.mas_desc, num_desc: Number(n.num_desc || 0), extra: n.extra || '',
        etapa: n.etapa || null, sexo: n.sexo || null, aparece: n.aparece || null,
        enlaces: n.enlaces && n.enlaces.length ? [...n.enlaces] : (enlaceDesde ? [enlaceDesde] : []),
      });
      return false;
    }
    async function obtenerNodo(id) {
      if (cacheArbol[id]) return cacheArbol[id];
      const r = await api('arbol.php?depth=1&v=4&id=' + encodeURIComponent(id)); // v: cambia cuando cambian los datos del árbol
      if (r && r.ok) cacheArbol[id] = r;
      return r && r.ok ? r : null;
    }
    function reconstruirArbol(focoId) {
      const root = cacheArbol[raizId]; if (!root) return;
      estadoArbol = { niveles: {}, pos: {}, vistos: new Set(), foco: focoId || raizId };
      agregarNodo(0, { key: root.id, id: root.id, nombre: root.nombre, inicial: root.inicial, url: root.url, extra: 'pj-arbol-actual', etapa: root.etapa, sexo: root.sexo, aparece: root.aparece }, 'desc', null);
      (root.parejas || []).forEach((par) => agregarNodo(0, { ...par, extra: 'pj-arbol-pareja' }, 'desc', null));
      // Expande en orden BFS desde raizId solo los nodos que siguen en `expandidos`
      const aristas = []; // [padreKey, hijoKey]
      const aristaVistos = new Set();
      const addArista = (p, h) => {
        if (!p || !h || p === h) return;
        const k = p + '>' + h;
        if (!aristaVistos.has(k)) { aristaVistos.add(k); aristas.push([p, h]); }
      };
      const procesados = new Set();
      let progreso = true;
      while (progreso) {
        progreso = false;
        const activos = new Set([...expandidos, ...expandidosHijos]);
        for (const id of activos) {
          if (procesados.has(id) || !estadoArbol.vistos.has(id) || !cacheArbol[id]) continue;
          procesados.add(id);
          progreso = true;
          const r = cacheArbol[id];
          const gBase = estadoArbol.pos[id] || 0;
          const nodoObj = (estadoArbol.niveles[gBase] || []).find((x) => x.key === id);
          const esRamaDesc = nodoObj && nodoObj.dir === 'desc' && gBase < 0;
          if (expandidos.has(id) && (gBase === 0 || (gBase < 0 && !esRamaDesc))) {
            Object.keys(r.asc || {}).forEach((k) => r.asc[k].forEach((n) => {
              if (Number(k) === 1) addArista(n.key, id);
              if (Number(k) === 1 && estadoArbol.vistos.has(n.key)) {
                const exId = (estadoArbol.niveles[gBase] || []).find((x) => x.key === id);
                if (exId && !exId.enlaces.includes(n.key)) exId.enlaces.push(n.key);
                if (gBase - 1 < estadoArbol.pos[n.key]) {
                  if (agregarNodo(gBase - 1, n, 'asc', null)) procesados.delete(n.key);
                }
              } else {
                if (agregarNodo(gBase - Number(k), n, 'asc', Number(k) === 1 ? id : null)) procesados.delete(n.key);
              }
            }));
          }
          if ((expandidos.has(id) && (gBase >= 0 || esRamaDesc)) || expandidosHijos.has(id)) {
            Object.keys(r.desc || {}).forEach((k) => r.desc[k].forEach((n) => {
              if (Number(k) === 1) addArista(id, n.key);
              agregarNodo(gBase + Number(k), n, 'desc', Number(k) === 1 ? id : null);
            }));
          }
          if (id !== raizId && ((expandidos.has(id) && (gBase >= 0 || esRamaDesc)) || expandidosHijos.has(id))) {
            (r.parejas || []).forEach((par) => agregarNodo(gBase, { ...par, extra: 'pj-arbol-pareja', de: id }, 'desc', null));
          }
        }
      }
      // Limpia nodos de `expandidos` que ya no estén visibles tras colapsar un padre
      expandidos = new Set([...expandidos].filter((id) => estadoArbol.vistos.has(id)));
      // Completar aristas padre->hijo conocidas en cacheArbol entre cualquier par de nodos visibles
      estadoArbol.vistos.forEach((id) => {
        const c = cacheArbol[id];
        if (!c) return;
        ((c.asc && c.asc['1']) || []).forEach((p) => { if (estadoArbol.vistos.has(p.key)) addArista(p.key, id); });
        ((c.desc && c.desc['1']) || []).forEach((h) => { if (estadoArbol.vistos.has(h.key)) addArista(id, h.key); });
      });
      // Garantizar invariante topológico universal: todo padre debe estar estrictamente arriba (gen <= hijoGen - 1)
      const moverANivel = (key, ng) => {
        const gAct = estadoArbol.pos[key];
        if (gAct === undefined || gAct === ng) return false;
        const arr = estadoArbol.niveles[gAct] || [];
        const ix = arr.findIndex((x) => x.key === key);
        if (ix < 0) return false;
        const [obj] = arr.splice(ix, 1);
        (estadoArbol.niveles[ng] = estadoArbol.niveles[ng] || []).push(obj);
        estadoArbol.pos[key] = ng;
        Object.keys(estadoArbol.niveles).map(Number).forEach((gp) => {
          const arrP = estadoArbol.niveles[gp] || [];
          for (let i = arrP.length - 1; i >= 0; i--) {
            const par = arrP[i];
            if (par.extra === 'pj-arbol-pareja' && par.de === key && gp !== ng) {
              arrP.splice(i, 1);
              (estadoArbol.niveles[ng] = estadoArbol.niveles[ng] || []).push(par);
              estadoArbol.pos[par.key] = ng;
            }
          }
        });
        return true;
      };
      let movioTopo = true;
      for (let it = 0; movioTopo && it < 120; it++) {
        movioTopo = false;
        aristas.forEach(([pk, hk]) => {
          const gp = estadoArbol.pos[pk];
          const gh = estadoArbol.pos[hk];
          if (gp !== undefined && gh !== undefined && gp >= gh) {
            if (moverANivel(pk, gh - 1)) movioTopo = true;
          }
        });
      }
      // Ajustar hojas descendientes (sin hijos visibles) para que queden justo debajo de su padre
      const conHijosVis = new Set(aristas.filter(([pk, hk]) => estadoArbol.pos[pk] !== undefined && estadoArbol.pos[hk] !== undefined).map(([pk]) => pk));
      const padresDeVis = {};
      aristas.forEach(([pk, hk]) => {
        if (estadoArbol.pos[pk] !== undefined && estadoArbol.pos[hk] !== undefined) {
          (padresDeVis[hk] = padresDeVis[hk] || []).push(pk);
        }
      });
      estadoArbol.vistos.forEach((k) => {
        if (k === raizId || conHijosVis.has(k) || !padresDeVis[k]) return;
        const gAct = estadoArbol.pos[k];
        const obj = (estadoArbol.niveles[gAct] || []).find((x) => x.key === k);
        if (!obj || obj.dir !== 'desc' || obj.extra === 'pj-arbol-pareja') return;
        const maxGP = Math.max(...padresDeVis[k].map((pk) => estadoArbol.pos[pk]));
        if (gAct > maxGP + 1) moverANivel(k, maxGP + 1);
      });
      const focusR = cacheArbol[estadoArbol.foco] || root;
      $('#dlg-arbol-tit').textContent = focusR.nombre;
      const ficha = $('[data-arbol-ficha]', dlgArbol);
      if (ficha) { ficha.hidden = !focusR.url; if (focusR.url) ficha.href = focusR.url; }
      const gens = Object.keys(estadoArbol.niveles).map(Number).sort((a, b) => a - b);
      let html = '<div class="pj-arbol" data-pj-arbol><svg class="pj-arbol-svg" aria-hidden="true"></svg>';
      gens.forEach((g) => {
        const lista = estadoArbol.niveles[g] || [];
        if (!lista.length) return;
        html += '<div class="pj-arbol-nivel' + (g === 0 ? ' pj-arbol-centro' : '') + '"><div class="pj-arbol-fila">';
        html += lista.map((n) => renderNodoJs(n, n.extra || '', n.dir || (g < 0 ? 'asc' : 'desc'), g)).join('');
        html += '</div></div>';
      });
      html += '</div>';
      $('[data-arbol-cuerpo]', dlgArbol).innerHTML = html;
      const atras = $('[data-arbol-atras]', dlgArbol);
      if (atras) atras.hidden = expandidos.size <= 1 && ocultos.size === 0;
      const btnMostrar = $('[data-arbol-mostrar]', dlgArbol);
      if (btnMostrar) {
        btnMostrar.hidden = ocultos.size === 0;
        const nEl = $('[data-arbol-ocultos-n]', btnMostrar);
        if (nEl) nEl.textContent = String(ocultos.size);
      }
      const resumen = $('[data-arbol-resumen]', dlgArbol);
      const minG = Math.min(...gens, 0), maxG = Math.max(...gens, 0);
      if (resumen) resumen.textContent = 'Toca +/− para expandir u ocultar, o arrastra los nombres (' + Math.abs(minG) + ' gen. atrás, ' + maxG + ' adelante).';
      organizarArbol(false);
    }
    // Franjas de color con la etapa de la historia de cada generación
    function pintarBandas(arbEl, gens, PAD, GAP_Y, totalH, dim) {
      $$('.arbol-banda', arbEl).forEach((b) => b.remove());
      const altoFila = gens.map((g) => Math.max(44, ...(estadoArbol.niveles[g] || []).map((n) => (dim[n.key] || {}).h || 0)));
      const etapaFila = gens.map((g) => {
        const cuenta = {};
        (estadoArbol.niveles[g] || []).forEach((n) => { if (n.etapa) cuenta[n.etapa] = (cuenta[n.etapa] || 0) + 1; });
        let mejor = null, max = 0;
        Object.keys(cuenta).forEach((k) => { if (cuenta[k] > max) { max = cuenta[k]; mejor = +k; } });
        return mejor;
      });
      const borde = (i) => PAD + i * GAP_Y + (GAP_Y + altoFila[i]) / 2; // límite entre la fila i y la i+1
      let html = '';
      for (let i = 0; i < gens.length;) {
        let j = i;
        while (j + 1 < gens.length && etapaFila[j + 1] === etapaFila[i]) j++;
        const e = ETAPAS_ARBOL[etapaFila[i]];
        if (e) {
          const top = i === 0 ? 0 : Math.round(borde(i - 1));
          const bottom = j === gens.length - 1 ? Math.ceil(totalH) : Math.round(borde(j));
          html += '<div class="arbol-banda" aria-hidden="true" style="top:' + top + 'px;height:' + (bottom - top) + 'px;--et:' + esc(e.color) + '"><span>' + esc(e.nombre) + '</span></div>';
        }
        i = j + 1;
      }
      arbEl.insertAdjacentHTML('afterbegin', html);
    }
    function organizarArbol(limpiarManual = true) {
      const arbEl = $('[data-pj-arbol]', dlgArbol);
      const cuerpo = $('[data-arbol-cuerpo]', dlgArbol);
      if (!arbEl || !cuerpo || !estadoArbol) return;
      if (limpiarManual) Object.keys(posManual).forEach((k) => delete posManual[k]);
      const prevT = arbEl.style.transform;
      arbEl.style.transform = '';
      arbEl.style.width = '';
      arbEl.style.height = '';
      const nodosEl = {};
      $$('.pj-arbol-nodo[data-key]', arbEl).forEach((el) => {
        el.style.position = 'static';
        el.style.left = '';
        el.style.top = '';
        el.style.transform = '';
        nodosEl[el.dataset.key] = el;
      });
      const gens = Object.keys(estadoArbol.niveles).map(Number).sort((a, b) => a - b);
      const GAP_X = 18, GAP_Y = 84, PAD = 24;
      // Medir tamaños naturales una sola vez
      const dim = {};
      Object.keys(nodosEl).forEach((k) => {
        const r = nodosEl[k].getBoundingClientRect();
        dim[k] = { w: Math.ceil(r.width), h: Math.ceil(r.height) };
      });
      // Mapa de parejas por nodo (ej. Abraham -> [Sara], Jacob -> [Lea, Raquel])
      const parejasDe = {};
      gens.forEach((g) => {
        (estadoArbol.niveles[g] || []).forEach((n) => {
          if (n.extra === 'pj-arbol-pareja' && n.de) (parejasDe[n.de] = parejasDe[n.de] || []).push(n.key);
        });
      });
      const anchoConParejas = (k) => {
        let w = (dim[k] && dim[k].w) || 120;
        (parejasDe[k] || []).forEach((pk) => { w += GAP_X + ((dim[pk] && dim[pk].w) || 120); });
        return w;
      };
      // Construir árbol de descendientes (g > 0) para layout por subárboles sin solapamientos
      const hijosVis = {};
      const anchoSub = {};
      gens.filter((g) => g > 0).forEach((g) => {
        (estadoArbol.niveles[g] || []).forEach((n) => {
          if (n.extra === 'pj-arbol-pareja') return;
          const pKey = (n.enlaces || []).find((k) => nodosEl[k] && Number(nodosEl[k].dataset.gen) === g - 1);
          if (pKey) (hijosVis[pKey] = hijosVis[pKey] || []).push(n.key);
        });
      });
      const calcAncho = (k) => {
        const w = anchoConParejas(k);
        const hs = hijosVis[k] || [];
        if (!hs.length) return anchoSub[k] = w;
        const sumH = hs.reduce((s, hk) => s + calcAncho(hk), 0) + GAP_X * (hs.length - 1);
        return anchoSub[k] = Math.max(w, sumH);
      };
      const fila1 = (estadoArbol.niveles[1] || []).filter((n) => n.extra !== 'pj-arbol-pareja').map((n) => n.key);
      fila1.forEach(calcAncho);
      const fila0 = (estadoArbol.niveles[0] || []).map((n) => n.key);
      const w0 = fila0.reduce((s, k) => s + ((dim[k] && dim[k].w) || 120), 0) + GAP_X * Math.max(0, fila0.length - 1);
      const w1 = fila1.reduce((s, k) => s + (anchoSub[k] || 120), 0) + GAP_X * Math.max(0, fila1.length - 1);
      let maxRowW = Math.max(w0, w1);
      gens.filter((g) => g < 0).forEach((g) => {
        const ks = (estadoArbol.niveles[g] || []).map((n) => n.key);
        const wg = ks.reduce((s, k) => s + ((dim[k] && dim[k].w) || 120), 0) + GAP_X * Math.max(0, ks.length - 1);
        if (wg > maxRowW) maxRowW = wg;
      });
      const totalW = Math.max(cuerpo.clientWidth - 4, maxRowW + PAD * 2);
      const totalH = Math.max(220, PAD * 2 + (gens.length - 1) * GAP_Y + 54);
      const posAbs = {}; // key -> { x, y }
      const colocarDesc = (k, cx, rowIdx) => {
        const wTotal = anchoConParejas(k);
        const w = (dim[k] && dim[k].w) || 120;
        let xCur = Math.round(cx - wTotal / 2);
        posAbs[k] = { x: xCur, y: PAD + rowIdx * GAP_Y };
        xCur += w + GAP_X;
        (parejasDe[k] || []).forEach((pk) => {
          const wp = (dim[pk] && dim[pk].w) || 120;
          posAbs[pk] = { x: xCur, y: PAD + rowIdx * GAP_Y };
          xCur += wp + GAP_X;
        });
        const hs = hijosVis[k] || [];
        if (!hs.length) return;
        const sumH = hs.reduce((s, hk) => s + anchoSub[hk], 0) + GAP_X * (hs.length - 1);
        let x = cx - sumH / 2;
        hs.forEach((hk) => {
          colocarDesc(hk, x + anchoSub[hk] / 2, rowIdx + 1);
          x += anchoSub[hk] + GAP_X;
        });
      };
      const idx0 = gens.indexOf(0);
      // Posicionar fila 0 centrada
      let x0 = (totalW - w0) / 2;
      fila0.forEach((k) => {
        const w = (dim[k] && dim[k].w) || 120;
        posAbs[k] = { x: Math.round(x0), y: PAD + idx0 * GAP_Y };
        x0 += w + GAP_X;
      });
      // Posicionar filas de ancestros (g < 0) de abajo hacia arriba, alineados sobre sus hijos (o debajo de su padre si dir==='desc')
      let maxUsedW = totalW;
      gens.filter((g) => g < 0).sort((a, b) => b - a).forEach((g) => {
        const idx = gens.indexOf(g);
        const listaG = estadoArbol.niveles[g] || [];
        const target = {};
        listaG.forEach((n) => {
          const refs = (n.enlaces || []).filter((rk) => posAbs[rk]);
          if (refs.length) {
            target[n.key] = refs.reduce((s, rk) => s + posAbs[rk].x + ((dim[rk] && dim[rk].w) || 120) / 2, 0) / refs.length;
          } else {
            target[n.key] = totalW / 2;
          }
        });
        const ks = listaG.map((n) => n.key).sort((a, b) => target[a] - target[b]);
        let cursor = PAD;
        ks.forEach((k) => {
          const w = (dim[k] && dim[k].w) || 120;
          const xIdeal = target[k] - w / 2;
          const x = Math.round(Math.max(cursor, xIdeal));
          posAbs[k] = { x, y: PAD + idx * GAP_Y };
          cursor = x + w + GAP_X;
          if (cursor + PAD > maxUsedW) maxUsedW = cursor + PAD;
        });
      });
      if (maxUsedW > totalW) arbEl.style.width = Math.ceil(maxUsedW) + 'px';
      // Posicionar fila 1..maxG centrada debajo de fila 0
      if (fila1.length) {
        let x1 = (totalW - w1) / 2;
        fila1.forEach((k) => {
          colocarDesc(k, x1 + (anchoSub[k] || 120) / 2, idx0 + 1);
          x1 += (anchoSub[k] || 120) + GAP_X;
        });
      }
      // Respaldo: cualquier nodo en fila g que no quedó ubicado va en su propia fila g (nunca arriba)
      gens.forEach((g, idx) => {
        let maxR = PAD;
        (estadoArbol.niveles[g] || []).forEach((n) => {
          if (posAbs[n.key]) maxR = Math.max(maxR, posAbs[n.key].x + ((dim[n.key] && dim[n.key].w) || 120) + GAP_X);
        });
        (estadoArbol.niveles[g] || []).forEach((n) => {
          if (!posAbs[n.key]) {
            const w = (dim[n.key] && dim[n.key].w) || 120;
            posAbs[n.key] = { x: Math.round(maxR), y: PAD + idx * GAP_Y };
            maxR += w + GAP_X;
          }
        });
      });
      // Aplicar posiciones absolutas (+ arrastres manuales si limpiarManual=false)
      arbEl.style.width = Math.ceil(Math.max(totalW, maxUsedW || totalW)) + 'px';
      arbEl.style.height = Math.ceil(totalH) + 'px';
      pintarBandas(arbEl, gens, PAD, GAP_Y, totalH, dim);
      Object.keys(nodosEl).forEach((k) => {
        const el = nodosEl[k];
        const p = posAbs[k] || { x: PAD, y: PAD };
        const pm = posManual[k];
        el.style.position = 'absolute';
        el.style.left = p.x + 'px';
        el.style.top = p.y + 'px';
        el.style.transform = pm ? 'translate(' + pm.dx + 'px,' + pm.dy + 'px)' : '';
      });
      arbEl.style.transform = prevT;
      if (limpiarManual) ajustarArbol();
      else aplicarZoom(zoomArbol);
    }
    if (window.ResizeObserver) {
      const ro = new ResizeObserver(() => { requestAnimationFrame(dibujarArboles); });
      const cuerpoEl = $('[data-arbol-cuerpo]', dlgArbol);
      if (cuerpoEl) ro.observe(cuerpoEl);
    }
    let arbolCargado = false;
    function generarSvgArbol() {
      const arbEl = $('[data-pj-arbol]', dlgArbol);
      if (!arbEl) return '';
      const prevT = arbEl.style.transform;
      const prevZ = arbEl.dataset.zoom;
      arbEl.style.transform = '';
      arbEl.dataset.zoom = '1';
      dibujarArboles();
      const rA = arbEl.getBoundingClientRect();
      const W = Math.max(400, Math.ceil(arbEl.scrollWidth));
      const H = Math.max(240, Math.ceil(arbEl.scrollHeight) + 28);
      const escXml = (s) => String(s ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
      let out = '<svg xmlns="http://www.w3.org/2000/svg" width="' + W + '" height="' + H + '" viewBox="0 0 ' + W + ' ' + H + '">';
      out += '<rect width="100%" height="100%" fill="#FBF8F2"/>';
      const svgEl = $('.pj-arbol-svg', arbEl);
      if (svgEl) {
        $$('path', svgEl).forEach((p) => {
          out += '<path d="' + escXml(p.getAttribute('d')) + '" fill="none" stroke="#6B6458" stroke-opacity="0.7" stroke-width="2.5"/>';
        });
      }
      $$('.pj-arbol-nodo[data-key]', arbEl).forEach((el) => {
        const r = el.getBoundingClientRect();
        const x = r.left - rA.left, y = r.top - rA.top, w = r.width, h = r.height;
        const esAct = el.classList.contains('pj-arbol-actual');
        const esPar = el.classList.contains('pj-arbol-pareja');
        const fill = esAct ? '#1F7A4D' : '#FBF8F2';
        const stroke = esAct ? '#1F7A4D' : (el.classList.contains('pj-arbol-foco') ? '#1F7A4D' : '#E4DED2');
        const txtCol = esAct ? '#FFFFFF' : '#1C1A17';
        const subCol = esAct ? 'rgba(255,255,255,0.85)' : '#6B6458';
        out += '<rect x="' + x.toFixed(1) + '" y="' + y.toFixed(1) + '" width="' + w.toFixed(1) + '" height="' + h.toFixed(1) + '" rx="' + (h / 2).toFixed(1) + '" fill="' + fill + '" stroke="' + stroke + '" stroke-width="1.6"' + (esPar ? ' stroke-dasharray="5 3"' : '') + '/>';
        const av = $('.pj-avatar', el);
        const nom = $('b', el); const rel = $('small', el);
        if (av) {
          const cx = x + 22, cy = y + h / 2;
          out += '<circle cx="' + cx.toFixed(1) + '" cy="' + cy.toFixed(1) + '" r="13" fill="' + (esAct ? 'rgba(255,255,255,0.2)' : '#E3F4EA') + '"/>';
          out += '<text x="' + cx.toFixed(1) + '" y="' + (cy + 4.5).toFixed(1) + '" text-anchor="middle" font-family="system-ui,sans-serif" font-size="13" font-weight="700" fill="' + (esAct ? '#FFFFFF' : '#145336') + '">' + escXml(av.textContent) + '</text>';
        }
        if (nom) {
          const tx = x + 42;
          const ty = rel ? y + h / 2 - 2 : y + h / 2 + 5;
          out += '<text x="' + tx.toFixed(1) + '" y="' + ty.toFixed(1) + '" font-family="system-ui,sans-serif" font-size="14" font-weight="700" fill="' + txtCol + '">' + escXml(nom.textContent) + '</text>';
          if (rel) out += '<text x="' + tx.toFixed(1) + '" y="' + (y + h / 2 + 12).toFixed(1) + '" font-family="system-ui,sans-serif" font-size="11" fill="' + subCol + '">' + escXml(rel.textContent) + '</text>';
        }
      });
      const tit = ($('#dlg-arbol-tit') || {}).textContent || 'Árbol genealógico';
      out += '<text x="16" y="' + (H - 10) + '" font-family="system-ui,sans-serif" font-size="11" fill="#6B6458">BibliaversionAI · ' + escXml(tit) + '</text>';
      out += '</svg>';
      arbEl.style.transform = prevT;
      arbEl.dataset.zoom = prevZ || '1';
      dibujarArboles();
      return out;
    }
    function descargarArbol(fmt) {
      const svgStr = generarSvgArbol();
      if (!svgStr) return;
      const nombre = (raizId || 'arbol') + '-genealogia';
      if (fmt === 'svg') {
        const a = document.createElement('a');
        a.href = URL.createObjectURL(new Blob([svgStr], { type: 'image/svg+xml;charset=utf-8' }));
        a.download = nombre + '.svg';
        a.click();
        setTimeout(() => URL.revokeObjectURL(a.href), 1500);
        return;
      }
      const img = new Image();
      const url = URL.createObjectURL(new Blob([svgStr], { type: 'image/svg+xml;charset=utf-8' }));
      img.onload = () => {
        const esc2 = 2;
        const c = document.createElement('canvas');
        c.width = img.width * esc2; c.height = img.height * esc2;
        const ctx = c.getContext('2d');
        ctx.fillStyle = '#FBF8F2';
        ctx.fillRect(0, 0, c.width, c.height);
        ctx.scale(esc2, esc2);
        ctx.drawImage(img, 0, 0);
        URL.revokeObjectURL(url);
        c.toBlob((blob) => {
          if (!blob) return;
          const a = document.createElement('a');
          a.href = URL.createObjectURL(blob);
          a.download = nombre + '.' + fmt;
          a.click();
          setTimeout(() => URL.revokeObjectURL(a.href), 1500);
        }, fmt === 'jpg' ? 'image/jpeg' : 'image/png', 0.94);
      };
      img.src = url;
    }
    async function guardarArbolUsuario() {
      const btn = $('[data-arbol-guardar]', dlgArbol);
      if (!LOGUEADO) {
        alert('Inicia sesión para guardar árboles en tu perfil.');
        return;
      }
      const sugerido = ($('#dlg-arbol-tit') || {}).textContent || 'Mi árbol';
      const nombre = prompt('¿Con qué nombre quieres guardar este árbol?', 'Árbol de ' + sugerido);
      if (!nombre || !nombre.trim()) return;
      const est = { expandidos: [...expandidos], expandidosHijos: [...expandidosHijos], ocultos: [...ocultos], posManual, zoom: zoomArbol };
      if (btn) btn.textContent = 'Guardando…';
      const r = await api('arbol_usuario.php', { method: 'POST', body: { personaje: raizId, nombre: nombre.trim(), estado: est } });
      if (btn) btn.textContent = (r && r.ok) ? 'Guardado en tu perfil ✓' : 'Error al guardar';
      setTimeout(() => { if (btn) btn.textContent = 'Guardar'; }, 2500);
    }
    window.bvInitArbol = async () => {
      const paramArbol = +(new URLSearchParams(location.search).get('arbol') || 0);
      if (!arbolCargado) {
        arbolCargado = true;
        if (paramArbol > 0 && LOGUEADO) {
          const r = await api('arbol_usuario.php?id=' + paramArbol);
          const guardado = r && r.ok && r.arbol ? r.arbol.estado : null;
          if (guardado) {
            (guardado.ocultos || []).forEach((k) => ocultos.add(k));
            Object.assign(posManual, guardado.posManual || {});
            if (guardado.zoom) zoomArbol = guardado.zoom;
            const listaExp = [...new Set([raizId, ...(guardado.expandidos || []), ...(guardado.expandidosHijos || [])])];
            await Promise.all(listaExp.map((k) => obtenerNodo(k)));
            expandidos = new Set([...new Set([raizId, ...(guardado.expandidos || [])])]);
            expandidosHijos = new Set(guardado.expandidosHijos || []);
            reconstruirArbol(raizId);
            if (r.arbol.nombre) $('#dlg-arbol-tit').textContent = r.arbol.nombre;
            autoAjustado = true;
            requestAnimationFrame(() => requestAnimationFrame(centrarRaiz));
            return;
          }
        }
      }
      if (!cacheArbol[raizId]) { await obtenerNodo(raizId); reconstruirArbol(raizId); }
      else requestAnimationFrame(dibujarArboles);
      if (!autoAjustado) {
        autoAjustado = true;
        requestAnimationFrame(() => requestAnimationFrame(vistaInicial));
      }
    };
    if (new URLSearchParams(location.search).get('arbol')) abrir('dlg-arbol');
    async function alternarNodo(id) {
      if (!cacheArbol[raizId]) await obtenerNodo(raizId);
      if (!id || id === raizId) return;
      if (expandidos.has(id)) {
        expandidos.delete(id);
        reconstruirArbol(raizId);
        return;
      }
      const r = await obtenerNodo(id);
      if (!r) return;
      expandidos.add(id);
      reconstruirArbol(id);
    }
    // Mover nodos arrastrando (mouse y táctil)
    let arr = null;
    dlgArbol.addEventListener('dragstart', (ev) => { if (ev.target.closest('.pj-arbol-nodo')) ev.preventDefault(); });
    dlgArbol.addEventListener('pointerdown', (ev) => {
      if (ev.target.closest('[data-ocultar-nodo], [data-ver-hijos]')) return;
      const nodo = ev.target.closest('.pj-arbol-nodo[data-key]');
      if (!nodo || !$('[data-arbol-cuerpo]', dlgArbol).contains(nodo) || ev.button > 0) return;
      ev.preventDefault();
      const pm = posManual[nodo.dataset.key] || { dx: 0, dy: 0 };
      arr = { nodo, key: nodo.dataset.key, pid: ev.pointerId, x0: ev.clientX, y0: ev.clientY, dx0: pm.dx, dy0: pm.dy, movio: false };
      try { nodo.setPointerCapture && nodo.setPointerCapture(ev.pointerId); } catch (e) {}
    });
    dlgArbol.addEventListener('pointermove', (ev) => {
      if (!arr || ev.pointerId !== arr.pid) return;
      const dx = (ev.clientX - arr.x0) / zoomArbol, dy = (ev.clientY - arr.y0) / zoomArbol;
      if (!arr.movio && Math.hypot(ev.clientX - arr.x0, ev.clientY - arr.y0) < 5) return;
      arr.movio = true;
      arr.nodo.classList.add('arrastrando');
      const nx = Math.round(arr.dx0 + dx), ny = Math.round(arr.dy0 + dy);
      posManual[arr.key] = { dx: nx, dy: ny };
      arr.nodo.style.transform = 'translate(' + nx + 'px,' + ny + 'px)';
      requestAnimationFrame(dibujarArboles);
    });
    const finArr = (ev) => {
      if (!arr || (ev.pointerId !== undefined && ev.pointerId !== arr.pid)) return;
      arr.nodo.classList.remove('arrastrando');
      try { arr.nodo.releasePointerCapture && arr.nodo.releasePointerCapture(arr.pid); } catch (e) {}
      if (arr.movio) { recienArrastrado = true; setTimeout(() => { recienArrastrado = false; }, 120); }
      arr = null;
    };
    dlgArbol.addEventListener('pointerup', finArr);
    dlgArbol.addEventListener('pointercancel', finArr);

    dlgArbol.addEventListener('click', async (ev) => {
      if (recienArrastrado) { ev.preventDefault(); return; }
      const vh = ev.target.closest('[data-ver-hijos]');
      if (vh) {
        ev.preventDefault();
        ev.stopPropagation();
        const k = vh.dataset.verHijos;
        if (expandidosHijos.has(k)) expandidosHijos.delete(k);
        else { await obtenerNodo(k); expandidosHijos.add(k); }
        reconstruirArbol(k);
        return;
      }
      const oc = ev.target.closest('[data-ocultar-nodo]');
      if (oc) {
        ev.preventDefault();
        ev.stopPropagation();
        ocultos.add(oc.dataset.ocultarNodo);
        expandidos.delete(oc.dataset.ocultarNodo);
        reconstruirArbol(raizId);
        return;
      }
      if (ev.target.closest('[data-arbol-mostrar]')) {
        ocultos.clear();
        reconstruirArbol(raizId);
        return;
      }
      if (ev.target.closest('[data-arbol-guardar]')) { guardarArbolUsuario(); return; }
      if (ev.target.closest('[data-arbol-descargar]')) {
        const sel = $('[data-arbol-formato]', dlgArbol);
        descargarArbol((sel && sel.value) || 'svg');
        return;
      }
      const zb = ev.target.closest('[data-arbol-zoom]');
      if (zb) { aplicarZoom(zoomArbol + parseFloat(zb.dataset.arbolZoom)); return; }
      if (ev.target.closest('[data-arbol-ajustar]')) { ajustarArbol(); return; }
      if (ev.target.closest('[data-arbol-reorganizar]')) {
        Object.keys(posManual).forEach((k) => delete posManual[k]);
        reconstruirArbol(estadoArbol ? estadoArbol.foco : raizId);
        return;
      }
      const amp = ev.target.closest('[data-arbol-ampliar]');
      if (amp) {
        const am = dlgArbol.classList.toggle('ampliada');
        amp.textContent = am ? 'Vista normal' : 'Ampliar';
        amp.setAttribute('aria-pressed', String(am));
        setTimeout(() => { organizarArbol(false); }, 260);
        return;
      }
      const nodo = ev.target.closest('.pj-arbol-nodo[data-key]');
      if (nodo && $('[data-arbol-cuerpo]', dlgArbol).contains(nodo) && !nodo.classList.contains('pj-arbol-actual')) {
        ev.preventDefault();
        alternarNodo(nodo.dataset.key);
        return;
      }
      if (ev.target.closest('[data-arbol-atras]')) {
        Object.keys(posManual).forEach((k) => delete posManual[k]);
        ocultos.clear();
        expandidosHijos.clear();
        zoomArbol = 1;
        expandidos = new Set([raizId]);
        if (!cacheArbol[raizId]) await obtenerNodo(raizId);
        reconstruirArbol(raizId);
      }
    });
  }
  async function sincronizar() {
    if (!LOGUEADO) return;
    const r = await api('progreso.php');
    if (!r || !r.ok) return;
    const servidor = {};
    r.leidos.forEach((x) => { servidor[clave(x.libro, x.capitulo)] = x.leido_en.replace(' ', 'T'); });
    const faltan = Object.keys(leidos).filter((k) => !servidor[k]);
    if (faltan.length) {
      await api('progreso.php', { method: 'POST', body: { lote: faltan.map((k) => { const [l, c] = k.split(':'); return { libro: l, capitulo: +c, leido_en: leidos[k] }; }) } });
    }
    leidos = { ...servidor, ...leidos };
    local.set('leidos', leidos);
    // Subir preferencias y gracias guardadas como invitado (una sola vez)
    if (!local.get('migrado', false)) {
      const p = local.get('pref', null);
      if (p) await api('preferencias.php', { method: 'POST', body: p });
      local.set('migrado', true);
    }
    pintarInicio();
    pintarFinal();
  }
  pintarInicio();
  sincronizar();

  function pintarFinal() {
    if (!CAP) return;
    const k = clave(CAP.libro, CAP.cap);
    $$('[data-marcar-leido]').forEach((b) => {
      const hecho = !!leidos[k];
      b.querySelector('span').textContent = hecho ? 'Leído ✓' : 'Marcar como leído';
      b.disabled = hecho;
    });
    const t = $('[data-final-titulo]'), x = $('[data-final-texto]');
    if (t && leidos[k]) {
      t.textContent = '¡Capítulo completo!';
      x.textContent = 'Llevas ' + diasEstaSemana() + ' de 5 días esta semana.' + (CAP.siguiente ? ' Sigue cuando quieras.' : '');
    }
  }
  document.addEventListener('click', async (ev) => {
    const b = ev.target.closest('[data-marcar-leido]');
    if (!b || !CAP) return;
    const k = clave(CAP.libro, CAP.cap);
    leidos[k] = new Date().toISOString();
    local.set('leidos', leidos);
    pintarFinal();
    if (LOGUEADO) api('progreso.php', { method: 'POST', body: { libro: CAP.libro, capitulo: CAP.cap } });
  });
  pintarFinal();

  // ---------- Modo historias ----------
  const hist = $('[data-historias]');
  if (hist) {
    const pista = $('[data-pista]', hist);
    const tarjetas = $$('.tarjeta', pista);
    const barras = $$('.hist-barras span', hist);
    const indice = $$('.hist-indice [data-ir]', hist);
    const prev = $('[data-prev]', hist), next = $('[data-next]', hist);
    const actualEl = $('[data-actual]', hist);
    let actual = -1, pendiente = null;
    const claras = (t) => {
      if (t.matches('.t-portada, .t-escena')) {
        const f = body.dataset.fondo || 'neutro';
        if (f === 'oscuro') return false;
        if (f === 'suave' || f === 'neutro') return body.dataset.tema !== 'oscuro';
        return t.matches('.t-clara');
      }
      return t.matches('.t-amarilla, .t-panel:not(.t-oscura)');
    };
    function actualizarCabeceraHist() {
      const t = tarjetas[Math.max(0, actual)];
      if (!t) return;
      const escena = t.classList.contains('t-escena');
      hist.style.setProperty('--hist-fg', claras(t) ? '#1C1A17' : '#FFFFFF');
      hist.style.setProperty('--hist-chip', claras(t) ? 'rgba(28,26,23,.12)' : (escena ? 'rgba(0,0,0,.25)' : 'rgba(255,255,255,.2)'));
    }
    window.bvActualizarHist = actualizarCabeceraHist;
    const ancho = () => pista.clientWidth || 1;
    function ir(i) {
      i = Math.max(0, Math.min(tarjetas.length - 1, i));
      pendiente = i;
      pista.scrollTo({ left: i * ancho(), behavior: animado() ? 'smooth' : 'auto' });
    }
    function marcar(i) {
      if (i === actual) return;
      actual = i;
      tarjetas.forEach((t, j) => t.classList.toggle('activa', j === i));
      barras.forEach((b, j) => b.classList.toggle('hecha', j <= i));
      indice.forEach((b, j) => b.setAttribute('aria-current', String(j === i)));
      actualEl.textContent = i + 1;
      prev.disabled = i === 0; next.disabled = i === tarjetas.length - 1;
      actualizarCabeceraHist();
      history.replaceState(null, '', '#t' + (i + 1));
    }
    function alDesplazar() {
      const x = pista.scrollLeft, w = ancho();
      marcar(Math.round(x / w));
      if (pendiente !== null && Math.abs(x - pendiente * w) < 2) pendiente = null;
      if (animado()) {
        tarjetas.forEach((t, j) => {
          const d = j * w - x;
          if (Math.abs(d) > w * 1.5) return;
          const p = t.querySelector('[data-parallax]');
          if (p) p.style.transform = 'translateX(' + (d * 0.35).toFixed(1) + 'px)';
        });
      }
    }
    let raf = 0;
    pista.addEventListener('scroll', () => { cancelAnimationFrame(raf); raf = requestAnimationFrame(alDesplazar); }, { passive: true });
    const base = () => (pendiente !== null ? pendiente : actual);
    prev.addEventListener('click', () => ir(base() - 1));
    next.addEventListener('click', () => ir(base() + 1));
    indice.forEach((b) => b.addEventListener('click', () => ir(+b.dataset.ir)));
    document.addEventListener('keydown', (ev) => {
      if (ev.target.closest('input, textarea, select, [contenteditable]') || $('dialog[open]')) return;
      if (ev.key === 'ArrowRight' || ev.key === 'PageDown') { ev.preventDefault(); ir(base() + 1); }
      if (ev.key === 'ArrowLeft' || ev.key === 'PageUp') { ev.preventDefault(); ir(base() - 1); }
    });
    function realinear() { const i = Math.max(0, actual); actual = -1; pista.style.scrollBehavior = 'auto'; pista.scrollLeft = i * ancho(); pista.style.scrollBehavior = ''; marcar(i); }
    window.addEventListener('resize', realinear);
    // Cuando el panel del versículo cambia el ancho de la pista, mantener la tarjeta actual
    if (window.ResizeObserver) { let w0 = pista.clientWidth; new ResizeObserver(() => { if (pista.clientWidth !== w0) { w0 = pista.clientWidth; realinear(); } }).observe(pista); }
    window.bvIrATarjeta = (t) => { const i = tarjetas.indexOf(t); if (i < 0) return; pendiente = null; pista.style.scrollBehavior = 'auto'; pista.scrollLeft = i * ancho(); pista.style.scrollBehavior = ''; alDesplazar(); };
    const m = /^#t(\d+)$/.exec(location.hash);
    const inicial = m ? Math.min(tarjetas.length - 1, +m[1] - 1) : (location.hash === '#notas' ? tarjetas.findIndex((t) => t.id === 'notas') : 0);
    requestAnimationFrame(() => {
      pista.style.scrollBehavior = 'auto';
      pista.scrollLeft = Math.max(0, inicial) * ancho();
      alDesplazar();
      if (actual < 0) marcar(0);
      pista.style.scrollBehavior = '';
    });
  }

  // ---------- Palabras del idioma original ----------
  function abrirNota(p) {
    const n = CAP.notas[+p.dataset.nota];
    if (!n) return;
    const d = $('#dlg-nota');
    $('[data-nota-original]', d).textContent = n.original || n.termino;
    $('[data-nota-ref]', d).textContent = n.ref;
    $('[data-nota-termino]', d).textContent = n.termino;
    $('[data-nota-texto]', d).textContent = n.texto;
    d.showModal();
  }
  document.addEventListener('click', (ev) => { const p = ev.target.closest('.palabra'); if (p && CAP) abrirNota(p); });
  document.addEventListener('keydown', (ev) => {
    const p = ev.target.closest && ev.target.closest('.palabra');
    if (p && CAP && (ev.key === 'Enter' || ev.key === ' ')) { ev.preventDefault(); abrirNota(p); }
  });

  // ---------- Compartir como imagen ----------
  const textoNodo = (n) => n.nodeType === 1 ? (n.matches('br') ? ' ' : (n.matches('.v-int') ? '' : Array.from(n.childNodes).map(textoNodo).join(''))) : (n.textContent || '');
  function textoVerso(v) {
    return textoVersoCrudo(v).replace(/\s+/g, ' ').trim();
  }
  function textoVersoCrudo(v) {
    const sup = document.getElementById('v' + v);
    if (!sup) return '';
    let t = '', nodo = sup.nextSibling, p = sup.parentElement;
    while (true) {
      while (nodo) {
        if (nodo.nodeType === 1 && nodo.matches('sup.v')) return t.trim();
        t += textoNodo(nodo);
        nodo = nodo.nextSibling;
      }
      p = p.nextElementSibling;
      if (!p || p.tagName !== 'P') break;
      nodo = p.firstChild; t += ' ';
    }
    return t.replace(/\s+/g, ' ').trim();
  }
  function envolver(ctx, texto, max) {
    const palabras = texto.split(' '); const lineas = []; let l = '';
    palabras.forEach((w) => { const prueba = l ? l + ' ' + w : w; if (ctx.measureText(prueba).width > max && l) { lineas.push(l); l = w; } else l = prueba; });
    if (l) lineas.push(l);
    return lineas;
  }
  let imagenActual = null;
  async function dibujar(texto, ref, color) {
    const d = $('#dlg-compartir'); const cv = $('[data-lienzo]', d); const ctx = cv.getContext('2d');
    try { await document.fonts.load('700 60px Fraunces'); } catch (e) { /* fuente opcional */ }
    const claro = /F2C14E/i.test(color);
    ctx.fillStyle = color; ctx.fillRect(0, 0, 1080, 1080);
    ctx.fillStyle = claro ? '#F7D57E' : 'rgba(255,255,255,.12)';
    ctx.beginPath(); ctx.arc(960, 140, 230, 0, Math.PI * 2); ctx.fill();
    ctx.fillStyle = '#F2C14E'; if (!claro) { ctx.beginPath(); ctx.arc(860, 300, 60, 0, Math.PI * 2); ctx.fill(); }
    const tinta = claro ? '#1C1A17' : '#FFFFFF';
    ctx.fillStyle = tinta; ctx.font = '700 34px "DM Sans", sans-serif'; ctx.fillText('BIBLIAVERSIONAI', 90, 120);
    let tam = 64; ctx.font = '700 ' + tam + 'px Fraunces, Georgia, serif';
    let lineas = envolver(ctx, '«' + texto + '»', 900);
    while (lineas.length * tam * 1.25 > 620 && tam > 34) { tam -= 4; ctx.font = '700 ' + tam + 'px Fraunces, Georgia, serif'; lineas = envolver(ctx, '«' + texto + '»', 900); }
    let y = 540 - (lineas.length * tam * 1.25) / 2 + tam;
    lineas.forEach((l) => { ctx.fillText(l, 90, y); y += tam * 1.25; });
    ctx.font = 'italic 500 40px Fraunces, Georgia, serif'; ctx.fillText(ref, 90, 980);
    imagenActual = { ref, texto };
    d.showModal();
  }
  document.addEventListener('click', (ev) => {
    const b = ev.target.closest('[data-compartir]');
    if (!b || !CAP) return;
    const v = +b.dataset.compartir;
    const tarjeta = b.closest('.tarjeta');
    let color = '#1F7A4D';
    if (tarjeta) color = getComputedStyle(tarjeta).getPropertyValue('--fondo').trim() || getComputedStyle(tarjeta).backgroundColor;
    if (tarjeta && tarjeta.classList.contains('t-escena')) color = getComputedStyle(tarjeta).getPropertyValue('--escena').trim();
    if (!/^#|^rgb/.test(color)) color = '#1F7A4D';
    if (tarjeta && tarjeta.classList.contains('t-amarilla')) color = '#F2C14E';
    dibujar(textoVerso(v), CAP.titulo + ':' + v, color);
  });
  function blobImagen() { return new Promise((res) => $('[data-lienzo]').toBlob(res, 'image/png')); }
  document.addEventListener('click', async (ev) => {
    if (ev.target.closest('[data-descargar]')) {
      const b = await blobImagen(); const a = document.createElement('a');
      a.href = URL.createObjectURL(b); a.download = 'bibliaversionai-' + (imagenActual?.ref || 'versiculo').replace(/[^\w]+/g, '-') + '.png'; a.click();
      setTimeout(() => URL.revokeObjectURL(a.href), 4000);
    }
    if (ev.target.closest('[data-compartir-nativo]')) {
      const b = await blobImagen();
      const f = new File([b], 'versiculo.png', { type: 'image/png' });
      const datos = { files: [f], title: imagenActual?.ref || 'BibliaversionAI', text: imagenActual ? '«' + imagenActual.texto + '» ' + imagenActual.ref : '' };
      if (navigator.canShare && navigator.canShare({ files: [f] })) { try { await navigator.share(datos); } catch (e) { /* cancelado */ } }
      else $('[data-descargar]').click();
    }
  });

  // ---------- Quiz ----------
  const quizEl = $('[data-quiz]');
  if (quizEl && CAP && CAP.quiz.length) {
    const k = 'quiz:' + CAP.libro + ':' + CAP.cap;
    const resp = local.get(k, {});
    function pintarQuiz() {
      quizEl.innerHTML = CAP.quiz.map((q, qi) => {
        const r = resp[qi];
        const ops = q.opciones.map((o, oi) => {
          let cls = '';
          if (r !== undefined && oi === q.correcta) cls = 'correcta'; else if (r === oi) cls = 'incorrecta';
          return '<button type="button" class="' + cls + '" data-q="' + qi + '" data-o="' + oi + '" aria-pressed="' + (r === oi) + '">' + esc(o) + '</button>';
        }).join('');
        const retro = r === undefined ? '' : (r === q.correcta ? '¡Correcto!' : 'Casi. La respuesta es: ' + q.opciones[q.correcta]);
        return '<div class="quiz-pregunta"><p>' + esc(q.pregunta) + '</p><div class="quiz-opciones">' + ops + '</div>' + (retro ? '<p class="quiz-retro">' + esc(retro) + '</p>' : '') + '</div>';
      }).join('');
      const n = Object.keys(resp).length;
      const bien = CAP.quiz.filter((q, i) => resp[i] === q.correcta).length;
      $('[data-quiz-puntaje]').textContent = n === CAP.quiz.length ? 'Acertaste ' + bien + ' de ' + n : 'Responde las ' + CAP.quiz.length + ' preguntas';
      return { n, bien };
    }
    quizEl.addEventListener('click', (ev) => {
      const b = ev.target.closest('button[data-q]');
      if (!b || resp[b.dataset.q] !== undefined) return;
      resp[b.dataset.q] = +b.dataset.o; local.set(k, resp);
      const { n, bien } = pintarQuiz();
      if (n === CAP.quiz.length && LOGUEADO) api('quiz.php', { method: 'POST', body: { libro: CAP.libro, capitulo: CAP.cap, respuestas: CAP.quiz.map((_, i) => resp[i]), puntaje: bien, total: n } });
    });
    pintarQuiz();
  }

  // ---------- Gracias (reto) ----------
  const gForm = $('[data-gracias]');
  if (gForm && CAP) {
    const k = 'gracias:' + CAP.libro + ':' + CAP.cap;
    const inputs = $$('input', gForm);
    const estado = $('[data-gracias-estado]', gForm);
    const llenar = (arr) => inputs.forEach((inp, i) => { if (arr[i]) inp.value = arr[i]; });
    llenar(local.get(k, []));
    if (LOGUEADO) api('gracias.php?libro=' + encodeURIComponent(CAP.libro) + '&capitulo=' + CAP.cap).then((r) => { if (r && r.ok && r.gracias.some(Boolean)) llenar(r.gracias); });
    let t = 0;
    gForm.addEventListener('submit', (ev) => ev.preventDefault());
    gForm.addEventListener('input', () => {
      const arr = inputs.map((i) => i.value.slice(0, 280));
      local.set(k, arr);
      clearTimeout(t);
      t = setTimeout(async () => {
        if (!LOGUEADO) { estado.textContent = 'Guardado en este dispositivo.'; return; }
        const r = await api('gracias.php', { method: 'POST', body: { libro: CAP.libro, capitulo: CAP.cap, gracias: arr } });
        estado.textContent = r && r.ok ? 'Guardado en tu cuenta. Solo tú lo ves.' : 'No se pudo guardar. Revisa tu conexión.';
      }, 700);
    });
  }

  // ---------- Comunidad: comentarios y notas privadas ----------
  const zonas = $$('[data-comunidad]');
  if (zonas.length && CAP) {
    const q = 'libro=' + encodeURIComponent(CAP.libro) + '&capitulo=' + CAP.cap;
    const etiquetas = { meayudo: 'Me ayudó', amen: 'Amén' };
    function htmlComentario(c, esResp) {
      if (c.mio) textos.set('c' + c.id, c.texto);
      const reac = Object.keys(etiquetas).map((t) => '<button type="button" data-reaccion="' + t + '" data-id="' + c.id + '" class="' + (c.mis_reacciones.includes(t) ? 'activa' : '') + '" aria-pressed="' + c.mis_reacciones.includes(t) + '">' + etiquetas[t] + (c.reacciones[t] ? ' · ' + c.reacciones[t] : '') + '</button>').join('');
      const acciones = LOGUEADO ? reac + (esResp ? '' : '<button type="button" data-responder="' + c.id + '">Responder</button>') + (c.mio ? '<button type="button" data-editar="c' + c.id + '">Editar</button>' : '<button type="button" data-reportar="' + c.id + '">Reportar</button>') : reac;
      return '<article class="comentario' + (esResp ? ' respuesta' : '') + '"><div class="comentario-cab"><span class="avatar-inicial" aria-hidden="true">' + inicial(c.autor) + '</span><div class="comentario-quien"><strong>' + esc(c.autor) + '</strong><span>' + (c.versiculo ? 'Versículo ' + c.versiculo + ' · ' : '') + esc(c.fecha) + (c.editado ? ' · editado' : '') + '</span></div></div>' +
        (c.estado === 'pendiente' ? '<span class="pendiente">En revisión: solo tú lo ves por ahora</span>' : '') +
        textoLargo(c.texto) + '<div class="comentario-acciones">' + acciones + '</div><div data-respuesta-de="' + c.id + '"></div></article>' +
        (c.respuestas || []).map((r) => htmlComentario(r, true)).join('');
    }
    const MAX_PALABRAS = 10000;
    const contarPalabras = (s) => (s.match(/[\p{L}\p{N}]+(?:['’-][\p{L}\p{N}]+)*/gu) || []).length;
    const normalizar = (s) => s.replace(/\r\n?|\u2028|\u2029/g, '\n').replace(/\u00A0/g, ' ');
    // Textos largos: se muestran con sus párrafos y, si son muy largos, recortados con "Leer todo"
    // Texto enriquecido sencillo y seguro: **negrita**, *cursiva*, # título, > cita, - lista, 1. lista
    function enLinea(t) {
      return esc(t)
        .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
        .replace(/(^|[^*\w])\*(?!\s)(.+?)\*(?!\w)/g, '$1<em>$2</em>')
        .replace(/(^|[^_\w])_(?!\s)(.+?)_(?!\w)/g, '$1<em>$2</em>')
        .replace(/\b((?:[1-3]\s)?[A-ZÁÉÍÓÚÑ][a-záéíóúñ]+(?:\s(?:de\s)?[A-ZÁÉÍÓÚÑ][a-záéíóúñ]+)?\s\d{1,3}:\d{1,3}(?:[-–]\d{1,3})?)\b/g, '<span class="rico-ref">$1</span>');
    }
    function formatoRico(t) {
      const bloques = normalizar(String(t || '')).trim().split(/\n\s*\n+/);
      return bloques.map((b) => {
        const lineas = b.split('\n');
        if (lineas.length === 1 && /^#{1,3}\s+/.test(b)) return '<h4>' + enLinea(b.replace(/^#{1,3}\s+/, '')) + '</h4>';
        if (lineas.every((l) => /^>\s?/.test(l))) return '<blockquote>' + lineas.map((l) => enLinea(l.replace(/^>\s?/, ''))).join('<br>') + '</blockquote>';
        if (lineas.every((l) => /^\s*[-•*]\s+/.test(l))) return '<ul>' + lineas.map((l) => '<li>' + enLinea(l.replace(/^\s*[-•*]\s+/, '')) + '</li>').join('') + '</ul>';
        if (lineas.every((l) => /^\s*\d+[.)]\s+/.test(l))) return '<ol>' + lineas.map((l) => '<li>' + enLinea(l.replace(/^\s*\d+[.)]\s+/, '')) + '</li>').join('') + '</ol>';
        return '<p>' + lineas.map(enLinea).join('<br>') + '</p>';
      }).join('');
    }
    function textoLargo(t) {
      const largo = String(t || '').length > 900;
      return '<div class="texto-rico' + (largo ? ' recortado' : '') + '">' + formatoRico(t) + '</div>' +
        (largo ? '<button type="button" class="boton-leer-todo" data-leer-todo>Leer todo</button>' : '');
    }
    const textos = new Map(); // texto original de lo mío, para poder editarlo
    const inicial = (n) => esc(String(n || '?').trim().charAt(0).toUpperCase() || '?');
    const fechaNota = (f) => { const d = new Date(String(f).replace(' ', 'T')); return isNaN(d) ? '' : d.toLocaleDateString('es', { day: 'numeric', month: 'short', year: d.getFullYear() !== new Date().getFullYear() ? 'numeric' : undefined }); };
    // Barra de formato: inserta marcas sencillas que luego se ven como texto enriquecido
    function aplicarFormato(ta, tipo) {
      const ini = ta.selectionStart, fin = ta.selectionEnd, v = ta.value, sel = v.slice(ini, fin);
      let nuevo;
      if (tipo === 'b' || tipo === 'i') {
        const m = tipo === 'b' ? '**' : '*';
        nuevo = m + (sel || (tipo === 'b' ? 'texto importante' : 'texto')) + m;
      } else {
        const pre = { h: '# ', q: '> ', l: '- ' }[tipo];
        const ini2 = v.lastIndexOf('\n', ini - 1) + 1;
        const bloque = v.slice(ini2, fin) || (tipo === 'h' ? 'Título' : '');
        nuevo = bloque.split('\n').map((l) => pre + l.replace(/^(#{1,3}|>|[-•*])\s?/, '')).join('\n');
        ta.setRangeText(nuevo, ini2, fin, 'end');
        ta.focus(); ta.dispatchEvent(new Event('input', { bubbles: true }));
        return;
      }
      ta.setRangeText(nuevo, ini, fin, 'select');
      ta.focus(); ta.dispatchEvent(new Event('input', { bubbles: true }));
    }
    const barraFormato = '<div class="barra-formato" role="toolbar" aria-label="Formato del texto">' +
      '<button type="button" data-formato="b" aria-label="Negrita"><b>B</b></button>' +
      '<button type="button" data-formato="i" aria-label="Cursiva"><i>I</i></button>' +
      '<button type="button" data-formato="h" aria-label="Título">Título</button>' +
      '<button type="button" data-formato="q" aria-label="Cita">“ Cita</button>' +
      '<button type="button" data-formato="l" aria-label="Lista">• Lista</button>' +
      '<button type="button" class="vista-previa-btn" data-vista-previa aria-pressed="false">Vista previa</button></div>';
    function ajustarAltura(ta) { ta.style.height = 'auto'; ta.style.height = Math.min(ta.scrollHeight + 4, window.innerHeight * 0.7) + 'px'; }
    function actualizarContador(ta) {
      const f = ta.closest('form'); const c = f && $('[data-contador]', f); if (!c) return;
      const n = contarPalabras(ta.value);
      c.textContent = n.toLocaleString('es') + ' / 10.000 palabras';
      c.classList.toggle('excedido', n > MAX_PALABRAS);
      const btn = f.querySelector('button.boton'); if (btn) btn.disabled = n > MAX_PALABRAS;
    }
    document.addEventListener('input', (ev) => {
      const ta = ev.target.closest && ev.target.closest('[data-comunidad] textarea.texto-largo');
      if (!ta) return;
      ajustarAltura(ta); actualizarContador(ta);
    });
    // Al pegar: conservar los saltos entre párrafos aunque vengan como \r, \u2029 o HTML
    document.addEventListener('paste', (ev) => {
      const ta = ev.target.closest && ev.target.closest('[data-comunidad] textarea.texto-largo');
      if (!ta || !ev.clipboardData) return;
      let txt = ev.clipboardData.getData('text/plain');
      const html = ev.clipboardData.getData('text/html');
      if (html && (!txt || !/\n/.test(txt))) {
        const d = document.createElement('div');
        d.innerHTML = html.replace(/<br\s*\/?>/gi, '\n').replace(/<\/(p|div|h[1-6]|li|blockquote)>/gi, '\n\n');
        txt = (d.textContent || '').replace(/\n{3,}/g, '\n\n').trim();
      }
      if (!txt) return;
      ev.preventDefault();
      txt = normalizar(txt);
      const ini = ta.selectionStart, fin = ta.selectionEnd;
      ta.setRangeText(txt, ini, fin, 'end');
      ta.dispatchEvent(new Event('input', { bubbles: true }));
    });
    function formEditar(clave) {
      return '<form class="formulario form-editar" data-form-editar="' + clave + '">' + barraFormato +
        '<textarea name="texto" class="texto-largo" rows="8" maxlength="90000" required aria-label="Editar texto">' + esc(textos.get(clave) || '') + '</textarea>' +
        '<div class="vista-previa texto-rico" data-vista hidden></div>' +
        '<p class="contador-palabras" data-contador aria-live="polite"></p>' +
        '<div class="form-editar-botones"><button class="boton boton-pequeno">Guardar cambios</button><button type="button" class="boton-cancelar" data-cancelar-edicion>Cancelar</button></div>' +
        '<p class="ayuda" data-form-estado style="margin:0"></p></form>';
    }
    function formulario() {
      if (!LOGUEADO) return '<div class="formulario"><p style="margin:0">Para comentar o guardar notas necesitas una cuenta. Leer siempre es libre.</p><a class="boton" href="' + BASE + '/entrar.php?volver=' + encodeURIComponent(location.pathname + location.search) + '">Entrar o crear cuenta</a></div>';
      return '<form class="formulario" data-form-comentario><label class="campo" for="texto-comunidad">Escribe aquí</label>' + barraFormato + '<textarea id="texto-comunidad" name="texto" class="texto-largo" rows="8" maxlength="90000" required placeholder="¿Qué te habló este capítulo? Puedes escribir o pegar un texto largo; se conservan los párrafos."></textarea><div class="vista-previa texto-rico" data-vista hidden></div>' +
        '<p class="contador-palabras" data-contador aria-live="polite">0 / 10.000 palabras</p>' +
        '<div class="selector-visibilidad" role="radiogroup" aria-label="¿Quién lo ve?"><label><input type="radio" name="vis" value="privada" checked> Solo para mí</label><label><input type="radio" name="vis" value="publica"> Compartir con la comunidad</label></div>' +
        '<label class="campo">Versículo (opcional)<input type="number" name="versiculo" min="1" max="200" inputmode="numeric"></label>' +
        '<button class="boton">Guardar</button><p class="ayuda" data-form-estado style="margin:0">Los comentarios públicos se revisan para cuidar a la comunidad.</p></form>';
    }
    async function cargar() {
      const r = await api('comentarios.php?' + q);
      const notas = LOGUEADO ? await api('notas.php?' + q) : null;
      zonas.forEach((z) => {
        const cont = $('[data-comentarios]', z);
        let h = formulario();
        if (notas && notas.ok && notas.notas.length) {
          h += '<h3 class="comunidad-subtitulo">Mis notas privadas</h3><div class="notas-ricas">' + notas.notas.map((n) => { textos.set('n' + n.id, n.texto); return '<article class="nota-rica"><div class="nota-cab"><span class="nota-candado" aria-hidden="true">🔒</span><span>Solo tú · ' + (n.versiculo ? 'Versículo ' + n.versiculo + ' · ' : '') + fechaNota(n.creado) + (n.actualizado && n.actualizado !== n.creado ? ' · editada' : '') + '</span></div>' + textoLargo(n.texto) + '<div class="comentario-acciones"><button type="button" data-editar="n' + n.id + '">Editar</button><button type="button" data-borrar-nota="' + n.id + '">Borrar</button></div></article>'; }).join('') + '</div>';
        }
        h += '<h3 class="comunidad-subtitulo">Comunidad</h3>';
        if (!r || !r.ok) h += '<p class="aviso aviso-error">No se pudieron cargar los comentarios.</p>';
        else if (!r.comentarios.length) h += '<p class="ayuda">Aún no hay comentarios. ¡Sé el primero!</p>';
        else h += '<div class="comentarios">' + r.comentarios.map((c) => htmlComentario(c, false)).join('') + '</div>';
        cont.innerHTML = h;
      });
    }
    document.addEventListener('submit', async (ev) => {
      const fe = ev.target.closest('[data-form-editar]');
      if (fe) {
        ev.preventDefault();
        const clave = fe.dataset.formEditar; const id = +clave.slice(1);
        const texto = normalizar(String($('textarea', fe).value || '')).trim();
        const est = $('[data-form-estado]', fe); const btn = fe.querySelector('button.boton');
        if (!texto) { est.textContent = 'El texto está vacío.'; return; }
        btn.disabled = true; btn.textContent = 'Guardando…';
        const r = clave[0] === 'n'
          ? await api('notas.php', { method: 'POST', body: { accion: 'editar', id, texto } })
          : await api('comentarios.php', { method: 'POST', body: { accion: 'editar', id, texto } });
        if (r && r.ok) { await cargar(); }
        else { est.textContent = (r && r.error) || 'No se pudo guardar.'; est.classList.add('aviso', 'aviso-error'); btn.disabled = false; btn.textContent = 'Guardar cambios'; }
        return;
      }
      const f = ev.target.closest('[data-form-comentario]');
      if (!f) return;
      ev.preventDefault();
      const fd = new FormData(f); const est = $('[data-form-estado]', f);
      const datos = { libro: CAP.libro, capitulo: CAP.cap, texto: normalizar(String(fd.get('texto') || '')), versiculo: fd.get('versiculo') ? +fd.get('versiculo') : null, padre_id: f.dataset.padre ? +f.dataset.padre : null };
      const ruta = fd.get('vis') === 'publica' || f.dataset.padre ? 'comentarios.php' : 'notas.php';
      f.querySelector('button.boton').disabled = true;
      const r = await api(ruta, { method: 'POST', body: datos });
      if (r && r.ok) { await cargar(); }
      else { est.textContent = (r && r.error) || 'No se pudo guardar.'; est.classList.add('aviso', 'aviso-error'); f.querySelector('button.boton').disabled = false; }
    });
    document.addEventListener('click', async (ev) => {
      const bf = ev.target.closest('[data-formato]');
      if (bf && bf.closest('[data-comunidad]')) { const ta = $('textarea', bf.closest('form')); if (ta && !ta.hidden) aplicarFormato(ta, bf.dataset.formato); return; }
      const vp = ev.target.closest('[data-vista-previa]');
      if (vp && vp.closest('[data-comunidad]')) {
        const fm = vp.closest('form'); const ta = $('textarea', fm); const pv = $('[data-vista]', fm);
        const ver = vp.getAttribute('aria-pressed') !== 'true';
        vp.setAttribute('aria-pressed', String(ver)); vp.textContent = ver ? 'Seguir escribiendo' : 'Vista previa';
        pv.innerHTML = ta.value.trim() ? formatoRico(ta.value) : '<p class="ayuda">Aún no has escrito nada.</p>';
        pv.hidden = !ver; ta.hidden = ver;
        $$('[data-formato]', fm).forEach((x) => { x.disabled = ver; });
        if (!ver) ta.focus();
        return;
      }
      const be = ev.target.closest('[data-editar]');
      if (be && be.closest('[data-comunidad]')) {
        const art = be.closest('article'); if (!art || art.querySelector(':scope > [data-form-editar]')) return;
        const tx = art.querySelector(':scope > .texto-rico'); const lt0 = art.querySelector(':scope > [data-leer-todo]'); const acc = art.querySelector(':scope > .comentario-acciones');
        [tx, lt0, acc].forEach((x) => { if (x) x.hidden = true; });
        (acc || tx).insertAdjacentHTML('afterend', formEditar(be.dataset.editar));
        const ta = $('textarea', art.querySelector('[data-form-editar]'));
        ta.dispatchEvent(new Event('input', { bubbles: true }));
        ta.focus(); ta.setSelectionRange(ta.value.length, ta.value.length);
        return;
      }
      const bc = ev.target.closest('[data-cancelar-edicion]');
      if (bc) {
        const fe = bc.closest('[data-form-editar]'); const art = fe.closest('article');
        const dirty = $('textarea', fe).value !== (textos.get(fe.dataset.formEditar) || '');
        if (dirty && !confirm('¿Descartar los cambios?')) return;
        fe.remove();
        art.querySelectorAll(':scope > .texto-rico, :scope > [data-leer-todo], :scope > .comentario-acciones').forEach((x) => { x.hidden = false; });
        return;
      }
      const lt = ev.target.closest('[data-leer-todo]');
      if (lt && lt.closest('[data-comunidad]')) {
        const tx = lt.previousElementSibling; const abierto = tx.classList.toggle('recortado');
        lt.textContent = abierto ? 'Leer todo' : 'Mostrar menos';
        return;
      }
      const b = ev.target.closest('[data-reaccion],[data-reportar],[data-responder],[data-borrar-nota]');
      if (!b || !b.closest('[data-comunidad]')) return;
      if (b.dataset.reaccion) { if (!LOGUEADO) { location.href = BASE + '/entrar.php'; return; } await api('reacciones.php', { method: 'POST', body: { comentario_id: +b.dataset.id, tipo: b.dataset.reaccion } }); cargar(); }
      else if (b.dataset.reportar) {
        if (!confirm('¿Reportar este comentario para que un moderador lo revise?')) return;
        const r = await api('reportes.php', { method: 'POST', body: { comentario_id: +b.dataset.reportar, motivo: 'inapropiado' } });
        b.textContent = r && r.ok ? 'Reportado' : 'Error'; b.disabled = true;
      } else if (b.dataset.responder) {
        const z = $('[data-respuesta-de="' + b.dataset.responder + '"]', b.closest('[data-comunidad]'));
        if (z.innerHTML) { z.innerHTML = ''; return; }
        z.innerHTML = '<form class="formulario" data-form-comentario data-padre="' + b.dataset.responder + '" style="margin-top:8px"><label class="campo">Tu respuesta<textarea name="texto" class="texto-largo" rows="4" maxlength="90000" required></textarea></label><p class="contador-palabras" data-contador aria-live="polite">0 / 10.000 palabras</p><button class="boton boton-pequeno">Responder</button><p class="ayuda" data-form-estado style="margin:0"></p></form>';
      } else if (b.dataset.borrarNota) {
        if (!confirm('¿Borrar esta nota? No se puede deshacer.')) return;
        await api('notas.php', { method: 'POST', body: { accion: 'borrar', id: +b.dataset.borrarNota } });
        cargar();
      }
    });
    cargar();
  }

  // ---------- Mis versículos: resaltar y anotar ----------
  const dlgV = $('#dlg-verso');
  if (dlgV && CAP) {
    let resaltados = {}; let notasV = {}; let vSel = null;
    const refTxt = (v) => (LIBROS[CAP.libro] || CAP.libro) + ' ' + CAP.cap + ':' + v;
    function pintarVersos() {
      $$('.vs[data-vs]').forEach((s) => {
        const v = +s.dataset.vs; const c = resaltados[v];
        s.classList.remove('res-amarillo', 'res-verde', 'res-azul', 'res-rosa', 'res-morado', 'res-naranja');
        if (c) s.classList.add('res-' + c);
        s.classList.toggle('con-nota', !!(notasV[v] && notasV[v].length));
      });
    }
    async function cargarMios() {
      if (!LOGUEADO) return;
      const r = await api('resaltados.php?libro=' + encodeURIComponent(CAP.libro) + '&capitulo=' + CAP.cap);
      if (!r || !r.ok) return;
      resaltados = {}; notasV = {};
      r.resaltados.forEach((x) => { resaltados[x.versiculo] = x.color; });
      r.notas.forEach((n) => { (notasV[n.versiculo] = notasV[n.versiculo] || []).push(n); });
      pintarVersos();
    }
    function pintarHoja() {
      const v = vSel;
      $('[data-verso-ref]', dlgV).textContent = refTxt(v);
      $('[data-verso-texto]', dlgV).textContent = textoVerso(v);
      const ex = ((CAP && CAP.explicaciones) || {})[v]; const zx = $('[data-verso-explica]', dlgV);
      if (zx) { zx.hidden = !ex; if (ex) { $('[data-verso-explica-ref]', zx).textContent = ex.ref; $('[data-verso-explica-texto]', zx).innerHTML = ex.html; if (window.bvEnlazarCitas) window.bvEnlazarCitas($('[data-verso-explica-texto]', zx)); } }
      $('[data-verso-cuenta]', dlgV).hidden = !LOGUEADO;
      $('[data-verso-invitado]', dlgV).hidden = LOGUEADO;
      $('[data-verso-entrar]', dlgV).href = BASE + '/entrar.php?volver=' + encodeURIComponent(location.pathname + location.search + '#v' + v);
      $$('.color-res', dlgV).forEach((b) => b.setAttribute('aria-pressed', String((resaltados[v] || '') === b.dataset.color && !!b.dataset.color)));
      const lista = $('[data-verso-notas]', dlgV); const ns = notasV[v] || [];
      lista.innerHTML = ns.map((n) => '<li data-nota-id="' + n.id + '"><p class="nota-txt">' + esc(n.texto).replace(/\n/g, '<br>') + '</p><div class="nota-acc"><small>' + esc(n.fecha) + '</small><button type="button" data-nota-editar="' + n.id + '">Editar</button><button type="button" data-nota-borrar="' + n.id + '">Borrar</button></div></li>').join('');
      lista.hidden = !ns.length;
      const f = $('[data-verso-form]', dlgV); f.reset(); delete f.dataset.editando;
      $('button.boton', f).textContent = 'Guardar nota'; $('[data-verso-estado]', f).textContent = 'Tus resaltados y notas solo los ves tú.';
      $('.check-compartir', f).hidden = false;
      $('[data-verso-original]', dlgV).hidden = typeof window.bvAbrirOriginal !== 'function';
    }
    const versosCap = [...new Set($$('.vs[data-vs]').map((s) => +s.dataset.vs))].sort((a, b) => a - b);
    dlgV.classList.add('hoja-expandible');
    function abrirVerso(v) {
      vSel = v; pintarHoja();
      $$('.vs.sel').forEach((s) => s.classList.remove('sel'));
      $$('.vs[data-vs="' + v + '"]').forEach((s) => s.classList.add('sel'));
      const i = versosCap.indexOf(v);
      $('[data-verso-ant]', dlgV).disabled = i <= 0;
      $('[data-verso-sig]', dlgV).disabled = i < 0 || i >= versosCap.length - 1;
      if (!dlgV.open) {
        dlgV.classList.remove('expandida');
        if (alLado()) { document.body.classList.add('con-panel-verso'); dlgV.show(); }
        else dlgV.showModal();
      }
      dlgV.scrollTop = 0;
      if (alLado()) { requestAnimationFrame(() => requestAnimationFrame(() => mostrarVersoEnTexto(v))); setTimeout(() => { if (vSel === v) mostrarVersoEnTexto(v); }, 300); }
    }
    // Computador: el panel se abre al lado y el texto se corre a la izquierda, sin taparse
    function alLado() { return window.matchMedia('(min-width: 700px)').matches; }
    function mostrarVersoEnTexto(v) {
      const s = $('.vs[data-vs="' + v + '"]'); if (!s) return;
      const t = s.closest('.tarjeta'); const pista = t && t.closest('[data-pista]');
      if (pista && window.bvIrATarjeta) window.bvIrATarjeta(t);
      s.scrollIntoView({ block: 'center', inline: 'nearest', behavior: 'auto' });
    }
    document.addEventListener('keydown', (ev) => { if (ev.key === 'Escape' && dlgV.open && !dlgV.matches(':modal')) dlgV.close(); });
    function moverVerso(paso) {
      const i = versosCap.indexOf(vSel); const v = versosCap[i + paso];
      if (v == null) return;
      abrirVerso(v);
    }
    dlgV.addEventListener('click', (ev) => {
      if (ev.target.closest('[data-verso-ant]')) moverVerso(-1);
      else if (ev.target.closest('[data-verso-sig]')) moverVerso(1);
    });
    dlgV.addEventListener('keydown', (ev) => {
      if (ev.target.closest('input, textarea, select')) return;
      if (ev.key === 'ArrowLeft') { ev.preventDefault(); moverVerso(-1); }
      if (ev.key === 'ArrowRight') { ev.preventDefault(); moverVerso(1); }
    });
    // En el celular: deslizar a los lados sobre el versículo o la explicación cambia de versículo
    let sx = null, sy = 0;
    dlgV.addEventListener('touchstart', (ev) => {
      const zona = ev.target.closest('.verso-cita, .verso-explica');
      if (!zona || ev.touches.length !== 1) { sx = null; return; }
      sx = ev.touches[0].clientX; sy = ev.touches[0].clientY;
    }, { passive: true });
    dlgV.addEventListener('touchend', (ev) => {
      if (sx === null) return;
      const t = ev.changedTouches[0]; const dx = t.clientX - sx; const dyy = t.clientY - sy; sx = null;
      if (Math.abs(dx) > 70 && Math.abs(dx) > Math.abs(dyy) * 2) {
        const sel = window.getSelection && String(window.getSelection()); if (sel && sel.length > 2) return;
        moverVerso(dx < 0 ? 1 : -1);
      }
    });
    dlgV.addEventListener('close', () => {
      const v = vSel;
      $$('.vs.sel').forEach((s) => s.classList.remove('sel'));
      if (document.body.classList.contains('con-panel-verso')) {
        document.body.classList.remove('con-panel-verso');
        const alinear = () => { const s = $('.vs[data-vs="' + v + '"]'); const t = s && s.closest('.tarjeta'); if (t && window.bvIrATarjeta) window.bvIrATarjeta(t); };
        requestAnimationFrame(() => requestAnimationFrame(alinear));
      }
    });
    $$('.vs[data-vs]').forEach((s) => { s.tabIndex = 0; s.setAttribute('role', 'button'); s.setAttribute('aria-label', 'Versículo ' + s.dataset.vs + ': resaltar o anotar'); });
    document.addEventListener('click', (ev) => {
      if (ev.target.closest('.palabra, sup.v, a, button, .vi-pal')) return;
      const s = ev.target.closest('.vs[data-vs]'); if (!s) return;
      const sel = window.getSelection && String(window.getSelection()); if (sel && sel.length > 2) return;
      abrirVerso(+s.dataset.vs);
    });
    document.addEventListener('keydown', (ev) => {
      if ((ev.key === 'Enter' || ev.key === ' ') && ev.target.matches && ev.target.matches('.vs[data-vs]')) { ev.preventDefault(); abrirVerso(+ev.target.dataset.vs); }
    });
    dlgV.addEventListener('click', async (ev) => {
      const c = ev.target.closest('.color-res');
      if (c) {
        const color = c.dataset.color; const antes = resaltados[vSel];
        if (color) resaltados[vSel] = color; else delete resaltados[vSel];
        pintarVersos(); pintarHoja();
        const r = await api('resaltados.php', { method: 'POST', body: { libro: CAP.libro, capitulo: CAP.cap, versiculos: [vSel], color } });
        if (!r || !r.ok) { if (antes) resaltados[vSel] = antes; else delete resaltados[vSel]; pintarVersos(); pintarHoja(); $('[data-verso-estado]', dlgV).textContent = (r && r.error) || 'No se pudo guardar el resaltado.'; }
        return;
      }
      if (ev.target.closest('[data-verso-original]')) { const v = vSel; dlgV.close(); window.bvAbrirOriginal && window.bvAbrirOriginal(v); return; }
      if (ev.target.closest('[data-verso-compartir]')) { const v = vSel; dlgV.close(); const b = document.createElement('button'); b.dataset.compartir = v; b.hidden = true; document.body.appendChild(b); b.click(); b.remove(); return; }
      const ed = ev.target.closest('[data-nota-editar]');
      if (ed) {
        const n = (notasV[vSel] || []).find((x) => x.id === +ed.dataset.notaEditar); if (!n) return;
        const f = $('[data-verso-form]', dlgV); f.texto.value = n.texto; f.dataset.editando = n.id;
        $('button.boton', f).textContent = 'Guardar cambios'; $('.check-compartir', f).hidden = true; f.texto.focus();
        return;
      }
      const bo = ev.target.closest('[data-nota-borrar]');
      if (bo) {
        if (!confirm('¿Borrar esta nota? No se puede deshacer.')) return;
        const r = await api('notas.php', { method: 'POST', body: { accion: 'borrar', id: +bo.dataset.notaBorrar } });
        if (r && r.ok) { await cargarMios(); pintarHoja(); }
      }
    });
    $('[data-verso-form]', dlgV).addEventListener('submit', async (ev) => {
      ev.preventDefault();
      const f = ev.currentTarget; const est = $('[data-verso-estado]', f); const btn = $('button.boton', f);
      const texto = f.texto.value.trim(); if (!texto) return;
      btn.disabled = true; est.textContent = 'Guardando…';
      let r;
      if (f.dataset.editando) r = await api('notas.php', { method: 'POST', body: { accion: 'editar', id: +f.dataset.editando, texto } });
      else {
        r = await api('notas.php', { method: 'POST', body: { libro: CAP.libro, capitulo: CAP.cap, versiculo: vSel, texto } });
        if (r && r.ok && f.publica.checked) {
          const c = await api('comentarios.php', { method: 'POST', body: { libro: CAP.libro, capitulo: CAP.cap, versiculo: vSel, texto } });
          if (!c || !c.ok) { btn.disabled = false; await cargarMios(); pintarHoja(); $('[data-verso-estado]', dlgV).textContent = 'Tu nota quedó guardada, pero no se pudo compartir: ' + ((c && c.error) || 'inténtalo de nuevo.'); return; }
        }
      }
      btn.disabled = false;
      if (r && r.ok) {
        const compartida = !f.dataset.editando && f.publica.checked;
        await cargarMios(); pintarHoja();
        $('[data-verso-estado]', dlgV).textContent = compartida ? 'Guardada. También la enviamos a la comunidad para revisión.' : 'Guardada en tu cuenta.';
      } else est.textContent = (r && r.error) || 'No se pudo guardar.';
    });
    cargarMios().then(() => {
      const m = /^#v(\d+)$/.exec(location.hash);
      const s = m && $('.vs[data-vs="' + m[1] + '"]');
      if (s) { s.scrollIntoView({ block: 'center' }); s.classList.add('destello'); setTimeout(() => s.classList.remove('destello'), 2200); }
    });
  }

  // ---------- Narración: reproductor del capítulo ----------
  const AUD = window.BV_AUDIO || null;
  if (AUD && CAP) {
    const barra = document.createElement('div');
    barra.className = 'reproductor'; barra.hidden = true;
    barra.innerHTML = '<button type="button" class="rep-btn" data-rep-ant aria-label="Versículo anterior">⏮</button>' +
      '<button type="button" class="rep-btn rep-play" data-rep-play aria-label="Reproducir">▶</button>' +
      '<button type="button" class="rep-btn" data-rep-sig aria-label="Versículo siguiente">⏭</button>' +
      '<div class="rep-info"><span class="rep-titulo">' + esc(CAP.titulo) + '</span><span class="rep-tiempo" data-rep-tiempo>0:00</span>' +
      '<input type="range" min="0" max="100" step="0.1" value="0" data-rep-pos aria-label="Posición"></div>' +
      '<button type="button" class="rep-btn rep-vel" data-rep-vel aria-label="Velocidad">1×</button>' +
      '<button type="button" class="rep-btn" data-rep-cerrar aria-label="Cerrar reproductor">✕</button>';
    document.body.appendChild(barra);
    const audio = new Audio(); audio.preload = 'none'; audio.src = AUD.src;
    const T = Object.entries(AUD.tiempos || {}).map(([v, s]) => [+v, +s]).sort((a, b) => a[1] - b[1]);
    const vels = [1, 1.25, 1.5, 0.75]; let iv = 0; let vSonando = null;
    const fmt = (s) => { s = Math.max(0, Math.floor(s || 0)); return Math.floor(s / 60) + ':' + String(s % 60).padStart(2, '0'); };
    const versoEn = (t) => { let v = null; for (const [n, s] of T) { if (s <= t + 0.05) v = n; else break; } return v; };
    function marcar(v) {
      if (v === vSonando) return; vSonando = v;
      $$('.vs.sonando').forEach((x) => x.classList.remove('sonando'));
      if (v === null) return;
      const els = $$('.vs[data-vs="' + v + '"]');
      els.forEach((x) => x.classList.add('sonando'));
      const el = els[0]; if (!el) return;
      const tarjeta = el.closest('.tarjeta');
      if (tarjeta && tarjeta.parentElement) { const pista = tarjeta.parentElement; if (Math.abs(pista.scrollLeft - tarjeta.offsetLeft) > 4) pista.scrollTo({ left: tarjeta.offsetLeft, behavior: animado() ? 'smooth' : 'auto' }); }
      const r = el.getBoundingClientRect();
      if (r.top < 90 || r.bottom > innerHeight - 110) el.scrollIntoView({ block: 'center', behavior: animado() ? 'smooth' : 'auto' });
    }
    function abrir() { barra.hidden = false; body.classList.add('con-reproductor'); }
    function alternar() { abrir(); if (audio.paused) audio.play().catch(() => {}); else audio.pause(); }
    $$('[data-escuchar]').forEach((b) => b.addEventListener('click', alternar));
    $('[data-rep-play]', barra).addEventListener('click', alternar);
    $('[data-rep-cerrar]', barra).addEventListener('click', () => { audio.pause(); barra.hidden = true; body.classList.remove('con-reproductor'); marcar(null); });
    $('[data-rep-vel]', barra).addEventListener('click', (ev) => { iv = (iv + 1) % vels.length; audio.playbackRate = vels[iv]; ev.currentTarget.textContent = vels[iv] + '×'; });
    function saltar(d) {
      if (!T.length) { audio.currentTime = Math.max(0, audio.currentTime + d * 10); return; }
      const i = T.findIndex(([n]) => n === versoEn(audio.currentTime));
      const j = Math.min(T.length - 1, Math.max(0, (i < 0 ? 0 : i) + d));
      audio.currentTime = T[j][1] + 0.01;
    }
    $('[data-rep-ant]', barra).addEventListener('click', () => saltar(-1));
    $('[data-rep-sig]', barra).addEventListener('click', () => saltar(1));
    const pos = $('[data-rep-pos]', barra);
    pos.addEventListener('input', () => { if (audio.duration) audio.currentTime = pos.value / 100 * audio.duration; });
    audio.addEventListener('timeupdate', () => {
      if (audio.duration) pos.value = audio.currentTime / audio.duration * 100;
      $('[data-rep-tiempo]', barra).textContent = fmt(audio.currentTime) + ' / ' + fmt(audio.duration);
      if (T.length) marcar(versoEn(audio.currentTime));
    });
    const icono = () => { const p = audio.paused; $('[data-rep-play]', barra).textContent = p ? '▶' : '❚❚'; $('[data-rep-play]', barra).setAttribute('aria-label', p ? 'Reproducir' : 'Pausar'); $$('[data-escuchar]').forEach((b) => b.classList.toggle('activo', !p)); };
    audio.addEventListener('play', icono); audio.addEventListener('pause', icono);
    audio.addEventListener('ended', () => { marcar(null); if (CAP.siguiente) $('[data-rep-tiempo]', barra).textContent = 'Terminó · sigue el próximo capítulo'; });
    // Tocar un versículo mientras suena: salta a ese versículo
    document.addEventListener('click', (ev) => {
      if (barra.hidden || audio.paused || !T.length) return;
      const s = ev.target.closest('.vs[data-vs]'); if (!s) return;
      const t = T.find(([n]) => n === +s.dataset.vs); if (t) { audio.currentTime = t[1] + 0.01; ev.stopImmediatePropagation(); }
    }, true);
    if ('mediaSession' in navigator) {
      navigator.mediaSession.metadata = new MediaMetadata({ title: CAP.titulo, artist: 'BibliaversionAI', album: CAP.etapa });
      navigator.mediaSession.setActionHandler('play', () => audio.play());
      navigator.mediaSession.setActionHandler('pause', () => audio.pause());
      navigator.mediaSession.setActionHandler('previoustrack', () => saltar(-1));
      navigator.mediaSession.setActionHandler('nexttrack', () => saltar(1));
    }
  }

  // ---------- Modo narrador: subir y sincronizar ----------
  const NAR = window.BV_NARRAR || null;
  if (NAR) {
    const g = $('[data-guion]');
    let tam = local.get('guionTam', 24);
    const aplicarTam = () => { g.style.fontSize = tam + 'px'; };
    aplicarTam();
    $$('[data-guion-tam]').forEach((b) => b.addEventListener('click', () => { tam = Math.min(44, Math.max(16, tam + 2 * +b.dataset.guionTam)); local.set('guionTam', tam); aplicarTam(); }));
    const bc = $('[data-guion-completa]');
    bc && bc.addEventListener('click', () => { const el = $('#guion'); (el.requestFullscreen ? el.requestFullscreen() : Promise.reject()).catch(() => el.scrollIntoView()); });
    // Subida con barra de progreso
    const fs = $('[data-narrar-subir]');
    fs && fs.addEventListener('submit', (ev) => {
      ev.preventDefault();
      const fd = new FormData(fs); fd.append('libro', NAR.libro); fd.append('capitulo', NAR.cap); fd.append('csrf', CSRF);
      const est = $('[data-subir-estado]', fs); const pr = $('[data-progreso]', fs); const btn = $('button', fs);
      const x = new XMLHttpRequest();
      x.open('POST', BASE + '/api/narracion.php'); x.setRequestHeader('X-CSRF-Token', CSRF);
      x.upload.onprogress = (e) => { if (e.lengthComputable) { pr.hidden = false; pr.value = e.loaded / e.total * 100; est.textContent = 'Subiendo… ' + Math.round(pr.value) + '%'; } };
      x.onload = () => { btn.disabled = false; let r = null; try { r = JSON.parse(x.responseText); } catch (e) { /* respuesta no JSON */ }
        if (r && r.ok) { est.textContent = '✅ Narración subida. Ahora sincroniza los versículos.'; setTimeout(() => location.reload(), 900); }
        else est.textContent = (r && r.error) || 'No se pudo subir (el archivo puede ser muy grande para el servidor).'; };
      x.onerror = () => { btn.disabled = false; est.textContent = 'Error de conexión al subir.'; };
      btn.disabled = true; x.send(fd);
    });
    // Sincronización
    const zona = $('[data-sincronizar]');
    if (zona && !zona.hidden) {
      const audio = $('[data-sinc-audio]', zona); const lista = $('[data-sinc-lista]', zona);
      const tiempos = {}; Object.entries(NAR.tiempos || {}).forEach(([v, s]) => { tiempos[v] = +s; });
      const orden = NAR.versos;
      const fmt = (s) => s === undefined ? '—' : Math.floor(s / 60) + ':' + (s % 60).toFixed(1).padStart(4, '0');
      const siguiente = () => orden.find((v) => tiempos[v] === undefined);
      function pintar() {
        lista.innerHTML = orden.map((v) => '<li><button type="button" data-sinc-v="' + v + '"><b>' + v + '</b><span>' + fmt(tiempos[v]) + '</span></button></li>').join('');
        const s = siguiente(); $('[data-sinc-sig]', zona).textContent = s ?? '✓ todos marcados';
        $('[data-sinc-marcar]', zona).disabled = s === undefined;
      }
      const pila = [];
      function marcarVerso() { const v = siguiente(); if (v === undefined) return; tiempos[v] = Math.max(0, audio.currentTime - 0.15); pila.push(v); pintar(); $$('.guion-verso.actual').forEach((x) => x.classList.remove('actual')); const p = $('.guion-verso[data-v="' + v + '"]'); p && p.classList.add('actual'); }
      $('[data-sinc-marcar]', zona).addEventListener('click', marcarVerso);
      document.addEventListener('keydown', (ev) => { if (ev.code === 'Space' && !ev.target.closest('input, textarea, select, button, audio')) { ev.preventDefault(); marcarVerso(); } });
      $('[data-sinc-deshacer]', zona).addEventListener('click', () => { const v = pila.pop() ?? [...orden].reverse().find((x) => tiempos[x] !== undefined); if (v !== undefined) { delete tiempos[v]; pintar(); } });
      lista.addEventListener('click', (ev) => { const b = ev.target.closest('[data-sinc-v]'); if (!b) return; const v = +b.dataset.sincV;
        if (audio.paused) { tiempos[v] = audio.currentTime; pintar(); } else if (tiempos[v] !== undefined) audio.currentTime = tiempos[v]; });
      $('[data-sinc-guardar]', zona).addEventListener('click', async () => {
        const est = $('[data-sinc-estado]', zona);
        const r = await api('narracion.php', { method: 'POST', body: { accion: 'tiempos', libro: NAR.libro, capitulo: NAR.cap, versos: tiempos } });
        est.textContent = r && r.ok ? '✅ Guardado: ' + r.n + ' versículos sincronizados.' : (r && r.error) || 'No se pudo guardar.';
      });
      pintar();
    }
  }

  // ---------- Carrusel de etapas (inicio) ----------
  const marco = $('[data-carrusel]');
  if (marco) {
    const pista = $('.etapas-carrusel', marco);
    const btnPrev = $('[data-carrusel-prev]'), btnNext = $('[data-carrusel-next]');
    const barra = $('[data-carrusel-barra]');
    const paso = () => { const t = $('.etapa-tarjeta', pista); return t ? (t.offsetWidth + 12) * Math.max(1, Math.floor(pista.clientWidth / (t.offsetWidth + 12)) - 1) : 300; };
    function actualizar() {
      const max = pista.scrollWidth - pista.clientWidth;
      const x = pista.scrollLeft;
      btnPrev && (btnPrev.disabled = x <= 4);
      btnNext && (btnNext.disabled = x >= max - 4);
      marco.classList.toggle('hay-antes', x > 4);
      marco.classList.toggle('hay-despues', x < max - 4);
      if (barra) {
        const vis = pista.clientWidth / pista.scrollWidth;
        barra.style.width = (vis * 100) + '%';
        barra.style.transform = 'translateX(' + (max > 0 ? (x / max) * ((1 - vis) / vis) * 100 : 0) + '%)';
        barra.parentElement.style.visibility = max > 4 ? 'visible' : 'hidden';
      }
    }
    const mover = (dir) => pista.scrollBy({ left: dir * paso(), behavior: animado() ? 'smooth' : 'auto' });
    btnPrev && btnPrev.addEventListener('click', () => mover(-1));
    btnNext && btnNext.addEventListener('click', () => mover(1));
    pista.addEventListener('scroll', () => requestAnimationFrame(actualizar), { passive: true });
    window.addEventListener('resize', actualizar);
    pista.addEventListener('keydown', (ev) => {
      if (ev.key === 'ArrowRight') { ev.preventDefault(); mover(1); }
      if (ev.key === 'ArrowLeft') { ev.preventDefault(); mover(-1); }
    });
    // Arrastrar con el mouse en computador
    let inicioX = 0, inicioScroll = 0, arrastrando = false, movido = false;
    pista.addEventListener('pointerdown', (ev) => {
      if (ev.pointerType !== 'mouse' || ev.button !== 0) return;
      arrastrando = true; movido = false; inicioX = ev.clientX; inicioScroll = pista.scrollLeft;
    });
    window.addEventListener('pointermove', (ev) => {
      if (!arrastrando) return;
      const dx = ev.clientX - inicioX;
      if (Math.abs(dx) > 5) { movido = true; pista.classList.add('arrastrando'); }
      if (movido) pista.scrollLeft = inicioScroll - dx;
    });
    window.addEventListener('pointerup', () => {
      if (!arrastrando) return;
      arrastrando = false;
      if (movido) {
        pista.classList.remove('arrastrando');
        // Ajusta a la tarjeta más cercana
        const t = $('.etapa-tarjeta', pista); const w = t ? t.offsetWidth + 12 : 1;
        pista.scrollTo({ left: Math.round(pista.scrollLeft / w) * w, behavior: animado() ? 'smooth' : 'auto' });
      }
    });
    pista.addEventListener('click', (ev) => { if (movido) { ev.preventDefault(); movido = false; } }, true);
    pista.addEventListener('dragstart', (ev) => ev.preventDefault());
    actualizar();
  }

  // ---------- Texto original (hebreo / griego) palabra por palabra ----------
  const nodoOrig = document.getElementById('bv-original');
  const META = nodoOrig ? JSON.parse(nodoOrig.textContent) : null;
  if (META) {
    let ORIG = null; let cargando = null;
    function cargarOrig() {
      if (ORIG) return Promise.resolve(ORIG);
      if (!cargando) cargando = fetch(META.src, { credentials: 'same-origin' }).then((r) => r.json()).then((d) => { ORIG = d; versos = Object.keys(d.versos).map(Number).sort((a, b) => a - b); return d; });
      return cargando;
    }
    const dlg = document.getElementById('dlg-original');
    const esc = (t) => String(t ?? '').replace(/[&<>"]/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));
    let versos = [];
    const griego = META.idioma === 'griego';
    const idioma = griego ? 'Griego' : 'Hebreo';
    const LANG = griego ? 'el' : 'he'; const DIR = griego ? 'ltr' : 'rtl';
    $('[data-orig-palabras]', dlg).dir = DIR; $('[data-orig-palabras]', dlg).lang = LANG;
    $('[data-orig-ayuda]', dlg).textContent = griego ? 'Se lee de izquierda a derecha → Toca una palabra para ver qué significa.' : 'Se lee de derecha a izquierda ← Toca una palabra para ver qué significa.';
    $('[data-fuente-griego]', dlg).hidden = !griego; $('[data-fuente-hebreo]', dlg).hidden = griego;
    const testamento = META.idioma === 'griego' ? 'el Nuevo Testamento' : 'el Antiguo Testamento';
    let vActual = 1;
    function nombreCap(k) { const [l, c] = k.split(':'); return (LIBROS[l] || l) + ' ' + c; }
    function detalle(w) {
      const d = $('[data-orig-detalle]', dlg);
      const L = (w.l && ORIG.lemas[w.l]) || null;
      let html = `<div class="od-cab"><span class="od-heb" lang="${LANG}" dir="${DIR}">${esc(w.h)}</span><span class="od-txt"><span class="od-tr">${esc(w.t)}</span><span class="od-gl">«${esc(w.g)}»</span></span></div>`;
      if (L && L.sen && w.sn !== undefined && L.sen[w.sn]) html += `<p class="od-fila"><span class="sobretitulo">Qué significa aquí</span>${esc(L.sen[w.sn])}</p>`;
      if (w.gr) html += `<p class="od-fila"><span class="sobretitulo">Gramática</span>${esc(w.gr)}</p>`;
      if (L) {
        html += `<p class="od-fila"><span class="sobretitulo">Palabra de diccionario</span><span><span class="od-lema" lang="${LANG}" dir="${DIR}">${esc(L.h)}</span> · ${esc(L.s)}</span></p>`;
        if (L.n) html += `<p class="od-fila"><span class="sobretitulo">¿Cuántas veces aparece?</span>${L.n} ${L.n === 1 ? 'vez' : 'veces'} en ${testamento}.</p>`;
        const otros = (L.caps || []).filter((k) => k !== ORIG.libro + ':' + ORIG.cap);
        if (otros.length) {
          const resto = (L.ncaps || 0) - 1 - 12;
          html += `<div class="od-fila"><span class="sobretitulo">También la encuentras en</span><div class="od-caps">`
            + otros.slice(0, 12).map((k) => `<a class="od-cap" href="${urlCap(k)}">${esc(nombreCap(k))}</a>`).join('')
            + (resto > 0 ? `<span class="od-mas">y ${resto} capítulos más</span>` : '') + `</div></div>`;
        }
      }
      d.innerHTML = html; d.hidden = false;
    }
    function pintar(v, i) {
      vActual = v;
      const ws = ORIG.versos[v] || [];
      $('[data-orig-idioma]', dlg).textContent = (ws.length && ws.every((w) => w.ar) ? 'Arameo' : idioma) + ' original';
      $('[data-orig-ref]', dlg).textContent = ORIG.titulo + ':' + v;
      $('[data-orig-es]', dlg).textContent = ORIG.es && ORIG.es[v] ? ORIG.es[v] : '';
      $('[data-orig-palabras]', dlg).innerHTML = ws.map((w, n) =>
        `<button type="button" class="o-pal" data-i="${n}" aria-pressed="false"><span class="o-heb">${esc(w.h)}</span><span class="o-tr" dir="ltr">${esc(w.t)}</span><span class="o-gl" dir="ltr">${esc(w.g)}</span></button>`).join('');
      $('[data-orig-detalle]', dlg).hidden = true;
      $('[data-orig-ant]', dlg).disabled = versos.indexOf(v) <= 0;
      $('[data-orig-sig]', dlg).disabled = versos.indexOf(v) >= versos.length - 1;
      if (i !== undefined && ws[i]) elegir(i);
    }
    function elegir(i) {
      $$('.o-pal', dlg).forEach((b) => b.setAttribute('aria-pressed', String(+b.dataset.i === i)));
      detalle(ORIG.versos[vActual][i]);
    }
    async function abrirOriginal(v, i) {
      try { await cargarOrig(); } catch (e) { return; }
      if (!ORIG.versos[v]) return; pintar(v, i); if (!dlg.open) dlg.showModal();
    }
    window.bvAbrirOriginal = abrirOriginal;
    dlg.addEventListener('click', (ev) => {
      const b = ev.target.closest('.o-pal'); if (b) { elegir(+b.dataset.i); return; }
      if (ev.target.closest('[data-orig-ant]')) pintar(versos[versos.indexOf(vActual) - 1]);
      if (ev.target.closest('[data-orig-sig]')) pintar(versos[versos.indexOf(vActual) + 1]);
    });
    // Números de versículo tocables
    $$('.texto-biblico sup.v').forEach((s) => {
      const v = +s.dataset.v;
      s.classList.add('v-tocable'); s.setAttribute('role', 'button'); s.tabIndex = 0;
      s.setAttribute('aria-label', `Versículo ${v}: ver en ${idioma.toLowerCase()}`);
    });
    document.addEventListener('click', (ev) => {
      const s = ev.target.closest('sup.v-tocable'); if (s) { ev.preventDefault(); abrirOriginal(+s.dataset.v); return; }
      const a = ev.target.closest('[data-original-abrir]'); if (a) { abrirOriginal(+a.dataset.originalAbrir); return; }
      const p = ev.target.closest('.vi-pal'); if (p) abrirOriginal(+p.dataset.v, +p.dataset.i);
    });
    document.addEventListener('keydown', (ev) => {
      if ((ev.key === 'Enter' || ev.key === ' ') && ev.target.matches && ev.target.matches('sup.v-tocable, .vi-pal')) {
        ev.preventDefault(); const t = ev.target;
        abrirOriginal(+t.dataset.v, t.classList.contains('vi-pal') ? +t.dataset.i : undefined);
      }
    });
    // Modo interlineal (solo en «De corrido»)
    const corrido = $$('.corrido .texto-biblico');
    let construido = false;
    async function construir() {
      if (construido) return; construido = true;
      try { await cargarOrig(); } catch (e) { construido = false; return; }
      const vistos = new Set();
      corrido.forEach((cont) => {
        const sups = $$('sup.v', cont);
        sups.forEach((s, k) => {
          const v = +s.dataset.v; if (vistos.has(v) || !ORIG.versos[v]) return; vistos.add(v);
          const bloque = document.createElement('span');
          bloque.className = 'v-int'; bloque.dir = DIR; bloque.lang = LANG;
          bloque.innerHTML = ORIG.versos[v].map((w, n) => `<span class="vi-pal" role="button" tabindex="0" data-v="${v}" data-i="${n}"><b>${esc(w.h)}</b><small dir="ltr">${esc(w.g)}</small></span>`).join('');
          const sig = sups[k + 1];
          if (sig && sig.parentNode === s.parentNode) sig.parentNode.insertBefore(bloque, sig);
          else (s.closest('p') || s.parentNode).appendChild(bloque);
        });
      });
    }
    function aplicarInterlineal(on) {
      if (on) construir();
      body.classList.toggle('interlineal', on);
      $$('[data-interlineal-toggle]').forEach((b) => {
        b.hidden = !corrido.length; b.setAttribute('aria-pressed', String(on));
        if (b.classList.contains('boton-ancho')) b.textContent = `${idioma} bajo cada versículo: ${on ? 'sí' : 'no'}`;
      });
    }
    $$('[data-interlineal-toggle]').forEach((b) => { b.hidden = !corrido.length; });
    if (corrido.length > 0 && local.get('interlineal', false)) aplicarInterlineal(true);
    document.addEventListener('click', (ev) => {
      if (!ev.target.closest('[data-interlineal-toggle]')) return;
      const on = !body.classList.contains('interlineal'); local.set('interlineal', on); aplicarInterlineal(on);
    });
  }

  // ---------- Buscar y filtrar libros ----------
  const normal = (t) => t.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim();
  $$('[data-filtro-libros]').forEach((zona) => {
    const input = $('[data-buscar]', zona);
    const items = $$('[data-libro-item]', zona);
    const vacio = $('[data-sin-resultados]', zona);
    let filtro = 'todos';
    function aplicar() {
      const q = normal(input ? input.value : '');
      let visibles = 0;
      items.forEach((li) => {
        const ok = (!q || li.dataset.nombre.includes(q))
          && (filtro === 'todos' || (filtro === 'disp' ? li.dataset.disp === '1' : li.dataset.t === filtro));
        li.hidden = !ok; if (ok) visibles++;
      });
      $$('[data-grupo]', zona).forEach((g) => { g.hidden = !$$('[data-libro-item]:not([hidden])', g).length; });
      $$('.testamento', zona).forEach((t) => { t.hidden = !$$('[data-libro-item]:not([hidden])', t).length; });
      if (vacio) vacio.hidden = visibles > 0;
    }
    if (input) {
      input.addEventListener('input', aplicar);
    }
    $$('[data-filtro]', zona).forEach((b) => b.addEventListener('click', () => {
      filtro = b.dataset.filtro;
      $$('[data-filtro]', zona).forEach((x) => x.setAttribute('aria-pressed', x === b ? 'true' : 'false'));
      aplicar();
    }));
    aplicar();
  });
  // ---------- Buscador con lista desplegable (combobox) ----------
  $$('[data-combo]').forEach((combo) => {
    const input = $('input[role="combobox"]', combo);
    const toggle = $('[data-combo-toggle]', combo);
    const panel = $('[data-combo-panel]', combo);
    const ops = $$('.combo-op', combo);
    const cuenta = $('[data-combo-cuenta]', combo);
    const vacio = $('[data-combo-vacio]', combo);
    let soloDisp = false; let activa = -1;
    const visibles = () => ops.filter((o) => !o.hidden);
    function filtrar() {
      const q = normal(input.value); let n = 0;
      ops.forEach((o) => { const ok = (!q || o.dataset.nombre.includes(q)) && (!soloDisp || o.dataset.disp === '1'); o.hidden = !ok; if (ok) n++; });
      $$('[data-combo-grupo]', combo).forEach((g) => { g.hidden = !$$('.combo-op:not([hidden])', g).length; });
      vacio.hidden = n > 0;
      cuenta.textContent = n === 1 ? '1 libro' : n + ' libros';
      marcar(q && n ? 0 : -1);
    }
    function marcar(i) {
      const vs = visibles(); activa = i;
      ops.forEach((o) => { o.classList.remove('activa'); o.setAttribute('aria-selected', 'false'); });
      if (i < 0 || !vs[i]) { input.removeAttribute('aria-activedescendant'); return; }
      vs[i].classList.add('activa'); vs[i].setAttribute('aria-selected', 'true');
      input.setAttribute('aria-activedescendant', vs[i].id);
      vs[i].scrollIntoView({ block: 'nearest' });
    }
    function abrir() { if (!panel.hidden) return; panel.hidden = false; input.setAttribute('aria-expanded', 'true'); toggle.setAttribute('aria-expanded', 'true'); combo.classList.add('abierto'); filtrar(); }
    function cerrar() { panel.hidden = true; input.setAttribute('aria-expanded', 'false'); toggle.setAttribute('aria-expanded', 'false'); combo.classList.remove('abierto'); marcar(-1); }
    input.addEventListener('focus', abrir);
    input.addEventListener('click', abrir);
    input.addEventListener('input', () => { abrir(); filtrar(); });
    toggle.addEventListener('click', () => { if (panel.hidden) { abrir(); input.focus(); } else cerrar(); });
    input.addEventListener('keydown', (ev) => {
      const vs = visibles();
      if (ev.key === 'ArrowDown') { ev.preventDefault(); abrir(); marcar(Math.min(vs.length - 1, activa + 1)); }
      else if (ev.key === 'ArrowUp') { ev.preventDefault(); marcar(Math.max(0, activa - 1)); }
      else if (ev.key === 'Escape') { cerrar(); }
      else if (ev.key === 'Enter') {
        const elegido = vs[activa] || vs.find((o) => o.dataset.disp === '1') || vs[0];
        if (elegido) { ev.preventDefault(); location.href = elegido.href; }
      }
    });
    $$('[data-combo-filtro]', combo).forEach((b) => b.addEventListener('click', () => {
      soloDisp = b.dataset.comboFiltro === 'disp';
      $$('[data-combo-filtro]', combo).forEach((x) => x.setAttribute('aria-pressed', x === b ? 'true' : 'false'));
      filtrar(); input.focus();
    }));
    // Evita que el clic dentro del panel quite el foco antes de navegar
    panel.addEventListener('mousedown', (ev) => { if (!ev.target.closest('a')) ev.preventDefault(); });
    document.addEventListener('click', (ev) => { if (!combo.contains(ev.target)) cerrar(); });
    combo.addEventListener('focusout', (ev) => { if (ev.relatedTarget && !combo.contains(ev.relatedTarget)) cerrar(); });
  });

  // ---------- App instalable ----------
  if ('serviceWorker' in navigator) navigator.serviceWorker.register(BASE + '/sw.js', { scope: BASE + '/' }).catch(() => {});
})();
