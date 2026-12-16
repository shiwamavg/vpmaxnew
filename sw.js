'use strict';

// Scope the offline files to this installation, including XAMPP subdirectories.
const prefix = 'vpmax:' + self.registration.scope + ':';
const version = prefix + 'v1';
const offline = new URL('offline.html', self.registration.scope).href;

self.addEventListener('install', event => {
  event.waitUntil(caches.open(version).then(cache =>
    cache.add(new Request(offline, {cache: 'reload'}))
  ));
});

self.addEventListener('activate', event => {
  event.waitUntil((async () => {
    const keys = await caches.keys();
    await Promise.all(keys.filter(k => k.startsWith(prefix) && k !== version).map(k => caches.delete(k)));
    await self.clients.claim();
  })());
});

// Never store pages, tracking results, payment requests, form data or API responses.
self.addEventListener('fetch', event => {
  const request = event.request;
  if (request.method !== 'GET' || request.mode !== 'navigate' ||
      !request.url.startsWith(self.registration.scope)) return;
  event.respondWith(fetch(request).catch(async () => {
    const cache = await caches.open(version);
    return await cache.match(offline) || Response.error();
  }));
});
