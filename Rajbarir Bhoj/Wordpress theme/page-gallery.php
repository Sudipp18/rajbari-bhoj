<?php
/**
 * Template Name: Gallery Page
 *
 * @package Rajbari_Bhoj
 */

get_header(); ?>


  <!-- ==========================================
       PAGE BANNER
       ========================================== -->
  <section class="page-banner">
    <!-- Overlay with royal vignette -->
    <div class="banner-overlay"></div>
    
    <div class="banner-content">
      <span class="banner-subheading">A Glimpse into Our Royal Feasts & Unforgettable Events</span>
      <h1 class="banner-heading">Moments, Memories & Celebrations</h1>
      
      <!-- Breadcrumb -->
      <div class="breadcrumb">
        <a href="<?php echo esc_url( home_url('/') ); ?>">Home</a>
        <span class="divider">></span>
        <span class="current">Gallery</span>
      </div>
    </div>
  </section>

  <!-- ==========================================
       FILTER BUTTONS SECTION
       ========================================== -->
  <section class="filter-section">
    <div class="filter-container">
      <button class="filter-btn active" data-filter="all">All</button>
      <button class="filter-btn" data-filter="weddings">Weddings</button>
      <button class="filter-btn" data-filter="engagements">Engagements</button>
      <button class="filter-btn" data-filter="corporate">Corporate Events</button>
      <button class="filter-btn" data-filter="anniversaries">Anniversaries</button>
      <button class="filter-btn" data-filter="food">Food & Cuisine</button>
    </div>
  </section>

  <!-- ==========================================
       GALLERY GRID SECTION
       ========================================== -->
  <section class="gallery-section">
    <div class="gallery-container">
      <div class="gallery-masonry">
        
        <!-- Image 1 (Weddings) -->
        <div class="gallery-item" data-category="weddings">
          <div class="gallery-image-wrapper">
            <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/gallery_1.jpg" alt="Elegant wedding decor at Rajbari Bhoj" class="gallery-img">
            <div class="gallery-overlay">
              <span class="zoom-icon">🔍</span>
            </div>
          </div>
        </div>
        
        <!-- Image 2 (Food & Cuisine) -->
        <div class="gallery-item" data-category="food">
          <div class="gallery-image-wrapper">
            <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/gallery_2.jpg" alt="Premium Bengali Luchis served hot" class="gallery-img">
            <div class="gallery-overlay">
              <span class="zoom-icon">🔍</span>
            </div>
          </div>
        </div>
        
        <!-- Image 3 (Corporate Events) -->
        <div class="gallery-item" data-category="corporate">
          <div class="gallery-image-wrapper">
            <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/gallery_3.jpg" alt="Professional catering staff at a corporate banquet" class="gallery-img">
            <div class="gallery-overlay">
              <span class="zoom-icon">🔍</span>
            </div>
          </div>
        </div>
        
        <!-- Image 4 (Weddings) -->
        <div class="gallery-item" data-category="weddings">
          <div class="gallery-image-wrapper">
            <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/gallery_4.jpg" alt="Royal Bengali buffet banquet setup" class="gallery-img">
            <div class="gallery-overlay">
              <span class="zoom-icon">🔍</span>
            </div>
          </div>
        </div>
        
        <!-- Image 5 (Engagements) -->
        <div class="gallery-item" data-category="engagements">
          <div class="gallery-image-wrapper">
            <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/gallery_5.jpg" alt="Golden Gulab Jamun cooking presentation" class="gallery-img">
            <div class="gallery-overlay">
              <span class="zoom-icon">🔍</span>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ==========================================
       BOTTOM CTA SECTION
       ========================================== -->
  <section class="gallery-cta">
    <div class="gallery-cta-container">
      <h2 class="gallery-cta-heading">Want to Be Part of Our Next Celebration?</h2>
      <p class="gallery-cta-subtext">Contact us today to plan your perfect event with Rajbari Bhoj.</p>
      <a href="tel:+919874821234" class="btn-gallery-cta">📞 Book Your Event</a>
    </div>
  </section>

  <!-- ==========================================
       FOOTER SECTION

<?php get_footer(); ?>