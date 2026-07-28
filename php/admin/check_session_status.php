<?php
// form_and_cleanup.php - Combined file for image staging, form handling, and cleanup logic


// --- 1. CONFIGURATION ---
// IMPORTANT: Ensure $category is set correctly based on your form logic
 // Replace with your actual category variable if different
$sessionKey = 'pending_' . $category;

// --- 2. BROWSER CACHING PREVENTION ---
// Forces the browser to request a fresh page, preventing "ghost images" on Back/Refresh.
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// --- 3. HANDLE INCOMING CLEANUP REQUEST (The Beacon POST) ---
// This handles the navigator.sendBeacon request fired from the JavaScript 'beforeunload' event.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && 
    isset($_SERVER['CONTENT_TYPE']) && 
    strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) {
    
    // Read the JSON data sent by the JavaScript navigator.sendBeacon
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);

    // If the beacon signals a full cleanup (due to abandonment/refresh)
    if (isset($data['action']) && $data['action'] === 'clear_all') {
        // --- CLEANUP LOGIC ---
        if (isset($_SESSION[$sessionKey]['images'])) {
            $imagePaths = $_SESSION[$sessionKey]['images'];
            foreach ($imagePaths as $imagePath) {
                // WARNING: Ensure $imagePath is safe and points to a temporary file location.
                if (file_exists($imagePath)) {
                    @unlink($imagePath); // Delete the temporary file
                }
            }
            $_SESSION[$sessionKey]['images'] = []; // Clear the session array
        }
        
        // Respond to the beacon request (optional, but good practice)
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => 'Images cleaned by beacon.']);
        exit();
    }
}


// --- 4. SESSION DEDUPLICATION AND DISPLAY SETUP ---
// Deduplicate the session array on every load (ensures clean state)
if (isset($_SESSION[$sessionKey]['images'])) {
    $_SESSION[$sessionKey]['images'] = array_values(array_unique($_SESSION[$sessionKey]['images']));
}

