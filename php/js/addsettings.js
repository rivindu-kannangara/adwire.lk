function previewImage(event) {
    const input = event.target;
    const previewContainer = document.getElementById('imagePreviewContainer');
    const preview = document.getElementById('imagePreview');
    const removeBtn = document.getElementById('removeImageBtn');

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            preview.src = e.target.result;
            previewContainer.style.display = 'block';
        };

        reader.readAsDataURL(input.files[0]);
    }

    // Remove Image on Button Click
    removeBtn.onclick = function() {
        input.value = ''; // Clear the file input
        preview.src = '#';
        previewContainer.style.display = 'none';
    };
}


let selectedFiles = []; // Store previously selected files

document.getElementById("images").addEventListener("change", function(event) {
    let previewContainer = document.getElementById("image-preview");
    previewContainer.style.display = "flex";

    const newFiles = Array.from(event.target.files);
    selectedFiles = selectedFiles.concat(newFiles); // Keep old files + add new ones
    updatePreview();
});

function updatePreview() {
    let previewContainer = document.getElementById("image-preview");
    previewContainer.innerHTML = ""; // Clear UI and re-add images
    let fileList = new DataTransfer();

    if (selectedFiles.length === 0) {
        previewContainer.style.display = "none"; // Hide if empty
    }

    selectedFiles.forEach((file, index) => {
        let reader = new FileReader();
        reader.onload = function(e) {
            let imgContainer = document.createElement("div");
            imgContainer.className = "image-container";

            let img = document.createElement("img");
            img.src = e.target.result;

            let removeBtn = document.createElement("button");
            removeBtn.innerText = "✖";
            removeBtn.className = "remove-btn";

            removeBtn.addEventListener("click", function() {
                selectedFiles.splice(index, 1);
                updatePreview();
            });

            imgContainer.appendChild(img);
            imgContainer.appendChild(removeBtn);
            previewContainer.appendChild(imgContainer);

            fileList.items.add(file);
        };
        reader.readAsDataURL(file);
    });

    document.getElementById("images").files = fileList.files;
}