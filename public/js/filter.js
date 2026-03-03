// Filter Modal JavaScript
document.addEventListener('DOMContentLoaded', function () {
    const filterModal = document.getElementById('filterModal');
    const openFilterBtn = document.getElementById('openFilterBtn');
    const closeFilterBtn = document.getElementById('closeFilterBtn');
    const filterModalOverlay = document.getElementById('filterModalOverlay');
    const filterForm = document.getElementById('filterForm');
    const searchForm = document.getElementById('searchForm');
    const resetFilterBtn = document.getElementById('resetFilterBtn');

    // Open modal
    if (openFilterBtn) {
        openFilterBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            openModal();
        });
    }

    // Close modal
    if (closeFilterBtn) {
        closeFilterBtn.addEventListener('click', closeModal);
    }

    if (filterModalOverlay) {
        filterModalOverlay.addEventListener('click', closeModal);
    }

    // Open modal function
    function openModal() {
        // Sync location and date from main search
        const mainLocation = searchForm.querySelector('[name="location"]');
        const mainDate = searchForm.querySelector('[name="available_from"]');
        const filterLocation = document.getElementById('filter_location');
        const filterDate = document.getElementById('filter_available_from');

        if (mainLocation && filterLocation) {
            filterLocation.value = mainLocation.value;
        }
        if (mainDate && filterDate) {
            filterDate.value = mainDate.value;
        }

        filterModal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    // Close modal function
    function closeModal() {
        filterModal.classList.remove('active');
        document.body.style.overflow = '';
    }

    // Handle filter form submission
    if (filterForm) {
        filterForm.addEventListener('submit', function (e) {
            e.preventDefault();

            // Build query string from all filter inputs
            const formData = new FormData(filterForm);
            const params = new URLSearchParams();

            for (const [key, value] of formData) {
                if (value) {
                    params.append(key, value);
                }
            }

            // Redirect to home with filters
            window.location.href = '?' + params.toString();
        });
    }

    // Reset filters
    if (resetFilterBtn) {
        resetFilterBtn.addEventListener('click', function () {
            // Reset form
            if (filterForm) {
                filterForm.reset();
            }

            // Redirect to home without filters (keep only location and date from main search)
            const mainLocation = searchForm.querySelector('[name="location"]').value;
            const mainDate = searchForm.querySelector('[name="available_from"]').value;

            const params = new URLSearchParams();
            if (mainLocation) params.append('location', mainLocation);
            if (mainDate) params.append('available_from', mainDate);

            window.location.href = '?' + (params.toString() || '');
        });
    }

    // Handle type card clicks (visual feedback)
    const typeCards = document.querySelectorAll('.type-card');
    typeCards.forEach(card => {
        const checkbox = card.querySelector('input[type="checkbox"]');
        if (checkbox) {
            checkbox.addEventListener('change', function () {
                if (this.checked) {
                    card.classList.add('active');
                } else {
                    card.classList.remove('active');
                }
            });
        }
    });

    // Keyboard shortcuts
    document.addEventListener('keydown', function (e) {
        // ESC to close modal
        if (e.key === 'Escape' && filterModal.classList.contains('active')) {
            closeModal();
        }
    });
});