$imagePaths = $_SESSION[$sessionKey]['images'] ?? [];
$imagePaths = array_values(array_unique($imagePaths)); // Final dedupe before rendering
?>


        
        <?php foreach ($imagePaths as $path): ?>
            <input type="hidden" name="existing_images[]" value="<?= ($path) ?>">
        <?php endforeach; ?>
        
        <div class="form-group">
            <label for="images" class="required"><?= ($category) ?> Images</label>
            <input type="file" name="images[]" id="images" class="form-control" multiple accept="image/*" <?= empty($imagePaths) ? 'required' : '' ?>>
            <small>You can select multiple images (max 10)</small>
            <small id="file-display" class="form-text text-muted">No files chosen</small>
            <small id="count-display" class="form-text text-muted"></small>
            <small id="upload-error" class="text-danger mt-2" style="display:none;"></small>
            <div class="image-preview" id="image-preview" style="margin-top: 10px;"></div>
        </div>

    <script>
    // --- JS CONFIGURATION ---
    const CATEGORY = '<?php echo $category; ?>';
    const CLEANUP_URL = window.location.href; // Send beacon to this file
    const MAX_TOTAL_SIZE = 12 * 1024 * 1024; // 12 MB
    const MAX_TOTAL_IMAGES = 10;
    // -------------------------

    let selectedFiles = []; // For newly selected files
    // The Guard Flag: true = submission is happening, skip cleanup. false = user is abandoning, run cleanup.
    let isSafeToExit = false; 
    let hasExistingImages = <?= !empty($imagePaths) ? 'true' : 'false' ?>;
    let isInitialized = false;

    // --- Core Initialization ---
    document.addEventListener('DOMContentLoaded', function() {
        if (isInitialized) return;
        isInitialized = true;
        
        // Initial clean/display
        cleanAllDuplicates();
        updateFileInputDisplay();
        updatePreview();
        
        const form = document.getElementById('image-upload-form');
        if (form) {
            // A. Submission Guard & Validation
            form.addEventListener('submit', function(e) {
                cleanAllDuplicates();
                
                const totalFiles = selectedFiles.length + document.querySelectorAll('input[name="existing_images[]"]').length;
                if (totalFiles === 0) {
                    e.preventDefault();
                    showError('Please upload at least one image');
                    return false;
                }

                // Set guard flag and prevent double submission
                isSafeToExit = true; 
                if (this.getAttribute('data-submitting') === 'true') {
                    e.preventDefault();
                    return false;
                }
                this.setAttribute('data-submitting', 'true');
                return true;
            });
        }
    });
    
    // B. Cleanup Trigger (Runs on Browser Back, Refresh, or Close)
    window.addEventListener('beforeunload', function (e) {
        // Only proceed with cleanup if the exit is NOT safe (i.e., not a submission).
        if (!isSafeToExit) {
            const data = JSON.stringify({ 
                action: 'clear_all', 
                category: CATEGORY 
            });
            const blob = new Blob([data], {type: 'application/json'});
            // Send beacon to THIS file's PHP section
            navigator.sendBeacon(CLEANUP_URL, blob);
        }
    });

    // C. Pageshow (Handles Back Button from Payment)
    window.addEventListener('pageshow', function(event) {
        // 1. Reset the flag immediately upon entering the page. 
        isSafeToExit = false;

        // 2. If the page was loaded from the browser's cache (bfcache), force a hard reload.
        if (event.persisted) {
            // The reload will trigger 'beforeunload' first, which executes cleanup (if isSafeToExit=false).
            window.location.reload(); 
        }
    });
    
    // --- Duplicate Cleaning and Utility Functions ---
    
    // Aggressive duplicate cleaning (DOM only)
    function cleanAllDuplicates() {
        // 1. Clean existing_images[] duplicates
        const existingInputs = Array.from(document.querySelectorAll('input[name="existing_images[]"]'));
        const seenPaths = new Map();
        
        existingInputs.forEach(input => {
            const path = input.value.trim();
            if (!path || seenPaths.has(path)) {
                input.remove(); // Remove duplicate input element
            } else {
                seenPaths.set(path, input);
            }
        });
        
        // 2. Clean removed_images[] duplicates and remove existing images that are in removed list
        const removedInputs = Array.from(document.querySelectorAll('input[name="removed_images[]"]'));
        const seenRemovedPaths = new Set();
        
        removedInputs.forEach(input => {
            const path = input.value.trim();
            if (!path || seenRemovedPaths.has(path)) {
                input.remove(); // Remove duplicate removed input element
            } else {
                seenRemovedPaths.add(path);
            }
            
            // Also remove existing_images[] if it's found in the removed list
            document.querySelectorAll('input[name="existing_images[]"]').forEach(existingInput => {
                if (existingInput.value.trim() === path) {
                    existingInput.remove();
                }
            });
        });
    }
    
    // File input change handler
    document.getElementById("images").addEventListener("change", function(event) {
        const fileInput = event.target;
        const errorEl = document.getElementById("upload-error");
        const newFiles = Array.from(fileInput.files);
        
        cleanAllDuplicates();
        
        const existingFileNames = Array.from(document.querySelectorAll('input[name="existing_images[]"]'))
            .map(input => {
                const path = input.value.trim();
                return path.substring(path.lastIndexOf('/') + 1);
            });
        
        const currentExistingCount = document.querySelectorAll('input[name="existing_images[]"]').length;
        let currentTotalImages = currentExistingCount + selectedFiles.length;
        
        let addedFiles = 0;
        let skippedFiles = 0;
        let totalSize = selectedFiles.reduce((sum, f) => sum + f.size, 0);
        const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        
        errorEl.style.display = 'none';
        errorEl.textContent = '';
        
        const originalSelectedFilesLength = selectedFiles.length;

        newFiles.forEach(file => {
            if (!allowedTypes.includes(file.type)) {
                errorEl.textContent = `❌ ${file.name} is invalid. Only JPG, JPEG, and PNG are allowed.`;
                errorEl.style.display = 'block';
                skippedFiles++;
                return;
            }

            if (currentTotalImages + addedFiles >= MAX_TOTAL_IMAGES) {
                errorEl.textContent = `❌ You can upload up to ${MAX_TOTAL_IMAGES} images only.`;
                errorEl.style.display = 'block';
                skippedFiles++;
                return;
            }

            const isDuplicateInSelection = selectedFiles.some(existingFile =>
                existingFile.name === file.name && existingFile.size === file.size
            );

            const isDuplicateInExisting = existingFileNames.includes(file.name);

            if (isDuplicateInSelection || isDuplicateInExisting) {
                errorEl.textContent = `⚠️ ${file.name} already added or exists.`;
                errorEl.style.display = 'block';
                skippedFiles++;
                return;
            }

            totalSize += file.size;
            if (totalSize > MAX_TOTAL_SIZE) {
                errorEl.textContent = `❌ Total image size exceeds 12MB limit.`;
                errorEl.style.display = 'block';
                totalSize -= file.size; // Subtract file size back
                skippedFiles++;
                return;
            }

            selectedFiles.push(file);
            addedFiles++;
        });
        
        if (addedFiles > 0 && skippedFiles === 0) {
            errorEl.style.display = 'none';
        } else if (skippedFiles > 0) {
            errorEl.textContent += ` ${skippedFiles} image(s) were skipped.`;
            errorEl.style.display = 'block';
        }

        updatePreview();
        updateFileInputDisplay();
    });
    
    // Utility functions for preview and display
    function showError(message) {
        const errorEl = document.getElementById('upload-error');
        errorEl.textContent = message;
        errorEl.style.display = 'block';
        setTimeout(() => errorEl.style.display = 'none', 5000);
    }
    
    function hideError() {
        const errorEl = document.getElementById('upload-error');
        if (errorEl) {
            errorEl.style.display = 'none';
            errorEl.textContent = '';
        }
    }
    
    function updateFileInputDisplay() {
        cleanAllDuplicates();
        
        const fileDisplay = document.getElementById("file-display");
        const countDisplay = document.getElementById("count-display");
        const existingCount = document.querySelectorAll('input[name="existing_images[]"]').length;
        const totalFiles = selectedFiles.length + existingCount;
        
        fileDisplay.textContent = totalFiles > 0
            ? `${totalFiles} file${totalFiles !== 1 ? 's' : ''} selected`
            : "No files chosen";
        
        countDisplay.textContent = `${totalFiles}/${MAX_TOTAL_IMAGES} images`;
        
        if (totalFiles >= MAX_TOTAL_IMAGES) {
            countDisplay.className = "form-text text-danger";
            countDisplay.innerHTML = `<strong>${totalFiles}/${MAX_TOTAL_IMAGES} images - Maximum reached!</strong>`;
        } else if (totalFiles >= MAX_TOTAL_IMAGES - 2) {
            countDisplay.className = "form-text text-warning";
        } else {
            countDisplay.className = "form-text text-muted";
        }
        
        const fileInput = document.getElementById("images");
        if (fileInput) {
            // Set required attribute based on if any images are currently staged
            fileInput.required = !hasExistingImages && totalFiles === 0;
        }
    }
    
    function updatePreview() {
        const previewContainer = document.getElementById("image-preview");
        if (!previewContainer) return;
        
        cleanAllDuplicates();
        previewContainer.innerHTML = "";
        
        const existingInputs = Array.from(document.querySelectorAll('input[name="existing_images[]"]'));
        hasExistingImages = existingInputs.length > 0;
        
        // 1. Display existing images from session
        const uniqueExistingImages = new Map();
        existingInputs.forEach((input) => {
            const imagePath = input.value.trim();
            if (imagePath && !uniqueExistingImages.has(imagePath)) {
                uniqueExistingImages.set(imagePath, input);
            }
        });
        
        uniqueExistingImages.forEach((input, imagePath) => {
            const imgContainer = document.createElement("div");
            imgContainer.className = "image-container";
            imgContainer.style.cssText = "position:relative;margin:5px;display:inline-block;";

            const img = document.createElement("img");
            img.src = imagePath;
            img.style.cssText = "width:100px;height:100px;object-fit:cover;border:1px solid #ccc;";
            img.onerror = function() {
                this.style.opacity = '0.5';
                this.style.border = '1px dashed red';
                this.title = 'Image not found/deleted';
            };

            const removeBtn = document.createElement("button");
            removeBtn.innerHTML = "&times;";
            removeBtn.type = "button";
            removeBtn.style.cssText = `
                position:absolute;top:-1px;right:-2px;width:24px;height:24px;background:#f44336;
                color:white;border:none;border-radius:50%;cursor:pointer;font-size:14px;
                display:flex;align-items:center;justify-content:center;z-index:10;`;

            removeBtn.onclick = async function(e) {
                e.preventDefault();
                e.stopPropagation();
                if (!confirm('Are you sure you want to permanently delete this image from the server?')) return;

                removeBtn.disabled = true;
                removeBtn.innerHTML = '<span style="display:inline-block;width:12px;height:12px;border:2px solid transparent;border-top-color:white;border-radius:50%;animation:spin 1s linear infinite"></span>';

                try {
                    // Send delete request to a dedicated delete endpoint (assuming you have delete_temp_image.php)
                    const response = await fetch('delete_temp_image.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ image: imagePath })
                    });
                    
                    if (response.redirected) {
                        window.location.href = response.url;
                        return;
                    }

                    const data = await response.json();
                    if (data.success) {
                        imgContainer.remove();
                        
                        // Remove all matching inputs
                        document.querySelectorAll('input[name="existing_images[]"]').forEach(inp => {
                            if (inp.value.trim() === imagePath) {
                                inp.remove();
                            }
                        });
                        
                        // Add to removed list (to confirm deletion on submission if needed)
                        const removedInput = document.createElement('input');
                        removedInput.type = 'hidden';
                        removedInput.name = 'removed_images[]';
                        removedInput.value = imagePath;
                        document.querySelector('form').appendChild(removedInput);

                        cleanAllDuplicates();
                        updateFileInputDisplay();
                        hideError();
                    } else {
                        alert(data.error || "Error deleting image. File may be gone, but session is out of sync.");
                        // Force a refresh to sync session state
                        window.location.reload(); 
                    }
                } catch (error) {
                    alert("An error occurred: " + error);
                } finally {
                    removeBtn.disabled = false;
                    removeBtn.innerHTML = "&times;";
                }
            };

            imgContainer.appendChild(img);
            imgContainer.appendChild(removeBtn);
            previewContainer.appendChild(imgContainer);
        });
        
        // 2. Display new file previews
        const availableSlots = MAX_TOTAL_IMAGES - uniqueExistingImages.size;
        
        // Filter out files that exceed max slots
        const filesToDisplay = selectedFiles.slice(0, availableSlots);
        
        filesToDisplay.forEach((file) => {
            const imgContainer = document.createElement("div");
            imgContainer.className = "image-container";
            imgContainer.style.cssText = "position:relative;margin:5px;display:inline-block;";

            const img = document.createElement("img");
            const reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);
            img.style.cssText = "width:100px;height:100px;object-fit:cover;border:1px solid #ccc;";

            const removeBtn = document.createElement("button");
            removeBtn.innerHTML = "&times;";
            removeBtn.type = "button";
            removeBtn.style.cssText = `
                position:absolute;top:-8px;right:-8px;width:24px;height:24px;background:#f44336;
                color:white;border:none;border-radius:50%;cursor:pointer;font-size:14px;
                display:flex;align-items:center;justify-content:center;z-index:10;`;

            removeBtn.onclick = function(e) {
                e.preventDefault();
                e.stopPropagation();
                if (confirm('Remove this image from selection?')) {
                    const actualIndex = selectedFiles.indexOf(file);
                    if (actualIndex > -1) {
                        selectedFiles.splice(actualIndex, 1);
                    }
                    updatePreview();
                    updateFileInputDisplay();
                    hideError();
                }
            };

            imgContainer.appendChild(img);
            imgContainer.appendChild(removeBtn);
            previewContainer.appendChild(imgContainer);
        });
        
        // Update file input to only contain files within limits
        const dataTransfer = new DataTransfer();
        const filesToKeep = selectedFiles.slice(0, availableSlots);
        filesToKeep.forEach(file => dataTransfer.items.add(file));
        
        const fileInput = document.getElementById("images");
        if (fileInput) {
            fileInput.files = dataTransfer.files;
        }
        
        selectedFiles = filesToKeep;
        updateFileInputDisplay();
    }
    
    // Periodic cleanup (Runs in background while tab is focused)
    setInterval(() => {
        if (document.hasFocus()) {
            cleanAllDuplicates();
        }
    }, 2000);
    
    </script>

