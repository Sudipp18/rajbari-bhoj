<?php
/**
 * Template Name: About Us Page
 *
 * @package Rajbari_Bhoj
 */

get_header(); ?>


  <!-- ==========================================
       PAGE BANNER
       ========================================== -->
  <section class="page-banner">
    <!-- Dark Overlay -->
    <div class="banner-overlay"></div>
    
    <div class="banner-content">
      <span class="banner-subheading">A Legacy of Authentic Bengali Hospitality Since 1995</span>
      <h1 class="banner-heading">More Than Catering, We Create Memorable Celebrations</h1>
      
      <!-- Breadcrumb -->
      <div class="breadcrumb">
        <a href="<?php echo esc_url( home_url('/') ); ?>">Home</a>
        <span class="divider">></span>
        <span class="current">About Us</span>
      </div>
    </div>
  </section>

  <!-- ==========================================
       SECTION 1: WHO WE ARE
       ========================================== -->
  <section class="who-section">
    <div class="who-container">
      <div class="who-grid">
        <!-- Left Image Col -->
        <div class="who-image-col">
          <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/history.jpg" alt="Who We Are" onerror="this.src='https://images.unsplash.com/photo-1511578314322-379afb476865?w=800';">
        </div>
        
        <!-- Right Text Col -->
        <div class="who-text-col">
          <h2 class="who-heading">Bringing Zamindari Feast & Heritage Hospitality to Kolkata</h2>
          <div class="who-content">
            <p style="margin-bottom: 20px;">
              Founded in 1995, Rajbari Bhoj is one of Kolkata's trusted names in catering and event management. For over three decades, we have been serving delicious food and creating unforgettable celebrations for families, businesses, and communities across West Bengal.
            </p>
            <p>
              Inspired by Bengal's rich culinary traditions and royal feasts, we blend authentic flavours, warm hospitality, and meticulous event planning to make every occasion truly special.
            </p>
          </div>
          
          <!-- highlights grid (2x2) -->
          <div class="who-highlights-grid">
            <!-- Row 1 -->
            <div class="highlight-row-item">
              <div class="highlight-icon-wrapper">
                <svg viewBox="0 0 24 24" width="20" height="20" stroke="#C9972A" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
              </div>
              <span class="highlight-label">Serving Since 1995</span>
            </div>
            
            <!-- Row 2 -->
            <div class="highlight-row-item">
              <div class="highlight-icon-wrapper">
                <svg viewBox="0 0 24 24" width="20" height="20" stroke="#C9972A" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
              </div>
              <span class="highlight-label">5000+ Successful Events</span>
            </div>
            
            <!-- Row 3 -->
            <div class="highlight-row-item">
              <div class="highlight-icon-wrapper">
                <svg viewBox="0 0 24 24" width="20" height="20" stroke="#C9972A" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
              </div>
              <span class="highlight-label">10,000+ Happy Guests</span>
            </div>
            
            <!-- Row 4 -->
            <div class="highlight-row-item">
              <div class="highlight-icon-wrapper">
                <svg viewBox="0 0 24 24" width="20" height="20" stroke="#C9972A" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
              </div>
              <span class="highlight-label">Trusted Across Kolkata</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================
       SECTION 2: HOW IT WORKS
       ========================================== -->
  <section class="how-section">
    <div class="who-container">
      <h2 class="section-title-light">Simple, Smooth & Stress-Free Event Planning</h2>
      
      <div class="timeline-container">
        <!-- Connecting dashed line (desktop only) -->
        <div class="timeline-track-line"></div>
        
        <!-- Steps Wrapper -->
        <div class="timeline-steps">
          <!-- Step 1 -->
          <div class="timeline-step">
            <div class="step-circle">1</div>
            <div class="step-text-wrapper">
              <h3 class="step-title">Share Requirements</h3>
              <p class="step-desc">Tell us your event date, approximate guest list count, and preferred styling details.</p>
            </div>
          </div>
          
          <!-- Step 2 -->
          <div class="timeline-step">
            <div class="step-circle">2</div>
            <div class="step-text-wrapper">
              <h3 class="step-title">Customize Menu</h3>
              <p class="step-desc">Pick and adjust recipes with our head chef to create a bespoke royal Bengali menu.</p>
            </div>
          </div>
          
          <!-- Step 3 -->
          <div class="timeline-step">
            <div class="step-circle">3</div>
            <div class="step-text-wrapper">
              <h3 class="step-title">Plan the Event</h3>
              <p class="step-desc">Align with event coordinators on buffet presentation, staff requirements, and table decor.</p>
            </div>
          </div>
          
          <!-- Step 4 -->
          <div class="timeline-step">
            <div class="step-circle">4</div>
            <div class="step-text-wrapper">
              <h3 class="step-title">We Prepare Everything</h3>
              <p class="step-desc">Our team manages raw material sourcing, hygienic food preparation, and grand setup.</p>
            </div>
          </div>
          
          <!-- Step 5 -->
          <div class="timeline-step">
            <div class="step-circle">5</div>
            <div class="step-text-wrapper">
              <h3 class="step-title">Celebrate & Enjoy</h3>
              <p class="step-desc">Sit back and create memories with family while we serve your guests like royalty.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================
       SECTION 3: OUR JOURNEY
       ========================================== -->
  <section class="journey-section">
    <div class="journey-container">
      <h2 class="section-title-dark">Three Decades of Taste, Tradition & Trust</h2>
      
      <p class="journey-paragraph">
        Rajbari Bhoj began its culinary odyssey in 1995, starting as a small kitchen dedicated to preserving the legacy of traditional Bengali recipes. Guided by our founders' passion for authentic tastes, we painstakingly researched the culinary secrets of the ancient zamindari households of Bengal. Over the last thirty years, our journey has been defined by our commitment to quality, leading us to become one of Kolkata's most distinguished catering services. We have had the privilege of serving at thousands of prestigious events, catering to generations of families, and building relationships based on trust, excellence, and exceptional flavor.
      </p>
      
      <!-- Counter Stats Row -->
      <div class="journey-stats-row">
        <div class="stat-card">
          <span class="stat-number">30+</span>
          <span class="stat-label">Years of Taste</span>
        </div>
        <div class="stat-card">
          <span class="stat-number">5000+</span>
          <span class="stat-label">Events Managed</span>
        </div>
        <div class="stat-card">
          <span class="stat-number">100+</span>
          <span class="stat-label">Signature Dishes</span>
        </div>
        <div class="stat-card">
          <span class="stat-number">1000s</span>
          <span class="stat-label">Happy Families</span>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================
       SECTION 4: MISSION & VISION
       ========================================== -->
  <section class="mission-section">
    <div class="who-container">
      <div class="mission-vision-grid">
        <!-- Mission Card -->
        <div class="mission-vision-card">
          <h3 class="card-heading">Our Mission</h3>
          <p class="card-body">
            To deliver royal dining experiences that celebrate the heritage of Bengali cuisine, utilizing the freshest premium ingredients and providing impeccable hospitality that treats every client and guest like royalty.
          </p>
        </div>
        
        <!-- Vision Card -->
        <div class="mission-vision-card">
          <h3 class="card-heading">Our Vision</h3>
          <p class="card-body">
            To be the premier catering and event management company in Eastern India, known for keeping historic culinary traditions alive while continuously innovating in culinary arts, presentation style, and sustainable event practices.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================
       SECTION 5: MEET OUR CHEFS
       ========================================== -->
  <section class="chefs-section">
    <div class="who-container">
      <h2 class="section-title-dark">The Masters Behind Every Royal Feast</h2>
      
      <div class="chefs-grid">
        <!-- Chef 1 -->
        <div class="chef-card">
          <img class="chef-photo" src="https://images.unsplash.com/photo-1577219491135-ce391730fb2c?w=300&auto=format&fit=crop" alt="Chef Subhash Chatterjee">
          <h3 class="chef-name">Subhash Chatterjee</h3>
          <span class="chef-title">Executive Chef</span>
        </div>

        <!-- Chef 2 -->
        <div class="chef-card">
          <img class="chef-photo" src="https://images.unsplash.com/photo-1583394838336-acd977736f90?w=300&auto=format&fit=crop" alt="Chef Arindam Mukherjee">
          <h3 class="chef-name">Arindam Mukherjee</h3>
          <span class="chef-title">Executive Chef</span>
        </div>

        <!-- Chef 3 -->
        <div class="chef-card">
          <img class="chef-photo" src="https://images.unsplash.com/photo-1560697529-7236591c0066?w=300&auto=format&fit=crop" alt="Chef Debashis Banerjee">
          <h3 class="chef-name">Debashis Banerjee</h3>
          <span class="chef-title">Executive Chef</span>
        </div>

        <!-- Chef 4 -->
        <div class="chef-card">
          <img class="chef-photo" src="https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?w=300&auto=format&fit=crop" alt="Chef Soumen Bhattacharya">
          <h3 class="chef-name">Soumen Bhattacharya</h3>
          <span class="chef-title">Executive Chef</span>
        </div>
      </div>
      
      <!-- Team Quote -->
      <div class="chef-quote-container">
        <p class="chef-quote">"Our passion is simple—serve every plate with love and every guest with respect."</p>
      </div>
    </div>
  </section>

  <!-- ==========================================
       SECTION 6: CTA (Gold Background)
       ========================================== -->
  <section class="cta-section">
    <div class="cta-container">
      <h2 class="cta-heading">Let's Create Your Perfect Celebration Together</h2>
      <p class="cta-subtext">
        Whether you are planning a grand wedding, a corporate gala, or an intimate family celebration, the team at Rajbari Bhoj is ready to assist you. Contact us today to discuss your vision, customize your menu, and secure your event date.
      </p>
      <div class="cta-buttons">
        <a href="tel:+919874821234" class="btn-cta-dark">📞 Book Your Event</a>
        <a href="tel:+919874821234" class="btn-cta-outline-dark">Call Now</a>
      </div>
    </div>
  </section>

  <!-- ==========================================
       FOOTER

<?php get_footer(); ?>