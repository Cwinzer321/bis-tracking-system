const CACHE_NAME = 'gps-tracking-sopir-v1';
const urlsToCache = [
  '/',
  '/sopir',
  '/static/js/bundle.js',
  '/static/css/main.css',
  '/manifest.json',
  '/icon-192x192.png',
  '/icon-512x512.png'
];

// Install event - cache resources
self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then((cache) => {
        console.log('Opened cache');
        return cache.addAll(urlsToCache);
      })
  );
});

// Fetch event - serve from cache when offline
self.addEventListener('fetch', (event) => {
  event.respondWith(
    caches.match(event.request)
      .then((response) => {
        // Return cached version or fetch from network
        if (response) {
          return response;
        }
        return fetch(event.request);
      }
    )
  );
});

// Activate event - clean up old caches
self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((cacheNames) => {
      return Promise.all(
        cacheNames.map((cacheName) => {
          if (cacheName !== CACHE_NAME) {
            console.log('Deleting old cache:', cacheName);
            return caches.delete(cacheName);
          }
        })
      );
    })
  );
});

// Background sync for GPS data
self.addEventListener('sync', (event) => {
  if (event.tag === 'gps-sync') {
    event.waitUntil(syncGpsData());
  }
});

// Push notification
self.addEventListener('push', (event) => {
  const options = {
    body: event.data ? event.data.text() : 'GPS Tracking Update',
    icon: '/icon-192x192.png',
    badge: '/icon-192x192.png',
    vibrate: [100, 50, 100],
    data: {
      dateOfArrival: Date.now(),
      primaryKey: 1
    },
    actions: [
      {
        action: 'explore',
        title: 'Lihat Dashboard',
        icon: '/icon-192x192.png'
      },
      {
        action: 'close',
        title: 'Tutup',
        icon: '/icon-192x192.png'
      }
    ]
  };

  event.waitUntil(
    self.registration.showNotification('GPS Tracking Sopir', options)
  );
});

// Notification click
self.addEventListener('notificationclick', (event) => {
  event.notification.close();

  if (event.action === 'explore') {
    event.waitUntil(
      clients.openWindow('/admin')
    );
  }
});

// Sync GPS data when back online
async function syncGpsData() {
  try {
    // Get pending GPS data from IndexedDB
    const pendingData = await getPendingGpsData();
    
    for (const data of pendingData) {
      await sendGpsData(data);
      await removePendingGpsData(data.id);
    }
  } catch (error) {
    console.error('GPS sync failed:', error);
  }
}

// Helper functions for offline storage
async function getPendingGpsData() {
  // Implementation for IndexedDB
  return [];
}

async function sendGpsData(data) {
  const response = await fetch('/api/tracking/update-location', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify(data)
  });
  
  if (!response.ok) {
    throw new Error('Failed to send GPS data');
  }
}

async function removePendingGpsData(id) {
  // Implementation for IndexedDB
}
