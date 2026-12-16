

// Configuration variable for base URL - can be updated based on environment
const BASE_URL = self.location.pathname.replace(/\/service-worker\.js$/, '');

const CACHE_NAME = 'khareed-becho-v2';
const ASSETS_TO_CACHE = [
  BASE_URL + '/',
  BASE_URL + '/index.php',
  BASE_URL + '/css/bootstrap.min.css',
  BASE_URL + '/css/style.css',
  BASE_URL + '/css/responsive-components.css',
  BASE_URL + '/js/bootstrap.bundle.min.js',
  BASE_URL + '/js/jquery-3.6.0.min.js',
  BASE_URL + '/js/modern.js',
  BASE_URL + '/images/logo.png',
  BASE_URL + '/manifest.json',
  'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'
];

// Install event - cache assets
self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then((cache) => {
        console.log('Opened cache');
        return cache.addAll(ASSETS_TO_CACHE);
      })
      .then(() => self.skipWaiting())
  );
});

// Activate event - clean up old caches
self.addEventListener('activate', (event) => {
  const cacheWhitelist = [CACHE_NAME];
  event.waitUntil(
    caches.keys().then((cacheNames) => {
      return Promise.all(
        cacheNames.map((cacheName) => {
          if (cacheWhitelist.indexOf(cacheName) === -1) {
            return caches.delete(cacheName);
          }
        })
      );
    }).then(() => self.clients.claim())
  );
});

// Fetch event - serve from cache or network
self.addEventListener('fetch', (event) => {
  // Skip cross-origin requests
  if (!event.request.url.startsWith(self.location.origin) && 
      !event.request.url.startsWith('https://cdnjs.cloudflare.com')) {
    return;
  }

  // Handle API requests differently (don't cache)
  if (event.request.url.includes('/api/')) {
    event.respondWith(
      fetch(event.request)
        .catch(() => {
          return caches.match(BASE_URL + '/offline.html');
        })
    );
    return;
  }

  // For HTML pages, use network-first strategy
  if (event.request.headers.get('Accept').includes('text/html')) {
    event.respondWith(
      fetch(event.request)
        .then((response) => {
          // Clone the response to store in cache
          const responseToCache = response.clone();
          caches.open(CACHE_NAME)
            .then((cache) => {
              cache.put(event.request, responseToCache);
            });
          return response;
        })
        .catch(() => {
          return caches.match(event.request)
            .then((cachedResponse) => {
              if (cachedResponse) {
                return cachedResponse;
              }
              return caches.match(BASE_URL + '/offline.html');
            });
        })
    );
    return;
  }

  // Code/art assets: network-first so deploys show up immediately,
  // cache only as offline fallback.
  if (/\.(css|js|svg)$/.test(event.request.url)) {
    event.respondWith(
      fetch(event.request)
        .then((response) => {
          const copy = response.clone();
          caches.open(CACHE_NAME).then((cache) => cache.put(event.request, copy));
          return response;
        })
        .catch(() => caches.match(event.request))
    );
    return;
  }

  // For other assets, use cache-first strategy
  event.respondWith(
    caches.match(event.request)
      .then((cachedResponse) => {
        if (cachedResponse) {
          return cachedResponse;
        }
        return fetch(event.request)
          .then((response) => {
            // Don't cache if not a valid response
            if (!response || response.status !== 200 || response.type !== 'basic') {
              return response;
            }

            // Clone the response to store in cache
            const responseToCache = response.clone();
            caches.open(CACHE_NAME)
              .then((cache) => {
                cache.put(event.request, responseToCache);
              });

            return response;
          })
          .catch(() => {
            // If it's an image, return a placeholder
            if (event.request.url.match(/\.(jpg|jpeg|png|gif|svg)$/)) {
              return caches.match(BASE_URL + '/images/placeholder.svg');
            }
            return new Response('Resource not available offline');
          });
      })
  );
});

// Background sync for offline form submissions
self.addEventListener('sync', (event) => {
  if (event.tag === 'sync-forms') {
    event.waitUntil(syncForms());
  }
});

// Push notification event handler
self.addEventListener('push', (event) => {
  const data = event.data.json();
  const options = {
    body: data.body,
    icon: BASE_URL + '/images/icons/icon-192x192.svg',
    badge: BASE_URL + '/images/icons/badge.svg',
    vibrate: [100, 50, 100],
    data: {
      url: data.url || (BASE_URL + '/')
    },
    actions: data.actions || []
  };

  event.waitUntil(
    self.registration.showNotification(data.title, options)
  );
});

// Notification click event handler
self.addEventListener('notificationclick', (event) => {
  event.notification.close();
  
  if (event.action) {
    // Handle action button clicks
    console.log(`Action clicked: ${event.action}`);
  } else {
    // Handle notification click
    event.waitUntil(
      clients.openWindow(event.notification.data.url)
    );
  }
});

// Helper function for form sync
async function syncForms() {
  try {
    const cache = await caches.open('form-data');
    const requests = await cache.keys();
    
    const syncPromises = requests.map(async (request) => {
      const formData = await cache.match(request).then(r => r.json());
      const response = await fetch(request.url, {
        method: 'POST',
        body: JSON.stringify(formData),
        headers: {
          'Content-Type': 'application/json'
        }
      });
      
      if (response.ok) {
        return cache.delete(request);
      }
    });
    
    return Promise.all(syncPromises);
  } catch (error) {
    console.error('Sync failed:', error);
  }
}