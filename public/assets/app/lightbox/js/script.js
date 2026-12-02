
window.initializeLightbox = function () {

    // Destroy previous instance
    if (window.lightboxInstance) {
        window.lightboxInstance.destroy();
    }

    // Initialize GLightbox
    window.lightboxInstance = GLightbox({
        selector: '.glightbox',
        touchNavigation: true,
        loop: true,
        width: "90vw",
        height: "90vh"
    });

    // Handle hover overlay clicks
    document.querySelectorAll('.hover-overlay').forEach(function (overlay) {

        if (overlay.dataset.lightboxInitialized) {
            return;
        }

        overlay.dataset.lightboxInitialized = 'true';

        overlay.addEventListener('click', function () {
            this.parentElement.querySelector('.glightbox')?.click();
        });
    });
};

// Initial initialization
document.addEventListener('DOMContentLoaded', function () {
    window.initializeLightbox();
});
