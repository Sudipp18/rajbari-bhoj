<?php
/**
 * The template for displaying the front page
 *
 * @package Rajbari_Bhoj
 */

get_header(); ?>

  <!-- ==========================================
       HERO SECTION (Fullscreen Background Video & Content)
       ========================================== -->
  <section class="hero-section" id="home">
    
    <!-- Fullscreen Background Image Slider (z-index: 0) -->
    <div class="hero-slider">
      <div class="hero-slide active" style="background-image: url('<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/hero_slide_1.png');"></div>
      <div class="hero-slide" style="background-image: url('<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/hero_slide_2.png');"></div>
      <div class="hero-slide" style="background-image: url('<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/hero_slide_3.png');"></div>
    </div>

    <!-- Centered content overlay (z-index: 10) -->
    <div class="hero-content-wrapper">
      <div class="hero-content">
        <!-- Supporting Line -->
        <span class="supporting-line">WEDDINGS · PARTIES · CORPORATE EVENTS · KOLKATA</span>
        
        <!-- Main Heading -->
        <h1 class="main-heading">Where Kolkata Celebrates, Rajbari Bhoj Serves.</h1>
        
        <!-- Royal Visual Divider -->
        <div class="royal-divider">
          <span class="line"></span>
          <span class="diamond">♦</span>
          <span class="line"></span>
        </div>

        <!-- 4 Highlight points in a row -->
        <div class="highlight-row">
          <div class="highlight-item">
            <span class="checkmark">&#10003;</span> 30+ Years of Experience
          </div>
          <div class="highlight-item">
            <span class="checkmark">&#10003;</span> Authentic Bengali Cuisine
          </div>
          <div class="highlight-item">
            <span class="checkmark">&#10003;</span> Customized Catering Packages
          </div>
          <div class="highlight-item">
            <span class="checkmark">&#10003;</span> Complete Event Management
          </div>
        </div>

        <!-- Subheading -->
        <p class="subheading">Creating unforgettable celebrations with delicious food, elegant presentation, and exceptional hospitality.</p>
        
        <!-- CTA Row -->
        <div class="cta-row">
          <a href="<?php echo esc_url( home_url('/menu/') ); ?>" class="btn-cta btn-cta-primary">Explore Our Menu</a>
          <a href="tel:+919831712123" class="btn-cta btn-cta-secondary">📞 Book Your Event</a>
        </div>
      </div>
    </div>
  </section>


  <!-- ==========================================
       SECTION 2: OUR HISTORY
       ========================================== -->
  <section class="history-section" id="about">
    <div class="history-container">
      <h2 class="section-title-dark">A Legacy of Taste, Tradition & Celebration Since 1995</h2>
      
      <div class="history-content-grid">
        <!-- Left text content -->
        <div class="history-text-col">
          <p class="history-paragraph">
            Rajbari Bhoj began its journey in 1995 with a simple vision—to bring the warmth of traditional Bengali hospitality and the richness of authentic cuisine to every celebration. Over the years, we have grown into one of the trusted names in catering and event management, serving thousands of families, businesses, and communities.
          </p>
          <p class="history-paragraph">
            From intimate family gatherings to grand weddings and corporate events, our passion for exceptional food and impeccable service has remained unchanged.
          </p>
          
          <!-- 4 Stat Counters in a row -->
          <div class="history-stats-row">
            <div class="stat-card">
              <span class="stat-number">30+</span>
              <span class="stat-label">Years of Experience</span>
            </div>
            <div class="stat-card">
              <span class="stat-number">5000+</span>
              <span class="stat-label">Successful Events</span>
            </div>
            <div class="stat-card">
              <span class="stat-number">10k+</span>
              <span class="stat-label">Happy Guests Served</span>
            </div>
            <div class="stat-card">
              <span class="stat-number">100%</span>
              <span class="stat-label">Commitment to Quality</span>
            </div>
          </div>
          
          <a href="<?php echo esc_url( home_url('/about-us/') ); ?>" class="btn-outline-gold">Read Our Full Story</a>
        </div>
        
        <!-- Right image column -->
        <div class="history-image-col">
          <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/history.jpg" alt="Our History" onerror="this.src='https://images.unsplash.com/photo-1544025162-d76694265947?w=800';">
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================
       SECTION 3: WHY CHOOSE US
       ========================================== -->
  <section class="why-section">
    <div class="history-container">
      <h2 class="section-title-light">Why Families and Businesses Trust Rajbari Bhoj</h2>
      
      <div class="why-grid">
        <!-- Card 1 -->
        <div class="why-card">
          <svg class="why-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
          </svg>
          <h3 class="why-title">Three Decades of Experience</h3>
          <p class="why-description">Serving memorable events since 1995 with unmatched expertise.</p>
        </div>

        <!-- Card 2 -->
        <div class="why-card">
          <svg class="why-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 2v4M17 3v3M7 3v3M3 14h18M5 14v5a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-5M7 10a5 5 0 0 1 10 0"></path>
          </svg>
          <h3 class="why-title">Authentic Bengali Flavours</h3>
          <p class="why-description">Traditional recipes prepared with premium ingredients and genuine care.</p>
        </div>

        <!-- Card 3 -->
        <div class="why-card">
          <svg class="why-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
            <polyline points="14 2 14 8 20 8"></polyline>
            <line x1="16" y1="13" x2="8" y2="13"></line>
            <line x1="16" y1="17" x2="8" y2="17"></line>
          </svg>
          <h3 class="why-title">Customized Menus</h3>
          <p class="why-description">Personalized catering packages designed to suit your taste, budget, and event.</p>
        </div>

        <!-- Card 4 -->
        <div class="why-card">
          <svg class="why-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
            <circle cx="9" cy="7" r="4"></circle>
            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
          </svg>
          <h3 class="why-title">Professional Team</h3>
          <p class="why-description">Dedicated chefs, event planners, and service staff ensuring flawless execution.</p>
        </div>

        <!-- Card 5 -->
        <div class="why-card">
          <svg class="why-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
            <line x1="16" y1="2" x2="16" y2="6"></line>
            <line x1="8" y1="2" x2="8" y2="6"></line>
            <line x1="3" y1="10" x2="21" y2="10"></line>
          </svg>
          <h3 class="why-title">Complete Event Management</h3>
          <p class="why-description">From food and decoration to guest management, we handle everything.</p>
        </div>

        <!-- Card 6 -->
        <div class="why-card">
          <svg class="why-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
            <path d="m9 11 2 2 4-4"></path>
          </svg>
          <h3 class="why-title">Quality & Hygiene Assurance</h3>
          <p class="why-description">Fresh ingredients, hygienic preparation, highest standards of food safety.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================
       SECTION 4: OUR SERVICES
       ========================================== -->
  <section class="services-section" id="services">
    <div class="history-container">
      <h2 class="section-title-dark">Catering & Event Management Services for Every Occasion</h2>
      
      <div class="services-grid">
        <!-- Service 1: Wedding Catering -->
        <div class="service-card">
          <div class="service-img-wrapper">
            <img class="service-img" src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=600&auto=format&fit=crop" alt="Wedding Catering">
          </div>
          <div class="service-content">
            <h3 class="service-name">Wedding Catering</h3>
            <p class="service-desc">Exquisite dining experience curated to celebrate your special union with absolute grandeur.</p>
            <a href="<?php echo esc_url( home_url('/services/#wedding') ); ?>" class="service-link">Learn More →</a>
          </div>
        </div>

        <!-- Service 2: Party Catering -->
        <div class="service-card">
          <div class="service-img-wrapper">
            <img class="service-img" src="https://images.unsplash.com/photo-1530103862676-de8c9debad1d?w=600&auto=format&fit=crop" alt="Party Catering">
          </div>
          <div class="service-content">
            <h3 class="service-name">Party Catering</h3>
            <p class="service-desc">Delightful spreads designed to add warmth and flavor to birthdays, reunions, and celebrations.</p>
            <a href="<?php echo esc_url( home_url('/services/#party') ); ?>" class="service-link">Learn More →</a>
          </div>
        </div>

        <!-- Service 3: Event Catering -->
        <div class="service-card">
          <div class="service-img-wrapper">
            <img class="service-img" src="https://images.unsplash.com/photo-1467003909585-2f8a72700288?w=600&auto=format&fit=crop" alt="Event Catering">
          </div>
          <div class="service-content">
            <h3 class="service-name">Event Catering</h3>
            <p class="service-desc">Perfectly aligned menus and catering logistics to scale and serve events of all sizes.</p>
            <a href="<?php echo esc_url( home_url('/services/#event') ); ?>" class="service-link">Learn More →</a>
          </div>
        </div>

        <!-- Service 4: Corporate Catering -->
        <div class="service-card">
          <div class="service-img-wrapper">
            <img class="service-img" src="https://images.unsplash.com/photo-1511578314322-379afb476865?w=600&auto=format&fit=crop" alt="Corporate Catering">
          </div>
          <div class="service-content">
            <h3 class="service-name">Corporate Catering</h3>
            <p class="service-desc">Professional setup and gourmet menus tailored to represent your company values at corporate meets.</p>
            <a href="<?php echo esc_url( home_url('/services/#corporate') ); ?>" class="service-link">Learn More →</a>
          </div>
        </div>

        <!-- Service 5: Engagement Catering -->
        <div class="service-card">
          <div class="service-img-wrapper">
            <img class="service-img" src="https://images.unsplash.com/photo-1515934751635-c81c6bc9a2d8?w=600&auto=format&fit=crop" alt="Engagement Catering">
          </div>
          <div class="service-content">
            <h3 class="service-name">Engagement Catering</h3>
            <p class="service-desc">Celebrate the beginning of forever with elegant culinary styling and personal touches.</p>
            <a href="<?php echo esc_url( home_url('/services/#engagement') ); ?>" class="service-link">Learn More →</a>
          </div>
        </div>

        <!-- Service 6: Anniversary Catering -->
        <div class="service-card">
          <div class="service-img-wrapper">
            <img class="service-img" src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=600&auto=format&fit=crop" alt="Anniversary Catering">
          </div>
          <div class="service-content">
            <h3 class="service-name">Anniversary Catering</h3>
            <p class="service-desc">Intimate settings and fine dining menus crafted to honor years of love and togetherness.</p>
            <a href="<?php echo esc_url( home_url('/services/#anniversary') ); ?>" class="service-link">Learn More →</a>
          </div>
        </div>
      </div>
      
      <div class="services-btn-container">
        <a href="<?php echo esc_url( home_url('/services/') ); ?>" class="btn-gold-solid">View All Services &rarr;</a>
      </div>
    </div>
  </section>

  <!-- ==========================================
       SECTION 5: GALLERY PREVIEW
       ========================================== -->
  <section class="gallery-section" id="gallery">
    <div class="history-container">
      <h2 class="section-title-light">Moments, Memories & Celebrations</h2>
      
      <div class="gallery-grid">
        <!-- Item 1 (Tall) -->
        <div class="gallery-item item-tall">
          <img src="https://images.unsplash.com/photo-1527529482837-4698179dc6ce?w=600" alt="Wedding Setup">
          <div class="gallery-overlay">
            <span class="gallery-overlay-text">Elegant Lighting & Setup</span>
          </div>
        </div>

        <!-- Item 2 (Wide) -->
        <div class="gallery-item item-wide">
          <img src="https://images.unsplash.com/photo-1555244162-803834f70033?w=800" alt="Catering Presentation">
          <div class="gallery-overlay">
            <span class="gallery-overlay-text">Gourmet Buffet Display</span>
          </div>
        </div>

        <!-- Item 3 (Regular) -->
        <div class="gallery-item">
          <img src="https://images.unsplash.com/photo-1544025162-d76694265947?w=600" alt="Dining Room Setup">
          <div class="gallery-overlay">
            <span class="gallery-overlay-text">Zamindari Dining Grandeur</span>
          </div>
        </div>

        <!-- Item 4 (Regular) -->
        <div class="gallery-item">
          <img src="https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?w=600" alt="Plated Dessert">
          <div class="gallery-overlay">
            <span class="gallery-overlay-text">Signature Bengali Desserts</span>
          </div>
        </div>

        <!-- Item 5 (Tall) -->
        <div class="gallery-item item-tall">
          <img src="https://images.unsplash.com/photo-1517457373958-b7bdd4587205?w=600" alt="Social Toast">
          <div class="gallery-overlay">
            <span class="gallery-overlay-text">Heartfelt Family Moments</span>
          </div>
        </div>

        <!-- Item 6 (Regular) -->
        <div class="gallery-item">
          <img src="https://images.unsplash.com/photo-1626132647523-66f5bf380027?w=600" alt="Traditional Food Platter">
          <div class="gallery-overlay">
            <span class="gallery-overlay-text">Traditional Bengali Feast</span>
          </div>
        </div>
      </div>
      
      <div class="services-btn-container">
        <a href="<?php echo esc_url( home_url('/gallery/') ); ?>" class="btn-outline-gold" style="color: #FFFFFF;">View Full Gallery</a>
      </div>
    </div>
  </section>

  <!-- ==========================================
       SECTION 6: GOOGLE REVIEWS TESTIMONIALS
       ========================================== -->
  <section class="testimonials-section" id="testimonials">
    <div class="testimonials-header">
      <h2 class="section-title-light">What Our Clients Say</h2>
    </div>
    
    <div class="testimonials-content">
      <!-- Left Side — Rating Summary Block -->
      <div class="summary-block">
        <h3 class="summary-heading">EXCELLENT</h3>
        <div class="summary-stars">★★★★★</div>
        <p class="summary-subtext">Based on 5000+ Happy Guests</p>
        
        <!-- Google colored SVG logo -->
        <div class="summary-google-logo">
          <svg viewBox="0 0 74 24" width="74" height="24" xmlns="http://www.w3.org/2000/svg">
            <text y="20" font-size="22" font-family="Arial" font-weight="bold">
              <tspan fill="#4285F4">G</tspan><tspan fill="#EA4335">o</tspan><tspan fill="#FBBC05">o</tspan><tspan fill="#4285F4">g</tspan><tspan fill="#34A853">l</tspan><tspan fill="#EA4335">e</tspan>
            </text>
          </svg>
        </div>
        
        <!-- Slider Navigation Arrows -->
        <div class="slider-controls">
          <button class="slider-arrow slider-prev" aria-label="Previous reviews">&#10094;</button>
          <button class="slider-arrow slider-next" aria-label="Next reviews">&#10095;</button>
        </div>
      </div>

      <!-- Right Side — Review Cards (sliding row) -->
      <div class="reviews-slider-area">
        <div class="reviews-track">
          <!-- Card 1 -->
          <div class="review-card">
            <div class="review-card-header">
              <div class="review-profile">
                <div class="profile-pic">S</div>
                <div class="profile-info">
                  <span class="profile-name">Souvik Das</span>
                  <span class="review-time">1 year ago</span>
                </div>
              </div>
              <!-- Google G Icon -->
              <svg width="20" height="20" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                <path fill="#4285F4" d="M44.5 20H24v8.5h11.8C34.7 33.9 30.1 37 24 37c-7.2 0-13-5.8-13-13s5.8-13 13-13c3.1 0 5.9 1.1 8.1 2.9l6.4-6.4C34.6 4.1 29.6 2 24 2 11.8 2 2 11.8 2 24s9.8 22 22 22c11 0 21-8 21-21 0-1.3-.2-2.7-.5-4z"/>
                <path fill="#EA4335" d="M6.3 14.7l7 5.1C15 16.1 19.1 13 24 13c3.1 0 5.9 1.1 8.1 2.9l6.4-6.4C34.6 4.1 29.6 2 24 2 16.3 2 9.7 6.4 6.3 14.7z"/>
                <path fill="#FBBC05" d="M24 46c5.9 0 11.3-2 15.4-5.4l-7.1-5.8C30.3 36.5 27.3 37 24 37c-6.1 0-10.7-3.1-11.8-8.5H4.9C8.3 40 15.6 46 24 46z"/>
                <path fill="#34A853" d="M44.5 20H24v8.5h11.8c-1.1 3.1-3.5 5.6-6.8 7.3l7.1 5.8C41.6 37.7 46 31.5 46 24c0-1.3-.2-2.7-.5-4z"/>
              </svg>
            </div>
            <div class="review-stars">★★★★★</div>
            <div class="review-text-wrapper">
              <p class="review-text-content">Rajbari Bhoj catered our wedding beautifully. The food was exceptional, and every guest appreciated the authentic Bengali dishes and professional service. Highly recommended!</p>
              <a href="javascript:void(0);" class="read-more-btn">Read more</a>
            </div>
          </div>

          <!-- Card 2 -->
          <div class="review-card">
            <div class="review-card-header">
              <div class="review-profile">
                <div class="profile-pic">P</div>
                <div class="profile-info">
                  <span class="profile-name">Priya Sharma</span>
                  <span class="review-time">2 years ago</span>
                </div>
              </div>
              <!-- Google G Icon -->
              <svg width="20" height="20" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                <path fill="#4285F4" d="M44.5 20H24v8.5h11.8C34.7 33.9 30.1 37 24 37c-7.2 0-13-5.8-13-13s5.8-13 13-13c3.1 0 5.9 1.1 8.1 2.9l6.4-6.4C34.6 4.1 29.6 2 24 2 11.8 2 2 11.8 2 24s9.8 22 22 22c11 0 21-8 21-21 0-1.3-.2-2.7-.5-4z"/>
                <path fill="#EA4335" d="M6.3 14.7l7 5.1C15 16.1 19.1 13 24 13c3.1 0 5.9 1.1 8.1 2.9l6.4-6.4C34.6 4.1 29.6 2 24 2 16.3 2 9.7 6.4 6.3 14.7z"/>
                <path fill="#FBBC05" d="M24 46c5.9 0 11.3-2 15.4-5.4l-7.1-5.8C30.3 36.5 27.3 37 24 37c-6.1 0-10.7-3.1-11.8-8.5H4.9C8.3 40 15.6 46 24 46z"/>
                <path fill="#34A853" d="M44.5 20H24v8.5h11.8c-1.1 3.1-3.5 5.6-6.8 7.3l7.1 5.8C41.6 37.7 46 31.5 46 24c0-1.3-.2-2.7-.5-4z"/>
              </svg>
            </div>
            <div class="review-stars">★★★★★</div>
            <div class="review-text-wrapper">
              <p class="review-text-content">We hired Rajbari Bhoj for our corporate event, and everything was perfectly managed. Great food, timely service, and excellent coordination.</p>
              <a href="javascript:void(0);" class="read-more-btn">Read more</a>
            </div>
          </div>

          <!-- Card 3 -->
          <div class="review-card">
            <div class="review-card-header">
              <div class="review-profile">
                <div class="profile-pic">A</div>
                <div class="profile-info">
                  <span class="profile-name">Arindam Chakraborty</span>
                  <span class="review-time">3 years ago</span>
                </div>
              </div>
              <!-- Google G Icon -->
              <svg width="20" height="20" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                <path fill="#4285F4" d="M44.5 20H24v8.5h11.8C34.7 33.9 30.1 37 24 37c-7.2 0-13-5.8-13-13s5.8-13 13-13c3.1 0 5.9 1.1 8.1 2.9l6.4-6.4C34.6 4.1 29.6 2 24 2 11.8 2 2 11.8 2 24s9.8 22 22 22c11 0 21-8 21-21 0-1.3-.2-2.7-.5-4z"/>
                <path fill="#EA4335" d="M6.3 14.7l7 5.1C15 16.1 19.1 13 24 13c3.1 0 5.9 1.1 8.1 2.9l6.4-6.4C34.6 4.1 29.6 2 24 2 16.3 2 9.7 6.4 6.3 14.7z"/>
                <path fill="#FBBC05" d="M24 46c5.9 0 11.3-2 15.4-5.4l-7.1-5.8C30.3 36.5 27.3 37 24 37c-6.1 0-10.7-3.1-11.8-8.5H4.9C8.3 40 15.6 46 24 46z"/>
                <path fill="#34A853" d="M44.5 20H24v8.5h11.8c-1.1 3.1-3.5 5.6-6.8 7.3l7.1 5.8C41.6 37.7 46 31.5 46 24c0-1.3-.2-2.7-.5-4z"/>
              </svg>
            </div>
            <div class="review-stars">★★★★★</div>
            <div class="review-text-wrapper">
              <p class="review-text-content">Their team made our anniversary celebration truly special. The customized menu and hospitality exceeded our expectations. Will definitely book again.</p>
              <a href="javascript:void(0);" class="read-more-btn">Read more</a>
            </div>
          </div>

          <!-- Card 4 -->
          <div class="review-card">
            <div class="review-card-header">
              <div class="review-profile">
                <div class="profile-pic">M</div>
                <div class="profile-info">
                  <span class="profile-name">Moumita Banerjee</span>
                  <span class="review-time">6 months ago</span>
                </div>
              </div>
              <!-- Google G Icon -->
              <svg width="20" height="20" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                <path fill="#4285F4" d="M44.5 20H24v8.5h11.8C34.7 33.9 30.1 37 24 37c-7.2 0-13-5.8-13-13s5.8-13 13-13c3.1 0 5.9 1.1 8.1 2.9l6.4-6.4C34.6 4.1 29.6 2 24 2 11.8 2 2 11.8 2 24s9.8 22 22 22c11 0 21-8 21-21 0-1.3-.2-2.7-.5-4z"/>
                <path fill="#EA4335" d="M6.3 14.7l7 5.1C15 16.1 19.1 13 24 13c3.1 0 5.9 1.1 8.1 2.9l6.4-6.4C34.6 4.1 29.6 2 24 2 16.3 2 9.7 6.4 6.3 14.7z"/>
                <path fill="#FBBC05" d="M24 46c5.9 0 11.3-2 15.4-5.4l-7.1-5.8C30.3 36.5 27.3 37 24 37c-6.1 0-10.7-3.1-11.8-8.5H4.9C8.3 40 15.6 46 24 46z"/>
                <path fill="#34A853" d="M44.5 20H24v8.5h11.8c-1.1 3.1-3.5 5.6-6.8 7.3l7.1 5.8C41.6 37.7 46 31.5 46 24c0-1.3-.2-2.7-.5-4z"/>
              </svg>
            </div>
            <div class="review-stars">★★★★★</div>
            <div class="review-text-wrapper">
              <p class="review-text-content">Excellent catering service for our daughter's engagement. The Bengali menu was authentic and delicious. Every guest complimented the food and presentation.</p>
              <a href="javascript:void(0);" class="read-more-btn">Read more</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================
       SECTION 7: CTA + CONTACT FORM
       ========================================== -->
  <section class="contact-section" id="reach">
    <div class="contact-grid" id="book">
      <!-- Left Column: Info Block -->
      <div class="contact-info-col">
        <h2 class="contact-heading">Planning a Celebration? Let's Make It Memorable.</h2>
        <p class="contact-subtext">
          Whether it's a wedding, corporate gathering, birthday party, or special family occasion, Rajbari Bhoj is here to turn your vision into an unforgettable experience.
        </p>
        
        <div class="contact-info-block">
          <!-- Phone -->
          <div class="contact-info-item">
            <span class="contact-info-icon">📞</span>
            <div class="contact-info-content">
              <span class="contact-info-label">Call Us</span>
              <span class="contact-info-value">+91 98748 21234</span>
            </div>
          </div>
          
          <!-- Email -->
          <div class="contact-info-item">
            <span class="contact-info-icon">✉</span>
            <div class="contact-info-content">
              <span class="contact-info-label">Email Us</span>
              <span class="contact-info-value">rajbarirbhoj@gmail.com</span>
            </div>
          </div>
          
          <!-- Address -->
          <div class="contact-info-item">
            <span class="contact-info-icon">📍</span>
            <div class="contact-info-content">
              <span class="contact-info-label">Our Address</span>
              <span class="contact-info-value">
                LP–690/47, N–261, Yojangandha Co-op Housing Society, Baishnabghata Patuli Twp, Garia, Kolkata – 700094
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Column: Form -->
      <div class="contact-form-col">
        <form class="contact-form" action="#" method="POST">
          <div class="form-grid">
            <div class="form-group">
              <label for="fullName" class="form-label">Full Name</label>
              <input type="text" id="fullName" name="fullName" class="form-input" required placeholder="Your Name">
            </div>
            <div class="form-group">
              <label for="phoneNumber" class="form-label">Phone Number</label>
              <input type="tel" id="phoneNumber" name="phoneNumber" class="form-input" required placeholder="10-digit number">
            </div>
            <div class="form-group">
              <label for="emailAddress" class="form-label">Email Address</label>
              <input type="email" id="emailAddress" name="emailAddress" class="form-input" required placeholder="name@email.com">
            </div>
            <div class="form-group">
              <label for="eventType" class="form-label">Event Type</label>
              <select id="eventType" name="eventType" class="form-input" required>
                <option value="" disabled selected>Select Event Type</option>
                <option value="Wedding">Wedding Catering</option>
                <option value="Party">Party Catering</option>
                <option value="Corporate">Corporate Catering</option>
                <option value="Engagement">Engagement Catering</option>
                <option value="Anniversary">Anniversary Catering</option>
                <option value="Other">Other Occasion</option>
              </select>
            </div>
            <div class="form-group">
              <label for="eventDate" class="form-label">Event Date</label>
              <input type="date" id="eventDate" name="eventDate" class="form-input" required>
            </div>
            <div class="form-group">
              <label for="guestCount" class="form-label">Number of Guests</label>
              <input type="number" id="guestCount" name="guestCount" class="form-input" required placeholder="Min 20 guests">
            </div>
            <div class="form-group form-group-full">
              <label for="message" class="form-label">Message / Special Requests</label>
              <textarea id="message" name="message" class="form-input" placeholder="Tell us more about your event..."></textarea>
            </div>
            <button type="submit" class="btn-submit">Get a Free Consultation</button>
          </div>
        </form>
      </div>
    </div>
  </section>

  <!-- ==========================================
       FOOTER
       ========================================== -->

<?php get_footer(); ?>