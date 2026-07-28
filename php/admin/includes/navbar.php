<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}

$lang = $_SESSION['lang'] ?? 'en';
$translations = include "../../php/languages/{$lang}.php";

// Start output buffering
ob_start(function ($buffer) use ($translations) {
    return strtr($buffer, $translations);
});
  include '../config/dbcon.php';
?>

<nav class="navbar navbar-expand-lg " style="position: fixed; width: 100%;">
        <div class="container-fluid">
           <a class="navbar-brand" id="weblogo" href="../../index.php"></a>
           
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
  
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
             
    
                <li class="nav-item">
                <a class="nav-link" href="../../php/knowlagebase.php">Knowlage Base</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="adminpanel.php">Dashboard</a>
              </li>

              <li class="nav-item">
                <a class="nav-link"  href="publisher_messages.php">Messages</a>
              </li>


              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                  Account
                </a>

              <ul class="dropdown-menu">
                  <li><a class="dropdown-item" href="saved_ads.php">Saved Ads</a></li>
                  <li><a class="dropdown-item" href="./adpublisherprofile.php">Profile</a></li>
                  <li><a class="dropdown-item" href="./adpublisherlogout.php">Logout</a></li>
                </ul>
              </li>

              </li>
            </ul>
            </ul>

            <input type="checkbox" id="toggle" class="darkbutton">
      <!--darkmode codes-->
            <label class="toggle" for="toggle">
                <i class="bx bxs-sun"></i>
                <i class="bx bx-moon"></i>
                <span class="ball"></span>
            </label>
            <ul>
              
              <form method="get" style="display: inline;">
                  <select name="lang" class="lanuagebutton">
                      <option  class="languagedropdown" value="en" <?= $lang == 'en' ? 'selected' : '' ?>>English</option>
                      <option  class="languagedropdown" value="si" <?= $lang == 'si' ? 'selected' : '' ?>>සිංහල</option>
                  </select>
              </form>
              
              <script>
              document.addEventListener('DOMContentLoaded', function() {
                  const langSelect = document.querySelector('.lanuagebutton');
              
                  langSelect.addEventListener('change', function() {
                      const lang = this.value;
              
                      // Get current URL including all query params
                      const url = new URL(window.location.href);
              
                      // Set/update lang param without removing others
                      url.searchParams.set('lang', lang);
              
                      // Redirect to new URL
                      window.location.href = url.toString();
                  });
              });
              </script>

              </form>
            </ul>
           
            <?php 
      
      $sql = "SELECT * FROM allads";
      $result = mysqli_query($conn, $sql);
      $queryResults = mysqli_num_rows( $result);

      if ($queryResults > 0){
        while ($row = mysqli_fetch_assoc($result)){
           echo"<div class='artical-box'>
          
           </div>";
        }
      }
      ?>
          </div>
        </div>
      </nav>
       <div class="secondline">
      <span class="slogan">Sri Lanka's Smartest Ad Network</span>

     <form class="searcharea ms-auto" role="search" action="../search.php" method="POST">
       <input type="text" name="search" id="searchinput" placeholder="Search What You Want" aria-label="Search" required>
       <button class="btn" id="searchicon" type="submit" name="submit-search">
         <i class="fa fa-search" aria-hidden="true" id="searchico"></i>
       </button>
     </form>
     </div>
  <script>
  const body = document.querySelector("body");
const toggle = document.querySelector("#toggle");
const sunIcon = document.querySelector(".toggle .bxs-sun, .toggle .bx-sun");
const moonIcon = document.querySelector(".toggle .bxs-moon, .toggle .bx-moon");

window.addEventListener("DOMContentLoaded", () => {
    const darkMode = localStorage.getItem("darkMode");

    if (darkMode === "enabled") {
        body.classList.add("dark");
        toggle.checked = true;
        sunIcon.className = "bx bx-sun";
        moonIcon.className = "bx bxs-moon";
    } else {
        sunIcon.className = "bx bxs-sun";
        moonIcon.className = "bx bx-moon";
    }
});

toggle.addEventListener("change", () => {
    body.classList.toggle("dark");

    if (body.classList.contains("dark")) {
        localStorage.setItem("darkMode", "enabled");
        sunIcon.className = "bx bx-sun";
        moonIcon.className = "bx bxs-moon";
    } else {
        localStorage.setItem("darkMode", "disabled");
        sunIcon.className = "bx bxs-sun";
        moonIcon.className = "bx bx-moon";
    }
});

 </script>

      <?php include('../whatsapp.php'); ?>

