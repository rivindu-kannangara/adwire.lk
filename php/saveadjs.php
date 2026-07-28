<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    <?php if (isLoggedIn()): ?>
        $('#saveAdBtn').on('click', function() {
            const adId = '<?= $each_category_id ?>';
            const adType = '<?= $adType ?>';
            const isCurrentlySaved = $(this).hasClass('saved');
            const action = isCurrentlySaved ? 'unsave' : 'save';
            
            if (isCurrentlySaved) {
                Swal.fire({
                    title: 'Remove from saved?',
                    text: "This ad will be removed from your saved items",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, remove it!',
                    cancelButtonText: 'No, keep it'
                }).then((result) => {
                    if (result.isConfirmed) {
                        performSaveAction(adId, adType, action);
                    }
                });
            } else {
                performSaveAction(adId, adType, action);
            }
        });
    <?php endif; ?>
    
    function performSaveAction(adId, adType, action) {
        $.ajax({
            url: 'admin/save_ad.php',
            type: 'POST',
            data: { action, ad_id: adId, ad_type: adType },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    const $btn = $('#saveAdBtn');
                    if (response.saved) {
                        $btn.addClass('saved')
                           .find('i').removeClass('bx-bookmark').addClass('bxs-bookmark');
                        $btn.find('span').text('Ad Saved');
                        showToast('Ad saved to your favorites');
                    } else {
                        $btn.removeClass('saved')
                           .find('i').removeClass('bxs-bookmark').addClass('bx-bookmark');
                        $btn.find('span').text('Save Ad');
                        showToast('Ad removed from favorites');
                    }
                } else {
                    showToast(response.message || 'Error occurred', 'error');
                }
            },
            error: function() {
                showToast('Failed to connect to server', 'error');
            }
        });
    }
    
    function showToast(message, type = 'success') {
        Swal.fire({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            icon: type,
            title: message
        });
    }
});



function copyToClipboard() {
    // Get the current page URL
    var url = window.location.href;

    // Use the Clipboard API if available
    if (navigator.clipboard) {
        navigator.clipboard.writeText(url).then(function() {
            alert("Link copied to clipboard!");
        }, function(err) {
            alert("Failed to copy link: " + err);
        });
    } else {
        // Fallback for older browsers
        var tempInput = document.createElement("input");
        tempInput.value = url;
        document.body.appendChild(tempInput);
        tempInput.select();
        document.execCommand("copy");
        document.body.removeChild(tempInput);
        alert("Link copied to clipboard!");
    }
}

</script>