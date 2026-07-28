document.addEventListener('DOMContentLoaded', function() {
    // Prevent form submission if both min and max price are empty
    document.querySelector('.filter-form').addEventListener('submit', function(e) {
        const minPrice = document.querySelector('input[name="min_price"]').value;
        const maxPrice = document.querySelector('input[name="max_price"]').value;
        const dateAdded = document.querySelector('select[name="date_aded"]').value;
        const sort = document.querySelector('select[name="sort"]').value;
        
        if (!minPrice && !maxPrice && !dateAdded && !sort) {
            e.preventDefault();
            window.location.href = window.location.pathname;
        }
    });
    
    // Add loading indicator during filter application
    const applyBtn = document.querySelector('.filter-form button[type="submit"]');
    if (applyBtn) {
        applyBtn.addEventListener('click', function() {
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Applying...';
        });
    }
});
