
// Floating Service Locations Panel Functions
function toggleLocationFloat() {
  const panel = document.getElementById('location-float-panel');
  if (panel) {
    panel.classList.toggle('open');
  }
}

function closeLocationFloat() {
  const panel = document.getElementById('location-float-panel');
  if (panel) {
    panel.classList.remove('open');
  }
}

// Close location panel when clicking outside or selecting a link
document.addEventListener('click', (e) => {
  const wrapper = document.getElementById('location-float-wrapper');
  if (wrapper && !wrapper.contains(e.target)) {
    closeLocationFloat();
  }
});

// Shared Global Functions & Window Event Listeners
function toggleInquiryForm() {
  const panel = document.getElementById('inquiry-panel');
  if (panel) {
    panel.classList.toggle('open');
  }
}

const header = document.querySelector('header');
function handleScroll() {
  if (header) {
    if (window.scrollY > 80) {
      header.classList.add('scrolled');
    } else {
      header.classList.remove('scrolled');
    }
  }
}
window.addEventListener('scroll', handleScroll);
window.addEventListener('DOMContentLoaded', handleScroll);

document.addEventListener('DOMContentLoaded', () => {
  const hamburgerBtn = document.querySelector('.hamburger-btn');
  const mobileMenu = document.getElementById('mobileMenu');
  const mobileLinks = document.querySelectorAll('.mobile-nav-link');

  if (hamburgerBtn && mobileMenu) {
    hamburgerBtn.addEventListener('click', () => {
      hamburgerBtn.classList.toggle('active');
      mobileMenu.classList.toggle('active');
      document.body.classList.toggle('no-scroll');
    });

    mobileLinks.forEach(link => {
      link.addEventListener('click', () => {
        hamburgerBtn.classList.remove('active');
        mobileMenu.classList.remove('active');
        document.body.classList.remove('no-scroll');
      });
    });
  }
});
/* ==========================================
   SCRIPTS FOR INDEX.HTML (page-home)
   ========================================== */
if (document.body.classList.contains('page-home')) {
  window.addEventListener('DOMContentLoaded', () => {
    // --- Google Reviews Slider Logic ---
        let reviewIndex = 0;
        const reviewCards = document.querySelectorAll('.review-card');
        const reviewTrack = document.querySelector('.reviews-track');
        const prevBtn = document.querySelector('.slider-prev');
        const nextBtn = document.querySelector('.slider-next');
        const reviewIntervalTime = 4000; // 4 seconds
        let reviewTimer;
    
        function getVisibleCount() {
          if (window.innerWidth > 1024) return 3;
          if (window.innerWidth > 768) return 2;
          return 1;
        }
    
        function updateReviewSlider() {
          const visibleCount = getVisibleCount();
          const totalCards = reviewCards.length;
          const maxIndex = totalCards - visibleCount;
    
          // Bound reviewIndex
          if (reviewIndex > maxIndex) reviewIndex = maxIndex;
          if (reviewIndex < 0) reviewIndex = 0;
    
          const gap = 20; // px gap between cards
          const containerWidth = reviewTrack.parentElement.clientWidth;
          
          let shift = 0;
          if (visibleCount === 3) {
            const cardWidth = (containerWidth - (gap * 2)) / 3;
            shift = reviewIndex * (cardWidth + gap);
          } else if (visibleCount === 2) {
            const cardWidth = (containerWidth - gap) / 2;
            shift = reviewIndex * (cardWidth + gap);
          } else {
            shift = reviewIndex * (containerWidth + gap);
          }
    
          reviewTrack.style.transform = `translateX(-${shift}px)`;
          
          // Toggle button opacity and interactivity based on bounds
          prevBtn.style.opacity = reviewIndex === 0 ? '0.3' : '1';
          prevBtn.style.pointerEvents = reviewIndex === 0 ? 'none' : 'auto';
          
          nextBtn.style.opacity = reviewIndex === maxIndex ? '0.3' : '1';
          nextBtn.style.pointerEvents = reviewIndex === maxIndex ? 'none' : 'auto';
        }
    
        function advanceReview() {
          const visibleCount = getVisibleCount();
          const maxIndex = reviewCards.length - visibleCount;
          
          if (reviewIndex >= maxIndex) {
            reviewIndex = 0; // loop back to first review card
          } else {
            reviewIndex++;
          }
          updateReviewSlider();
        }
    
        function startReviewSlider() {
          reviewTimer = setInterval(advanceReview, reviewIntervalTime);
        }
    
        function resetReviewSlider() {
          clearInterval(reviewTimer);
          startReviewSlider();
        }
    
        prevBtn.addEventListener('click', () => {
          if (reviewIndex > 0) {
            reviewIndex--;
            updateReviewSlider();
            resetReviewSlider();
          }
        });
    
        nextBtn.addEventListener('click', () => {
          const visibleCount = getVisibleCount();
          const maxIndex = reviewCards.length - visibleCount;
          if (reviewIndex < maxIndex) {
            reviewIndex++;
            updateReviewSlider();
            resetReviewSlider();
          }
        });
    
        // Toggle expansion of review text ("Read more" link click)
        document.querySelectorAll('.read-more-btn').forEach(btn => {
          btn.addEventListener('click', function(e) {
            e.preventDefault();
            const content = this.previousElementSibling;
            content.classList.toggle('expanded');
            if (content.classList.contains('expanded')) {
              this.textContent = 'Read less';
            } else {
              this.textContent = 'Read more';
            }
            // Recalculate slider dimensions in case expanded height changes container size
            updateReviewSlider();
          });
        });
    
        // --- Hero Image Slider ---
        const heroSlides = document.querySelectorAll('.hero-slide');
        let currentHeroSlide = 0;
        const heroSlideInterval = 5000;
    
        function nextHeroSlide() {
          if (heroSlides.length > 0) {
            heroSlides[currentHeroSlide].classList.remove('active');
            currentHeroSlide = (currentHeroSlide + 1) % heroSlides.length;
            heroSlides[currentHeroSlide].classList.add('active');
          }
        }
    
        if (heroSlides.length > 0) {
          setInterval(nextHeroSlide, heroSlideInterval);
        }
    
        // Start auto-play and initial calculations
        window.addEventListener('DOMContentLoaded', () => {
          updateReviewSlider();
          startReviewSlider();
        });
        window.addEventListener('resize', updateReviewSlider);
    
    
  });
}

