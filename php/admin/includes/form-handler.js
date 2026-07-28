// ==========================================
// SERVICE WORKER REGISTRATION
// ==========================================
if ('serviceWorker' in navigator) {
  navigator.serviceWorker.register('/service-worker.js')
    .then(reg => console.log('✅ Service Worker registered:', reg.scope))
    .catch(err => console.error('❌ Service Worker registration failed:', err));
}

// ==========================================
// INDEXED DB HELPER
// ==========================================
const DB_NAME = 'FormSubmissionDB';
const DB_VERSION = 1;
const STORE_NAME = 'pendingSubmissions';

class FormStorage {
  constructor() {
    this.db = null;
    this.initDB();
  }

  async initDB() {
    return new Promise((resolve, reject) => {
      const request = indexedDB.open(DB_NAME, DB_VERSION);
      
      request.onerror = () => reject(request.error);
      request.onsuccess = () => {
        this.db = request.result;
        resolve(this.db);
      };
      
      request.onupgradeneeded = (e) => {
        const db = e.target.result;
        if (!db.objectStoreNames.contains(STORE_NAME)) {
          const store = db.createObjectStore(STORE_NAME, { keyPath: 'id', autoIncrement: true });
          store.createIndex('timestamp', 'timestamp', { unique: false });
          store.createIndex('status', 'status', { unique: false });
        }
      };
    });
  }

  async saveSubmission(formData) {
    await this.initDB();
    return new Promise((resolve, reject) => {
      const tx = this.db.transaction([STORE_NAME], 'readwrite');
      const store = tx.objectStore(STORE_NAME);
      
      const submission = {
        formData: this.serializeFormData(formData),
        timestamp: Date.now(),
        status: 'pending',
        retries: 0,
        maxRetries: 5
      };
      
      const request = store.add(submission);
      request.onsuccess = () => resolve(request.result);
      request.onerror = () => reject(request.error);
    });
  }

  async getPendingSubmissions() {
    await this.initDB();
    return new Promise((resolve, reject) => {
      const tx = this.db.transaction([STORE_NAME], 'readonly');
      const store = tx.objectStore(STORE_NAME);
      const index = store.index('status');
      const request = index.getAll('pending');
      
      request.onsuccess = () => resolve(request.result);
      request.onerror = () => reject(request.error);
    });
  }

  async updateSubmission(id, updates) {
    await this.initDB();
    return new Promise((resolve, reject) => {
      const tx = this.db.transaction([STORE_NAME], 'readwrite');
      const store = tx.objectStore(STORE_NAME);
      const request = store.get(id);
      
      request.onsuccess = () => {
        const data = request.result;
        Object.assign(data, updates);
        const updateRequest = store.put(data);
        updateRequest.onsuccess = () => resolve();
        updateRequest.onerror = () => reject(updateRequest.error);
      };
      request.onerror = () => reject(request.error);
    });
  }

  async deleteSubmission(id) {
    await this.initDB();
    return new Promise((resolve, reject) => {
      const tx = this.db.transaction([STORE_NAME], 'readwrite');
      const store = tx.objectStore(STORE_NAME);
      const request = store.delete(id);
      
      request.onsuccess = () => resolve();
      request.onerror = () => reject(request.error);
    });
  }

  serializeFormData(formData) {
    const obj = {};
    for (let [key, value] of formData.entries()) {
      if (obj[key]) {
        if (!Array.isArray(obj[key])) obj[key] = [obj[key]];
        obj[key].push(value);
      } else {
        obj[key] = value;
      }
    }
    return obj;
  }

  deserializeFormData(obj) {
    const formData = new FormData();
    for (let key in obj) {
      if (Array.isArray(obj[key])) {
        obj[key].forEach(val => formData.append(key, val));
      } else {
        formData.append(key, obj[key]);
      }
    }
    return formData;
  }
}

// ==========================================
// SUBMISSION QUEUE MANAGER
// ==========================================
class SubmissionQueue {
  constructor() {
    this.storage = new FormStorage();
    this.isProcessing = false;
    this.setupListeners();
  }

  setupListeners() {
    // Process queue when online
    window.addEventListener('online', () => {
      console.log('🌐 Connection restored - processing queue');
      this.processQueue();
    });

    // Check for pending submissions on load
    window.addEventListener('load', () => {
      this.processQueue();
    });

    // Process queue periodically
    setInterval(() => this.processQueue(), 30000); // Every 30 seconds
  }

  async addToQueue(form, formData) {
    try {
      const id = await this.storage.saveSubmission(formData);
      console.log(`📝 Submission saved to queue (ID: ${id})`);
      
      // Try to process immediately if online
      if (navigator.onLine) {
        await this.processQueue();
      } else {
        this.showOfflineMessage();
      }
      
      return id;
    } catch (err) {
      console.error('Failed to save to queue:', err);
      throw err;
    }
  }

