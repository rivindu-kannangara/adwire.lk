    <!-- Main Image Container -->
    <div class="main-image-container">
        <img id="mainImage" class="main-image" src="<?= $imagePaths[0] ?>" alt="Main Product Image">
        <div class="image-count-badge">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                <circle cx="8.5" cy="8.5" r="1.5"></circle>
                <polyline points="21 15 16 10 5 21"></polyline>
            </svg>
            <span><?= count($imagePaths) ?></span>
        </div>
    </div>

    <!-- Thumbnail Slider -->
    <div class="thumbnail-slider">
        <button class="nav-button left" onclick="scrollThumbnails('left')" aria-label="Previous image">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="15 18 9 12 15 6"></polyline>
            </svg>
        </button>

        <div class="thumbnails-wrapper">    
            <?php foreach ($imagePaths as $index => $image): ?>
                <img src="<?= $image ?>"
                     class="thumbnail <?= $index === 0 ? 'active' : '' ?>"
                     alt="Thumbnail <?= $index + 1 ?>"
                     loading="lazy">
            <?php endforeach; ?>
        </div>

        <button class="nav-button right" onclick="scrollThumbnails('right')" aria-label="Next image">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
        </button>
    </div>
</div>
    