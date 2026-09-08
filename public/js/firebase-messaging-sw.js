/**
 * Service Worker Firebase — config sensível NÃO fica aqui.
 * O arquivo ativo é servido dinamicamente por:
 *   GET /firebase-messaging-sw.js  (Laravel, lê .env)
 * Se o browser registrar este arquivo estático, o push em background pode não funcionar
 * até apontar o register para /firebase-messaging-sw.js
 */
self.addEventListener('install', function () { self.skipWaiting(); });
self.addEventListener('activate', function (e) { e.waitUntil(self.clients.claim()); });
