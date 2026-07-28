
    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('imagePreview');
        const previewContainer = document.getElementById('imagePreviewContainer');
        const removeBtn = document.getElementById('removeBtn');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                previewContainer.style.display = 'block';
            };
            reader.readAsDataURL(input.files[0]);
        }

        removeBtn.onclick = function() {
            input.value = ''; // clear file input
            preview.src = '#';
            previewContainer.style.display = 'none';
        };
    }