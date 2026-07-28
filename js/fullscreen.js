    document.getElementById('mainImage').addEventListener('click', function () {
    const modal = document.getElementById('fullscreenModal');
    const fullscreenMainImage = document.getElementById('fullscreenMainImage');
    const thumbnailsWrapper = document.getElementById('fullscreenThumbnailsWrapper');

    // Set main image in modal
    fullscreenMainImage.src = this.src;

    // Clear and regenerate thumbnails
    thumbnailsWrapper.innerHTML = '';
    document.querySelectorAll('.thumbnail').forEach((thumb, index) => {
        const newThumb = thumb.cloneNode(true);
        newThumb.onclick = function () {
            document.getElementById('fullscreenMainImage').src = this.src;
            thumbnailsWrapper.querySelectorAll('.thumbnail').forEach(t => t.classList.remove('active'));
            this.classList.add('active');
        };
        if (thumb.classList.contains('active')) {
            newThumb.classList.add('active');
        }
        thumbnailsWrapper.appendChild(newThumb);
    });

    modal.style.display = 'block';
});

function closeFullscreenGallery(event) {
    if (event.target.classList.contains('fullscreen-modal') || event.target.classList.contains('close')) {
        document.getElementById('fullscreenModal').style.display = 'none';
    }
}

function scrollFullscreenThumbnails(direction) {
    const container = document.getElementById('fullscreenThumbnailsWrapper');
    const scrollAmount = container.offsetWidth * 0.8;
    if (direction === 'left') {
        container.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
    } else {
        container.scrollBy({ left: scrollAmount, behavior: 'smooth' });
    }
}
