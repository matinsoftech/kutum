// ============================================
// Reusable Gallery Lightbox Component
// ============================================
// Usage: Add data-gallery="gallery-name" attribute to gallery container
// use different data-gallery="unique-name" with same html structure
// <div div class="photos mt-4"
// data-gallery="<Unique-name-here>" >
//     <figure class="gallery-img">
//         <img src="<IMG SRC >" />
//     </figure>
// </div>
// Modal will be auto-generated and managed per gallery

class GalleryLightbox {
    constructor(galleryElement) {
        this.container = galleryElement;
        this.galleryName = galleryElement.getAttribute('data-gallery');
        this.currentIndex = 0;
        this.images = [];
        this.totalImages = 0;
        this.modal = null;
        this.isInitialized = false;

        this.init();
    }

    init() {
        // Collect all gallery images
        this.images = this.container.querySelectorAll('.gallery-img img');
        this.totalImages = this.images.length;

        if (this.totalImages === 0) {
            console.warn(`Gallery "${this.galleryName}" has no images`);
            return;
        }

        // Create modal for this gallery
        this.createModal();

        // Add click listeners to gallery images
        this.container.querySelectorAll('.gallery-img').forEach((figure, index) => {
            figure.addEventListener('click', () => this.openLightbox(index));
        });

        // Add keyboard navigation
        this.keyboardHandler = (e) => this.handleKeyboard(e);
        document.addEventListener('keydown', this.keyboardHandler);

        this.isInitialized = true;
    }

    createModal() {
        // Create modal structure
        const modal = document.createElement('div');
        modal.className = 'gallery-lightbox';
        modal.id = `lightbox-${this.galleryName}`;
        modal.innerHTML = `
            <div class="lightbox-content">
                <button class="lightbox-close" aria-label="Close gallery">
                    <i class="fa-solid fa-xmark"></i>
                </button>
                <button class="lightbox-prev" aria-label="Previous image">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
                <div class="lightbox-image-container">
                    <img class="lightbox-image" src="" alt="Gallery Image" />
                </div>
                <button class="lightbox-next" aria-label="Next image">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
                <div class="lightbox-counter">
                    <span class="current-image">1</span> / <span class="total-images">${this.totalImages}</span>
                </div>
            </div>
        `;

        document.body.appendChild(modal);
        this.modal = modal;

        // Add event listeners
        this.modal.querySelector('.lightbox-close').addEventListener('click', () => this.closeLightbox());
        this.modal.querySelector('.lightbox-prev').addEventListener('click', () => this.previousImage());
        this.modal.querySelector('.lightbox-next').addEventListener('click', () => this.nextImage());
        this.modal.addEventListener('click', (e) => {
            if (e.target === this.modal) {
                this.closeLightbox();
            }
        });
    }

    openLightbox(index) {
        this.currentIndex = index;
        this.updateImage();
        this.modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    closeLightbox() {
        this.modal.classList.remove('active');
        document.body.style.overflow = 'auto';
    }

    updateImage() {
        const imageElement = this.modal.querySelector('.lightbox-image');
        imageElement.src = this.images[this.currentIndex].src;
        this.modal.querySelector('.current-image').textContent = this.currentIndex + 1;
    }

    nextImage() {
        this.currentIndex = (this.currentIndex + 1) % this.totalImages;
        this.updateImage();
    }

    previousImage() {
        this.currentIndex = (this.currentIndex - 1 + this.totalImages) % this.totalImages;
        this.updateImage();
    }

    handleKeyboard(e) {
        if (!this.modal.classList.contains('active')) return;

        if (e.key === 'ArrowLeft') this.previousImage();
        if (e.key === 'ArrowRight') this.nextImage();
        if (e.key === 'Escape') this.closeLightbox();
    }

    destroy() {
        if (this.modal) {
            this.modal.remove();
        }
        document.removeEventListener('keydown', this.keyboardHandler);
        this.isInitialized = false;
    }
}

// Initialize all galleries when DOM is ready
function initializeGalleries() {
    const galleries = document.querySelectorAll('[data-gallery]');
    galleries.forEach(gallery => {
        new GalleryLightbox(gallery);
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeGalleries);
} else {
    initializeGalleries();
}
