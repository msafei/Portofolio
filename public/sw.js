/* Svei portfolio service worker — safe caching:
   - HTML/navigation: network-first (always fresh, fallback to cache/offline)
   - static assets: cache-first, but ONLY successful (2xx) responses are stored
   - versioned cache; skipWaiting + clients.claim on activate */
const CACHE = 'svei-v2';
const CORE = ['/', '/manifest.json', '/assets/img/logo.svg'];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE)
            .then((c) => Promise.allSettled(CORE.map((u) => c.add(u))))
            .then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(keys.filter((k) => k !== CACHE).map((k) => caches.delete(k))))
            .then(() => self.clients.claim())
    );
});

async function putIfOk(request, response) {
    if (!response || !response.ok) return;
    try {
        const cache = await caches.open(CACHE);
        await cache.put(request, response.clone());
    } catch (e) {
        // ignore storage errors
    }
}

self.addEventListener('fetch', (event) => {
    const req = event.request;
    if (req.method !== 'GET') return;

    const url = new URL(req.url);
    if (url.origin !== self.location.origin) return;

    // Navigation requests: network-first.
    if (req.mode === 'navigate') {
        event.respondWith(
            fetch(req)
                .then((res) => {
                    putIfOk(req, res);
                    return res;
                })
                .catch(() => caches.match(req).then((hit) => hit || caches.match('/')))
        );
        return;
    }

    // Static assets: cache-first, ignoring any previously cached non-2xx response.
    if (/\.(css|js|woff2?|ttf|png|jpe?g|webp|svg|ico|json)$/.test(url.pathname) || url.pathname.startsWith('/build/')) {
        event.respondWith(
            caches.match(req).then((hit) => {
                if (hit && hit.ok) return hit;

                return fetch(req)
                    .then((res) => {
                        putIfOk(req, res);
                        return res;
                    })
                    .catch(() => hit || Response.error());
            })
        );
    }
});