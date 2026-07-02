<?php
/**
 * Template Name: Book a Workshop
 * Standalone workshop booking page for The Makers Club
 */
get_header(); ?>

<div class="book-page">

  <!-- PAGE HERO -->
  <div class="book-page-hero">
    <div class="hero-bg-grid"></div>
    <div class="container">
      <a href="<?php echo esc_url(home_url('/')); ?>" class="back-link">
        <i class="fa-solid fa-arrow-left"></i> Back to Home
      </a>
      <div class="section-label">Register Now</div>
      <h1>Book a <span class="green">Workshop</span></h1>
      <p>Select one or more workshops below, fill in your details, and confirm your booking. We'll contact you with payment and session details.</p>
    </div>
  </div>

  <!-- BOOKING CONTENT -->
  <div class="container book-page-content">
    <div class="booking-layout">

      <!-- WORKSHOP LIST -->
      <div class="booking-workshops">
        <h3 class="booking-section-title">Available Workshops</h3>

        <div class="booking-card" data-name="IoT Fundamentals" data-price="350">
          <div class="bc-icon"><i class="fa-solid fa-wifi"></i></div>
          <div class="bc-info">
            <h4>IoT Fundamentals</h4>
            <p>3 Days · Beginner · Build your first IoT device</p>
          </div>
          <div class="bc-right">
            <span class="bc-price">R 350</span>
            <button class="btn-book" onclick="addToBooking('IoT Fundamentals', 350)" title="Add to booking"><i class="fa-solid fa-plus"></i></button>
          </div>
        </div>

        <div class="booking-card" data-name="Web Development Basics" data-price="350">
          <div class="bc-icon"><i class="fa-solid fa-code"></i></div>
          <div class="bc-info">
            <h4>Web Development Basics</h4>
            <p>3 Days · Beginner · HTML, CSS, JavaScript</p>
          </div>
          <div class="bc-right">
            <span class="bc-price">R 350</span>
            <button class="btn-book" onclick="addToBooking('Web Development Basics', 350)" title="Add to booking"><i class="fa-solid fa-plus"></i></button>
          </div>
        </div>

        <div class="booking-card" data-name="Introduction to AI" data-price="400">
          <div class="bc-icon"><i class="fa-solid fa-robot"></i></div>
          <div class="bc-info">
            <h4>Introduction to AI</h4>
            <p>3 Days · Beginner · Machine Learning & Neural Networks</p>
          </div>
          <div class="bc-right">
            <span class="bc-price">R 400</span>
            <button class="btn-book" onclick="addToBooking('Introduction to AI', 400)" title="Add to booking"><i class="fa-solid fa-plus"></i></button>
          </div>
        </div>

        <div class="booking-card" data-name="Agritech Workshop" data-price="350">
          <div class="bc-icon"><i class="fa-solid fa-seedling"></i></div>
          <div class="bc-info">
            <h4>Agritech Workshop</h4>
            <p>2 Days · Beginner · Smart Farming & IoT Sensors</p>
          </div>
          <div class="bc-right">
            <span class="bc-price">R 350</span>
            <button class="btn-book" onclick="addToBooking('Agritech Workshop', 350)" title="Add to booking"><i class="fa-solid fa-plus"></i></button>
          </div>
        </div>

        <div class="booking-card" data-name="Embedded Systems + Arduino" data-price="500">
          <div class="bc-icon"><i class="fa-solid fa-microchip"></i></div>
          <div class="bc-info">
            <h4>Embedded Systems + Arduino</h4>
            <p>5 Days · Intermediate · Hardware Programming</p>
          </div>
          <div class="bc-right">
            <span class="bc-price">R 500</span>
            <button class="btn-book" onclick="addToBooking('Embedded Systems + Arduino', 500)" title="Add to booking"><i class="fa-solid fa-plus"></i></button>
          </div>
        </div>

        <div class="booking-card" data-name="3D Design with TinkerCAD" data-price="280">
          <div class="bc-icon"><i class="fa-solid fa-cube"></i></div>
          <div class="bc-info">
            <h4>3D Design with TinkerCAD</h4>
            <p>2 Days · Beginner · Design & 3D Printing</p>
          </div>
          <div class="bc-right">
            <span class="bc-price">R 280</span>
            <button class="btn-book" onclick="addToBooking('3D Design with TinkerCAD', 280)" title="Add to booking"><i class="fa-solid fa-plus"></i></button>
          </div>
        </div>

        <div class="booking-card" data-name="Cybersecurity Intro" data-price="300">
          <div class="bc-icon"><i class="fa-solid fa-shield-halved"></i></div>
          <div class="bc-info">
            <h4>Cybersecurity Intro</h4>
            <p>2 Days · Beginner · Digital Security & Risk Management</p>
          </div>
          <div class="bc-right">
            <span class="bc-price">R 300</span>
            <button class="btn-book" onclick="addToBooking('Cybersecurity Intro', 300)" title="Add to booking"><i class="fa-solid fa-plus"></i></button>
          </div>
        </div>

        <div class="booking-card bundle-card" data-name="Full Workshop Bundle" data-price="2100">
          <div class="bc-icon"><i class="fa-solid fa-layer-group"></i></div>
          <div class="bc-info">
            <h4>Full Workshop Bundle <span class="bundle-tag">Save R530</span></h4>
            <p>All 7 Workshops · Full Access · Best Value</p>
          </div>
          <div class="bc-right">
            <span class="bc-price">R 2,100</span>
            <button class="btn-book" onclick="addToBooking('Full Workshop Bundle', 2100)" title="Add to booking"><i class="fa-solid fa-plus"></i></button>
          </div>
        </div>

      </div><!-- end booking-workshops -->

      <!-- BOOKING SUMMARY -->
      <div class="booking-summary" id="bookingSummary">
        <h3><i class="fa-solid fa-clipboard-list"></i> Your Booking <span class="cart-count" id="cartCount">0</span></h3>

        <div class="booking-items" id="bookingItems">
          <div class="booking-empty">
            <i class="fa-solid fa-calendar-plus"></i>
            <p>No workshops selected yet.<br/>Click <strong>+</strong> to add one.</p>
          </div>
        </div>

        <div class="booking-total" id="bookingTotal" style="display:none">
          <div class="total-row">
            <span>Registration Total</span>
            <span class="green" id="totalAmount">R 0</span>
          </div>
          <div class="registrant-form">
            <h4>Your Details</h4>
            <input type="text" id="regName" placeholder="Full Name *" required/>
            <input type="email" id="regEmail" placeholder="Email Address *" required/>
            <input type="tel" id="regPhone" placeholder="Phone Number"/>
          </div>
          <button class="btn-primary full-btn" onclick="submitBooking()">
            <i class="fa-solid fa-check-circle"></i> Confirm Booking
          </button>
          <button class="btn-ghost full-btn" onclick="clearBooking()" style="margin-top:8px;">
            Clear Selection
          </button>
        </div>
      </div><!-- end booking-summary -->

    </div><!-- end booking-layout -->
  </div><!-- end container -->

</div><!-- end book-page -->

<?php get_footer(); ?>