  async processQueue() {
    if (this.isProcessing || !navigator.onLine) return;
    
    this.isProcessing = true;
    
    try {
      const pending = await this.storage.getPendingSubmissions();
      console.log(`📤 Processing ${pending.length} pending submissions`);
      
      for (let submission of pending) {
        try {
          await this.submitToServer(submission);
          await this.storage.deleteSubmission(submission.id);
          console.log(`✅ Submission ${submission.id} completed`);
        } catch (err) {
          console.error(`❌ Submission ${submission.id} failed:`, err);
          
          // Increment retry count
          submission.retries++;
          
          if (submission.retries >= submission.maxRetries) {
            await this.storage.updateSubmission(submission.id, { 
              status: 'failed',
              error: err.message 
            });
            this.showErrorMessage(`Submission failed after ${submission.maxRetries} attempts`);
          } else {
            await this.storage.updateSubmission(submission.id, { 
              retries: submission.retries 
            });
          }
        }
      }
    } finally {
      this.isProcessing = false;
    }
  }

  async submitToServer(submission) {
    const formData = this.storage.deserializeFormData(submission.formData);
    
    // Get form action from saved data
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

  showOfflineMessage() {
    this.showMessage('📡 Offline - Your submission will be sent when connection is restored', 'info');
  }

  showErrorMessage(msg) {
    this.showMessage(`❌ ${msg}`, 'error');
  }

  showMessage(msg, type = 'info') {
    const colors = {
      info: '#2196F3',
      error: '#f44336',
      success: '#4CAF50'
    };

    const div = document.createElement('div');
    div.style.cssText = `
      position: fixed;
      top: 20px;
      right: 20px;
      background: ${colors[type]};
      color: white;
      padding: 15px 20px;
      border-radius: 5px;
      z-index: 10000;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
      font-family: Arial, sans-serif;
      max-width: 300px;
    `;
    div.textContent = msg;
    document.body.appendChild(div);
    
    setTimeout(() => {
      if (document.body.contains(div)) {
        document.body.removeChild(div);
      }
    }, 5000);
  }
}

// ==========================================
// MAIN FORM HANDLER
// ==========================================
if (!window.__proFormHandlerLoaded) {
  window.__proFormHandlerLoaded = true;

  const queue = new SubmissionQueue();

  window.addEventListener('pageshow', function(e) {
    if (e.persisted && window.__formWasSubmitted) {
      console.log("♻️ Restored from BFCache");
      window.__formWasSubmitted = false;
      window.location.replace('adminpanel.php?status=success');
    }
  });

  document.addEventListener("DOMContentLoaded", function() {
    let lastClickedSubmit = null;
    let isSubmitting = false;

    // Track clicked submit button
    document.addEventListener("click", function(e) {
      const t = e.target;
      if (!t) return;
      if ((t.tagName === 'BUTTON' || (t.tagName === 'INPUT' && (t.type === 'submit' || t.type === 'image'))) && t.form) {
        lastClickedSubmit = t;
      }
    }, true);

    // Intercept form submission
    document.addEventListener("submit", async function(e) {
      const form = e.target;

      // Only handle POST ad forms
      if (!(form && form.method && form.method.toLowerCase() === 'post')) return;
      if (!(form.querySelector('[name*="_ad_category"]') || form.querySelector('[name*="product_price"]'))) return;

      // Prevent double submission
      if (isSubmitting) {
        e.preventDefault();
        console.warn("Duplicate submission prevented");
        return;
      }

      e.preventDefault();
      isSubmitting = true;
      window.__formWasSubmitted = true;

      const submitBtn = e.submitter || lastClickedSubmit;
      const originalText = submitBtn ? (submitBtn.textContent || submitBtn.value || '') : '';
      
      if (submitBtn) {
        submitBtn.disabled = true;
        if (submitBtn.textContent) submitBtn.textContent = 'Processing...';
        if (submitBtn.value) submitBtn.value = 'Processing...';
      }

      // Build FormData
      const formData = new FormData(form);
      if (submitBtn && submitBtn.name && !formData.has(submitBtn.name)) {
        formData.append(submitBtn.name, submitBtn.value ?? '');
      }
      
      // Save form action
      formData.append('__formAction', form.action);

      try {
        // Add to queue (will auto-process if online)
        await queue.addToQueue(form, formData);
        
        // Show success message
        queue.showMessage('✅ Submission queued successfully!', 'success');
        
        // Redirect after short delay
        setTimeout(() => {
          window.location.href = 'adminpanel.php?status=success';
        }, 1500);

      } catch (err) {
        console.error('Submission failed:', err);
        queue.showMessage('Failed to queue submission. Please try again.', 'error');
        
        // Reset UI
        isSubmitting = false;
        if (submitBtn) {
          submitBtn.disabled = false;
          if (submitBtn.textContent) submitBtn.textContent = originalText;
          if (submitBtn.value) submitBtn.value = originalText;
        }
      }
    });

    // Show pending count on load
    queue.storage.getPendingSubmissions().then(pending => {
      if (pending.length > 0) {
        console.log(`📋 ${pending.length} pending submissions in queue`);
        queue.showMessage(`You have ${pending.length} pending submission(s)`, 'info');
      }
    });
  });
}