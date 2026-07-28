$(document).ready(function() {
    $('.unsave-btn').on('click', function() {
        const adId = $(this).data('ad-id');
        const adType = $(this).data('ad-type');
        const card = $(this).closest('.ad-card');
        
        Swal.fire({
            title: 'Confirm Unsave',
            text: "Are you sure you want to remove this ad from your saved list?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, unsave it',
            cancelButtonText: 'No, keep it',
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '../admin/save_ad.php', 
                    type: 'POST',
                    data: {
                        action: 'unsave',
                        ad_id: adId,
                        ad_type: adType
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            card.fadeOut(300, function() {
                                $(this).remove();
                                if ($('.ad-card').length === 0) {
                                    $('.ads-grid').html(`
                                        <div class="no-ads">
                                            <p>You haven't saved any ads yet.</p>
                                            <a href="../../index.php" class="browse-btn">Browse Ads</a>
                                        </div>
                                    `);
                                }
                            });
                            Swal.fire(
                                'Unsaved!',
                                'Ad successfully removed from your saved list.',
                                'success'
                            );
                        } else {
                            Swal.fire(
                                'Error',
                                response.message || 'Failed to unsave ad',
                                'error'
                            );
                        }
                    },
                    error: function() {
                        Swal.fire(
                            'Error',
                            'Failed to connect to server',
                            'error'
                        );
                    }
                });
            }
        });
    });
});