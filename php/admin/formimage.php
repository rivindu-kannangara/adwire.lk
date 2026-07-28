<?php

$sessionKey = 'pending_' . $category;

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && 
    isset($_SERVER['CONTENT_TYPE']) && 
    strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) {
    
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);

    if (isset($data['action']) && $data['action'] === 'clear_all') {
        if (isset($_SESSION[$sessionKey]['images'])) {
            $imagePaths = $_SESSION[$sessionKey]['images'];
            foreach ($imagePaths as $imagePath) {
                if (file_exists($imagePath)) {
                    @unlink($imagePath); 
                }
            }
            $_SESSION[$sessionKey]['images'] = [];
        }
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => 'Images cleaned by beacon.']);
        exit();
    }
}

if (isset($_SESSION[$sessionKey]['images'])) {
    $_SESSION[$sessionKey]['images'] = array_values(array_unique($_SESSION[$sessionKey]['images']));
}

$imagePaths = $_SESSION[$sessionKey]['images'] ?? [];
$imagePaths = array_values(array_unique($imagePaths)); 
?>

<style>
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
.text-danger  { color: #dc3545; }
.text-warning { color: #ffc107; }
.text-muted   { color: #6c757d; }
.upload-btn-wrapper { display: block; flex-wrap: wrap; }
.upload-btn {
    padding: 10px 18px;
    background: linear-gradient(rgb(255,162,0), rgba(239,141,14,1));
    color: white; border: none; border-radius: 5px;
    font-size: 14px; font-weight: 500; cursor: pointer;
    display: flex; align-items: center; gap: 8px; transition: background 0.2s;
}
.upload-btn:hover { background: linear-gradient(rgba(243,161,21,1), rgb(255,140,0)); }
.btn-icon { font-size: 18px; font-weight: bold; }
input[type="file"] {
    position: absolute; width: 1px; height: 1px;
    padding: 0; margin: -1px; overflow: hidden;
    clip: rect(0,0,0,0); border: 0;
}
</style>

<?php foreach ($imagePaths as $path): ?>
    <input type="hidden" name="existing_images[]" value="<?= htmlspecialchars($path) ?>">
<?php endforeach; ?>

<div class="form-group">
    <label for="images" class="required">Advertisement Images</label>
    <div class="upload-btn-wrapper">
        <button type="button" class="upload-btn">
            <span class="btn-icon">+</span>
            <span class="btn-text">Add Images</span>
        </button>
        <input type="file" name="images[]" id="images" multiple accept="image/*"
               <?= empty($imagePaths) ? 'required' : '' ?>>
    </div>
    <small>You can select multiple images (max 10)</small>
    <small id="file-display" class="form-text text-muted">No files chosen</small>
    <small id="count-display" class="form-text text-muted"></small>
    <small id="upload-error" class="text-danger mt-2" style="display:none;"></small>
    <div class="image-preview" id="image-preview" style="margin-top:10px;"></div>
</div>

<script>
const CATEGORY         = '<?php echo addslashes($category); ?>';
const CLEANUP_URL      = window.location.href;
const MAX_TOTAL_SIZE   = 12 * 1024 * 1024;
const MAX_TOTAL_IMAGES = 10;

let selectedFiles     = [];
let isSafeToExit      = false;
let hasExistingImages = <?= !empty($imagePaths) ? 'true' : 'false' ?>;
let isInitialized     = false;

function sendCleanupBeacon() {
    navigator.sendBeacon(CLEANUP_URL, new Blob(
        [JSON.stringify({ action: 'clear_all', category: CATEGORY })],
        { type: 'application/json' }
    ));
}

function clearUIImages() {
    document.querySelectorAll('input[name="existing_images[]"]').forEach(i => i.remove());
    const preview = document.getElementById('image-preview');
    if (preview) preview.innerHTML = '';
    selectedFiles = []; hasExistingImages = false;
    const fi = document.getElementById('images');
    if (fi) { try { fi.value = ''; } catch(e) {} try { fi.files = new DataTransfer().files; } catch(e) {} }
    updateFileInputDisplay();
}

function showError(message, type = 'error') {
    const el = document.getElementById('upload-error');
    if (!el) return;
    el.textContent = message; el.style.display = 'block';
    el.style.color = type === 'success' ? '#28a745' : '#dc3545';
    setTimeout(() => { el.style.display = 'none'; el.style.color = ''; }, 4000);
}
function hideError() {
    const el = document.getElementById('upload-error');
    if (!el) return;
    el.style.display = 'none'; el.textContent = ''; el.style.color = '';
}

function cleanAllDuplicates() {
    const seen = new Map();
    document.querySelectorAll('input[name="existing_images[]"]').forEach(input => {
        const path = input.value.trim();
        if (!path || seen.has(path)) { input.remove(); } else { seen.set(path, input); }
    });
    const seenRemoved = new Set();
    document.querySelectorAll('input[name="removed_images[]"]').forEach(input => {
        const path = input.value.trim();
        if (!path || seenRemoved.has(path)) { input.remove(); return; }
        seenRemoved.add(path);
        document.querySelectorAll('input[name="existing_images[]"]').forEach(ei => {
            if (ei.value.trim() === path) ei.remove();
        });
    });
}

function updateFileInputDisplay() {
    cleanAllDuplicates();
    const existingCount = document.querySelectorAll('input[name="existing_images[]"]').length;
    const totalFiles    = selectedFiles.length + existingCount;
    const fileDisplay   = document.getElementById('file-display');
    const countDisplay  = document.getElementById('count-display');
    if (fileDisplay) {
        fileDisplay.textContent = totalFiles > 0
            ? `${totalFiles} file${totalFiles !== 1 ? 's' : ''} selected` : 'No files chosen';
    }
    if (countDisplay) {
        if (totalFiles >= MAX_TOTAL_IMAGES) {
            countDisplay.className = 'form-text text-danger';
            countDisplay.innerHTML = `<strong>${totalFiles}/${MAX_TOTAL_IMAGES} images - Maximum reached!</strong>`;
        } else if (totalFiles >= MAX_TOTAL_IMAGES - 2) {
            countDisplay.className = 'form-text text-warning';
            countDisplay.textContent = `${totalFiles}/${MAX_TOTAL_IMAGES} images`;
        } else {
            countDisplay.className = 'form-text text-muted';
            countDisplay.textContent = `${totalFiles}/${MAX_TOTAL_IMAGES} images`;
        }
    }
    const fileInput = document.getElementById('images');
    if (fileInput) fileInput.required = !hasExistingImages && totalFiles === 0;
}

function updatePreview() {
    const previewContainer = document.getElementById('image-preview');
    if (!previewContainer) return;
    cleanAllDuplicates();
    previewContainer.innerHTML = '';

    const existingInputs = Array.from(document.querySelectorAll('input[name="existing_images[]"]'));
    hasExistingImages = existingInputs.length > 0;

    const uniqueExisting = new Map();
    existingInputs.forEach(input => {
        const path = input.value.trim();
        if (path && !uniqueExisting.has(path)) uniqueExisting.set(path, input);
    });

    uniqueExisting.forEach((input, imagePath) => {
        const imgContainer = document.createElement('div');
        imgContainer.className = 'image-container';
        imgContainer.style.cssText = 'position:relative;margin:5px;display:inline-block;';

        const img = document.createElement('img');
        img.src = imagePath;
        img.style.cssText = 'width:100px;height:100px;object-fit:cover;border:1px solid #ccc;';
        img.onerror = function() {
            this.style.opacity = '0.5'; this.style.border = '1px dashed red';
            const et = document.createElement('div');
            et.textContent = '❌ Missing';
            et.style.cssText = 'position:absolute;top:35%;width:100%;text-align:center;font-size:10px;color:red;';
            this.parentNode.appendChild(et);
        };

        const removeBtn = document.createElement('button');
        removeBtn.innerHTML = '&times;'; removeBtn.type = 'button';
        removeBtn.style.cssText = `
            position:absolute;top:-1px;right:-2px;width:24px;height:24px;background:#f44336;
            color:white;border:none;border-radius:50%;cursor:pointer;font-size:14px;
            display:flex;align-items:center;justify-content:center;z-index:10;`;

removeBtn.onclick = async function(e) {
    e.preventDefault();
    e.stopPropagation();
    if (!confirm('Are you sure you want to permanently delete this staged image?')) return;

    removeBtn.disabled = true;
    removeBtn.innerHTML = '<span style="display:inline-block;width:12px;height:12px;border:2px solid transparent;border-top-color:white;border-radius:50%;animation:spin 1s linear infinite"></span>';

    try {
        const response = await fetch('delete_temp_image.php', {
            method:      'POST',
            credentials: 'same-origin',
            headers:     { 'Content-Type': 'application/json' },
            body:        JSON.stringify({ image: imagePath, category: CATEGORY })
        });

        if (response.redirected) { window.location.href = response.url; return; }

        const rawText = await response.text();
        let data;
        try {
            data = JSON.parse(rawText);
        } catch (parseErr) {
            const readable = rawText.replace(/<[^>]*>/g, '').replace(/\s+/g, ' ').trim();
            showError('Server error: ' + readable.substring(0, 120));
            removeBtn.disabled = false;
            removeBtn.innerHTML = '&times;';
            return;
        }

        if (data.success) {

            // Step 1: Remove this image container from DOM immediately
            imgContainer.remove();

            // Step 2: Remove ALL existing_images[] hidden inputs
            document.querySelectorAll('input[name="existing_images[]"]').forEach(i => i.remove());

            // Step 3: Rebuild hidden inputs from server session truth
            const form = document.querySelector('form');
            if (data.images && data.images.length > 0) {
                data.images.forEach(path => {
                    const hi   = document.createElement('input');
                    hi.type    = 'hidden';
                    hi.name    = 'existing_images[]';
                    hi.value   = path;
                    form.appendChild(hi);
                });
            }

            // Step 4: Track this path as removed
            const removedInput   = document.createElement('input');
            removedInput.type    = 'hidden';
            removedInput.name    = 'removed_images[]';
            removedInput.value   = imagePath;
            form.appendChild(removedInput);

            // Step 5: Clean duplicates
            cleanAllDuplicates();

            // Step 6: THIS was the missing piece — rebuild preview and file input
            // so DataTransfer, selectedFiles, and hasExistingImages all sync up
            selectedFiles = [];
            const fi = document.getElementById('images');
            if (fi) {
                try { fi.value = ''; } catch(e) {}
                try { fi.files = new DataTransfer().files; } catch(e) {}
            }

            // Step 7: Rebuild preview from scratch with current state
            updatePreview();

            // Step 8: Update counts and required flag
            hasExistingImages = document.querySelectorAll('input[name="existing_images[]"]').length > 0;
            updateFileInputDisplay();
            hideError();

        } else {
            showError('Delete failed: ' + (data.error || 'Unknown error'));
        }

    } catch (err) {
        showError('Network error: ' + err.message);
    } finally {
        removeBtn.disabled = false;
        removeBtn.innerHTML = '&times;';
    }
};

        imgContainer.appendChild(img); imgContainer.appendChild(removeBtn);
        previewContainer.appendChild(imgContainer);
    });

    const availableSlots = MAX_TOTAL_IMAGES - uniqueExisting.size;
    const filesToDisplay = selectedFiles.slice(0, availableSlots);

    filesToDisplay.forEach(file => {
        const imgContainer = document.createElement('div');
        imgContainer.className = 'image-container';
        imgContainer.style.cssText = 'position:relative;margin:5px;display:inline-block;';
        const img = document.createElement('img');
        img.style.cssText = 'width:100px;height:100px;object-fit:cover;border:1px solid #ccc;';
        const reader = new FileReader();
        reader.onload = ev => { img.src = ev.target.result; };
        reader.readAsDataURL(file);
        const removeBtn = document.createElement('button');
        removeBtn.innerHTML = '&times;'; removeBtn.type = 'button';
        removeBtn.style.cssText = `
            position:absolute;top:-8px;right:-8px;width:24px;height:24px;background:#f44336;
            color:white;border:none;border-radius:50%;cursor:pointer;font-size:14px;
            display:flex;align-items:center;justify-content:center;z-index:10;`;
        removeBtn.onclick = function(ev) {
            ev.preventDefault(); ev.stopPropagation();
            if (confirm('Remove this image from selection?')) {
                const idx = selectedFiles.indexOf(file);
                if (idx > -1) selectedFiles.splice(idx, 1);
                updatePreview(); updateFileInputDisplay(); hideError();
            }
        };
        imgContainer.appendChild(img); imgContainer.appendChild(removeBtn);
        previewContainer.appendChild(imgContainer);
    });

    const dt = new DataTransfer();
    filesToDisplay.forEach(f => dt.items.add(f));
    const fileInput = document.getElementById('images');
    if (fileInput) fileInput.files = dt.files;
    selectedFiles = filesToDisplay;
    updateFileInputDisplay();
}

const imagesInput = document.getElementById('images');
if (imagesInput) {
    imagesInput.addEventListener('change', function(event) {
        const errorEl = document.getElementById('upload-error');
        const newFiles = Array.from(event.target.files);
        cleanAllDuplicates();
        const existingFileNames = Array.from(document.querySelectorAll('input[name="existing_images[]"]'))
            .map(i => { const p = i.value.trim(); return p.substring(p.lastIndexOf('/') + 1); });
        const currentExistingCount = document.querySelectorAll('input[name="existing_images[]"]').length;
        let currentTotal = currentExistingCount + selectedFiles.length;
        let addedFiles = 0, skippedFiles = 0;
        let totalSize = selectedFiles.reduce((sum, f) => sum + f.size, 0);
        const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        errorEl.style.display = 'none'; errorEl.textContent = ''; errorEl.style.color = '';
        newFiles.forEach(file => {
            if (!allowedTypes.includes(file.type)) {
                errorEl.textContent = `❌ ${file.name} is invalid. Only JPG, JPEG, and PNG are allowed.`;
                errorEl.style.display = 'block'; skippedFiles++; return;
            }
            if (currentTotal + addedFiles >= MAX_TOTAL_IMAGES) {
                errorEl.textContent = `❌ You can upload up to ${MAX_TOTAL_IMAGES} images only.`;
                errorEl.style.display = 'block'; skippedFiles++; return;
            }
            if (selectedFiles.some(f => f.name === file.name && f.size === file.size) || existingFileNames.includes(file.name)) {
                errorEl.textContent = `⚠️ ${file.name} already added or exists.`;
                errorEl.style.display = 'block'; skippedFiles++; return;
            }
            totalSize += file.size;
            if (totalSize > MAX_TOTAL_SIZE) {
                errorEl.textContent = `❌ Total image size exceeds 12MB limit.`;
                errorEl.style.display = 'block'; totalSize -= file.size; skippedFiles++; return;
            }
            selectedFiles.push(file); addedFiles++;
        });
        if (addedFiles > 0 && skippedFiles === 0) errorEl.style.display = 'none';
        updatePreview(); updateFileInputDisplay();
    });
}

document.querySelector('.upload-btn').addEventListener('click', () => {
    document.getElementById('images').click();
});

window.addEventListener('pageshow', function(event) {
    if (!event.persisted) return;
    const wasSubmitted = (() => {
        try { return sessionStorage.getItem('formSubmitted_' + CATEGORY) === 'true'; } catch(e) { return false; }
    })();
    if (wasSubmitted) {
        sendCleanupBeacon(); clearUIImages();
        try { sessionStorage.removeItem('formSubmitted_' + CATEGORY); } catch(e) {}
        showError('✓ Previous images cleared', 'success');
    } else {
        isSafeToExit = false; selectedFiles = [];
        cleanAllDuplicates(); updatePreview(); updateFileInputDisplay();
    }
});

document.addEventListener('DOMContentLoaded', function() {
    if (isInitialized) return;
    isInitialized = true;
    const isReload = (() => {
        if (performance?.getEntriesByType) {
            const nav = performance.getEntriesByType('navigation')[0];
            if (nav) return nav.type === 'reload';
        }
        return performance?.navigation?.type === 1;
    })();
    if (isReload) { sendCleanupBeacon(); clearUIImages(); return; }
    cleanAllDuplicates(); updateFileInputDisplay(); updatePreview();
    const form = document.getElementById('image-upload-form');
    if (form) {
        form.addEventListener('submit', function(e) {
            cleanAllDuplicates();
            const totalFiles = selectedFiles.length +
                document.querySelectorAll('input[name="existing_images[]"]').length;
            if (totalFiles === 0) { e.preventDefault(); showError('Please upload at least one image'); return false; }
            if (this.getAttribute('data-submitting') === 'true') { e.preventDefault(); return false; }
            this.setAttribute('data-submitting', 'true');
            isSafeToExit = true;
            try { sessionStorage.setItem('formSubmitted_' + CATEGORY, 'true'); } catch(e) {}
            return true;
        });
    }
    document.querySelectorAll('a').forEach(link => {
        if (!link.hostname || link.hostname === window.location.hostname) {
            link.addEventListener('click', () => { isSafeToExit = true; });
        }
    });
});

window.addEventListener('beforeunload', function() {
    if (!isSafeToExit) sendCleanupBeacon();
});

setInterval(() => { if (document.hasFocus()) cleanAllDuplicates(); }, 2000);
</script>