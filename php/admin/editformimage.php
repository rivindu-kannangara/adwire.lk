<div class="form-group">
                         <?php
                         // Calculate existing image sizes (in bytes)
                         $existingImageSizes = [];
                         if (!empty($existingImages)) {
                             foreach ($existingImages as $image) {
                                 $imagePath = './' . $image;
                                 $existingImageSizes[] = file_exists($imagePath) ? filesize($imagePath) : 0;
                             }
                         }
                         ?>
                         
                         <script>
                             // Pass PHP data to JavaScript
                             const existingImageSizes = <?= json_encode($existingImageSizes) ?>;
                         </script>
                     
                         <label for="images">Advertisment Images</label>
                     
<div class="upload-btn-wrapper">
    <button type="button" class="upload-btn">
        <span class="btn-icon">+</span>
        <span class="btn-text">Add Images</span>
    </button>
                         <input type="file" name="fileImg[]" multiple id="images" class="form-control" accept="image/*" <?= empty($existingImages) ? 'required' : '' ?>>
</div>

<style>
.upload-btn-wrapper {
    display: block;
    align-items: center;
    flex-wrap: wrap;
}

.upload-btn {
    padding: 10px 18px;
    background:linear-gradient(rgb(255, 162, 0),rgba(239, 141, 14, 1));
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: background 0.2s;
}

.upload-btn:hover {
    background:linear-gradient(rgba(243, 161, 21, 1),rgb(255, 140, 0));
}

.btn-icon {
    font-size: 18px;
    font-weight: bold;
}

input[type="file"] {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    border: 0;
}

.btn-hint {
    font-size: 14px;
    color: #6B7280;
}
</style>

<script>
document.querySelector('.upload-btn').addEventListener('click', () => {
    document.getElementById('images').click();
});

