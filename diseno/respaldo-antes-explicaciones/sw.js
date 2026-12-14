/* BibliaversionAI · funcionamiento sin conexión */
const VERSION = 'bv-v23';
const BASE = new URL('./', self.registration.scope).pathname;
const BASICOS = ['', 'assets/app.css?v=18', 'assets/app.js?v=18', 'assets/icono.svg', 'biblioteca.php', 'libros.php'].map((p) => BASE + p);

self.addEventListener('install', (ev) => {
  ev.waitUntil(caches.open(VERSION).then((c) => c.addAll(BASICOS)).catch(() => {}));
  self.skipWaiting();
});
self.addEventListener('activate', (ev) => {
  ev.waitUntil(caches.keys().then((ks) => Promise.all(ks.filter((k) => k !== VERSION).map((k) => caches.delete(k)))));
  self.clients.claim();
});
self.addEventListener('fetch', (ev) => {
  const req = ev.request;
  const url = new URL(req.url);
  if (req.method !== 'GET') return;
  // La API y el inicio de sesión siempre van a la red
  if (url.origin === location.origin && (url.pathname.includes('/api/') || url.pathname.endsWith('entrar.php') || url.pathname.endsWith('install.php'))) return;
  const esPagina = req.mode === 'navigate';
  if (esPagina) {
    // Primero la red; si no hay conexión, la última versión guardada
    ev.respondWith(fetch(req).then((r) => {
      if (r.ok && url.origin === location.origin) { const copia = r.clone(); caches.open(VERSION).then((c) => c.put(req, copia)); }
      return r;
    }).catch(() => caches.match(req).then((r) => r || caches.match(BASE))));
    return;
  }
  // Archivos estáticos y fuentes: primero la caché
  ev.respondWith(caches.match(req).then((r) => r || fetch(req).then((resp) => {
    if (resp.ok && (url.origin === location.origin || url.hostname.endsWith('gstatic.com') || url.hostname.endsWith('googleapis.com'))) {
      const copia = resp.clone(); caches.open(VERSION).then((c) => c.put(req, copia));
    }
    return resp;
  }).catch(() => r)));
});
