<?php
/**
 * Template Name: Location Landing Page
 *
 * @package Rajbari_Bhoj
 */

$location_name = get_post_meta(get_the_ID(), 'location_name', true);
if ( empty( $location_name ) ) {
	$location_name = 'New Town'; // Default fallback
}

get_header(); ?>


  <!-- HERO SECTION -->
  <section class="hero-section" id="home">
    <div class="hero-slider">
      <div class="hero-slide active" style="background-image: url('<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/hero_slide_1.png');"></div>
    </div>
    <div class="hero-content-wrapper">
      <div class="hero-content">
        <span class="supporting-line">ROYAL BENGALI CATERING · <?php echo esc_html( $location_name ); ?> · KOLKATA</span>
        <h1 class="main-heading">Best Caterer in <?php echo esc_html( $location_name ); ?></h1>
        <div class="royal-divider">
          <span class="line"></span>
          <span class="diamond">♦</span>
          <span class="line"></span>
        </div>
        <div class="highlight-row">
          <div class="highlight-item"><span class="checkmark">&#10003;</span> 30+ Years of Excellence</div>
          <div class="highlight-item"><span class="checkmark">&#10003;</span> Authentic Rajbari Cuisine</div>
          <div class="highlight-item"><span class="checkmark">&#10003;</span> Tailored Catering Packages</div>
          <div class="highlight-item"><span class="checkmark">&#10003;</span> Turnkey Event Support</div>
        </div>
        <p class="subheading">Looking for the best caterer in <?php echo esc_html( $location_name ); ?>? Rajbarir Bhoj offers authentic Bengali wedding catering, premium multi-cuisine menus, elegant presentation and complete event management for weddings, receptions, birthdays and corporate events in <?php echo esc_html( $location_name ); ?>.</p>
        <div class="cta-row">
          <a href="tel:+919874821234" class="btn-cta btn-cta-primary">📞 Book Your Event</a>
          <a href="<?php echo esc_url( home_url('/menu/') ); ?>" class="btn-cta btn-cta-secondary">View Menu</a>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 1: WHY RAJBARIR BHOJ IS THE BEST CATERER IN LOCATION -->
  <section class="history-section">
    <div class="history-container">
      <h2 class="section-title-dark">Why Rajbarir Bhoj is the Best Caterer in <?php echo esc_html( $location_name ); ?></h2>
      <div class="history-content-grid">
        <div class="history-text-col">
          <p class="history-paragraph">
            When hosting a memorable celebration in <?php echo esc_html( $location_name ); ?>, exceptional dining and hospitable service are the hallmarks of true success. At Rajbarir Bhoj, we bring the royal heritage of traditional Zamindari kitchens directly to your event venue in <?php echo esc_html( $location_name ); ?>.
          </p>
          <p class="history-paragraph">
            Whether you are planning an elaborate Bengali wedding, a sophisticated rice ceremony (Annaprashan), or an executive corporate galas, our dedicated culinary artisans craft exquisite menus using 100% fresh, locally sourced ingredients and time-tested recipes.
          </p>
          <div class="history-stats-row">
            <div class="stat-card"><span class="stat-number">30+</span><span class="stat-label">Years Heritage</span></div>
            <div class="stat-card"><span class="stat-number">5000+</span><span class="stat-label">Events Hosted</span></div>
            <div class="stat-card"><span class="stat-number">10k+</span><span class="stat-label">Happy Guests</span></div>
            <div class="stat-card"><span class="stat-number">100%</span><span class="stat-label">Quality Assured</span></div>
          </div>
          <a href="<?php echo esc_url( home_url('/contact/#enquiryForm') ); ?>" class="btn-outline-gold">Request Custom Quote in <?php echo esc_html( $location_name ); ?></a>
        </div>
        <div class="history-image-col">
          <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/gallery_1.jpg" alt="Bengali Catering in <?php echo esc_attr( $location_name ); ?>" onerror="this.src='https://images.unsplash.com/photo-1544025162-d76694265947?w=800';">
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 2: WHY FAMILIES CHOOSE RAJBARIR BHOJ -->
  <section class="why-section">
    <div class="history-container">
      <h2 class="section-title-light">Why Families in <?php echo esc_html( $location_name ); ?> Choose Rajbarir Bhoj</h2>
      <div class="why-grid">
        <div class="why-card">
          <svg class="why-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
          <h3 class="why-title">Authentic Bengali Cuisine</h3>
          <p class="why-description">Heritage recipes crafted with secret spice blends that capture authentic Bengali flavours.</p>
        </div>
        <div class="why-card">
          <svg class="why-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
          <h3 class="why-title">Customized Wedding Menus</h3>
          <p class="why-description">Tailored dining spreads designed around your family traditions and budget in <?php echo esc_html( $location_name ); ?>.</p>
        </div>
        <div class="why-card">
          <svg class="why-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
          <h3 class="why-title">Fresh Ingredients</h3>
          <p class="why-description">Handpicked fish, premium spices, and fresh produce sourced directly every morning.</p>
        </div>
        <div class="why-card">
          <svg class="why-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
          <h3 class="why-title">Experienced Chefs</h3>
          <p class="why-description">Master culinary artists with decades of expertise in grand royal banquets.</p>
        </div>
        <div class="why-card">
          <svg class="why-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2v4M17 3v3M7 3v3M3 14h18M5 14v5a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-5M7 10a5 5 0 0 1 10 0"></path></svg>
          <h3 class="why-title">Elegant Food Presentation</h3>
          <p class="why-description">Traditional copper, brass, and banana-leaf aesthetic counters for a royal ambiance.</p>
        </div>
        <div class="why-card">
          <svg class="why-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="18" rx="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line></svg>
          <h3 class="why-title">End-to-End Event Management</h3>
          <p class="why-description">Seamless hospitality, attentive uniformed service staff, and flawless coordination in <?php echo esc_html( $location_name ); ?>.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 3: TRADITIONAL BENGALI WEDDING MENU -->
  <section class="services-section" style="background-color:#1A0A0A; color:#FFFFFF; border-top:1px solid rgba(201,151,42,0.2);">
    <div class="history-container">
      <h2 class="section-title-light">Traditional Bengali Wedding Menu Specialties</h2>
      <p style="font-family:'Lato',sans-serif; text-align:center; color:#F5E6C8; margin-bottom:40px; font-size:16px;">A glimpse of our royal culinary offerings served at premier wedding venues across <?php echo esc_html( $location_name ); ?>.</p>
      <div class="services-grid">
        <div class="service-card" style="background:#2A1010; border-top:3px solid #C9972A;">
          <div class="service-content">
            <h3 class="service-name" style="color:#C9972A;">Welcome Drinks & Starters</h3>
            <p class="service-desc" style="color:#F5E6C8;">Gondhoraj Ghol, Aamporar Shorbot, Vetki Paturi, Fish Fry with Kasundi, and Crispy Mochar Chop.</p>
          </div>
        </div>
        <div class="service-card" style="background:#2A1010; border-top:3px solid #C9972A;">
          <div class="service-content">
            <h3 class="service-name" style="color:#C9972A;">Vegetarian Menu</h3>
            <p class="service-desc" style="color:#F5E6C8;">Hot Radhaballavi with Chholar Dal, Koraishutir Kochuri, Dhokar Dalna, and Kashmiri Alur Dom.</p>
          </div>
        </div>
        <div class="service-card" style="background:#2A1010; border-top:3px solid #C9972A;">
          <div class="service-content">
            <h3 class="service-name" style="color:#C9972A;">Bengali Fish Specialities</h3>
            <p class="service-desc" style="color:#F5E6C8;">Gold-standard Bhapa Ilish, Gold-standard Golda Chingri Malaikari, and Rich Vetki Kalia.</p>
          </div>
        </div>
        <div class="service-card" style="background:#2A1010; border-top:3px solid #C9972A;">
          <div class="service-content">
            <h3 class="service-name" style="color:#C9972A;">Non-Vegetarian Specialities</h3>
            <p class="service-desc" style="color:#F5E6C8;">Traditional Mutton Kasha, Fragrant Mutton Biryani, Royal Chicken Chaap, and Mutton Dakbungalow.</p>
          </div>
        </div>
        <div class="service-card" style="background:#2A1010; border-top:3px solid #C9972A;">
          <div class="service-content">
            <h3 class="service-name" style="color:#C9972A;">Rice & Accompaniments</h3>
            <p class="service-desc" style="color:#F5E6C8;">Aromatic Basanti Pulao, Steamed Gobindobhog Rice, Sweet-Sour Tomato Khejur Chutney, and Crispy Papad.</p>
          </div>
        </div>
        <div class="service-card" style="background:#2A1010; border-top:3px solid #C9972A;">
          <div class="service-content">
            <h3 class="service-name" style="color:#C9972A;">Desserts</h3>
            <p class="service-desc" style="color:#F5E6C8;">Hot Rosogolla, Traditional Nolen Gur Mishti Doi, Baked Mihidana, Sandesh, and Premium Ice Cream.</p>
          </div>
        </div>
      </div>
      <div class="services-btn-container" style="text-align:center;">
        <a href="<?php echo esc_url( home_url('/menu/') ); ?>" class="btn-gold-solid">Explore Full Customized Menu &rarr;</a>
      </div>
    </div>
  </section>

  <!-- SECTION 4: CATERING SERVICES IN LOCATION -->
  <section class="services-section">
    <div class="history-container">
      <h2 class="section-title-dark">Catering Services in <?php echo esc_html( $location_name ); ?></h2>
      <div class="services-grid">
        <div class="service-card">
          <div class="service-img-wrapper"><img class="service-img" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/gallery_1.jpg" alt="Wedding Catering <?php echo esc_attr( $location_name ); ?>"></div>
          <div class="service-content">
            <h3 class="service-name">Wedding Catering</h3>
            <p class="service-desc">Grand wedding banquets with royal presentation and customized multi-course dining in <?php echo esc_html( $location_name ); ?>.</p>
          </div>
        </div>
        <div class="service-card">
          <div class="service-img-wrapper"><img class="service-img" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/gallery_2.jpg" alt="Reception Catering <?php echo esc_attr( $location_name ); ?>"></div>
          <div class="service-content">
            <h3 class="service-name">Reception Catering</h3>
            <p class="service-desc">Sophisticated reception spreads crafted to impress your guests with exquisite flavours.</p>
          </div>
        </div>
        <div class="service-card">
          <div class="service-img-wrapper"><img class="service-img" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/gallery_3.jpg" alt="Birthday Catering <?php echo esc_attr( $location_name ); ?>"></div>
          <div class="service-content">
            <h3 class="service-name">Birthday Catering</h3>
            <p class="service-desc">Vibrant party menus and live food stations for memorable birthday milestone celebrations.</p>
          </div>
        </div>
        <div class="service-card">
          <div class="service-img-wrapper"><img class="service-img" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/gallery_4.jpg" alt="Corporate Catering <?php echo esc_attr( $location_name ); ?>"></div>
          <div class="service-content">
            <h3 class="service-name">Corporate Catering</h3>
            <p class="service-desc">Professional corporate buffets and executive luncheon services for business events in <?php echo esc_html( $location_name ); ?>.</p>
          </div>
        </div>
        <div class="service-card">
          <div class="service-img-wrapper"><img class="service-img" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/gallery_5.jpg" alt="Annaprashan Catering <?php echo esc_attr( $location_name ); ?>"></div>
          <div class="service-content">
            <h3 class="service-name">Annaprashan Catering</h3>
            <p class="service-desc">Sacred Rice Ceremony feasts prepared with traditional warmth and authentic Bengali dishes.</p>
          </div>
        </div>
        <div class="service-card">
          <div class="service-img-wrapper"><img class="service-img" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/hero_slide_2.png" alt="House Party Catering <?php echo esc_attr( $location_name ); ?>"></div>
          <div class="service-content">
            <h3 class="service-name">House Party Catering</h3>
            <p class="service-desc">Intimate family gatherings and home celebrations catered with fine dining elegance in <?php echo esc_html( $location_name ); ?>.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 5: WHY OUR BENGALI WEDDING MENUS STAND OUT -->
  <section class="history-section" style="background:#FAF5EB;">
    <div class="history-container">
      <h2 class="section-title-dark">Why Our Bengali Wedding Menus Stand Out</h2>
      <div style="max-width:900px; margin:0 auto; font-family:'Lato',sans-serif; color:#3D2D2D; line-height:1.8; font-size:16px; display:flex; flex-direction:column; gap:20px;">
        <p>At Rajbarir Bhoj, we believe that a wedding feast is not merely a meal—it is a sacred celebration of culture, family, and culinary art. Our menus in <?php echo esc_html( $location_name ); ?> stand out because we preserve the century-old cooking techniques of classical Bengali estates while implementing modern hygiene standards and flawless hospitality logistics.</p>
        <p>From sourcing fresh Golda Chingri and Vetki directly from specialized markets to ensuring that every hot Kochuri is fried live at your event, our culinary commitment is unyielding. Our uniformed service team delivers silver-service attentiveness, ensuring every guest in <?php echo esc_html( $location_name ); ?> feels like royalty.</p>
      </div>
    </div>
  </section>

  <!-- SECTION 6: GALLERY PREVIEW -->
  <section class="gallery-section" id="gallery">
    <div class="history-container">
      <h2 class="section-title-light">Moments, Memories & Celebrations in <?php echo esc_html( $location_name ); ?></h2>
      <div class="gallery-grid">
        <div class="gallery-item item-tall"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/gallery_1.jpg" alt="Wedding Setup"><div class="gallery-overlay"><span class="gallery-overlay-text">Elegant Lighting & Setup</span></div></div>
        <div class="gallery-item item-wide"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/gallery_2.jpg" alt="Catering Presentation"><div class="gallery-overlay"><span class="gallery-overlay-text">Gourmet Buffet Display</span></div></div>
        <div class="gallery-item"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/gallery_3.jpg" alt="Dining Room Setup"><div class="gallery-overlay"><span class="gallery-overlay-text">Zamindari Dining Grandeur</span></div></div>
        <div class="gallery-item"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/gallery_4.jpg" alt="Plated Dessert"><div class="gallery-overlay"><span class="gallery-overlay-text">Signature Bengali Desserts</span></div></div>
        <div class="gallery-item item-tall"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/gallery_5.jpg" alt="Social Toast"><div class="gallery-overlay"><span class="gallery-overlay-text">Heartfelt Family Moments</span></div></div>
        <div class="gallery-item"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/hero_slide_3.png" alt="Traditional Food Platter"><div class="gallery-overlay"><span class="gallery-overlay-text">Traditional Bengali Feast</span></div></div>
      </div>
      <div class="services-btn-container"><a href="<?php echo esc_url( home_url('/gallery/') ); ?>" class="btn-outline-gold" style="color: #FFFFFF;">View Full Gallery</a></div>
    </div>
  </section>

  <!-- SECTION 7: GOOGLE REVIEWS -->
  <section class="testimonials-section" id="testimonials">
    <div class="testimonials-header"><h2 class="section-title-light">What Our Clients in <?php echo esc_html( $location_name ); ?> Say</h2></div>
    <div class="testimonials-content">
      <div class="summary-block">
        <h3 class="summary-heading">EXCELLENT</h3>
        <div class="summary-stars">★★★★★</div>
        <p class="summary-subtext">Based on 5000+ Happy Guests</p>
        <div class="summary-google-logo">
          <svg viewBox="0 0 74 24" width="74" height="24"><text y="20" font-size="22" font-family="Arial" font-weight="bold"><tspan fill="#4285F4">G</tspan><tspan fill="#EA4335">o</tspan><tspan fill="#FBBC05">o</tspan><tspan fill="#4285F4">g</tspan><tspan fill="#34A853">l</tspan><tspan fill="#EA4335">e</tspan></text></svg>
        </div>
        <div class="slider-controls">
          <button class="slider-arrow slider-prev" aria-label="Previous reviews">&#10094;</button>
          <button class="slider-arrow slider-next" aria-label="Next reviews">&#10095;</button>
        </div>
      </div>
      <div class="reviews-slider-area">
        <div class="reviews-track">
          <div class="review-card">
            <div class="review-card-header">
              <div class="review-profile"><div class="profile-pic">S</div><div class="profile-info"><span class="profile-name">Souvik Das</span><span class="review-time">1 year ago</span></div></div>
            </div>
            <div class="review-stars">★★★★★</div>
            <div class="review-text-wrapper"><p class="review-text-content">Rajbari Bhoj catered our wedding in <?php echo esc_html( $location_name ); ?> beautifully. The food was exceptional and authentic!</p></div>
          </div>
          <div class="review-card">
            <div class="review-card-header">
              <div class="review-profile"><div class="profile-pic">P</div><div class="profile-info"><span class="profile-name">Priya Sharma</span><span class="review-time">2 years ago</span></div></div>
            </div>
            <div class="review-stars">★★★★★</div>
            <div class="review-text-wrapper"><p class="review-text-content">We hired Rajbari Bhoj for an event near <?php echo esc_html( $location_name ); ?>. Timely service and delicious fish fry!</p></div>
          </div>
          <div class="review-card">
            <div class="review-card-header">
              <div class="review-profile"><div class="profile-pic">A</div><div class="profile-info"><span class="profile-name">Arindam C.</span><span class="review-time">3 years ago</span></div></div>
            </div>
            <div class="review-stars">★★★★★</div>
            <div class="review-text-wrapper"><p class="review-text-content">Their team made our anniversary celebration truly special with authentic Bengali hospitality.</p></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 8: CTA SECTION -->
  <section class="contact-section">
    <div class="contact-grid" style="grid-template-columns:1fr; text-align:center; max-width:900px;">
      <div>
        <h2 class="contact-heading">Let's Create Your Perfect Celebration Together</h2>
        <p class="contact-subtext" style="margin-bottom:30px;">Planning a wedding, reception, or grand feast in <?php echo esc_html( $location_name ); ?>? Get in touch with Rajbarir Bhoj today for a free consultation and customized quote.</p>
        <div class="cta-row" style="justify-content:center;">
          <a href="tel:+919874821234" class="btn-cta btn-cta-primary">📞 Book Your Event</a>
          <a href="tel:+919874821234" class="btn-cta btn-cta-secondary">Call Now: +91 98748 21234</a>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 9: INTERNAL LINKING - EXPLORE NEARBY LOCATIONS -->
  <section class="history-section" style="background:#1A0A0A; border-top:1px solid rgba(201,151,42,0.2);">
    <div class="history-container">
      <h2 class="section-title-light">Explore Nearby Locations</h2>
      <?php
      $current_slug = strtolower(str_replace(' ', '-', $location_name));
      $locations_data = array(
        array('slug' => 'behala', 'name' => 'Behala', 'desc' => 'Authentic Bengali wedding catering and event management in Behala.'),
        array('slug' => 'ballygunge', 'name' => 'Ballygunge', 'desc' => 'Luxury catering services and royal multi-course feasts in Ballygunge.'),
        array('slug' => 'New Town', 'name' => 'New Town', 'desc' => 'Premier catering and complete event management in New Town.'),
        array('slug' => 'jadavpur', 'name' => 'Jadavpur', 'desc' => 'Royal dining experiences and custom catering packages in Jadavpur.'),
        array('slug' => 'salt-lake', 'name' => 'Salt Lake', 'desc' => 'Top-rated corporate galas and traditional wedding catering in Salt Lake.'),
        array('slug' => 'new-town', 'name' => 'New Town', 'desc' => 'Elite catering solutions and live counter buffets in New Town.')
      );
      ?>
      <div class="locations-grid">
        <?php foreach ($locations_data as $loc): 
          $is_current = ($current_slug === strtolower(str_replace(' ', '-', $loc['name'])));
          $card_style = $is_current ? ' style="border-color:#C9972A; background:#3D1A1A;"' : '';
          $link_style = $is_current ? ' style="color:#C9972A;"' : '';
          $link_text = $is_current ? 'Currently Viewing ✓' : 'View Services &rarr;';
        ?>
        <a href="<?php echo esc_url( home_url('/best-caterer-in-' . esc_attr(strtolower(str_replace(' ', '-', $loc['name']))) . '/') ); ?>" class="location-card"<?php echo $card_style; ?>>
          <h3 class="location-card-title">Best Caterer in <?php echo esc_html($loc['name']); ?></h3>
          <p class="location-card-desc"><?php echo esc_html($loc['desc']); ?></p>
          <span class="location-card-link"<?php echo $link_style; ?>><?php echo esc_html($link_text); ?></span>
        </a>
        <?php endforeach; ?>
      </div>      <a href="<?php echo esc_url( home_url('/best-caterer-in-behala/') ); ?>" class="location-card">
          <h3 class="location-card-title">Best Caterer in Behala</h3>
          <p class="location-card-desc">Authentic Bengali wedding catering and event management in Behala.</p>
          <span class="location-card-link">View Services &rarr;</span>
        </a>
        <a href="<?php echo esc_url( home_url('/best-caterer-in-ballygunge/') ); ?>" class="location-card">
          <h3 class="location-card-title">Best Caterer in Ballygunge</h3>
          <p class="location-card-desc">Luxury catering services and royal multi-course feasts in Ballygunge.</p>
          <span class="location-card-link">View Services &rarr;</span>
        </a>
        <a href="<?php echo esc_url( home_url('/best-caterer-in-New Town/') ); ?>" class="location-card" style="border-color:#C9972A; background:#3D1A1A;">
          <h3 class="location-card-title">Best Caterer in <?php echo esc_html( $location_name ); ?></h3>
          <p class="location-card-desc">Premier catering and complete event management in <?php echo esc_html( $location_name ); ?>.</p>
          <span class="location-card-link" style="color:#C9972A;">Currently Viewing ✓</span>
        </a>
        <a href="<?php echo esc_url( home_url('/best-caterer-in-jadavpur/') ); ?>" class="location-card">
          <h3 class="location-card-title">Best Caterer in Jadavpur</h3>
          <p class="location-card-desc">Royal dining experiences and custom catering packages in Jadavpur.</p>
          <span class="location-card-link">View Services &rarr;</span>
        </a>
        <a href="<?php echo esc_url( home_url('/best-caterer-in-salt-lake/') ); ?>" class="location-card">
          <h3 class="location-card-title">Best Caterer in Salt Lake</h3>
          <p class="location-card-desc">Top-rated corporate galas and traditional wedding catering in Salt Lake.</p>
          <span class="location-card-link">View Services &rarr;</span>
        </a>
        <a href="<?php echo esc_url( home_url('/best-caterer-in-new-town/') ); ?>" class="location-card">
          <h3 class="location-card-title">Best Caterer in New Town</h3>
          <p class="location-card-desc">Elite catering solutions and live counter buffets in New Town.</p>
          <span class="location-card-link">View Services &rarr;</span>
        </a>
      </div>
    </div>
  </section>


<?php get_footer(); ?>