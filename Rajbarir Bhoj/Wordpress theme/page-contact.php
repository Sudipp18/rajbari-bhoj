<?php
/**
 * Template Name: Contact Page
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
      <h1 class="banner-heading">Let's Plan Your Perfect Celebration Together</h1>
      <p class="banner-subheading">Whether you're planning a wedding, corporate event, birthday, or family gathering — we're here for you.</p>
      
      <!-- Breadcrumb -->
      <div class="breadcrumb">
        <a href="<?php echo esc_url( home_url('/') ); ?>">Home</a>
        <span class="divider">></span>
        <span class="current">Reach Us</span>
      </div>
    </div>
  </section>

  <!-- ==========================================
       SECTION 1: GET IN TOUCH
       ========================================== -->
  <section class="get-in-touch-section">
    <div class="contact-grid">
      
      <!-- Left Column: Contact Cards -->
      <div class="contact-cards-col">
        <!-- Call Card -->
        <div class="contact-detail-card">
          <span class="contact-card-icon">📞</span>
          <div class="contact-card-content">
            <span class="contact-card-label">Call Us</span>
            <span class="contact-card-value large-link">
              <a href="tel:+919831712123">+91 9831712123</a>
            </span>
          </div>
        </div>
        
        <!-- Email Card -->
        <div class="contact-detail-card">
          <span class="contact-card-icon">✉</span>
          <div class="contact-card-content">
            <span class="contact-card-label">Email Us</span>
            <span class="contact-card-value">
              <a href="mailto:rajbarirbhoj@gmail.com">rajbarirbhoj@gmail.com</a>
            </span>
          </div>
        </div>
        
        <!-- Address Card -->
        <div class="contact-detail-card">
          <span class="contact-card-icon">📍</span>
          <div class="contact-card-content">
            <span class="contact-card-label">Visit Us</span>
            <span class="contact-card-value">
              LP–690/47, N–261, Yojangandha Co-op Housing Society, Baishnabghata Patuli Township, Garia, Kolkata, West Bengal – 700094
            </span>
          </div>
        </div>
        
        <!-- Office Hours Card -->
        <div class="contact-detail-card">
          <span class="contact-card-icon">🕐</span>
          <div class="contact-card-content">
            <span class="contact-card-label">Office Hours</span>
            <span class="contact-card-value">
              Monday–Sunday, 10:00 AM – 8:00 PM
            </span>
          </div>
        </div>
      </div>
      
      <!-- Right Column: Enquiry Form -->
      <div class="enquiry-form-card" id="enquiryForm">
        <h2 class="enquiry-form-heading">Tell Us About Your Event</h2>
        
        <form class="enquiry-event-form" action="#" method="POST">
          <div class="enquiry-form-grid">
            <!-- Full Name -->
            <div class="enquiry-form-group">
              <label for="fullName" class="enquiry-form-label">Full Name *</label>
              <input type="text" id="fullName" name="fullName" class="enquiry-form-input" required placeholder="Your full name">
            </div>
            
            <!-- Phone Number -->
            <div class="enquiry-form-group">
              <label for="phoneNumber" class="enquiry-form-label">Phone Number *</label>
              <input type="tel" id="phoneNumber" name="phoneNumber" class="enquiry-form-input" required placeholder="10-digit mobile number">
            </div>
            
            <!-- Email Address -->
            <div class="enquiry-form-group-full enquiry-form-group">
              <label for="emailAddress" class="enquiry-form-label">Email Address *</label>
              <input type="email" id="emailAddress" name="emailAddress" class="enquiry-form-input" required placeholder="name@domain.com">
            </div>
            
            <!-- Event Type Dropdown -->
            <div class="enquiry-form-group">
              <label for="eventType" class="enquiry-form-label">Event Type *</label>
              <select id="eventType" name="eventType" class="enquiry-form-input" required>
                <option value="" disabled selected>Select Event Type</option>
                <option value="Wedding">Wedding Catering</option>
                <option value="Reception">Reception Ceremony</option>
                <option value="Engagement">Engagement Catering</option>
                <option value="Birthday">Birthday Party</option>
                <option value="Anniversary">Anniversary Party</option>
                <option value="Corporate">Corporate Event</option>
                <option value="Housewarming">Housewarming</option>
                <option value="Other">Other Celebration</option>
              </select>
            </div>
            
            <!-- Event Date -->
            <div class="enquiry-form-group">
              <label for="eventDate" class="enquiry-form-label">Event Date *</label>
              <input type="date" id="eventDate" name="eventDate" class="enquiry-form-input" required>
            </div>
            
            <!-- Event Location -->
            <div class="enquiry-form-group">
              <label for="eventLocation" class="enquiry-form-label">Event Location *</label>
              <input type="text" id="eventLocation" name="eventLocation" class="enquiry-form-input" required placeholder="e.g. Banquet, Garia">
            </div>
            
            <!-- Number of Guests -->
            <div class="enquiry-form-group">
              <label for="guestCount" class="enquiry-form-label">Number of Guests *</label>
              <input type="number" id="guestCount" name="guestCount" class="enquiry-form-input" required placeholder="Min 20 guests">
            </div>
            
            <!-- Message -->
            <div class="enquiry-form-group-full enquiry-form-group">
              <label for="message" class="enquiry-form-label">Your Requirements / Message</label>
              <textarea id="message" name="message" class="enquiry-form-input" placeholder="Tell us more about menu preferences, special setups, or requirements..."></textarea>
            </div>
            
            <button type="submit" class="btn-enquiry-submit">Get a Free Quote</button>
            <span class="enquiry-form-note">Our team typically responds within 24 hours.</span>
          </div>
        </form>
      </div>
      
    </div>
  </section>

  <!-- ==========================================
       SECTION 2: GOOGLE MAP
       ========================================== -->
  <section class="map-section">
    <div class="map-container">
      <h2 class="map-heading">Conveniently Located in the Heart of South Kolkata</h2>
      <p class="map-subtext">
        Easily accessible from Garia, Patuli, Mukundapur, Jadavpur, and surrounding areas.
      </p>
      <div class="map-iframe-wrapper">
        <iframe src="https://maps.google.com/maps?q=Baishnabghata+Patuli+Township,Garia,Kolkata,700094&output=embed" width="100%" height="400" style="border:none;border-radius:8px"></iframe>
      </div>
    </div>
  </section>

  <!-- ==========================================
       SECTION 3: SOCIAL MEDIA
       ========================================== -->
  <section class="social-section">
    <div class="social-container">
      <h2 class="social-heading">Stay Connected with Rajbarir Bhoj</h2>
      <p class="social-subtext">
        Follow us for event highlights, food inspiration, and behind-the-scenes moments.
      </p>
      
      <!-- Platforms Row -->
      <div class="social-platforms-row">
        <!-- Facebook -->
        <a href="#" class="btn-social-platform btn-facebook">
          <svg viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
          Follow on Facebook
        </a>
        
        <!-- Instagram -->
        <a href="#" class="btn-social-platform btn-instagram">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
          Follow on Instagram
        </a>
        
        <!-- YouTube -->
        <a href="#" class="btn-social-platform btn-youtube">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"></path><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"></polygon></svg>
          Subscribe on YouTube
        </a>
      </div>
      
      <!-- CTA buttons row -->
      <div class="social-cta-row">
        <a href="#" class="btn-social-cta">Follow Us</a>
        <a href="tel:+919831712123" class="btn-social-cta">Call Now</a>
        <a href="https://maps.google.com/maps?q=Baishnabghata+Patuli+Township,Garia,Kolkata,700094" target="_blank" class="btn-social-cta">Get Directions</a>
      </div>
    </div>
  </section>

  <!-- ==========================================
       FOOTER

<?php get_footer(); ?>