  <footer class="main-footer">
    <div class="footer-container">
      <div class="footer-grid">
        <!-- Col 1: Logo & About -->
        <div class="footer-col">
          <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/Rajbari_Bhoj_logo.png" alt="Rajbari Bhoj Logo" class="footer-logo">
          <p class="footer-about-text">
            Bringing you the finest culinary traditions of the grand Bengali estates with unmatched service and luxury hospitality since 1995.
          </p>
        </div>
        
        <!-- Col 2: Quick Links -->
        <div class="footer-col">
          <h4 class="footer-title">Quick Links</h4>
          <nav class="footer-links">
            <a href="<?php echo esc_url( home_url('/') ); ?>" class="footer-link">Home</a>
            <a href="<?php echo esc_url( home_url('/about-us/') ); ?>" class="footer-link">About Us</a>
            <a href="<?php echo esc_url( home_url('/services/') ); ?>" class="footer-link">Services</a>
            <a href="<?php echo esc_url( home_url('/gallery/') ); ?>" class="footer-link">Gallery</a>
            <a href="<?php echo esc_url( home_url('/menu/') ); ?>" class="footer-link">Menu</a>
            <a href="<?php echo esc_url( home_url('/contact/') ); ?>" class="footer-link">Reach Us</a>
          </nav>
        </div>
        
        <!-- Col 3: Services -->
        <div class="footer-col">
          <h4 class="footer-title">Our Services</h4>
          <nav class="footer-links">
            <a href="<?php echo esc_url( home_url('/services/#wedding') ); ?>" class="footer-link">Wedding Catering</a>
            <a href="<?php echo esc_url( home_url('/services/#party') ); ?>" class="footer-link">Party Catering</a>
            <a href="<?php echo esc_url( home_url('/services/#event') ); ?>" class="footer-link">Event Catering</a>
            <a href="<?php echo esc_url( home_url('/services/#corporate') ); ?>" class="footer-link">Corporate Catering</a>
            <a href="<?php echo esc_url( home_url('/services/#engagement') ); ?>" class="footer-link">Engagement Catering</a>
            <a href="<?php echo esc_url( home_url('/services/#anniversary') ); ?>" class="footer-link">Anniversary Catering</a>
          </nav>
        </div>
        
        <!-- Col 4: Contact info & Socials -->
        <div class="footer-col">
          <h4 class="footer-title">Contact Info</h4>
          <div class="footer-links" style="gap: 15px;">
            <div class="footer-contact-item">
              <span class="footer-contact-icon">📞</span>
              <span class="footer-contact-text">+91 9831712123</span>
            </div>
            <div class="footer-contact-item">
              <span class="footer-contact-icon">✉</span>
              <span class="footer-contact-text">rajbarirbhoj@gmail.com</span>
            </div>
            <div class="footer-contact-item">
              <span class="footer-contact-icon">📍</span>
              <span class="footer-contact-text">
                LP–690/47, N–261, Yojangandha Co-op Society, Patuli, Kolkata – 700094
              </span>
            </div>
          </div>
          
          <div class="footer-social-row">
            <!-- Facebook -->
            <a href="#" class="social-btn" aria-label="Facebook">
              <svg viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
            </a>
            <!-- Instagram -->
            <a href="#" class="social-btn" aria-label="Instagram">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
            </a>
            <!-- YouTube -->
            <a href="#" class="social-btn" aria-label="YouTube">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"></path><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"></polygon></svg>
            </a>
          </div>
        </div>
      </div>
      
      <div class="footer-bottom">
        <p class="footer-copyright">&copy; 2025 Rajbari Bhoj. All Rights Reserved.</p>
      </div>
    </div>
  </footer>

  <!-- FLOATING VERTICAL INQUIRY FORM (Right Side) -->
  <div id="inquiry-wrapper">
    <div id="inquiry-tab" onclick="toggleInquiryForm()">Schedule A Consultation</div>
    <div id="inquiry-panel">
      <div class="inquiry-panel-header">
        <span class="inquiry-panel-title">YOUR INQUIRY</span>
        <button type="button" class="inquiry-close-btn" onclick="toggleInquiryForm()">✕</button>
      </div>
      <form action="<?php echo esc_url( home_url('/contact/') ); ?>#enquiryForm" method="GET">
        <input type="text" name="fullName" class="inquiry-form-field" placeholder="Full Name" required>
        <input type="tel" name="phoneNumber" class="inquiry-form-field" placeholder="Phone Number" required>
        <input type="email" name="emailAddress" class="inquiry-form-field" placeholder="Email Address" required>
        <select name="eventType" class="inquiry-form-field" required>
          <option value="" disabled selected>Event Type</option>
          <option value="Wedding">Wedding</option>
          <option value="Reception">Reception</option>
          <option value="Engagement">Engagement</option>
          <option value="Anniversary">Anniversary</option>
          <option value="Birthday Party">Birthday Party</option>
          <option value="Corporate Event">Corporate Event</option>
          <option value="Housewarming">Housewarming</option>
          <option value="Other">Other</option>
        </select>
        <input type="text" name="eventDate" class="inquiry-form-field" placeholder="Event Date" onfocus="(this.type='date')" onblur="if(!this.value) this.type='text'" required>
        <input type="number" name="guestCount" class="inquiry-form-field" placeholder="Number of Guests" min="1" required>
        <button type="submit" class="inquiry-submit-btn">GET FREE QUOTE</button>
      </form>
      <p class="inquiry-note">We respond within 24 hours</p>
    </div>
  </div>

  <!-- Floating Action Buttons (WhatsApp & Call) -->
  <a href="https://wa.me/919831712123?text=Hello%20Rajbari%20Bhoj%2C%20I%20would%20like%20to%20enquire%20about%20your%20catering%20services." target="_blank" id="whatsapp-float" aria-label="Chat on WhatsApp">
    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="white">
      <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
    </svg>
  </a>
  <a href="tel:+91 9831712123" id="call-float" aria-label="Call Us">
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="white">
      <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
    </svg>
  </a>

  <!-- ==========================================
       FLOATING SERVICE LOCATIONS BUTTON & PANEL (Left Side)
       ========================================== -->
  <div id="location-float-wrapper">
    <div id="location-float-tab" onclick="toggleLocationFloat()">📍 Service Locations</div>
    <div id="location-float-panel">
      <div class="location-panel-header">
        <div>
          <h3 class="location-panel-title">Our Service Locations</h3>
          <p class="location-panel-subtitle">Choose your nearest location.</p>
        </div>
        <button type="button" class="location-close-btn" onclick="toggleLocationFloat()">✕</button>
      </div>
      <div class="location-popup-list">
        <a href="<?php echo esc_url( home_url('/best-caterer-in-garia/') ); ?>" class="location-popup-card">
          <span>📍 Best Caterer in Garia</span>
          <span class="card-arrow">→</span>
        </a>
        <a href="<?php echo esc_url( home_url('/best-caterer-in-behala/') ); ?>" class="location-popup-card">
          <span>📍 Best Caterer in Behala</span>
          <span class="card-arrow">→</span>
        </a>
        <a href="<?php echo esc_url( home_url('/best-caterer-in-ballygunge/') ); ?>" class="location-popup-card">
          <span>📍 Best Caterer in Ballygunge</span>
          <span class="card-arrow">→</span>
        </a>
        <a href="<?php echo esc_url( home_url('/best-caterer-in-salt-lake/') ); ?>" class="location-popup-card">
          <span>📍 Best Caterer in Salt Lake</span>
          <span class="card-arrow">→</span>
        </a>
        <a href="<?php echo esc_url( home_url('/best-caterer-in-new-town/') ); ?>" class="location-popup-card">
          <span>📍 Best Caterer in New Town</span>
          <span class="card-arrow">→</span>
        </a>
      </div>
    </div>
  </div>

  <?php wp_footer(); ?>
</body>
</html>
