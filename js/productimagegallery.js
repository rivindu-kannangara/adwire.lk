// JavaScript for ikman.lk Style Product Gallery
let currentProductIndex = 0;
const productThumbnails = document.querySelectorAll('.product-gallery .thumbnail');
const productMainImage = document.getElementById('mainImage');
const mainImageContainer = document.querySelector('.main-image-container');
const thumbnailsWrapper = document.querySelector('.thumbnails-wrapper');

// Lightbox elements (create if they don't exist)
let lightbox = document.getElementById('imageLightbox');
let lightboxImage = document.getElementById('lightboxImage');
let lightboxCounter = document.getElementById('imageCounter');

// Create lightbox if it doesn't exist
if (!lightbox) {
    createLightbox();
}

function createLightbox() {
    const lightboxHTML = `
        <div id="imageLightbox" class="lightbox">
            <div class="lightbox-content">
                <span class="lightbox-close">&times;</span>
                <button class="lightbox-nav lightbox-prev">&#10094;</button>
                <img id="lightboxImage" src="" alt="Product Image">
                <button class="lightbox-nav lightbox-next">&#10095;</button>
                <div id="imageCounter" class="image-counter"></div>
            </div>
        </div>
    `;
    document.body.insertAdjacentHTML('beforeend', lightboxHTML);
    
    lightbox = document.getElementById('imageLightbox');
    lightboxImage = document.getElementById('lightboxImage');
    lightboxCounter = document.getElementById('imageCounter');
    
    // Lightbox event listeners
    document.querySelector('.lightbox-close').addEventListener('click', closeLightbox);
    document.querySelector('.lightbox-prev').addEventListener('click', () => navigateLightbox(-1));
    document.querySelector('.lightbox-next').addEventListener('click', () => navigateLightbox(1));
    
    lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox) closeLightbox();
    });
    
    document.addEventListener('keydown', (e) => {
        if (lightbox.style.display === 'flex') {
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowLeft') navigateLightbox(-1);
            if (e.key === 'ArrowRight') navigateLightbox(1);
        }
    });
}

// Open lightbox
function openLightbox(index) {
    currentProductIndex = index;
    updateLightboxImage();
    lightbox.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

// Close lightbox
function closeLightbox() {
    lightbox.style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Navigate in lightbox
function navigateLightbox(direction) {
    currentProductIndex = (currentProductIndex + direction + productThumbnails.length) % productThumbnails.length;
    updateLightboxImage();
    updateProductMainImage();
}

// Update lightbox image
function updateLightboxImage() {
    lightboxImage.src = productThumbnails[currentProductIndex].src;
    lightboxCounter.textContent = `${currentProductIndex + 1} / ${productThumbnails.length}`;
}

// Thumbnail navigation
function scrollThumbnails(direction) {
    if (direction === 'left') {
        currentProductIndex = (currentProductIndex - 1 + productThumbnails.length) % productThumbnails.length;
    } else if (direction === 'right') {
        currentProductIndex = (currentProductIndex + 1) % productThumbnails.length;
    }
    updateProductMainImage();
    scrollToActiveThumbnail();
}

// Update main image
function updateProductMainImage() {
    productMainImage.src = productThumbnails[currentProductIndex].src;
    productThumbnails.forEach((thumbnail, index) => {
        thumbnail.classList.toggle('active', index === currentProductIndex);
    });
}

// Scroll to active thumbnail
function scrollToActiveThumbnail() {
    const activeThumbnail = productThumbnails[currentProductIndex];
    if (activeThumbnail && thumbnailsWrapper) {
        const thumbnailRect = activeThumbnail.getBoundingClientRect();
        const wrapperRect = thumbnailsWrapper.getBoundingClientRect();
        
        if (thumbnailRect.left < wrapperRect.left || thumbnailRect.right > wrapperRect.right) {
            activeThumbnail.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
        }
    }
}

// Click handlers for thumbnails
productThumbnails.forEach((thumbnail, index) => {
    thumbnail.addEventListener('click', () => {
        currentProductIndex = index;
        updateProductMainImage();
    });
});

// Click handler for main image to open lightbox
if (mainImageContainer) {
    mainImageContainer.addEventListener('click', () => {
        openLightbox(currentProductIndex);
    });
    mainImageContainer.style.cursor = 'zoom-in';
}

// Alternative function for PHP onclick if needed
function changeMainImage(imageSrc, element) {
    const index = Array.from(productThumbnails).indexOf(element);
    if (index !== -1) {
        currentProductIndex = index;
        updateProductMainImage();
    }
}

// JavaScript for Fullscreen Modal Gallery
let currentFullscreenIndex = 0;
const fullscreenThumbnailsWrapper = document.getElementById('fullscreenThumbnailsWrapper');
const fullscreenMainImage = document.getElementById('fullscreenMainImage');

// Populate the fullscreen thumbnails dynamically
const fullscreenThumbnails = Array.from(productThumbnails).map(thumbnail => thumbnail.cloneNode());
fullscreenThumbnails.forEach((thumbnail, index) => {
    thumbnail.addEventListener('click', () => {
        currentFullscreenIndex = index;
        updateFullscreenMainImage();
    });
    fullscreenThumbnailsWrapper.appendChild(thumbnail);
});

function scrollFullscreenThumbnails(direction) {
    if (direction === 'left') {
        currentFullscreenIndex = (currentFullscreenIndex - 1 + fullscreenThumbnails.length) % fullscreenThumbnails.length;
    } else if (direction === 'right') {
        currentFullscreenIndex = (currentFullscreenIndex + 1) % fullscreenThumbnails.length;
    }
    updateFullscreenMainImage();
}

function updateFullscreenMainImage() {
    fullscreenMainImage.src = fullscreenThumbnails[currentFullscreenIndex].src;
    fullscreenThumbnails.forEach((thumbnail, index) => {
        thumbnail.classList.toggle('active', index === currentFullscreenIndex);
    });
}

// Initialize the main images
if (productThumbnails.length > 0) {
    updateProductMainImage();
}
if (fullscreenThumbnails.length > 0) {
    updateFullscreenMainImage();
}