/* ==========================================
   SCRIPTS FOR MENU.HTML (page-menu)
   ========================================== */
if (document.body.classList.contains('page-menu')) {

  // --- Tab Switcher Logic ---
  // Must be global so onclick attributes in HTML can reach it
  window.switchTab = function(index) {
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');

    tabBtns.forEach((btn, idx) => {
      if (idx === index) {
        btn.classList.add('active');
        btn.classList.remove('inactive');
      } else {
        btn.classList.remove('active');
        btn.classList.add('inactive');
      }
    });

    tabContents.forEach((content, idx) => {
      if (idx === index) {
        content.classList.add('active');
      } else {
        content.classList.remove('active');
      }
    });
  };

  // --- Flipbook Functions ---
  // Must be global so onclick attributes in HTML can reach it
  window.openFlipbook = function(pdfFile) {
    const modal = document.getElementById('flipbook-modal');
    const container = document.getElementById('df-flipbook-container');
    if (!modal || !container) {
      console.error('Flipbook modal not found in HTML');
      return;
    }
    modal.style.display = 'flex';
    container.innerHTML = '';
    new DearFlip('#df-flipbook-container', {
      source: pdfFile,
      height: '100%',
      backgroundColor: '#1A0A0A',
      autoEnableOutline: false,
      autoEnableThumbnail: false,
      soundEnable: false,
      singlePageMode: 0,
      controlsPosition: 'bottom'
    });
  };

  window.closeFlipbook = function() {
    const modal = document.getElementById('flipbook-modal');
    const container = document.getElementById('df-flipbook-container');
    if (modal) modal.style.display = 'none';
    if (container) container.innerHTML = '';
  };

  // --- DOMContentLoaded for things that need the DOM ready ---
  window.addEventListener('DOMContentLoaded', () => {

    // Also update PDF paths to use assets folder
    const cards = document.querySelectorAll('.menu-flip-card');
    const pdfFiles = [
      'assets/pdfs/economy-menu-1.pdf',
      'assets/pdfs/economy-menu-2.pdf',
      'assets/pdfs/premium-menu-1.pdf',
      'assets/pdfs/premium-menu-2.pdf'
    ];
    cards.forEach((card, idx) => {
      if (pdfFiles[idx]) {
        card.setAttribute('onclick', `openFlipbook('${pdfFiles[idx]}')`);
      }
    });

    // Connect bottom CTA "Customize My Menu" button
    const ctaBtn = document.querySelector('.btn-cta-customize');
    if (ctaBtn) {
      ctaBtn.addEventListener('click', (e) => {
        e.preventDefault();
        window.switchTab(0);
        document.querySelector('.tab-navigation-section')
          .scrollIntoView({ behavior: 'smooth' });
      });
    }

  });
}
/* ==========================================
   SCRIPTS FOR GALLERY.HTML (page-gallery)
   ========================================== */
