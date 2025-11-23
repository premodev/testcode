<?php
/**
 * Oxygen Code Block: Filter Container Placeholder
 * Purpose: Placeholder div for third-party filter plugin integration
 * Where to use: Product Archive Template (between tags and product grid)
 */
?>

<div class="product-filter-container">
    <div class="filter-left">
        <!-- Your filter plugin will hook here -->
        <div id="product-filters-hook"></div>
    </div>

    <div class="filter-right">
        <!-- View Toggle (Grid/List) -->
        <div class="view-toggle">
            <button class="view-btn grid-view active" data-view="grid" title="Grid View">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <rect x="3" y="3" width="7" height="7" stroke="currentColor" stroke-width="2"/>
                    <rect x="14" y="3" width="7" height="7" stroke="currentColor" stroke-width="2"/>
                    <rect x="3" y="14" width="7" height="7" stroke="currentColor" stroke-width="2"/>
                    <rect x="14" y="14" width="7" height="7" stroke="currentColor" stroke-width="2"/>
                </svg>
            </button>
            <button class="view-btn list-view" data-view="list" title="List View">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <line x1="8" y1="6" x2="21" y2="6" stroke="currentColor" stroke-width="2"/>
                    <line x1="8" y1="12" x2="21" y2="12" stroke="currentColor" stroke-width="2"/>
                    <line x1="8" y1="18" x2="21" y2="18" stroke="currentColor" stroke-width="2"/>
                    <rect x="3" y="4" width="3" height="4" fill="currentColor"/>
                    <rect x="3" y="10" width="3" height="4" fill="currentColor"/>
                    <rect x="3" y="16" width="3" height="4" fill="currentColor"/>
                </svg>
            </button>
            <span class="view-label">Views</span>
        </div>

        <div class="filter-divider">|</div>

        <!-- Filters Toggle Button -->
        <button class="filters-toggle-btn" id="filters-toggle">
            <span>Filters</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                <path d="M19 3H5L10 9.5V17L14 19V9.5L19 3Z" stroke="currentColor" stroke-width="2"/>
            </svg>
        </button>
    </div>
</div>

<script>
// View Toggle Functionality
document.addEventListener('DOMContentLoaded', function() {
    const viewButtons = document.querySelectorAll('.view-btn');
    const productGrid = document.querySelector('.products-grid');

    viewButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const view = this.dataset.view;

            // Update active state
            viewButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            // Toggle grid class
            if (productGrid) {
                if (view === 'list') {
                    productGrid.classList.add('list-view');
                } else {
                    productGrid.classList.remove('list-view');
                }
            }

            // Save preference
            localStorage.setItem('productView', view);
        });
    });

    // Load saved view preference
    const savedView = localStorage.getItem('productView');
    if (savedView === 'list') {
        document.querySelector('.list-view')?.click();
    }
});
</script>
