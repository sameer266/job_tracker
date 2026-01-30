// Import Firebase scripts
importScripts('https://www.gstatic.com/firebasejs/9.23.0/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/9.23.0/firebase-messaging-compat.js');

console.log('[SW] Service Worker loaded');

// Initialize Firebase
firebase.initializeApp({
  apiKey: "AIzaSyDTM5MnJ-gtG6A90fLyyb7yxCO2u8fhXPU",
  authDomain: "sameer-baiju.firebaseapp.com",
  projectId: "sameer-baiju",
  messagingSenderId: "1071374841137",
  appId: "1:1071374841137:web:ddcdbe64416f9ebab36c10",
});

const messaging = firebase.messaging();
console.log('[SW] Firebase initialized');

// Background message handler
messaging.onBackgroundMessage(function(payload) {
  console.log('[SW] Background message received:', payload);

  try {
    const notificationTitle = payload.notification?.title || payload.data?.title || 'Job Tracker';
    const notificationOptions = {
      body: payload.notification?.body || payload.data?.body || 'New notification',
      
  
      icon: '/jobtracker/public/job-icon.webp',    
      badge: '/jobtracker/public/job-icon.webp',   

      tag: 'job-tracker-notification',
      requireInteraction: true,
      data: payload.data || {},
    };

    console.log('[SW] Showing notification:', notificationTitle, notificationOptions);
    self.registration.showNotification(notificationTitle, notificationOptions);

  } catch (err) {
    console.error('[SW] Error showing notification:', err);
  }
});

// Handle notification click
self.addEventListener('notificationclick', function(event) {
  console.log('[SW] Notification clicked', event);
  event.notification.close();

  event.waitUntil(
    clients.matchAll({ type: 'window', includeUncontrolled: true }).then(clientList => {
      for (let client of clientList) {
        if (client.url.includes('/jobtracker') && 'focus' in client) {
          return client.focus();
        }
      }
      if (clients.openWindow) {
        return clients.openWindow('/jobtracker');
      }
    })
  );
});

// Handle notification close
self.addEventListener('notificationclose', function(event) {
  console.log('[SW] Notification closed', event);
});
