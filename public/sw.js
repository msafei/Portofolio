/*
 * Kill-switch service worker.
 *
 * Origin msvei.my.id pernah menyajikan SPA Wicare / Safety Report (saat vhost
 * masih salah arah). SPA itu mendaftarkan service worker ber-scope `/` di
 * origin ini, dan selama SW itu aktif setiap navigasi ke msvei.my.id/*
 * dijawab dari cache-nya — halaman login Wicare muncul walau nginx sekarang
 * sudah menyajikan aplikasi Laravel ini.
 *
 * Berkas ini menggantikan SW lama itu. Browser yang memeriksa pembaruan
 * (setiap navigasi, minimal sekali per 24 jam) akan memasang versi ini,
 * menghapus seluruh cache origin, lalu melepas registrasinya sendiri.
 * Setelah semua perangkat terlepas, berkas ini tidak berpengaruh apa pun.
 */
self.addEventListener('install', () => self.skipWaiting());

self.addEventListener('activate', (event) => {
  event.waitUntil(
    (async () => {
      try {
        const keys = await caches.keys();
        await Promise.all(keys.map((key) => caches.delete(key)));
      } catch {
        /* cache tidak bisa diakses: abaikan, yang penting registrasi lepas */
      }

      await self.registration.unregister();

      const clients = await self.clients.matchAll({ type: 'window' });
      clients.forEach((client) => client.navigate(client.url));
    })()
  );
});
