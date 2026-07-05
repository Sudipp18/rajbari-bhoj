<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php if ( ! is_page_template( 'page-location.php' ) ) : ?>
    <meta name="description" content="Experience royal Bengali catering and exceptional event management. Curating unforgettable celebrations with authentic recipes and luxury hospitality in Kolkata.">
  <?php endif; ?>
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
  <?php wp_body_open(); ?>

  <!-- ==========================================
       HEADER SECTION
       ========================================== -->
  <header>
    <div class="header-container">
      <!-- Logo Container -->
      <a href="<?php echo esc_url( home_url('/') ); ?>" class="logo-container">
        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/Rajbari_Bhoj_logo.png" alt="Rajbari Bhoj" style="height: 65px; width: auto; object-fit: contain;">
      </a>

      <!-- Center/Right Navigation Links -->
            <!-- Center/Right Navigation Links -->
      <nav class="nav-links">
        <a href="<?php echo esc_url( home_url('/') ); ?>" class="nav-link<?php echo is_front_page() ? ' active' : ''; ?>">Home</a>
        <a href="<?php echo esc_url( home_url('/about-us/') ); ?>" class="nav-link<?php echo is_page('about-us') ? ' active' : ''; ?>">About Us</a>
        <a href="<?php echo esc_url( home_url('/services/') ); ?>" class="nav-link<?php echo is_page('services') ? ' active' : ''; ?>">Services</a>
        <a href="<?php echo esc_url( home_url('/gallery/') ); ?>" class="nav-link<?php echo is_page('gallery') ? ' active' : ''; ?>">Gallery</a>
        <a href="<?php echo esc_url( home_url('/menu/') ); ?>" class="nav-link<?php echo is_page('menu') ? ' active' : ''; ?>">Menu</a>
        <a href="<?php echo esc_url( home_url('/contact/') ); ?>" class="nav-link<?php echo is_page('contact') ? ' active' : ''; ?>">Reach Us</a>
      </nav>

      <!-- Far Right CTA & Mobile Toggle -->
      <div class="header-actions">
        <a href="tel:+919831712123" class="btn-book">📞 Book Your Event</a>
        
        <button class="hamburger-btn" aria-label="Toggle Navigation Menu">
          <span></span>
          <span></span>
          <span></span>
        </button>
      </div>
    </div>
  </header>

  <!-- ==========================================
       MOBILE MENU (Slide-in)
       ========================================== -->
  <div class="mobile-menu" id="mobileMenu">
        <nav class="mobile-nav-links">
      <a href="<?php echo esc_url( home_url('/') ); ?>" class="mobile-nav-link<?php echo is_front_page() ? ' active' : ''; ?>">Home</a>
      <a href="<?php echo esc_url( home_url('/about-us/') ); ?>" class="mobile-nav-link<?php echo is_page('about-us') ? ' active' : ''; ?>">About Us</a>
      <a href="<?php echo esc_url( home_url('/services/') ); ?>" class="mobile-nav-link<?php echo is_page('services') ? ' active' : ''; ?>">Services</a>
      <a href="<?php echo esc_url( home_url('/menu/') ); ?>" class="mobile-nav-link<?php echo is_page('menu') ? ' active' : ''; ?>">Menu</a>
      <a href="<?php echo esc_url( home_url('/gallery/') ); ?>" class="mobile-nav-link<?php echo is_page('gallery') ? ' active' : ''; ?>">Gallery</a>
      <a href="<?php echo esc_url( home_url('/contact/') ); ?>" class="mobile-nav-link<?php echo is_page('contact') ? ' active' : ''; ?>">Reach Us</a>
      <a href="tel:+919831712123" class="mobile-nav-link mobile-book-btn">📞 Book Your Event</a>
    </nav>
  </div>