if (document.body.classList.contains('page-gallery')) {
  window.addEventListener('DOMContentLoaded', () => {
    // --- Gallery Filter Logic ---
        const filterButtons = document.querySelectorAll('.filter-btn');
        
        filterButtons.forEach(btn => {
          btn.addEventListener('click', () => {
            // Toggle active button class
            filterButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            
            // Filter items
            const category = btn.getAttribute('data-filter');
            filterGallery(category);
          });
        });
    
        function filterGallery(category) {
          const items = document.querySelectorAll('.gallery-item');
          
          // Step 1: Fade out all items
          items.forEach(item => {
            item.style.opacity = '0';
            item.style.transform = 'scale(0.95)';
          });
    
          // Step 2: Swap visibility after transition completes
          setTimeout(() => {
            items.forEach(item => {
              const itemCategory = item.getAttribute('data-category');
              if (category === 'all' || itemCategory === category) {
                item.style.display = 'inline-block';
              } else {
                item.style.display = 'none';
              }
            });
            
            // Force browser layout reflow before triggering fade-in
            const masonry = document.querySelector('.gallery-masonry');
            if (masonry) masonry.offsetHeight;
            
            // Step 3: Fade in shown items
            items.forEach(item => {
              const itemCategory = item.getAttribute('data-category');
              if (category === 'all' || itemCategory === category) {
                item.style.opacity = '1';
                item.style.transform = 'scale(1)';
              }
            });
          }, 300);
        }
    
        // --- Lightbox Modal Logic ---
        let currentImageIndex = 0;
        let visibleImages = [];
    
        document.addEventListener('DOMContentLoaded', () => {
          const galleryItems = document.querySelectorAll('.gallery-item');
          const lightbox = document.getElementById('lightbox');
          const lightboxImg = document.getElementById('lightbox-img');
          const lightboxCounter = document.getElementById('lightbox-counter');
          
          // Open Lightbox when clicking an image wrapper
          galleryItems.forEach(item => {
            const wrapper = item.querySelector('.gallery-image-wrapper');
            wrapper.addEventListener('click', () => {
              // Get only currently visible images (based on active filter)
              visibleImages = Array.from(document.querySelectorAll('.gallery-item'))
                .filter(el => el.style.display !== 'none');
              
              currentImageIndex = visibleImages.indexOf(item);
              openLightbox();
            });
          });
          
          function openLightbox() {
            lightbox.style.display = 'flex';
            document.body.style.overflow = 'hidden'; // Lock background scrolling
            updateLightboxContent();
          }
          
          function updateLightboxContent() {
            if (visibleImages.length === 0) return;
            const currentItem = visibleImages[currentImageIndex];
            const imgEl = currentItem.querySelector('.gallery-img');
            
            lightboxImg.src = imgEl.src;
            lightboxImg.alt = imgEl.alt;
            
            // Update Counter bottom label
            lightboxCounter.textContent = `${currentImageIndex + 1} / ${visibleImages.length}`;
          }
          
          // Navigation Slider Functions
          window.navigateLightbox = function(direction) {
            if (visibleImages.length <= 1) return;
            currentImageIndex += direction;
            
            // Loop back
            if (currentImageIndex >= visibleImages.length) {
              currentImageIndex = 0;
            } else if (currentImageIndex < 0) {
              currentImageIndex = visibleImages.length - 1;
            }
            updateLightboxContent();
          };
          
          // Control button listeners
          document.querySelector('.lightbox-prev').addEventListener('click', (e) => {
            e.stopPropagation();
            navigateLightbox(-1);
          });
          
          document.querySelector('.lightbox-next').addEventListener('click', (e) => {
            e.stopPropagation();
            navigateLightbox(1);
          });
          
          window.closeLightbox = function() {
            lightbox.style.display = 'none';
            document.body.style.overflow = ''; // Unlock scrolling
          };
          
          document.querySelector('.lightbox-close').addEventListener('click', (e) => {
            e.stopPropagation();
            closeLightbox();
          });
          
          // Click outside to close (overlay backdrop clicks)
          lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox || e.target === document.querySelector('.lightbox-content')) {
              closeLightbox();
            }
          });
          
          // Keyboard Navigation Support
          document.addEventListener('keydown', (e) => {
            if (lightbox.style.display === 'flex') {
              if (e.key === 'Escape') {
                closeLightbox();
              } else if (e.key === 'ArrowLeft') {
                navigateLightbox(-1);
              } else if (e.key === 'ArrowRight') {
                navigateLightbox(1);
              }
            }
          });
        });
    
    
  });
}

/* ==========================================
   SCRIPTS FOR CONTACT.HTML (page-contact)
   ========================================== */
if (document.body.classList.contains('page-contact')) {
  window.addEventListener('DOMContentLoaded', () => {
    // --- Pre-fill Enquiry Form from URL Query Params ---
        window.addEventListener('DOMContentLoaded', () => {
          const urlParams = new URLSearchParams(window.location.search);
          const fields = ['fullName', 'phoneNumber', 'emailAddress', 'eventType', 'eventDate', 'guestCount'];
          fields.forEach(field => {
            const val = urlParams.get(field);
            if (val) {
              const el = document.getElementById(field);
              if (el) el.value = val;
            }
          });
        });
    
    
  });
}

