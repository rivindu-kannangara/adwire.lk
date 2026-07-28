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
           
          <div class="navbar-brand ms-auto" id="post_ad2" >
              <a href="categories.php">Post Free Ad</a>
          </div>
          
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

            <div class="post_ad1">
              <a href="categories.php">Post Free Ad</a>
            </div>

           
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


       <script type="text/javascript">
       var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
       (function(){
       var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
       s1.async=true;
       s1.src='https://embed.tawk.to/68ef1d8017b5211951235303/1j7j0mfuh';
       s1.charset='UTF-8';
       s1.setAttribute('crossorigin','*');
       s0.parentNode.insertBefore(s1,s0);
       })();
       </script>
<script>
// Add this to your main layout file - works for all forms
document.addEventListener('DOMContentLoaded', function() {
    // Intercept ALL form submissions
    document.addEventListener('submit', function(e) {
        const form = e.target;
        
        // Check if this is an ad submission form
        if (form.method.toLowerCase() === 'post' && 
            (form.querySelector('[name*="_ad_category"]') || 
             form.querySelector('[name*="product_price"]'))) {
            
            e.preventDefault(); // Stop normal form submission
            
            // Show loading state
            const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
            const originalText = submitBtn.value || submitBtn.textContent;
            
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.value = 'Posting Ad...';
                if (submitBtn.textContent) submitBtn.textContent = 'Posting Ad...';
            }
            
            // Create FormData object
            const formData = new FormData(form);
            
            // Submit via AJAX in background
            fetch(form.action, {
                method: 'POST',
                body: formData,
                // This keeps the request alive even if user leaves
                keepalive: true
            })
            .then(response => {
                if (response.redirected) {
                    // If redirect happens, follow it
                    return response.text().then(() => {
                        window.location.href = response.url;
                    });
                }
                
                // Check if response contains error indicators
                if (!response.ok) {
                    throw new Error('Server error: ' + response.status);
                }
                
                return response.text();
            })
            .then(data => {
                // Check if response contains PHP errors or success
                if (data.includes('error') || data.includes('Error') || data.includes('exception') || data.includes('Exception')) {
                    throw new Error('Server processing error');
                }
                
                // Handle success based on category
                const categories = {
                    'accessory': 'accessory_payment_success.php?status=success',
                    'vehicle': 'vehicle_payment_success.php?status=success',
                    'pet': 'pet_payment_success.php?status=success',
                    'electric': 'electric_payment_success.php?status=success',
                    'job': 'job_payment_success.php?status=success',
                    'property': 'property_payment_success.php?status=success',
                    'service': 'service_payment_success.php?status=success',
                    'entertainment': 'entertainment_payment_success.php?status=success',
                    'education': 'education_payment_success.php?status=success',
                    'other': 'other_payment_success.php?status=success',
                    'agriculture': 'agriculture_payment_success.php?status=success',
                    'fashion': 'fashion_payment_success.php?status=success'
                };
                
                // Find which category this form belongs to - IMPROVED VEHICLE DETECTION
                let redirectUrl = 'adminpanel.php?status=success'; // Default fallback
                let detectedCategory = null;
                
                // DEBUG: Log form details for troubleshooting
                console.log('Form action:', form.action);
                console.log('Form fields:', Array.from(form.elements).map(el => el.name));
                
                // Method 1: Check for specific vehicle form fields FIRST
                const vehicleFields = [
                    'vehicle_ad_category',
                    'vehicle_type',
                    'vehicle_brand', 
                    'vehicle_model',
                    'vehicle_year',
                    'vehicle_fuel_type',
                    'vehicle_transmission'
                ];
                
                for (const fieldName of vehicleFields) {
                    if (form.querySelector(`[name="${fieldName}"]`)) {
                        detectedCategory = 'vehicle';
                        console.log('Detected vehicle via field:', fieldName);
                        break;
                    }
                }
                
                // Method 2: Check form action URL for vehicle patterns
                if (!detectedCategory) {
                    const vehiclePatterns = [
                        /vehicle/i,
                        /veh_/i,
                        /_vehicle/i,
                        /\/vehicle/i
                    ];
                    
                    for (const pattern of vehiclePatterns) {
                        if (pattern.test(form.action)) {
                            detectedCategory = 'vehicle';
                            console.log('Detected vehicle via action pattern:', pattern);
                            break;
                        }
                    }
                }
                
                // Method 3: Check for specific form field names for all categories
                if (!detectedCategory) {
                    const categoryFields = {
                        'accessory_ad_category': 'accessory',
                        'vehicle_ad_category': 'vehicle', 
                        'pet_ad_category': 'pet',
                        'electric_ad_category': 'electric',
                        'job_ad_category': 'job',
                        'property_ad_category': 'property',
                        'service_ad_category': 'service',
                        'entertainment_ad_category': 'entertainment',
                        'education_ad_category': 'education',
                        'other_ad_category': 'other',
                        'agriculture_ad_category': 'agriculture',
                        'fashion_ad_category': 'fashion'
                    };
                    
                    for (const [fieldName, category] of Object.entries(categoryFields)) {
                        if (form.querySelector(`[name="${fieldName}"]`)) {
                            detectedCategory = category;
                            console.log('Detected category via field:', fieldName, '->', category);
                            break;
                        }
                    }
                }
                
                // Method 4: Check for hidden category fields
                if (!detectedCategory) {
                    const hiddenCategory = form.querySelector('input[type="hidden"][name*="category"]');
                    if (hiddenCategory && hiddenCategory.value) {
                        const value = hiddenCategory.value.toLowerCase();
                        for (const category of Object.keys(categories)) {
                            if (value.includes(category)) {
                                detectedCategory = category;
                                console.log('Detected category via hidden field:', value, '->', category);
                                break;
                            }
                        }
                    }
                }
                
                // Method 5: Check response data for specific patterns
                if (!detectedCategory && data) {
                    const categoryPatterns = {
                        'accessory': /accessory_ad_|accessory_category|addcategory.*accessory/i,
                        'vehicle': /vehicle_ad_|vehicle_category|addcategory.*vehicle|vehicle_payment/i,
                        'pet': /pet_ad_|pet_category|addcategory.*pet/i,
                        'electric': /electric_ad_|electric_category|addcategory.*electric/i,
                        'job': /job_ad_|job_category|addcategory.*job/i,
                        'property': /property_ad_|property_category|addcategory.*property/i,
                        'service': /service_ad_|service_category|addcategory.*service/i,
                        'entertainment': /entertainment_ad_|entertainment_category|addcategory.*entertainment/i,
                        'education': /education_ad_|education_category|addcategory.*education/i,
                        'other': /other_ad_category|addcategory.*other/i,
                        'agriculture': /agriculture_ad_|agriculture_category|addcategory.*agriculture/i,
                        'fashion': /fashion_ad_|fashion_category|addcategory.*fashion/i
                    };
                    
                    for (const [category, pattern] of Object.entries(categoryPatterns)) {
                        if (pattern.test(data)) {
                            detectedCategory = category;
                            console.log('Detected category via data pattern:', category);
                            break;
                        }
                    }
                }
                
                // SPECIAL FALLBACK: If vehicle detection failed but we have vehicle fields
                if (!detectedCategory) {
                    // Check if any vehicle-related fields exist in the form
                    const hasVehicleFields = form.querySelector('[name*="vehicle"]');
                    if (hasVehicleFields) {
                        detectedCategory = 'vehicle';
                        console.log('Fallback detection: Found vehicle fields');
                    }
                }
                
                // Set redirect URL based on detected category
                if (detectedCategory && categories[detectedCategory]) {
                    redirectUrl = categories[detectedCategory];
                } else {
                    console.warn('No category detected, using default admin panel');
                }
                
                console.log('Final detection - Category:', detectedCategory, 'Redirecting to:', redirectUrl);
                
                // Redirect to success page
                window.location.href = redirectUrl;
            })
            .catch(error => {
                console.error('Ad submission error:', error);
                
                // Re-enable button on error
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.value = originalText;
                    if (submitBtn.textContent) submitBtn.textContent = originalText;
                }
                
                // Redirect to adminpanel.php with error parameter
                window.location.href = 'adminpanel.php?status=error&message=' + encodeURIComponent(error.message);
            });
        }
    });
});
</script>

<?php include('../whatsapp.php'); ?>