document.getElementById('images').addEventListener('change', function() {
    const hint = document.getElementById('fileHint');
    if (this.files.length > 0) {
        hint.textContent = `${this.files.length} file(s) selected`;
        hint.style.color = '#059669';
    } else {
        hint.textContent = 'No files selected';
        hint.style.color = '#6B7280';
    }
});
</script>

                         <!-- Warning Message -->
                         <small id="image-error" class="text-danger mt-1 d-block"></small>
                         <small id="image-info" class="text-muted mt-1 d-block"></small>
                     
                         <!-- Scrollable Image Preview Container -->
                         <div id="image-preview-container" class="mt-3">
                             <div id="image-preview" class="d-flex flex-nowrap overflow-auto">
                                 <?php 
                                 if (!empty($existingImages)) {
                                     foreach ($existingImages as $index => $image) { 
                                         $imagePath = './' . $image;
                                         $imageSize = isset($existingImageSizes[$index]) ? $existingImageSizes[$index] : 0;
                                 ?>
                                 <div class="image-preview-item existing-image" data-size="<?= $imageSize ?>">
                                     <img src="<?= $imagePath ?>" alt="IMG">
                                     <button type="button" class="remove-btn" onclick="removeOldImage(this, '<?= $image ?>')">×</button>
                                 </div>
                                 <?php
                                     }
                                 }
                                 ?>
                             </div>
                         </div>
                     
                         <!-- Hidden input to store removed images -->
                         <input type="hidden" id="removedImages" name="removedImages">
                     </div>
                     
                     <style>
                     #image-preview {
                         gap: 10px;
                         padding: 10px 0;
                     }
                     
                     .image-preview-item {
                         position: relative;
                         flex-shrink: 0;
                         width: 120px;
                         height: 120px;
                     }
                     
                     .image-preview-item img {
                         width: 100%;
                         height: 100%;
                         object-fit: cover;
                         border-radius: 5px;
                         border: 2px solid #ddd;
                     }
                     
                     .remove-btn {
                         position: absolute;
                         top: -8px;
                         right: -8px;
                         background: #dc3545;
                         color: white;
                         border: none;
                         border-radius: 50%;
                         width: 25px;
                         height: 25px;
                         cursor: pointer;
                         font-size: 18px;
                         line-height: 1;
                         padding: 0;
                     }
                     
                     .remove-btn:hover {
                         background: #c82333;
                     }
                     
                     #image-preview-container {
                         max-width: 100%;
                     }
                     
                     #image-preview {
                         overflow-x: auto;
                         overflow-y: hidden;
                     }
                     </style>
                     
                     <script>
                     const maxSizeMB = 12;
                     const maxCount = 10;
                     const maxSizeBytes = maxSizeMB * 1024 * 1024;
                     
                     // Calculate total existing images and their size
                     function getExistingStats() {
                         const existingItems = document.querySelectorAll("#image-preview .existing-image");
                         let count = existingItems.length;
                         let size = 0;
                         existingItems.forEach(item => {
                             size += parseInt(item.getAttribute('data-size') || 0);
                         });
                         return { count, size };
                     }
                     
                     // Calculate new images size
                     function getNewImagesStats() {
                         const newItems = document.querySelectorAll("#image-preview .new-image");
                         let count = newItems.length;
                         let size = 0;
                         newItems.forEach(item => {
                             size += item.file ? item.file.size : 0;
                         });
                         return { count, size };
                     }
                     
                     // Format bytes to readable format
                     function formatBytes(bytes) {
                         if (bytes === 0) return '0 Bytes';
                         const k = 1024;
                         const sizes = ['Bytes', 'KB', 'MB'];
                         const i = Math.floor(Math.log(bytes) / Math.log(k));
                         return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
                     }
                     
                     // Update info display
                     function updateInfoDisplay() {
                         const existing = getExistingStats();
                         const newImg = getNewImagesStats();
                         const totalCount = existing.count + newImg.count;
                         const totalSize = existing.size + newImg.size;
                         
                         const infoEl = document.getElementById("image-info");
                         infoEl.textContent = `Current: ${totalCount}/${maxCount} images, ${formatBytes(totalSize)}/${maxSizeMB} MB`;
                     }
                     
                     document.getElementById("images").addEventListener("change", function (event) {
                         const input = event.target;
                         const files = Array.from(input.files);
                         const previewContainer = document.getElementById("image-preview");
                         const errorMsg = document.getElementById("image-error");
                     
                         errorMsg.textContent = "";
                     
                         const existing = getExistingStats();
                         const newImg = getNewImagesStats();
                         
                         let currentCount = existing.count + newImg.count;
                         let currentSize = existing.size + newImg.size;
                     
                         let acceptedFiles = [];
                         let skippedCount = 0;
                         let skippedBySize = 0;
                         let skippedByCount = 0;
                     
                         // Check each file one by one
                         for (const file of files) {
                             // Check if adding this file would exceed count limit
                             if (currentCount + 1 > maxCount) {
                                 skippedByCount++;
                                 skippedCount++;
                                 continue;
                             }
                     
                             // Check if adding this file would exceed size limit
                             if (currentSize + file.size > maxSizeBytes) {
                                 skippedBySize++;
                                 skippedCount++;
                                 continue;
                             }
                     
                             // File is acceptable
                             currentCount++;
                             currentSize += file.size;
                             acceptedFiles.push(file);
                         }
                     
                         // Display appropriate message
                         if (skippedCount > 0) {
                             let message = `${skippedCount} image(s) skipped: `;
                             let reasons = [];
                             if (skippedByCount > 0) reasons.push(`${skippedByCount} exceeded count limit (max ${maxCount})`);
                             if (skippedBySize > 0) reasons.push(`${skippedBySize} exceeded size limit (max ${maxSizeMB} MB)`);
                             message += reasons.join(', ');
                             errorMsg.textContent = message;
                         }
                     
                         // Add accepted images to preview
                         acceptedFiles.forEach(file => {
                             const reader = new FileReader();
                             reader.onload = function (e) {
                                 const div = document.createElement("div");
                                 div.classList.add("image-preview-item", "new-image");
                                 div.file = file;
                                 div.setAttribute('data-size', file.size);
                     
                                 const img = document.createElement("img");
                                 img.src = e.target.result;
                     
                                 const removeBtn = document.createElement("button");
                                 removeBtn.innerHTML = "×";
                                 removeBtn.classList.add("remove-btn");
                                 removeBtn.type = "button";
                     
                                 removeBtn.onclick = function () {
                                     div.remove();
                                     updateFileInput();
                                     updateInfoDisplay();
                                     // Clear error if we're back under limits
                                     const newStats = getExistingStats();
                                     const newImgStats = getNewImagesStats();
                                     if (newStats.count + newImgStats.count <= maxCount && 
                                         newStats.size + newImgStats.size <= maxSizeBytes) {
                                         errorMsg.textContent = "";
                                     }
                                 };
                     
                                 div.appendChild(img);
                                 div.appendChild(removeBtn);
                                 previewContainer.appendChild(div);
                                 
                                 updateInfoDisplay();
                             };
                             reader.readAsDataURL(file);
                         });
                     
                         // Rebuild file input after a short delay to ensure preview is ready
                         setTimeout(() => {
                             updateFileInput();
                             updateInfoDisplay();
                         }, 100);
                     
                         input.value = ""; // Clear input to allow re-selection
                     });
                     
                     // Rebuild file input with all valid new images
                     function updateFileInput() {
                         const input = document.getElementById("images");
                         const dataTransfer = new DataTransfer();
                     
                         document.querySelectorAll(".new-image").forEach(div => {
                             if (div.file) {
                                 dataTransfer.items.add(div.file);
                             }
                         });
                     
                         input.files = dataTransfer.files;
                         
                         // Update required attribute
                         const existing = getExistingStats();
                         const newImg = getNewImagesStats();
                         input.required = (existing.count + newImg.count) === 0;
                     }
                     
                     // Remove old images
                     // Remove old images
function removeOldImage(button, imageName) {
    if (!confirm('Are you sure you want to remove this image?')) {
        return;
    }
    
    const itemDiv = button.parentElement;
    itemDiv.remove();

    const removedInput = document.getElementById("removedImages");
    let removedFiles = removedInput.value ? JSON.parse(removedInput.value) : [];
    removedFiles.push(imageName);
    removedInput.value = JSON.stringify(removedFiles);
    
    updateInfoDisplay();
    
    // Clear error if we're back under limits
    const errorMsg = document.getElementById("image-error");
    const existing = getExistingStats();
    const newImg = getNewImagesStats();
    if (existing.count + newImg.count <= maxCount && 
        existing.size + newImg.size <= maxSizeBytes) {
        errorMsg.textContent = "";
    }
    
    // Update required attribute
    const input = document.getElementById("images");
    input.required = (existing.count + newImg.count) === 0;
}

// Update the new image removal function in the event listener
removeBtn.onclick = function () {
    if (!confirm('Are you sure you want to remove this image?')) {
        return;
    }
    
    div.remove();
    updateFileInput();
    updateInfoDisplay();
    // Clear error if we're back under limits
    const newStats = getExistingStats();
    const newImgStats = getNewImagesStats();
    if (newStats.count + newImgStats.count <= maxCount && 
        newStats.size + newImgStats.size <= maxSizeBytes) {
        errorMsg.textContent = "";
    }
};
                     
                     // Initialize info display on page load
                     document.addEventListener('DOMContentLoaded', function() {
                         updateInfoDisplay();
                     });
                     </script>