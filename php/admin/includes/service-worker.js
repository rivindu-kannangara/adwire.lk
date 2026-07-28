// service-worker.js
const CACHE_NAME = 'form-submission-v1';
const urlsToCache = [
  '/',
  '/adminpanel.php'
];

// Install event - cache essential resources
self.addEventListener('install', event => {
  console.log('Service Worker installing...');
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => {
        console.log('Opened cache');
        return cache.addAll(urlsToCache);
      })
      .catch(err => console.error('Cache install failed:', err))
  );
  self.skipWaiting();
});

// Activate event - clean up old caches
self.addEventListener('activate', event => {
  console.log('Service Worker activating...');
  event.waitUntil(
    caches.keys().then(cacheNames => {
      return Promise.all(
        cacheNames.map(cacheName => {
          if (cacheName !== CACHE_NAME) {
            console.log('Deleting old cache:', cacheName);
            return caches.delete(cacheName);
          }
        })
      );
    })
  );
  return self.clients.claim();
});

// Fetch event - network first, fallback to cache
self.addEventListener('fetch', event => {
  // Skip non-GET requests
  if (event.request.method !== 'GET') {
    return;
  }

  event.respondWith(
    fetch(event.request)
      .then(response => {
        // Clone the response
        const responseToCache = response.clone();
        
        // Cache the fetched response
        caches.open(CACHE_NAME)
          .then(cache => {
            cache.put(event.request, responseToCache);
          });
        
        return response;
      })
      .catch(() => {
        // If network fails, try cache
        return caches.match(event.request);
      })
  );
});

// Background Sync event - retry failed submissions
self.addEventListener('sync', event => {
  console.log('Background Sync event triggered:', event.tag);
  
  if (event.tag === 'sync-form-submissions') {
    event.waitUntil(syncFormSubmissions());
  }
});

async function syncFormSubmissions() {
  console.log('Starting background sync of form submissions...');
  
  try {
    // Open IndexedDB
    const db = await openDB();
    const tx = db.transaction(['pendingSubmissions'], 'readonly');
    const store = tx.objectStore('pendingSubmissions');
    const index = store.index('status');
    const pendingSubmissions = await getAllFromIndex(index, 'pending');
    
    console.log(`Found ${pendingSubmissions.length} pending submissions`);
    
    for (const submission of pendingSubmissions) {
      try {
        await submitToServer(submission);
        
        // Delete successful submission
        const deleteTx = db.transaction(['pendingSubmissions'], 'readwrite');
        const deleteStore = deleteTx.objectStore('pendingSubmissions');
        await deleteFromStore(deleteStore, submission.id);
        
        console.log(`✅ Submission ${submission.id} synced successfully`);
        
        // Notify client of success
        notifyClients({
          type: 'SUBMISSION_SUCCESS',
          id: submission.id
        });
        
      } catch (err) {
        console.error(`❌ Submission ${submission.id} failed:`, err);
        
        // Update retry count
        submission.retries = (submission.retries || 0) + 1;
        
        if (submission.retries >= 5) {
          // Mark as failed
          const updateTx = db.transaction(['pendingSubmissions'], 'readwrite');
          const updateStore = updateTx.objectStore('pendingSubmissions');
          submission.status = 'failed';
          await putInStore(updateStore, submission);
          
          // Notify client of failure
          notifyClients({
            type: 'SUBMISSION_FAILED',
            id: submission.id,
            error: err.message
          });
        } else {
          // Update retry count
          const updateTx = db.transaction(['pendingSubmissions'], 'readwrite');
          const updateStore = updateTx.objectStore('pendingSubmissions');
          await putInStore(updateStore, submission);
        }
      }
    }
    
    console.log('Background sync completed');
    
  } catch (err) {
    console.error('Background sync failed:', err);
    throw err; // This will cause the sync to be retried
  }
}

async function submitToServer(submission) {
  const formData = new FormData();
  
  for (const key in submission.formData) {
    if (Array.isArray(submission.formData[key])) {
      submission.formData[key].forEach(val => formData.append(key, val));
    } else {
      formData.append(key, submission.formData[key]);
    }
  }
  
  const formAction = submission.formData.__formAction || 'adminpanel.php';
  
  const response = await fetch(formAction, {
    method: 'POST',
    body: formData,
    credentials: 'same-origin',
    headers: { 'X-Requested-With': 'XMLHttpRequest' }
  });
  
  if (!response.ok) {
    throw new Error(`Server returned ${response.status}`);
  }
  
  return response;
}

// Helper functions for IndexedDB
function openDB() {
  return new Promise((resolve, reject) => {
    const request = indexedDB.open('FormSubmissionDB', 1);
    request.onsuccess = () => resolve(request.result);
    request.onerror = () => reject(request.error);
  });
}

function getAllFromIndex(index, query) {
  return new Promise((resolve, reject) => {
    const request = index.getAll(query);
    request.onsuccess = () => resolve(request.result);
    request.onerror = () => reject(request.error);
  });
}

function deleteFromStore(store, id) {
  return new Promise((resolve, reject) => {
    const request = store.delete(id);
    request.onsuccess = () => resolve();
    request.onerror = () => reject(request.error);
  });
}

function putInStore(store, data) {
  return new Promise((resolve, reject) => {
    const request = store.put(data);
    request.onsuccess = () => resolve();
    request.onerror = () => reject(request.error);
  });
}

// Notify all clients
async function notifyClients(message) {
  const clients = await self.clients.matchAll({ type: 'window' });
  clients.forEach(client => {
    client.postMessage(message);
  });
}

// Message event - handle messages from clients
self.addEventListener('message', event => {
  console.log('Service Worker received message:', event.data);
  
  if (event.data.type === 'SYNC_NOW') {
    // Trigger sync immediately
    syncFormSubmissions()
      .then(() => {
        event.ports[0].postMessage({ success: true });
      })
      .catch(err => {
        event.ports[0].postMessage({ success: false, error: err.message });
      });
  }
});