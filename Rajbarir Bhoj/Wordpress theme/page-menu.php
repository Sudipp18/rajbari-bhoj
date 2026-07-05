<?php
/**
 * Template Name: Menu Page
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
      <span class="banner-subheading">A Royal Feast Crafted for Every Celebration</span>
      <h1 class="banner-heading">Signature Collections & Menu Customization</h1>
      
      <!-- Breadcrumb -->
      <div class="breadcrumb">
        <a href="<?php echo esc_url( home_url('/') ); ?>">Home</a>
        <span class="divider">></span>
        <span class="current">Menu</span>
      </div>
    </div>
  </section>

  <!-- ==========================================
       TAB NAVIGATION SECTION
       ========================================== -->
  <div class="tab-navigation-section">
    <div class="tabs-wrapper">
      <button class="tab-btn active" onclick="switchTab(0)">Customize Your Menu</button>
      <button class="tab-btn inactive" onclick="switchTab(1)">All Rajbari Bhoj Menus</button>
    </div>
  </div>

  <!-- ==========================================
       TAB 1 CONTENT: CUSTOMIZE YOUR MENU
       ========================================== -->
  <div class="tab-content active" id="tab-1-content">
    <div class="form-container">
      <h2 class="form-heading-main">Create Your Perfect Feast</h2>
      <p class="form-subheading-main">Select your event requirements and culinary preferences below to build your customized proposal.</p>
      
      <form class="menu-customizer-form" action="#" method="POST">
        
        <!-- Section: Personal Information -->
        <h3 class="form-section-title">Personal Information</h3>
        <div class="form-row-2col">
          <div class="form-group">
            <label for="fullName" class="form-label">Full Name</label>
            <input type="text" id="fullName" name="fullName" class="form-input" required placeholder="Enter your full name">
          </div>
          <div class="form-group">
            <label for="phoneNumber" class="form-label">Phone Number</label>
            <input type="tel" id="phoneNumber" name="phoneNumber" class="form-input" required placeholder="10-digit mobile number">
          </div>
          <div class="form-group form-group-full">
            <label for="emailAddress" class="form-label">Email Address</label>
            <input type="email" id="emailAddress" name="emailAddress" class="form-input" required placeholder="name@domain.com">
          </div>
        </div>

        <!-- Section: Event Details -->
        <h3 class="form-section-title">Event Details</h3>
        <div class="form-row-2col">
          <div class="form-group">
            <label for="eventType" class="form-label">Event Type</label>
            <select id="eventType" name="eventType" class="form-input" required>
              <option value="" disabled selected>Select Event Type</option>
              <option value="Wedding">Wedding</option>
              <option value="Reception">Reception</option>
              <option value="Engagement">Engagement</option>
              <option value="Anniversary">Anniversary</option>
              <option value="Birthday Party">Birthday Party</option>
              <option value="Corporate Event">Corporate Event</option>
              <option value="Housewarming">Housewarming</option>
              <option value="Other">Other Occasions</option>
            </select>
          </div>
          <div class="form-group">
            <label for="eventDate" class="form-label">Event Date</label>
            <input type="date" id="eventDate" name="eventDate" class="form-input" required>
          </div>
          <div class="form-group">
            <label for="eventVenue" class="form-label">Event Venue / Location</label>
            <input type="text" id="eventVenue" name="eventVenue" class="form-input" required placeholder="e.g. Banquet Hall, Garia">
          </div>
          <div class="form-group">
            <label for="guestCount" class="form-label">Number of Guests</label>
            <input type="number" id="guestCount" name="guestCount" class="form-input" required placeholder="Min 20 guests">
          </div>
        </div>

        <!-- Section: Menu Selection -->
        <h3 class="form-section-title">Menu Selection</h3>
        <div class="menu-selection-container">
          
          <!-- Category: Beverages -->
          <h4 class="menu-section-heading">Beverages</h4>
          <div class="checkbox-grid">
            <label class="checkbox-label"><input type="checkbox" name="beverages[]" value="Aamporar Shorbot" class="custom-checkbox"> Aamporar Shorbot</label>
            <label class="checkbox-label"><input type="checkbox" name="beverages[]" value="Jaljeera" class="custom-checkbox"> Jaljeera</label>
            <label class="checkbox-label"><input type="checkbox" name="beverages[]" value="Soda Shikanji" class="custom-checkbox"> Soda Shikanji</label>
            <label class="checkbox-label"><input type="checkbox" name="beverages[]" value="Orange Pataki" class="custom-checkbox"> Orange Pataki</label>
            <label class="checkbox-label"><input type="checkbox" name="beverages[]" value="Masala Thums Up" class="custom-checkbox"> Masala Thums Up</label>
            <label class="checkbox-label"><input type="checkbox" name="beverages[]" value="Masala Chhas" class="custom-checkbox"> Masala Chhas</label>
            <label class="checkbox-label"><input type="checkbox" name="beverages[]" value="Lassi" class="custom-checkbox"> Lassi</label>
            <label class="checkbox-label"><input type="checkbox" name="beverages[]" value="Gondhoraj Ghol" class="custom-checkbox"> Gondhoraj Ghol</label>
            <label class="checkbox-label"><input type="checkbox" name="beverages[]" value="Orangeade" class="custom-checkbox"> Orangeade</label>
            <label class="checkbox-label"><input type="checkbox" name="beverages[]" value="Mint Memories" class="custom-checkbox"> Mint Memories</label>
            <label class="checkbox-label"><input type="checkbox" name="beverages[]" value="Pineapple Blossom" class="custom-checkbox"> Pineapple Blossom</label>
            <label class="checkbox-label"><input type="checkbox" name="beverages[]" value="Strawberry Blossom" class="custom-checkbox"> Strawberry Blossom</label>
            <label class="checkbox-label"><input type="checkbox" name="beverages[]" value="Fruit Punch" class="custom-checkbox"> Fruit Punch</label>
            <label class="checkbox-label"><input type="checkbox" name="beverages[]" value="Pink Lady" class="custom-checkbox"> Pink Lady</label>
            <label class="checkbox-label"><input type="checkbox" name="beverages[]" value="Roadhouse Blues" class="custom-checkbox"> Roadhouse Blues</label>
            <label class="checkbox-label"><input type="checkbox" name="beverages[]" value="Kiwi Lemonade" class="custom-checkbox"> Kiwi Lemonade</label>
            <label class="checkbox-label"><input type="checkbox" name="beverages[]" value="Green Apple Fizz" class="custom-checkbox"> Green Apple Fizz</label>
            <label class="checkbox-label"><input type="checkbox" name="beverages[]" value="Virgin Mojito" class="custom-checkbox"> Virgin Mojito</label>
            <label class="checkbox-label"><input type="checkbox" name="beverages[]" value="Watermelon Mojito" class="custom-checkbox"> Watermelon Mojito</label>
            <label class="checkbox-label"><input type="checkbox" name="beverages[]" value="Tamarind Cooler (Apu Durga)" class="custom-checkbox"> Tamarind Cooler (Apu Durga)</label>
            <label class="checkbox-label"><input type="checkbox" name="beverages[]" value="Virgin Pinacolada" class="custom-checkbox"> Virgin Pinacolada</label>
            <label class="checkbox-label"><input type="checkbox" name="beverages[]" value="Potter's Magic" class="custom-checkbox"> Potter's Magic</label>
            <label class="checkbox-label"><input type="checkbox" name="beverages[]" value="Tea" class="custom-checkbox"> Tea</label>
            <label class="checkbox-label"><input type="checkbox" name="beverages[]" value="Coffee" class="custom-checkbox"> Coffee</label>
          </div>

          <!-- Category: Soup -->
          <h4 class="menu-section-heading">Soup</h4>
          <div class="checkbox-grid">
            <label class="checkbox-label"><input type="checkbox" name="soup[]" value="Tomato Basil Soup" class="custom-checkbox"> Tomato Basil Soup</label>
            <label class="checkbox-label"><input type="checkbox" name="soup[]" value="Minestrone Soup" class="custom-checkbox"> Minestrone Soup</label>
            <label class="checkbox-label"><input type="checkbox" name="soup[]" value="Cream of Broccoli (Seasonal)" class="custom-checkbox"> Cream of Broccoli (Seasonal)</label>
            <label class="checkbox-label"><input type="checkbox" name="soup[]" value="Potato & Leek Soup" class="custom-checkbox"> Potato & Leek Soup</label>
            <label class="checkbox-label"><input type="checkbox" name="soup[]" value="Roasted American Corn & Garlic Soup" class="custom-checkbox"> Roasted American Corn & Garlic Soup</label>
            <label class="checkbox-label"><input type="checkbox" name="soup[]" value="Cream of Mushroom" class="custom-checkbox"> Cream of Mushroom</label>
            <label class="checkbox-label"><input type="checkbox" name="soup[]" value="American Corn Chowder" class="custom-checkbox"> American Corn Chowder</label>
            <label class="checkbox-label"><input type="checkbox" name="soup[]" value="Tomato Dhaniwal Shorba" class="custom-checkbox"> Tomato Dhaniwal Shorba</label>
            <label class="checkbox-label"><input type="checkbox" name="soup[]" value="Mulligatawny Soup" class="custom-checkbox"> Mulligatawny Soup</label>
            <label class="checkbox-label"><input type="checkbox" name="soup[]" value="Rasam (Tomato Pepper Lemon Jeera)" class="custom-checkbox"> Rasam (Tomato Pepper Lemon Jeera)</label>
            <label class="checkbox-label"><input type="checkbox" name="soup[]" value="Chicken/Veg Sweet Corn Soup" class="custom-checkbox"> Chicken/Veg Sweet Corn Soup</label>
            <label class="checkbox-label"><input type="checkbox" name="soup[]" value="Chicken/Veg Coriander Soup" class="custom-checkbox"> Chicken/Veg Coriander Soup</label>
            <label class="checkbox-label"><input type="checkbox" name="soup[]" value="Chicken/Veg Wonton Soup" class="custom-checkbox"> Chicken/Veg Wonton Soup</label>
          </div>

          <!-- Category: Salads -->
          <h4 class="menu-section-heading">Salads</h4>
          <div class="checkbox-grid">
            <label class="checkbox-label"><input type="checkbox" name="salads[]" value="Green Salad" class="custom-checkbox"> Green Salad</label>
            <label class="checkbox-label"><input type="checkbox" name="salads[]" value="Laccha Salad" class="custom-checkbox"> Laccha Salad</label>
            <label class="checkbox-label"><input type="checkbox" name="salads[]" value="Coleslaw" class="custom-checkbox"> Coleslaw</label>
            <label class="checkbox-label"><input type="checkbox" name="salads[]" value="Hawaiian Salad (Veg)" class="custom-checkbox"> Hawaiian Salad (Veg)</label>
            <label class="checkbox-label"><input type="checkbox" name="salads[]" value="Greek Salad (Veg)" class="custom-checkbox"> Greek Salad (Veg)</label>
            <label class="checkbox-label"><input type="checkbox" name="salads[]" value="Fresh Green Sticks with Mint Yogurt Dressing" class="custom-checkbox"> Fresh Green Sticks with Mint Yogurt Dressing</label>
            <label class="checkbox-label"><input type="checkbox" name="salads[]" value="Fresh Green Sticks with Thousand Island Dressing" class="custom-checkbox"> Fresh Green Sticks with Thousand Island Dressing</label>
            <label class="checkbox-label"><input type="checkbox" name="salads[]" value="Salad Four Season" class="custom-checkbox"> Salad Four Season</label>
            <label class="checkbox-label"><input type="checkbox" name="salads[]" value="Veg Caesar Salad" class="custom-checkbox"> Veg Caesar Salad</label>
            <label class="checkbox-label"><input type="checkbox" name="salads[]" value="Potato & Leek Salad with Mayonnaise Dressing" class="custom-checkbox"> Potato & Leek Salad with Mayonnaise Dressing</label>
            <label class="checkbox-label"><input type="checkbox" name="salads[]" value="Russian Salad" class="custom-checkbox"> Russian Salad</label>
            <label class="checkbox-label"><input type="checkbox" name="salads[]" value="Lebanese Fattoush" class="custom-checkbox"> Lebanese Fattoush</label>
            <label class="checkbox-label"><input type="checkbox" name="salads[]" value="Beetroot & Brown Onion in Garlic Vinaigrette" class="custom-checkbox"> Beetroot & Brown Onion in Garlic Vinaigrette</label>
            <label class="checkbox-label"><input type="checkbox" name="salads[]" value="Watermelon & Feta Cheese Salad" class="custom-checkbox"> Watermelon & Feta Cheese Salad</label>
            <label class="checkbox-label"><input type="checkbox" name="salads[]" value="Greek Salad" class="custom-checkbox"> Greek Salad</label>
            <label class="checkbox-label"><input type="checkbox" name="salads[]" value="Pasta & Kidney Bean Salad" class="custom-checkbox"> Pasta & Kidney Bean Salad</label>
            <label class="checkbox-label"><input type="checkbox" name="salads[]" value="Three Bean Salad (Sprouted)" class="custom-checkbox"> Three Bean Salad (Sprouted)</label>
            <label class="checkbox-label"><input type="checkbox" name="salads[]" value="Kimchi Salad" class="custom-checkbox"> Kimchi Salad</label>
            <label class="checkbox-label"><input type="checkbox" name="salads[]" value="Thai Raw Papaya Salad" class="custom-checkbox"> Thai Raw Papaya Salad</label>
            <label class="checkbox-label"><input type="checkbox" name="salads[]" value="Aloo Tala Salad" class="custom-checkbox"> Aloo Tala Salad</label>
            <label class="checkbox-label"><input type="checkbox" name="salads[]" value="Sprouted Moong Chaat" class="custom-checkbox"> Sprouted Moong Chaat</label>
            <label class="checkbox-label"><input type="checkbox" name="salads[]" value="Salad Dakshini" class="custom-checkbox"> Salad Dakshini</label>
            <label class="checkbox-label"><input type="checkbox" name="salads[]" value="Kachumber Salad" class="custom-checkbox"> Kachumber Salad</label>
            <label class="checkbox-label"><input type="checkbox" name="salads[]" value="Aloo Chana Chaat" class="custom-checkbox"> Aloo Chana Chaat</label>
            <label class="checkbox-label"><input type="checkbox" name="salads[]" value="Raw Mango Slaw with Pomegranate" class="custom-checkbox"> Raw Mango Slaw with Pomegranate</label>
          </div>

          <!-- Category: Snacks (Veg) -->
          <h4 class="menu-section-heading">Snacks (Veg)</h4>
          <div class="checkbox-grid">
            <label class="checkbox-label"><input type="checkbox" name="snacks_veg[]" value="Cocktail Samosa with Sauth Chutney" class="custom-checkbox"> Cocktail Samosa with Sauth Chutney</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_veg[]" value="Multani Samosa with Sauth Chutney" class="custom-checkbox"> Multani Samosa with Sauth Chutney</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_veg[]" value="Mini Fried Idli with Onion Tomato Chutney" class="custom-checkbox"> Mini Fried Idli with Onion Tomato Chutney</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_veg[]" value="Cocktail Masala Vada with Onion Tomato Chutney" class="custom-checkbox"> Cocktail Masala Vada with Onion Tomato Chutney</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_veg[]" value="Veg Pakoda with Hara Chutney" class="custom-checkbox"> Veg Pakoda with Hara Chutney</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_veg[]" value="Cheese Balls with Tomato Dip" class="custom-checkbox"> Cheese Balls with Tomato Dip</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_veg[]" value="Spicy Potato Rolls with Tomato Dip" class="custom-checkbox"> Spicy Potato Rolls with Tomato Dip</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_veg[]" value="Corn & Cheese Croquettes with Tomato Dip" class="custom-checkbox"> Corn & Cheese Croquettes with Tomato Dip</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_veg[]" value="Batter Fried Babycorn with Hot Pungent Sauce" class="custom-checkbox"> Batter Fried Babycorn with Hot Pungent Sauce</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_veg[]" value="Crispy Chilli Babycorn" class="custom-checkbox"> Crispy Chilli Babycorn</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_veg[]" value="Veg Wonton with Hot Pungent Sauce" class="custom-checkbox"> Veg Wonton with Hot Pungent Sauce</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_veg[]" value="Hara Tawa Kebab with Pudina Chutney" class="custom-checkbox"> Hara Tawa Kebab with Pudina Chutney</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_veg[]" value="Subz Galauti Kebab with Pudina Chutney" class="custom-checkbox"> Subz Galauti Kebab with Pudina Chutney</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_veg[]" value="Veg Spring Rolls with Sweet Chilli Dip" class="custom-checkbox"> Veg Spring Rolls with Sweet Chilli Dip</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_veg[]" value="Spinach & Mozzarella Rolls with Hot Pungent Sauce" class="custom-checkbox"> Spinach & Mozzarella Rolls with Hot Pungent Sauce</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_veg[]" value="Jalapeno Cheese Balls with Tomato Dip" class="custom-checkbox"> Jalapeno Cheese Balls with Tomato Dip</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_veg[]" value="Barbequed Cottage Cheese Shashlik with Barbeque Sauce" class="custom-checkbox"> Barbequed Cottage Cheese Shashlik with Barbeque Sauce</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_veg[]" value="Subz Cocktail Kebab with Pudina Chutney" class="custom-checkbox"> Subz Cocktail Kebab with Pudina Chutney</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_veg[]" value="Tandoori Aloo with Pudina Chutney" class="custom-checkbox"> Tandoori Aloo with Pudina Chutney</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_veg[]" value="Hummus with Pita Bread" class="custom-checkbox"> Hummus with Pita Bread</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_veg[]" value="Paneer Malai Tikka with Pudina Chutney" class="custom-checkbox"> Paneer Malai Tikka with Pudina Chutney</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_veg[]" value="Paneer Achari Tikka with Pudina Chutney" class="custom-checkbox"> Paneer Achari Tikka with Pudina Chutney</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_veg[]" value="Paneer Chutney Fry with Tomato Dip" class="custom-checkbox"> Paneer Chutney Fry with Tomato Dip</label>
          </div>

          <!-- Category: Snacks (Non-Veg) -->
          <h4 class="menu-section-heading">Snacks (Non-Veg)</h4>
          <div class="checkbox-grid">
            <label class="checkbox-label"><input type="checkbox" name="snacks_nonveg[]" value="Fish Fingers with Tartare Sauce" class="custom-checkbox"> Fish Fingers with Tartare Sauce</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_nonveg[]" value="Fish Pepper Salt" class="custom-checkbox"> Fish Pepper Salt</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_nonveg[]" value="Chilli Garlic Crispy Fish" class="custom-checkbox"> Chilli Garlic Crispy Fish</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_nonveg[]" value="Batter Fried Fish Fingers with Hot Pungent Sauce" class="custom-checkbox"> Batter Fried Fish Fingers with Hot Pungent Sauce</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_nonveg[]" value="Creole Fish Finger with Aioli" class="custom-checkbox"> Creole Fish Finger with Aioli</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_nonveg[]" value="Murg Achari Tikka with Pudina Chutney" class="custom-checkbox"> Murg Achari Tikka with Pudina Chutney</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_nonveg[]" value="Chicken Reshmi Kebab with Pudina Chutney" class="custom-checkbox"> Chicken Reshmi Kebab with Pudina Chutney</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_nonveg[]" value="Chicken Shammi Kebab with Pudina Chutney" class="custom-checkbox"> Chicken Shammi Kebab with Pudina Chutney</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_nonveg[]" value="Murg Kaichi Kebab with Pudina Chutney" class="custom-checkbox"> Murg Kaichi Kebab with Pudina Chutney</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_nonveg[]" value="Chicken Wonton with Hot Pungent Sauce" class="custom-checkbox"> Chicken Wonton with Hot Pungent Sauce</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_nonveg[]" value="Chicken Pepper Salt" class="custom-checkbox"> Chicken Pepper Salt</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_nonveg[]" value="Crunchy Fried Chicken with Cocktail Sauce" class="custom-checkbox"> Crunchy Fried Chicken with Cocktail Sauce</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_nonveg[]" value="Gandhoraj Fried Chicken" class="custom-checkbox"> Gandhoraj Fried Chicken</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_nonveg[]" value="Dry Chilli Chicken" class="custom-checkbox"> Dry Chilli Chicken</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_nonveg[]" value="Barbeque Chicken Shashlik with Barbeque Sauce" class="custom-checkbox"> Barbeque Chicken Shashlik with Barbeque Sauce</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_nonveg[]" value="Cocktail Lamb Quiche" class="custom-checkbox"> Cocktail Lamb Quiche</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_nonveg[]" value="Mutton Sheek Kebab with Pudina Chutney" class="custom-checkbox"> Mutton Sheek Kebab with Pudina Chutney</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_nonveg[]" value="Mutton Shikampuri Kebab with Pudina Chutney" class="custom-checkbox"> Mutton Shikampuri Kebab with Pudina Chutney</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_nonveg[]" value="Spicy Meat Balls with Salsa" class="custom-checkbox"> Spicy Meat Balls with Salsa</label>
            <label class="checkbox-label"><input type="checkbox" name="snacks_nonveg[]" value="Steam Mutton Dumplings with Hot Pungent Sauce" class="custom-checkbox"> Steam Mutton Dumplings with Hot Pungent Sauce</label>
          </div>

          <!-- Category: Curd -->
          <h4 class="menu-section-heading">Curd</h4>
          <div class="checkbox-grid">
            <label class="checkbox-label"><input type="checkbox" name="curd[]" value="Cucumber Raita" class="custom-checkbox"> Cucumber Raita</label>
            <label class="checkbox-label"><input type="checkbox" name="curd[]" value="Mixed Raita" class="custom-checkbox"> Mixed Raita</label>
            <label class="checkbox-label"><input type="checkbox" name="curd[]" value="Onion Raita" class="custom-checkbox"> Onion Raita</label>
            <label class="checkbox-label"><input type="checkbox" name="curd[]" value="Pineapple Raita" class="custom-checkbox"> Pineapple Raita</label>
            <label class="checkbox-label"><input type="checkbox" name="curd[]" value="Plain Curd" class="custom-checkbox"> Plain Curd</label>
            <label class="checkbox-label"><input type="checkbox" name="curd[]" value="Curd Rice" class="custom-checkbox"> Curd Rice</label>
            <label class="checkbox-label"><input type="checkbox" name="curd[]" value="Dahi Vada (Rajasthani / Punjabi / South Indian)" class="custom-checkbox"> Dahi Vada (Rajasthani / Punjabi / South Indian)</label>
            <label class="checkbox-label"><input type="checkbox" name="curd[]" value="Dahi Bhalla" class="custom-checkbox"> Dahi Bhalla</label>
            <label class="checkbox-label"><input type="checkbox" name="curd[]" value="Dahi Pakori" class="custom-checkbox"> Dahi Pakori</label>
            <label class="checkbox-label"><input type="checkbox" name="curd[]" value="Gujia Dahi Vada" class="custom-checkbox"> Gujia Dahi Vada</label>
            <label class="checkbox-label"><input type="checkbox" name="curd[]" value="Boondi Raita" class="custom-checkbox"> Boondi Raita</label>
          </div>

          <!-- Category: Lentils -->
          <h4 class="menu-section-heading">Lentils</h4>
          <div class="checkbox-grid">
            <label class="checkbox-label"><input type="checkbox" name="lentils[]" value="Dal Panchmela" class="custom-checkbox"> Dal Panchmela</label>
            <label class="checkbox-label"><input type="checkbox" name="lentils[]" value="Yellow Dal Fry" class="custom-checkbox"> Yellow Dal Fry</label>
            <label class="checkbox-label"><input type="checkbox" name="lentils[]" value="Yellow Dal Double Tadka" class="custom-checkbox"> Yellow Dal Double Tadka</label>
            <label class="checkbox-label"><input type="checkbox" name="lentils[]" value="Hara Moong Dal Tadka" class="custom-checkbox"> Hara Moong Dal Tadka</label>
            <label class="checkbox-label"><input type="checkbox" name="lentils[]" value="Pindi Channa" class="custom-checkbox"> Pindi Channa</label>
            <label class="checkbox-label"><input type="checkbox" name="lentils[]" value="Dal Palak Masaledar" class="custom-checkbox"> Dal Palak Masaledar</label>
            <label class="checkbox-label"><input type="checkbox" name="lentils[]" value="Rajmah Masala" class="custom-checkbox"> Rajmah Masala</label>
            <label class="checkbox-label"><input type="checkbox" name="lentils[]" value="Dal Makhani" class="custom-checkbox"> Dal Makhani</label>
            <label class="checkbox-label"><input type="checkbox" name="lentils[]" value="Dal Ludhianwi" class="custom-checkbox"> Dal Ludhianwi</label>
            <label class="checkbox-label"><input type="checkbox" name="lentils[]" value="Chana Masala" class="custom-checkbox"> Chana Masala</label>
            <label class="checkbox-label"><input type="checkbox" name="lentils[]" value="Aam Aada Diye Moong Dal" class="custom-checkbox"> Aam Aada Diye Moong Dal</label>
            <label class="checkbox-label"><input type="checkbox" name="lentils[]" value="Moong Dal Narkel Diye" class="custom-checkbox"> Moong Dal Narkel Diye</label>
            <label class="checkbox-label"><input type="checkbox" name="lentils[]" value="Cholar Dal Narkel Diye" class="custom-checkbox"> Cholar Dal Narkel Diye</label>
            <label class="checkbox-label"><input type="checkbox" name="lentils[]" value="Subzi Diye Moong Dal" class="custom-checkbox"> Subzi Diye Moong Dal</label>
          </div>

          <!-- Category: Main Course: Vegetables -->
          <h4 class="menu-section-heading">Main Course: Vegetables</h4>
          <div class="checkbox-grid">
            <label class="checkbox-label"><input type="checkbox" name="main_course_veg[]" value="Aloo Dum Jaipuri" class="custom-checkbox"> Aloo Dum Jaipuri</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_veg[]" value="Kashmiri Aloo Dum" class="custom-checkbox"> Kashmiri Aloo Dum</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_veg[]" value="Aloo Matar Dum Duma" class="custom-checkbox"> Aloo Matar Dum Duma</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_veg[]" value="Bhaja Masala Aloo Dum" class="custom-checkbox"> Bhaja Masala Aloo Dum</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_veg[]" value="Bharwan Aloo Dum" class="custom-checkbox"> Bharwan Aloo Dum</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_veg[]" value="Kadhi Pakodi" class="custom-checkbox"> Kadhi Pakodi</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_veg[]" value="Mirch Ka Salan" class="custom-checkbox"> Mirch Ka Salan</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_veg[]" value="Subz Tawa Tamanchi" class="custom-checkbox"> Subz Tawa Tamanchi</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_veg[]" value="Subz Miloni" class="custom-checkbox"> Subz Miloni</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_veg[]" value="Vegetable Jhalfrazie" class="custom-checkbox"> Vegetable Jhalfrazie</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_veg[]" value="Gobi Matar Jhalfrazie" class="custom-checkbox"> Gobi Matar Jhalfrazie</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_veg[]" value="Aloo Gobi Muttar Ki Sukhi Sabzi" class="custom-checkbox"> Aloo Gobi Muttar Ki Sukhi Sabzi</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_veg[]" value="Babycorn Tawa Masala" class="custom-checkbox"> Babycorn Tawa Masala</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_veg[]" value="Veg Makhanwala" class="custom-checkbox"> Veg Makhanwala</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_veg[]" value="Sarson Da Saag (Seasonal)" class="custom-checkbox"> Sarson Da Saag (Seasonal)</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_veg[]" value="Avial" class="custom-checkbox"> Avial</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_veg[]" value="Badami Baigan" class="custom-checkbox"> Badami Baigan</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_veg[]" value="Navratna Korma" class="custom-checkbox"> Navratna Korma</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_veg[]" value="Cauliflower Manchurian" class="custom-checkbox"> Cauliflower Manchurian</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_veg[]" value="Vegetable Manchurian" class="custom-checkbox"> Vegetable Manchurian</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_veg[]" value="Aloo Posto" class="custom-checkbox"> Aloo Posto</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_veg[]" value="Jhur Jhure Aloo Bhaja" class="custom-checkbox"> Jhur Jhure Aloo Bhaja</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_veg[]" value="Potoler Dorma (Seasonal)" class="custom-checkbox"> Potoler Dorma (Seasonal)</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_veg[]" value="Begun Basanti" class="custom-checkbox"> Begun Basanti</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_veg[]" value="Echorer Kalia (Seasonal)" class="custom-checkbox"> Echorer Kalia (Seasonal)</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_veg[]" value="Mochar Ghonto" class="custom-checkbox"> Mochar Ghonto</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_veg[]" value="Dhokar Dalna" class="custom-checkbox"> Dhokar Dalna</label>
          </div>

          <!-- Category: Main Course: Paneer & Special Veg -->
          <h4 class="menu-section-heading">Main Course: Paneer & Special Veg</h4>
          <div class="checkbox-grid">
            <label class="checkbox-label"><input type="checkbox" name="main_course_paneer_special[]" value="Palak Paneer" class="custom-checkbox"> Palak Paneer</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_paneer_special[]" value="Kadhai Paneer" class="custom-checkbox"> Kadhai Paneer</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_paneer_special[]" value="Paneer Methi Malai" class="custom-checkbox"> Paneer Methi Malai</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_paneer_special[]" value="Mattar Paneer" class="custom-checkbox"> Mattar Paneer</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_paneer_special[]" value="Paneer Khurchan" class="custom-checkbox"> Paneer Khurchan</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_paneer_special[]" value="Paneer Butter Masala" class="custom-checkbox"> Paneer Butter Masala</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_paneer_special[]" value="Malai Kofta" class="custom-checkbox"> Malai Kofta</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_paneer_special[]" value="Palang Malai Kofta" class="custom-checkbox"> Palang Malai Kofta</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_paneer_special[]" value="Chilli Paneer" class="custom-checkbox"> Chilli Paneer</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_paneer_special[]" value="Paneer Pasinda" class="custom-checkbox"> Paneer Pasinda</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_paneer_special[]" value="Anjeer Malai Kofta" class="custom-checkbox"> Anjeer Malai Kofta</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_paneer_special[]" value="Khumb Matar Masala" class="custom-checkbox"> Khumb Matar Masala</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_paneer_special[]" value="Makkai Khumb & Makhana Methi Malai" class="custom-checkbox"> Makkai Khumb & Makhana Methi Malai</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_paneer_special[]" value="Vilayati Sabzi Tak A Tin" class="custom-checkbox"> Vilayati Sabzi Tak A Tin</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_paneer_special[]" value="Chhanar Kalia" class="custom-checkbox"> Chhanar Kalia</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_paneer_special[]" value="Kadaishutir Dhokar Dalna" class="custom-checkbox"> Kadaishutir Dhokar Dalna</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_paneer_special[]" value="Assorted Vegetable Baked Bonanza" class="custom-checkbox"> Assorted Vegetable Baked Bonanza</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_paneer_special[]" value="Broccoli Babycorn & Carrot Baked" class="custom-checkbox"> Broccoli Babycorn & Carrot Baked</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_paneer_special[]" value="Barbeque Veg Shashlik with Barbeque Sauce" class="custom-checkbox"> Barbeque Veg Shashlik with Barbeque Sauce</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_paneer_special[]" value="Cauliflower Mornay" class="custom-checkbox"> Cauliflower Mornay</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_paneer_special[]" value="Aubergine Parmigiana" class="custom-checkbox"> Aubergine Parmigiana</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_paneer_special[]" value="Spinach & Corn Cannelloni" class="custom-checkbox"> Spinach & Corn Cannelloni</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_paneer_special[]" value="Cottage Cheese Steak in Saffron Sauce" class="custom-checkbox"> Cottage Cheese Steak in Saffron Sauce</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_paneer_special[]" value="Cottage Cheese Teriyaki" class="custom-checkbox"> Cottage Cheese Teriyaki</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_paneer_special[]" value="Vegetable Green Curry" class="custom-checkbox"> Vegetable Green Curry</label>
          </div>

          <!-- Category: Main Course: Prawns -->
          <h4 class="menu-section-heading">Main Course: Prawns</h4>
          <div class="checkbox-grid">
            <label class="checkbox-label"><input type="checkbox" name="main_course_prawns[]" value="Prawn Malai Curry" class="custom-checkbox"> Prawn Malai Curry</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_prawns[]" value="Prawn Cutlet" class="custom-checkbox"> Prawn Cutlet</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_prawns[]" value="Bhuna Chingri" class="custom-checkbox"> Bhuna Chingri</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_prawns[]" value="Dab Chingri" class="custom-checkbox"> Dab Chingri</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_prawns[]" value="Bhapa Chingri Paturi" class="custom-checkbox"> Bhapa Chingri Paturi</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_prawns[]" value="Chingri Maccher Salmi" class="custom-checkbox"> Chingri Maccher Salmi</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_prawns[]" value="Prawn Pepper Salt" class="custom-checkbox"> Prawn Pepper Salt</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_prawns[]" value="Prawns in Oyster Sauce" class="custom-checkbox"> Prawns in Oyster Sauce</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_prawns[]" value="Prawn Newberg" class="custom-checkbox"> Prawn Newberg</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_prawns[]" value="Prawn with Dill & Capers in White Wine Sauce" class="custom-checkbox"> Prawn with Dill & Capers in White Wine Sauce</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_prawns[]" value="Grilled Prawns with Butter Garlic Sauce" class="custom-checkbox"> Grilled Prawns with Butter Garlic Sauce</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_prawns[]" value="Thai Prawn Curry (Green/Red)" class="custom-checkbox"> Thai Prawn Curry (Green/Red)</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_prawns[]" value="Bagda Chingrir Salmi" class="custom-checkbox"> Bagda Chingrir Salmi</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_prawns[]" value="Tandoori Jalpari (Tiger Prawn)" class="custom-checkbox"> Tandoori Jalpari (Tiger Prawn)</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_prawns[]" value="Golda Chingri Chiney Kebab" class="custom-checkbox"> Golda Chingri Chiney Kebab</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_prawns[]" value="Bhetki Chingri Paturi" class="custom-checkbox"> Bhetki Chingri Paturi</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_prawns[]" value="Kakrar Gal Pithechi (Stuffed Baked Crab Bengali Style)" class="custom-checkbox"> Kakrar Gal Pithechi (Stuffed Baked Crab Bengali Style)</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_prawns[]" value="Aar Machar Jhal" class="custom-checkbox"> Aar Machar Jhal</label>
          </div>

          <!-- Category: Main Course: Fish -->
          <h4 class="menu-section-heading">Main Course: Fish</h4>
          <div class="checkbox-grid">
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Fried Fish with Tartare Sauce or Kasundi" class="custom-checkbox"> Fried Fish with Tartare Sauce or Kasundi</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Bhetki Maccher Roll" class="custom-checkbox"> Bhetki Maccher Roll</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Bhetki Maccher Kabiraji" class="custom-checkbox"> Bhetki Maccher Kabiraji</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Gondhoraj Grilled Fish" class="custom-checkbox"> Gondhoraj Grilled Fish</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Gondhoraj Bhapa Bhetki" class="custom-checkbox"> Gondhoraj Bhapa Bhetki</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Bhetki Paturi" class="custom-checkbox"> Bhetki Paturi</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Badshahi Bhetki" class="custom-checkbox"> Badshahi Bhetki</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Grilled Fish with Puttanesca Sauce" class="custom-checkbox"> Grilled Fish with Puttanesca Sauce</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Fish in Butter Garlic Sauce" class="custom-checkbox"> Fish in Butter Garlic Sauce</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Grilled Fish with Lemon Parsley Butter" class="custom-checkbox"> Grilled Fish with Lemon Parsley Butter</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Baked Fish Florentine" class="custom-checkbox"> Baked Fish Florentine</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Fish Portuguese" class="custom-checkbox"> Fish Portuguese</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Fish Cordon Bleu" class="custom-checkbox"> Fish Cordon Bleu</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Fish Orly with Hot Pungent Sauce" class="custom-checkbox"> Fish Orly with Hot Pungent Sauce</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Harissa Marinated Grilled Fish" class="custom-checkbox"> Harissa Marinated Grilled Fish</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Slice Fish in Sichuan Sauce" class="custom-checkbox"> Slice Fish in Sichuan Sauce</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Fish in Chilli Peking Sauce" class="custom-checkbox"> Fish in Chilli Peking Sauce</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Fish Cantonese Style" class="custom-checkbox"> Fish Cantonese Style</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Macchli Tawa Masala" class="custom-checkbox"> Macchli Tawa Masala</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Gandhoraj Fish Tikka" class="custom-checkbox"> Gandhoraj Fish Tikka</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Hariyali Fish Tikka" class="custom-checkbox"> Hariyali Fish Tikka</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Ajwaini Fish Tikka" class="custom-checkbox"> Ajwaini Fish Tikka</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Amritsari Macchli" class="custom-checkbox"> Amritsari Macchli</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Macchli Begum Bahar" class="custom-checkbox"> Macchli Begum Bahar</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Macchli Do Pyaza" class="custom-checkbox"> Macchli Do Pyaza</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Doi Pona (Katla)" class="custom-checkbox"> Doi Pona (Katla)</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Katla Maccher Roast" class="custom-checkbox"> Katla Maccher Roast</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Maccher Kalia (Katla)" class="custom-checkbox"> Maccher Kalia (Katla)</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Badshahi Katla" class="custom-checkbox"> Badshahi Katla</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Parshe Shorshe" class="custom-checkbox"> Parshe Shorshe</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Pabda Maccher Jhal" class="custom-checkbox"> Pabda Maccher Jhal</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_fish[]" value="Chitol Macher Muitha" class="custom-checkbox"> Chitol Macher Muitha</label>
          </div>

          <!-- Category: Main Course: Chicken -->
          <h4 class="menu-section-heading">Main Course: Chicken</h4>
          <div class="checkbox-grid">
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Murg Tangri Kebab" class="custom-checkbox"> Murg Tangri Kebab</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Tandoori Murg with Mint Chutney" class="custom-checkbox"> Tandoori Murg with Mint Chutney</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Murg Reshmi Kebab" class="custom-checkbox"> Murg Reshmi Kebab</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Murg Achari Tikka" class="custom-checkbox"> Murg Achari Tikka</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Chooza Kebab Masala (Boneless)" class="custom-checkbox"> Chooza Kebab Masala (Boneless)</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Reshmi Murg Dhaniwal Korma (Boneless)" class="custom-checkbox"> Reshmi Murg Dhaniwal Korma (Boneless)</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Kadhai Murg" class="custom-checkbox"> Kadhai Murg</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Murg Do Piyaza" class="custom-checkbox"> Murg Do Piyaza</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Dhaniya Murg" class="custom-checkbox"> Dhaniya Murg</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Chicken Chaap" class="custom-checkbox"> Chicken Chaap</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Chicken Chettinad" class="custom-checkbox"> Chicken Chettinad</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Chicken Rezala" class="custom-checkbox"> Chicken Rezala</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Chicken Biryani" class="custom-checkbox"> Chicken Biryani</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Murg Awadhi Korma" class="custom-checkbox"> Murg Awadhi Korma</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Methi Murg" class="custom-checkbox"> Methi Murg</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Chicken Butter Masala" class="custom-checkbox"> Chicken Butter Masala</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Murgh Alwani Curry" class="custom-checkbox"> Murgh Alwani Curry</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Murshidabadi Murgi" class="custom-checkbox"> Murshidabadi Murgi</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Murgir Kabiraji" class="custom-checkbox"> Murgir Kabiraji</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Lal Murgi" class="custom-checkbox"> Lal Murgi</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Murgir Tramfrado" class="custom-checkbox"> Murgir Tramfrado</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Kasha Murgi" class="custom-checkbox"> Kasha Murgi</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Doi Murgi" class="custom-checkbox"> Doi Murgi</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Kacha Lanka Dhonepata Diye Murgi" class="custom-checkbox"> Kacha Lanka Dhonepata Diye Murgi</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Grilled Caribbean Chicken" class="custom-checkbox"> Grilled Caribbean Chicken</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Chicken Steak with Mushroom Sauce" class="custom-checkbox"> Chicken Steak with Mushroom Sauce</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Chicken Stroganoff" class="custom-checkbox"> Chicken Stroganoff</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Roast Chicken with Rosemary Sauce" class="custom-checkbox"> Roast Chicken with Rosemary Sauce</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Chicken Hong Kong" class="custom-checkbox"> Chicken Hong Kong</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Chicken in Sichuan Sauce" class="custom-checkbox"> Chicken in Sichuan Sauce</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Sweet & Sour Chicken" class="custom-checkbox"> Sweet & Sour Chicken</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Chilli Chicken" class="custom-checkbox"> Chilli Chicken</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_chicken[]" value="Grilled Chicken Teriyaki" class="custom-checkbox"> Grilled Chicken Teriyaki</label>
          </div>

          <!-- Category: Main Course: Mutton -->
          <h4 class="menu-section-heading">Main Course: Mutton</h4>
          <div class="checkbox-grid">
            <label class="checkbox-label"><input type="checkbox" name="main_course_mutton[]" value="Mutton Roganjosh" class="custom-checkbox"> Mutton Roganjosh</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_mutton[]" value="Mutton Tikia Chaap" class="custom-checkbox"> Mutton Tikia Chaap</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_mutton[]" value="Mutton Dhaniwal Korma" class="custom-checkbox"> Mutton Dhaniwal Korma</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_mutton[]" value="Handi Mutton" class="custom-checkbox"> Handi Mutton</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_mutton[]" value="Mutton Rezala" class="custom-checkbox"> Mutton Rezala</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_mutton[]" value="Ghost Saagwala" class="custom-checkbox"> Ghost Saagwala</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_mutton[]" value="Mutton Do Piyaza" class="custom-checkbox"> Mutton Do Piyaza</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_mutton[]" value="Kasha Mangsho" class="custom-checkbox"> Kasha Mangsho</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_mutton[]" value="Dhakai Poda Mangsho" class="custom-checkbox"> Dhakai Poda Mangsho</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_mutton[]" value="Mutton Dak Bangalow" class="custom-checkbox"> Mutton Dak Bangalow</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_mutton[]" value="Kasturi Mangsho" class="custom-checkbox"> Kasturi Mangsho</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_mutton[]" value="Morich Mangsho" class="custom-checkbox"> Morich Mangsho</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_mutton[]" value="Kochi Pathar Jhol" class="custom-checkbox"> Kochi Pathar Jhol</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_mutton[]" value="Lal Maas" class="custom-checkbox"> Lal Maas</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_mutton[]" value="Bhuna Ghost" class="custom-checkbox"> Bhuna Ghost</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_mutton[]" value="Mutton Biryani" class="custom-checkbox"> Mutton Biryani</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_mutton[]" value="Mutton Pulao" class="custom-checkbox"> Mutton Pulao</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_mutton[]" value="Shepherd's Pie" class="custom-checkbox"> Shepherd's Pie</label>
            <label class="checkbox-label"><input type="checkbox" name="main_course_mutton[]" value="Mince Meat Lasagna" class="custom-checkbox"> Mince Meat Lasagna</label>
          </div>

          <!-- Category: Rice -->
          <h4 class="menu-section-heading">Rice</h4>
          <div class="checkbox-grid">
            <label class="checkbox-label"><input type="checkbox" name="rice[]" value="Jeera Rice" class="custom-checkbox"> Jeera Rice</label>
            <label class="checkbox-label"><input type="checkbox" name="rice[]" value="Brown Onion Pulao" class="custom-checkbox"> Brown Onion Pulao</label>
            <label class="checkbox-label"><input type="checkbox" name="rice[]" value="Mix Veg Pulao" class="custom-checkbox"> Mix Veg Pulao</label>
            <label class="checkbox-label"><input type="checkbox" name="rice[]" value="Hare Pyaz Ka Pulao" class="custom-checkbox"> Hare Pyaz Ka Pulao</label>
            <label class="checkbox-label"><input type="checkbox" name="rice[]" value="Kaju Kismis Pulao" class="custom-checkbox"> Kaju Kismis Pulao</label>
            <label class="checkbox-label"><input type="checkbox" name="rice[]" value="Basanti Pulao" class="custom-checkbox"> Basanti Pulao</label>
            <label class="checkbox-label"><input type="checkbox" name="rice[]" value="Mattar Pulao" class="custom-checkbox"> Mattar Pulao</label>
            <label class="checkbox-label"><input type="checkbox" name="rice[]" value="Herbed Rice" class="custom-checkbox"> Herbed Rice</label>
            <label class="checkbox-label"><input type="checkbox" name="rice[]" value="Parsley Pilaf" class="custom-checkbox"> Parsley Pilaf</label>
            <label class="checkbox-label"><input type="checkbox" name="rice[]" value="Ginger Pimento Fried Rice" class="custom-checkbox"> Ginger Pimento Fried Rice</label>
            <label class="checkbox-label"><input type="checkbox" name="rice[]" value="Veg Fried Rice" class="custom-checkbox"> Veg Fried Rice</label>
            <label class="checkbox-label"><input type="checkbox" name="rice[]" value="Corns & Mushroom Pilaf" class="custom-checkbox"> Corns & Mushroom Pilaf</label>
          </div>

          <!-- Category: Roti & Bread -->
          <h4 class="menu-section-heading">Roti & Bread</h4>
          <div class="checkbox-grid">
            <label class="checkbox-label"><input type="checkbox" name="roti_bread[]" value="Radhaballavi" class="custom-checkbox"> Radhaballavi</label>
            <label class="checkbox-label"><input type="checkbox" name="roti_bread[]" value="Hing Kachori" class="custom-checkbox"> Hing Kachori</label>
            <label class="checkbox-label"><input type="checkbox" name="roti_bread[]" value="Peas Kachori" class="custom-checkbox"> Peas Kachori</label>
            <label class="checkbox-label"><input type="checkbox" name="roti_bread[]" value="Loochi" class="custom-checkbox"> Loochi</label>
            <label class="checkbox-label"><input type="checkbox" name="roti_bread[]" value="Roomali Roti" class="custom-checkbox"> Roomali Roti</label>
            <label class="checkbox-label"><input type="checkbox" name="roti_bread[]" value="Tawa Laccha Paratha" class="custom-checkbox"> Tawa Laccha Paratha</label>
            <label class="checkbox-label"><input type="checkbox" name="roti_bread[]" value="Tandoori Lacchedar Paratha" class="custom-checkbox"> Tandoori Lacchedar Paratha</label>
            <label class="checkbox-label"><input type="checkbox" name="roti_bread[]" value="Pudina Paratha" class="custom-checkbox"> Pudina Paratha</label>
            <label class="checkbox-label"><input type="checkbox" name="roti_bread[]" value="Naan" class="custom-checkbox"> Naan</label>
            <label class="checkbox-label"><input type="checkbox" name="roti_bread[]" value="Baby Naan" class="custom-checkbox"> Baby Naan</label>
            <label class="checkbox-label"><input type="checkbox" name="roti_bread[]" value="Lasooni Naan" class="custom-checkbox"> Lasooni Naan</label>
            <label class="checkbox-label"><input type="checkbox" name="roti_bread[]" value="Masala Kulcha" class="custom-checkbox"> Masala Kulcha</label>
            <label class="checkbox-label"><input type="checkbox" name="roti_bread[]" value="Tandoori Roti" class="custom-checkbox"> Tandoori Roti</label>
            <label class="checkbox-label"><input type="checkbox" name="roti_bread[]" value="Garlic Naan" class="custom-checkbox"> Garlic Naan</label>
            <label class="checkbox-label"><input type="checkbox" name="roti_bread[]" value="Makki Di Roti" class="custom-checkbox"> Makki Di Roti</label>
          </div>

          <!-- Category: Chutney & Papad -->
          <h4 class="menu-section-heading">Chutney & Papad</h4>
          <div class="checkbox-grid">
            <label class="checkbox-label"><input type="checkbox" name="chutney_papad[]" value="Tomato Chutney" class="custom-checkbox"> Tomato Chutney</label>
            <label class="checkbox-label"><input type="checkbox" name="chutney_papad[]" value="Pineapple Chutney" class="custom-checkbox"> Pineapple Chutney</label>
            <label class="checkbox-label"><input type="checkbox" name="chutney_papad[]" value="Plastic Chutney (Raw Papaya)" class="custom-checkbox"> Plastic Chutney (Raw Papaya)</label>
            <label class="checkbox-label"><input type="checkbox" name="chutney_papad[]" value="Khejur Aamsotto Chutney" class="custom-checkbox"> Khejur Aamsotto Chutney</label>
            <label class="checkbox-label"><input type="checkbox" name="chutney_papad[]" value="Mango Chutney (Seasonal)" class="custom-checkbox"> Mango Chutney (Seasonal)</label>
            <label class="checkbox-label"><input type="checkbox" name="chutney_papad[]" value="Mixed Fruit Chutney" class="custom-checkbox"> Mixed Fruit Chutney</label>
            <label class="checkbox-label"><input type="checkbox" name="chutney_papad[]" value="Fried Papad" class="custom-checkbox"> Fried Papad</label>
            <label class="checkbox-label"><input type="checkbox" name="chutney_papad[]" value="Roasted Papad" class="custom-checkbox"> Roasted Papad</label>
            <label class="checkbox-label"><input type="checkbox" name="chutney_papad[]" value="Appalam" class="custom-checkbox"> Appalam</label>
          </div>

          <!-- Category: Dessert -->
          <h4 class="menu-section-heading">Dessert</h4>
          <div class="checkbox-grid">
            <label class="checkbox-label"><input type="checkbox" name="dessert[]" value="Hot Chhanar Malpoa" class="custom-checkbox"> Hot Chhanar Malpoa</label>
            <label class="checkbox-label"><input type="checkbox" name="dessert[]" value="Baked Sandesh" class="custom-checkbox"> Baked Sandesh</label>
            <label class="checkbox-label"><input type="checkbox" name="dessert[]" value="Baked Mihidana with Rabdi" class="custom-checkbox"> Baked Mihidana with Rabdi</label>
            <label class="checkbox-label"><input type="checkbox" name="dessert[]" value="Baked Rosogolla" class="custom-checkbox"> Baked Rosogolla</label>
            <label class="checkbox-label"><input type="checkbox" name="dessert[]" value="Hot Kesaria Jalebi" class="custom-checkbox"> Hot Kesaria Jalebi</label>
            <label class="checkbox-label"><input type="checkbox" name="dessert[]" value="Rosogolla" class="custom-checkbox"> Rosogolla</label>
            <label class="checkbox-label"><input type="checkbox" name="dessert[]" value="Kamalabhog" class="custom-checkbox"> Kamalabhog</label>
            <label class="checkbox-label"><input type="checkbox" name="dessert[]" value="Kheerkadam" class="custom-checkbox"> Kheerkadam</label>
            <label class="checkbox-label"><input type="checkbox" name="dessert[]" value="Gulab Jamun / Kala Jamun" class="custom-checkbox"> Gulab Jamun / Kala Jamun</label>
            <label class="checkbox-label"><input type="checkbox" name="dessert[]" value="Malai Chum Chum" class="custom-checkbox"> Malai Chum Chum</label>
            <label class="checkbox-label"><input type="checkbox" name="dessert[]" value="Dilkhus Sandesh" class="custom-checkbox"> Dilkhus Sandesh</label>
            <label class="checkbox-label"><input type="checkbox" name="dessert[]" value="Dab Bhapa Sandesh" class="custom-checkbox"> Dab Bhapa Sandesh</label>
            <label class="checkbox-label"><input type="checkbox" name="dessert[]" value="Misti Doi" class="custom-checkbox"> Misti Doi</label>
            <label class="checkbox-label"><input type="checkbox" name="dessert[]" value="Totapuli" class="custom-checkbox"> Totapuli</label>
            <label class="checkbox-label"><input type="checkbox" name="dessert[]" value="Gajar Halwa (Seasonal)" class="custom-checkbox"> Gajar Halwa (Seasonal)</label>
            <label class="checkbox-label"><input type="checkbox" name="dessert[]" value="Rasmalai" class="custom-checkbox"> Rasmalai</label>
            <label class="checkbox-label"><input type="checkbox" name="dessert[]" value="Fruit Custard" class="custom-checkbox"> Fruit Custard</label>
            <label class="checkbox-label"><input type="checkbox" name="dessert[]" value="Soufflé (Lemon Pineapple)" class="custom-checkbox"> Soufflé (Lemon Pineapple)</label>
            <label class="checkbox-label"><input type="checkbox" name="dessert[]" value="Crème Caramel" class="custom-checkbox"> Crème Caramel</label>
            <label class="checkbox-label"><input type="checkbox" name="dessert[]" value="Caramel Custard" class="custom-checkbox"> Caramel Custard</label>
            <label class="checkbox-label"><input type="checkbox" name="dessert[]" value="Bread & Butter Pudding" class="custom-checkbox"> Bread & Butter Pudding</label>
            <label class="checkbox-label"><input type="checkbox" name="dessert[]" value="Fresh Fruit Trifle Pudding" class="custom-checkbox"> Fresh Fruit Trifle Pudding</label>
            <label class="checkbox-label"><input type="checkbox" name="dessert[]" value="Ice Cream: Vanilla / Strawberry / Chocolate / Butterscotch" class="custom-checkbox"> Ice Cream: Vanilla / Strawberry / Chocolate / Butterscotch</label>
            <label class="checkbox-label"><input type="checkbox" name="dessert[]" value="Vanilla Ice Cream with Chocolate Sauce" class="custom-checkbox"> Vanilla Ice Cream with Chocolate Sauce</label>
            <label class="checkbox-label"><input type="checkbox" name="dessert[]" value="Vanilla Ice Cream with Mandarin Sauce" class="custom-checkbox"> Vanilla Ice Cream with Mandarin Sauce</label>
            <label class="checkbox-label"><input type="checkbox" name="dessert[]" value="Darsan with Vanilla Ice Cream" class="custom-checkbox"> Darsan with Vanilla Ice Cream</label>
            <label class="checkbox-label"><input type="checkbox" name="dessert[]" value="Kesaria Kulfi" class="custom-checkbox"> Kesaria Kulfi</label>
          </div>

          <!-- Category: Exotic Items: Salad (Veg) -->
          <h4 class="menu-section-heading">Exotic Items: Salad (Veg)</h4>
          <div class="checkbox-grid">
            <label class="checkbox-label"><input type="checkbox" name="exotic_salad_veg[]" value="Beetroot & Ricotta Salad" class="custom-checkbox"> Beetroot & Ricotta Salad</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_salad_veg[]" value="Pasta & Bean Salad" class="custom-checkbox"> Pasta & Bean Salad</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_salad_veg[]" value="Roasted Pepper & Zucchini Salad in Balsamic Reduction" class="custom-checkbox"> Roasted Pepper & Zucchini Salad in Balsamic Reduction</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_salad_veg[]" value="Tabouleh Salad" class="custom-checkbox"> Tabouleh Salad</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_salad_veg[]" value="Quinoa Corn & Bell Pepper Salad" class="custom-checkbox"> Quinoa Corn & Bell Pepper Salad</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_salad_veg[]" value="Waldorf Salad (Seasonal)" class="custom-checkbox"> Waldorf Salad (Seasonal)</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_salad_veg[]" value="Tomato Orange & Mozzarella with Balsamic Reduction" class="custom-checkbox"> Tomato Orange & Mozzarella with Balsamic Reduction</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_salad_veg[]" value="Iceberg Cherry Tomato String Beans & Glass Noodles Salad" class="custom-checkbox"> Iceberg Cherry Tomato String Beans & Glass Noodles Salad</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_salad_veg[]" value="Roasted Rosemary Baby Potato Salad with Honey Mustard Dressing" class="custom-checkbox"> Roasted Rosemary Baby Potato Salad with Honey Mustard Dressing</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_salad_veg[]" value="Avocado Tomato & Onion Salad" class="custom-checkbox"> Avocado Tomato & Onion Salad</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_salad_veg[]" value="Thai Pomelo & Glass Noodles Salad" class="custom-checkbox"> Thai Pomelo & Glass Noodles Salad</label>
          </div>

          <!-- Category: Exotic Items: Salad (Non-Veg) -->
          <h4 class="menu-section-heading">Exotic Items: Salad (Non-Veg)</h4>
          <div class="checkbox-grid">
            <label class="checkbox-label"><input type="checkbox" name="exotic_salad_nonveg[]" value="Prawn Cocktail in Short Glass" class="custom-checkbox"> Prawn Cocktail in Short Glass</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_salad_nonveg[]" value="Chicken Hawaiian Salad" class="custom-checkbox"> Chicken Hawaiian Salad</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_salad_nonveg[]" value="Chunky Meat Salad" class="custom-checkbox"> Chunky Meat Salad</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_salad_nonveg[]" value="Chicken & Walnut in Cucumber Boat" class="custom-checkbox"> Chicken & Walnut in Cucumber Boat</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_salad_nonveg[]" value="Chicken Caesar Salad" class="custom-checkbox"> Chicken Caesar Salad</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_salad_nonveg[]" value="Chicken & Tricolor Pasta Salad" class="custom-checkbox"> Chicken & Tricolor Pasta Salad</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_salad_nonveg[]" value="Greek Salad with Chicken Cucumber Tomato Olive & Feta Cheese" class="custom-checkbox"> Greek Salad with Chicken Cucumber Tomato Olive & Feta Cheese</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_salad_nonveg[]" value="Mixed Meat Salad" class="custom-checkbox"> Mixed Meat Salad</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_salad_nonveg[]" value="Salad Nicoise" class="custom-checkbox"> Salad Nicoise</label>
          </div>

          <!-- Category: Exotic Items: Starters (Veg) -->
          <h4 class="menu-section-heading">Exotic Items: Starters (Veg)</h4>
          <div class="checkbox-grid">
            <label class="checkbox-label"><input type="checkbox" name="exotic_starters_veg[]" value="Corn & Asparagus Tart" class="custom-checkbox"> Corn & Asparagus Tart</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_starters_veg[]" value="Popiah (Malaysian Spring Rolls)" class="custom-checkbox"> Popiah (Malaysian Spring Rolls)</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_starters_veg[]" value="Mushroom Pepper Salt" class="custom-checkbox"> Mushroom Pepper Salt</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_starters_veg[]" value="Mushroom Turnover" class="custom-checkbox"> Mushroom Turnover</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_starters_veg[]" value="Chilli Cheese Stuffed Mushrooms" class="custom-checkbox"> Chilli Cheese Stuffed Mushrooms</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_starters_veg[]" value="Cocktail Corn Puff" class="custom-checkbox"> Cocktail Corn Puff</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_starters_veg[]" value="Posto Narkel Bora" class="custom-checkbox"> Posto Narkel Bora</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_starters_veg[]" value="Moong Kolai Malai Er Bora" class="custom-checkbox"> Moong Kolai Malai Er Bora</label>
          </div>

          <!-- Category: Exotic Items: Starters (Non-Veg) -->
          <h4 class="menu-section-heading">Exotic Items: Starters (Non-Veg)</h4>
          <div class="checkbox-grid">
            <label class="checkbox-label"><input type="checkbox" name="exotic_starters_nonveg[]" value="Tandoori Jhinga / Prawn" class="custom-checkbox"> Tandoori Jhinga / Prawn</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_starters_nonveg[]" value="Grilled Prawn & Olive Roll" class="custom-checkbox"> Grilled Prawn & Olive Roll</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_starters_nonveg[]" value="Cocktail Fish Cordon Bleu" class="custom-checkbox"> Cocktail Fish Cordon Bleu</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_starters_nonveg[]" value="Murgh Kalmi Kebab" class="custom-checkbox"> Murgh Kalmi Kebab</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_starters_nonveg[]" value="Grilled Chicken & Olive Roll" class="custom-checkbox"> Grilled Chicken & Olive Roll</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_starters_nonveg[]" value="Chicken Satay" class="custom-checkbox"> Chicken Satay</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_starters_nonveg[]" value="Chicken Siu Mai" class="custom-checkbox"> Chicken Siu Mai</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_starters_nonveg[]" value="Chilli Crab Claws" class="custom-checkbox"> Chilli Crab Claws</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_starters_nonveg[]" value="Crab Claws Pepper Salt" class="custom-checkbox"> Crab Claws Pepper Salt</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_starters_nonveg[]" value="Murg Pyare Kebab" class="custom-checkbox"> Murg Pyare Kebab</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_starters_nonveg[]" value="Mutton Pyare Kebab" class="custom-checkbox"> Mutton Pyare Kebab</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_starters_nonveg[]" value="Roti Pe Boti" class="custom-checkbox"> Roti Pe Boti</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_starters_nonveg[]" value="Mini Mutton Galauti Kebab" class="custom-checkbox"> Mini Mutton Galauti Kebab</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_starters_nonveg[]" value="Gilafi Sheekh Kebab" class="custom-checkbox"> Gilafi Sheekh Kebab</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_starters_nonveg[]" value="Mutton Boti Kebab" class="custom-checkbox"> Mutton Boti Kebab</label>
          </div>

          <!-- Category: Exotic Items: Soup -->
          <h4 class="menu-section-heading">Exotic Items: Soup</h4>
          <div class="checkbox-grid">
            <label class="checkbox-label"><input type="checkbox" name="exotic_soup[]" value="Cream of Asparagus" class="custom-checkbox"> Cream of Asparagus</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_soup[]" value="Cream of Broccoli" class="custom-checkbox"> Cream of Broccoli</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_soup[]" value="Tom Yum Kung" class="custom-checkbox"> Tom Yum Kung</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_soup[]" value="Laksa (Veg / Non-Veg)" class="custom-checkbox"> Laksa (Veg / Non-Veg)</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_soup[]" value="Curried Lamb Soup" class="custom-checkbox"> Curried Lamb Soup</label>
          </div>

          <!-- Category: Exotic Items: Main Course Fish -->
          <h4 class="menu-section-heading">Exotic Items: Main Course Fish</h4>
          <div class="checkbox-grid">
            <label class="checkbox-label"><input type="checkbox" name="exotic_main_course_fish[]" value="Fish Fillet Mignon with Sour Cream" class="custom-checkbox"> Fish Fillet Mignon with Sour Cream</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_main_course_fish[]" value="Whole Baked Bhetki (Special)" class="custom-checkbox"> Whole Baked Bhetki (Special)</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_main_course_fish[]" value="Fish in Oyster Basil Sauce" class="custom-checkbox"> Fish in Oyster Basil Sauce</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_main_course_fish[]" value="Whole Steamed Fish with Lemon Coriander Sauce (Special)" class="custom-checkbox"> Whole Steamed Fish with Lemon Coriander Sauce (Special)</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_main_course_fish[]" value="Tandoori Pomfret" class="custom-checkbox"> Tandoori Pomfret</label>
          </div>

          <!-- Category: Exotic Items: Main Course Chicken -->
          <h4 class="menu-section-heading">Exotic Items: Main Course Chicken</h4>
          <div class="checkbox-grid">
            <label class="checkbox-label"><input type="checkbox" name="exotic_main_course_chicken[]" value="Roast Chicken Roulade" class="custom-checkbox"> Roast Chicken Roulade</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_main_course_chicken[]" value="Chicken Ala Kiev" class="custom-checkbox"> Chicken Ala Kiev</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_main_course_chicken[]" value="Chicken Tetrazzini" class="custom-checkbox"> Chicken Tetrazzini</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_main_course_chicken[]" value="Thai Chicken Curry (Green / Red)" class="custom-checkbox"> Thai Chicken Curry (Green / Red)</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_main_course_chicken[]" value="Murg Wajed Ali" class="custom-checkbox"> Murg Wajed Ali</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_main_course_chicken[]" value="Chicken Stroganoff" class="custom-checkbox"> Chicken Stroganoff</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_main_course_chicken[]" value="Chicken Cacciatore" class="custom-checkbox"> Chicken Cacciatore</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_main_course_chicken[]" value="Stuffed Breast of Chicken with Mushroom Sauce" class="custom-checkbox"> Stuffed Breast of Chicken with Mushroom Sauce</label>
          </div>

          <!-- Category: Exotic Items: Main Course Mutton -->
          <h4 class="menu-section-heading">Exotic Items: Main Course Mutton</h4>
          <div class="checkbox-grid">
            <label class="checkbox-label"><input type="checkbox" name="exotic_main_course_mutton[]" value="Hungarian Goulash" class="custom-checkbox"> Hungarian Goulash</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_main_course_mutton[]" value="Roast Mutton with Mint Sauce" class="custom-checkbox"> Roast Mutton with Mint Sauce</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_main_course_mutton[]" value="Barbeque Lamb Chop" class="custom-checkbox"> Barbeque Lamb Chop</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_main_course_mutton[]" value="Pasta with Bolognaise Sauce" class="custom-checkbox"> Pasta with Bolognaise Sauce</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_main_course_mutton[]" value="Lamb Tagine with Couscous" class="custom-checkbox"> Lamb Tagine with Couscous</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_main_course_mutton[]" value="Twice Cooked Lamb with Sesame Seeds & Leeks" class="custom-checkbox"> Twice Cooked Lamb with Sesame Seeds & Leeks</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_main_course_mutton[]" value="Slice Lamb Hong Kong Style" class="custom-checkbox"> Slice Lamb Hong Kong Style</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_main_course_mutton[]" value="Slice Lamb in Sichuan Sauce" class="custom-checkbox"> Slice Lamb in Sichuan Sauce</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_main_course_mutton[]" value="Sliced Lamb Mussamman Curry" class="custom-checkbox"> Sliced Lamb Mussamman Curry</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_main_course_mutton[]" value="Mutton Barrah Kebab" class="custom-checkbox"> Mutton Barrah Kebab</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_main_course_mutton[]" value="Mutton Tawa Chaap" class="custom-checkbox"> Mutton Tawa Chaap</label>
          </div>

          <!-- Category: Exotic Items: Desserts -->
          <h4 class="menu-section-heading">Exotic Items: Desserts</h4>
          <div class="checkbox-grid">
            <label class="checkbox-label"><input type="checkbox" name="exotic_dessert[]" value="Mousse (Chocolate / Orange / Pineapple)" class="custom-checkbox"> Mousse (Chocolate / Orange / Pineapple)</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_dessert[]" value="Assorted Soufflé & Mousse in Shot Glass" class="custom-checkbox"> Assorted Soufflé & Mousse in Shot Glass</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_dessert[]" value="Chocolate Truffle Cake" class="custom-checkbox"> Chocolate Truffle Cake</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_dessert[]" value="Chocolate Praline Gateaux" class="custom-checkbox"> Chocolate Praline Gateaux</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_dessert[]" value="Chocolate Mud Pie with Vanilla Ice Cream" class="custom-checkbox"> Chocolate Mud Pie with Vanilla Ice Cream</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_dessert[]" value="Chocolate Hazelnut Brownie" class="custom-checkbox"> Chocolate Hazelnut Brownie</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_dessert[]" value="Chocolate Monte Carlo" class="custom-checkbox"> Chocolate Monte Carlo</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_dessert[]" value="Fresh Strawberry Gateau (Seasonal)" class="custom-checkbox"> Fresh Strawberry Gateau (Seasonal)</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_dessert[]" value="Black Forest Gateaux" class="custom-checkbox"> Black Forest Gateaux</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_dessert[]" value="New Orleans Pudding" class="custom-checkbox"> New Orleans Pudding</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_dessert[]" value="Apple Cinnamon Strudel" class="custom-checkbox"> Apple Cinnamon Strudel</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_dessert[]" value="Crumble (Apple / Pineapple)" class="custom-checkbox"> Crumble (Apple / Pineapple)</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_dessert[]" value="Fried Ice Cream with Chocolate Sauce & Nuts" class="custom-checkbox"> Fried Ice Cream with Chocolate Sauce & Nuts</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_dessert[]" value="Fruit Crepes with Orange Sorbet" class="custom-checkbox"> Fruit Crepes with Orange Sorbet</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_dessert[]" value="Blueberry Cheese Cake" class="custom-checkbox"> Blueberry Cheese Cake</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_dessert[]" value="Kadak Gajjar Halwa with Rabdi" class="custom-checkbox"> Kadak Gajjar Halwa with Rabdi</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_dessert[]" value="Imarti" class="custom-checkbox"> Imarti</label>
            <label class="checkbox-label"><input type="checkbox" name="exotic_dessert[]" value="Patishapta with Kheer" class="custom-checkbox"> Patishapta with Kheer</label>
          </div>
        </div>

        <!-- Section: Additional Requirements -->
        <h3 class="form-section-title">Additional Requirements</h3>
        <div class="additional-grid">
          <!-- Decoration -->
          <div class="form-group">
            <span class="form-label">Decoration Required?</span>
            <div class="radio-group">
              <label class="radio-label"><input type="radio" name="decoration" value="Yes" class="custom-radio"> Yes</label>
              <label class="radio-label"><input type="radio" name="decoration" value="No" class="custom-radio" checked> No</label>
            </div>
          </div>
          <!-- Live Counter -->
          <div class="form-group">
            <span class="form-label">Live Counter Required?</span>
            <div class="radio-group">
              <label class="radio-label"><input type="radio" name="live_counter" value="Yes" class="custom-radio"> Yes</label>
              <label class="radio-label"><input type="radio" name="live_counter" value="No" class="custom-radio" checked> No</label>
            </div>
          </div>
          <!-- Event Management -->
          <div class="form-group">
            <span class="form-label">Event Management?</span>
            <div class="radio-group">
              <label class="radio-label"><input type="radio" name="event_mgmt" value="Yes" class="custom-radio"> Yes</label>
              <label class="radio-label"><input type="radio" name="event_mgmt" value="No" class="custom-radio" checked> No</label>
            </div>
          </div>
        </div>

        <!-- Form Text inputs -->
        <div class="form-row-2col" style="margin-top: 10px;">
          <div class="form-group form-group-full">
            <label for="preferences" class="form-label">Special Dietary Preferences (e.g. Vegan, No Garlic)</label>
            <input type="text" id="preferences" name="preferences" class="form-input" placeholder="Enter special dietary requests if any">
          </div>
          <div class="form-group form-group-full">
            <label for="notes" class="form-label">Message or Additional Notes</label>
            <textarea id="notes" name="notes" class="form-input" placeholder="Type additional event details here..."></textarea>
          </div>
        </div>

        <!-- Submit block -->
        <div class="form-submit-block">
          <button type="submit" class="btn-submit">Get My Customized Quote</button>
          <span class="submit-note">Our team will contact you within 24 hours with a personalized menu recommendation and quotation.</span>
        </div>

      </form>
    </div>
  </div>

  <!-- ==========================================
       TAB 2 CONTENT: ALL RAJBARI BHOJ MENUS (Flipbook)
       ========================================== -->
  <div class="tab-content" id="tab-2-content">
    <div class="tab2-container">
      <h2 class="tab2-heading">Discover Our Signature Feast Collections</h2>
      <p class="tab2-subtext">Click on any menu below to explore it as an interactive flipbook</p>
      
      <!-- 4 Menu Cards Row -->
      <div class="menu-cards-row">
        <!-- Card 1 -->
        <div class="menu-flip-card" onclick="openFlipbook('economy-menu-1.pdf')">
          <div class="menu-card-logo-placeholder"></div>
          <h3 class="menu-card-title">ECONOMY MENU – 1</h3>
          <span class="menu-card-action">Click to View</span>
        </div>

        <!-- Card 2 -->
        <div class="menu-flip-card" onclick="openFlipbook('economy-menu-2.pdf')">
          <div class="menu-card-logo-placeholder"></div>
          <h3 class="menu-card-title">ECONOMY MENU – 2</h3>
          <span class="menu-card-action">Click to View</span>
        </div>

        <!-- Card 3 -->
        <div class="menu-flip-card" onclick="openFlipbook('premium-menu-1.pdf')">
          <div class="menu-card-logo-placeholder"></div>
          <h3 class="menu-card-title">PREMIUM MENU – 1</h3>
          <span class="menu-card-action">Click to View</span>
        </div>

        <!-- Card 4 -->
        <div class="menu-flip-card" onclick="openFlipbook('premium-menu-2.pdf')">
          <div class="menu-card-logo-placeholder"></div>
          <h3 class="menu-card-title">PREMIUM MENU – 2</h3>
          <span class="menu-card-action">Click to View</span>
        </div>
      </div>
    </div>
  </div>

  <!-- ==========================================
       BOTTOM CTA SECTION
       ========================================== -->
  <section class="cta-section">
    <div class="cta-container">
      <h2 class="cta-heading">Can't Decide? Let Us Curate the Perfect Menu for You.</h2>
      <div class="cta-buttons">
        <a href="javascript:void(0);" class="btn-cta-gold btn-cta-customize">Customize My Menu</a>
        <a href="<?php echo esc_url( home_url('/contact/#enquiryForm') ); ?>" class="btn-cta-outline-white">Talk to Our Experts</a>
        <a href="tel:+919874821234" class="btn-cta-outline-white">Call Now</a>
      </div>
    </div>
  </section>

  <!-- ==========================================
       FOOTER

<?php get_footer(); ?>