<script>
if (!window.__adFormScriptLoaded) {
  window.__adFormScriptLoaded = true;

  (function() {
    'use strict';

    console.log("✅ Advanced ad form handler loaded");

    class FormSubmissionManager {
      constructor() {
        this.isSubmitting = false;
        this.processingId = null;
        this.submissionAttempts = 0;
        this.maxAttempts = 3;
        this.retryDelay = 2000;
        
        // Service Worker for background processing
        this.registerServiceWorker();
        this.initEventListeners();
        this.checkPendingSubmissions();
      }

      registerServiceWorker() {
        if ('serviceWorker' in navigator) {
          navigator.serviceWorker.register('/sw-form-submission.js')
            .then(registration => {
              console.log('Service Worker registered:', registration);
            })
            .catch(error => {
              console.log('Service Worker registration failed:', error);
            });
        }
      }

      initEventListeners() {
        // Handle page visibility changes
        document.addEventListener('visibilitychange', () => {
          if (document.hidden && this.isSubmitting) {
            this.saveSubmissionState();
          }
        });

        // Handle beforeunload
        window.addEventListener('beforeunload', (e) => {
          if (this.isSubmitting && this.submissionAttempts > 0) {
            // Don't prevent unloading, just save state
            this.saveSubmissionState();
            
            // For better UX, you can show a message
            // e.preventDefault();
            // e.returnValue = 'Your ad is being processed. You can safely leave this page.';
          }
        });

        // Handle form submission
        document.addEventListener('submit', this.handleSubmit.bind(this), true);
      }

      handleSubmit(e) {
        const form = e.target;
        
        // Only handle POST ad forms
        if (!this.isAdForm(form)) return;
        
        e.preventDefault();
        
        if (this.isSubmitting) {
          console.warn('Submission already in progress');
          return;
        }

        this.isSubmitting = true;
        this.submissionAttempts = 0;
        this.processingId = 'form_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
        
        this.disableForm(form);
        this.showProgressIndicator();
        
        // Try to submit
        this.attemptSubmission(form);
      }

      isAdForm(form) {
        return form && 
               form.method && 
               form.method.toLowerCase() === 'post' &&
               (form.querySelector('[name*="_ad_category"]') || 
                form.querySelector('[name*="product_price"]'));
      }

      async attemptSubmission(form) {
        try {
          this.submissionAttempts++;
          
          const formData = new FormData(form);
          formData.append('processing_id', this.processingId);
          
          // Add Beacons API as backup
          this.sendBeacon(form);
          
          // Main fetch request with timeout
          const controller = new AbortController();
          const timeoutId = setTimeout(() => controller.abort(), 30000);
          
          const response = await fetch(form.action, {
            method: 'POST',
            body: formData,
            signal: controller.signal,
            headers: {
              'X-Requested-With': 'XMLHttpRequest'
            }
          });
          
          clearTimeout(timeoutId);
          
          const contentType = response.headers.get('content-type');
          
          if (contentType && contentType.includes('application/json')) {
            const result = await response.json();
            this.handleResponse(result, form);
          } else {
            // Handle HTML response
            const text = await response.text();
            this.handleHtmlResponse(text, response);
          }
          
        } catch (error) {
          this.handleSubmissionError(error, form);
        }
      }

      sendBeacon(form) {
        if (navigator.sendBeacon) {
          const formData = new FormData(form);
          const blob = new Blob([JSON.stringify({
            action: form.action,
            method: 'POST',
            timestamp: Date.now(),
            processingId: this.processingId
          })], { type: 'application/json' });
          
          navigator.sendBeacon('/api/log-submission', blob);
        }
      }

      handleResponse(result, form) {
        if (result.status === 'success') {
          this.submissionComplete();
          
          // Store processing info
          sessionStorage.setItem('lastProcessingId', result.processing_id);
          sessionStorage.setItem('lastSubmissionTime', Date.now());
          
          // If payment required, redirect to payment
          if (result.requires_payment) {
            this.redirectWithFallback(result.redirect, 'Payment required for your ad');
          } else {
            this.redirectWithFallback(result.redirect, 'Ad submitted successfully');
          }
          
          // Store state in IndexedDB for recovery
          this.storeSubmissionState({
            processingId: result.processing_id,
            formData: this.serializeForm(form),
            redirectUrl: result.redirect,
            timestamp: Date.now()
          });
          
        } else {
          this.handleError(result.message || 'Submission failed', form);
        }
      }

      handleHtmlResponse(html, response) {
        // Check for redirect headers
        const location = response.headers.get('Location');
        if (location) {
          this.submissionComplete();
          this.redirectWithFallback(location, 'Redirecting...');
          return;
        }
        
        // Check for meta refresh
        const metaMatch = html.match(/<meta[^>]*http-equiv=["']?refresh["']?[^>]*content=["'][^"']*url=([^"'>]+)/i);
        if (metaMatch && metaMatch[1]) {
          this.submissionComplete();
          this.redirectWithFallback(metaMatch[1], 'Redirecting...');
          return;
        }
        
        // Default: show response
        document.open();
        document.write(html);
        document.close();
        this.submissionComplete();
      }

      handleSubmissionError(error, form) {
        console.error('Submission error:', error);
        
        if (this.submissionAttempts < this.maxAttempts) {
          // Retry after delay
          setTimeout(() => {
            this.attemptSubmission(form);
          }, this.retryDelay * this.submissionAttempts);
        } else {
          // All attempts failed
          this.handleError(
            'Failed to submit. Please check your connection and try again.',
            form
          );
          
          // Fallback to traditional form submission
          this.fallbackTraditionalSubmit(form);
        }
      }

      fallbackTraditionalSubmit(form) {
        console.log('Attempting traditional form submission');
        this.isSubmitting = false;
        this.enableForm(form);
        this.hideProgressIndicator();
        
        // Remove our event listener
        const formClone = form.cloneNode(true);
        form.parentNode.replaceChild(formClone, form);
        
        // Submit the cloned form
        setTimeout(() => {
          formClone.submit();
        }, 100);
      }

      redirectWithFallback(url, message) {
        // Store redirect info
        localStorage.setItem('pendingRedirect', JSON.stringify({
          url: url,
          timestamp: Date.now(),
          message: message
        }));
        
        // Try navigation API if available
        if (window.navigation && window.navigation.navigate) {
          window.navigation.navigate(url, {
            info: { type: 'form_submission' }
          }).catch(() => {
            // Fallback to location.href
            window.location.href = url;
          });
        } else {
          // Traditional redirect
          window.location.href = url;
        }
      }

      disableForm(form) {
        form.style.opacity = '0.7';
        form.style.pointerEvents = 'none';
        
        const buttons = form.querySelectorAll('button, input[type="submit"]');
        buttons.forEach(btn => {
          btn.disabled = true;
          btn.dataset.originalText = btn.textContent || btn.value;
          btn.textContent = 'Processing...';
          if (btn.value) btn.value = 'Processing...';
        });
      }

      enableForm(form) {
        form.style.opacity = '';
        form.style.pointerEvents = '';
        
        const buttons = form.querySelectorAll('button, input[type="submit"]');
        buttons.forEach(btn => {
          btn.disabled = false;
          const original = btn.dataset.originalText;
          if (original) {
            btn.textContent = original;
            if (btn.value) btn.value = original;
          }
        });
      }

      showProgressIndicator() {
        let indicator = document.getElementById('form-progress-indicator');
        
        if (!indicator) {
          indicator = document.createElement('div');
          indicator.id = 'form-progress-indicator';
          indicator.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 25px;
            border-radius: 10px;
            z-index: 10000;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            display: flex;
            align-items: center;
            gap: 10px;
          `;
          
          const spinner = document.createElement('div');
          spinner.style.cssText = `
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s linear infinite;
          `;
          
          const text = document.createElement('span');
          text.textContent = 'Processing your ad...';
          
          indicator.appendChild(spinner);
          indicator.appendChild(text);
          document.body.appendChild(indicator);
          
          // Add CSS animation
          const style = document.createElement('style');
          style.textContent = `
            @keyframes spin {
              to { transform: rotate(360deg); }
            }
          `;
          document.head.appendChild(style);
        }
      }

      hideProgressIndicator() {
        const indicator = document.getElementById('form-progress-indicator');
        if (indicator) {
          indicator.style.transition = 'opacity 0.3s';
          indicator.style.opacity = '0';
          setTimeout(() => {
            if (indicator.parentNode) {
              indicator.parentNode.removeChild(indicator);
            }
          }, 300);
        }
      }

      submissionComplete() {
        this.isSubmitting = false;
        this.hideProgressIndicator();
        this.clearSubmissionState();
      }

      saveSubmissionState() {
        if (this.processingId) {
          localStorage.setItem('formSubmissionState', JSON.stringify({
            processingId: this.processingId,
            isSubmitting: this.isSubmitting,
            attempts: this.submissionAttempts,
            timestamp: Date.now()
          }));
        }
      }

      clearSubmissionState() {
        localStorage.removeItem('formSubmissionState');
        localStorage.removeItem('pendingRedirect');
      }

      checkPendingSubmissions() {
        // Check for pending redirects
        const pendingRedirect = localStorage.getItem('pendingRedirect');
        if (pendingRedirect) {
          try {
            const redirect = JSON.parse(pendingRedirect);
            const age = Date.now() - redirect.timestamp;
            
            if (age < 300000) { // 5 minutes
              console.log('Found pending redirect, completing...');
              window.location.href = redirect.url;
            } else {
              localStorage.removeItem('pendingRedirect');
            }
          } catch (e) {
            localStorage.removeItem('pendingRedirect');
          }
        }
        
        // Check for incomplete submissions
        const savedState = localStorage.getItem('formSubmissionState');
        if (savedState) {
          try {
            const state = JSON.parse(savedState);
            const age = Date.now() - state.timestamp;
            
            if (age < 300000 && state.isSubmitting) { // 5 minutes
              console.log('Found incomplete submission, notifying user...');
              this.showRecoveryNotification();
            }
          } catch (e) {
            localStorage.removeItem('formSubmissionState');
          }
        }
      }

      showRecoveryNotification() {
        const notification = document.createElement('div');
        notification.style.cssText = `
          position: fixed;
          bottom: 20px;
          left: 50%;
          transform: translateX(-50%);
          background: #ff9800;
          color: white;
          padding: 15px;
          border-radius: 8px;
          z-index: 10001;
          box-shadow: 0 4px 12px rgba(0,0,0,0.15);
          text-align: center;
        `;
        
        notification.innerHTML = `
          <p>Your previous ad submission might not have completed.</p>
          <button onclick="window.location.reload()" style="
            background: white;
            color: #ff9800;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            margin-top: 10px;
            cursor: pointer;
          ">Check Status</button>
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
          if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
          }
        }, 10000);
      }

      storeSubmissionState(data) {
        if ('indexedDB' in window) {
          const request = indexedDB.open('FormSubmissions', 1);
          
          request.onupgradeneeded = function(e) {
            const db = e.target.result;
            if (!db.objectStoreNames.contains('submissions')) {
              db.createObjectStore('submissions', { keyPath: 'processingId' });
            }
          };
          
          request.onsuccess = function(e) {
            const db = e.target.result;
            const tx = db.transaction('submissions', 'readwrite');
            const store = tx.objectStore('submissions');
            store.put(data);
          };
        }
      }

      serializeForm(form) {
        const data = {};
        const formData = new FormData(form);
        for (let [key, value] of formData.entries()) {
          data[key] = value;
        }
        return data;
      }

      handleError(message, form) {
        this.isSubmitting = false;
        this.enableForm(form);
        this.hideProgressIndicator();
        
        // Show error message
        this.showNotification(message, 'error');
        
        // Log error
        console.error('Form submission error:', message);
      }

      showNotification(message, type = 'info') {
        const colors = {
          error: '#f44336',
          success: '#4caf50',
          info: '#2196f3'
        };
        
        const notification = document.createElement('div');
        notification.style.cssText = `
          position: fixed;
          top: 20px;
          right: 20px;
          background: ${colors[type] || colors.info};
          color: white;
          padding: 15px 20px;
          border-radius: 5px;
          z-index: 10000;
          box-shadow: 0 4px 12px rgba(0,0,0,0.15);
          font-family: Arial, sans-serif;
          animation: slideIn 0.3s ease-out;
        `;
        
        notification.textContent = message;
        document.body.appendChild(notification);
        
        setTimeout(() => {
          if (notification.parentNode) {
            notification.style.animation = 'slideOut 0.3s ease-out';
            setTimeout(() => {
              if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
              }
            }, 300);
          }
        }, 5000);
        
        // Add animation styles
        if (!document.querySelector('#notification-styles')) {
          const style = document.createElement('style');
          style.id = 'notification-styles';
          style.textContent = `
            @keyframes slideIn {
              from { transform: translateX(100%); opacity: 0; }
              to { transform: translateX(0); opacity: 1; }
            }
            @keyframes slideOut {
              from { transform: translateX(0); opacity: 1; }
              to { transform: translateX(100%); opacity: 0; }
            }
          `;
          document.head.appendChild(style);
        }
      }
    }

    // Initialize the manager
    document.addEventListener('DOMContentLoaded', () => {
      window.formSubmissionManager = new FormSubmissionManager();
    });

  })();
}
</script>
