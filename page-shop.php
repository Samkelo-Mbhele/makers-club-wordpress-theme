<?php
/**
 * Template Name: Shop Page
 * The Makers Club - Physical Products Shop
 */
get_header(); ?>

<div class="shop-page">

  <!-- SHOP HERO -->
  <div class="shop-hero">
    <div class="hero-bg-grid"></div>
    <div class="container">
      <div class="section-label">Official Store</div>
      <h1>The Makers Club <span class="green">Shop</span></h1>
      <p>Get your hands on official merch, Arduino kits, and maker tools. Everything you need to build, create, and represent.</p>
      <a href="<?php echo esc_url(home_url('/cart')); ?>" class="cart-float-btn" id="cartFloatBtn">
        <i class="fa-solid fa-cart-shopping"></i>
        <span class="cart-float-count" id="cartFloatCount">0</span>
        View Cart
      </a>
    </div>
  </div>

  <!-- FILTER TABS -->
  <div class="shop-filters">
    <div class="container">
      <button class="filter-btn active" onclick="filterProducts('all', this)">All Products</button>
      <button class="filter-btn" onclick="filterProducts('merch', this)">Merch</button>
      <button class="filter-btn" onclick="filterProducts('kits', this)">Arduino Kits</button>
      <button class="filter-btn" onclick="filterProducts('tools', this)">Tools</button>
    </div>
  </div>

  <!-- PRODUCTS GRID -->
  <div class="container">
    <div class="products-grid" id="productsGrid">

      <!-- MERCH -->
      <div class="product-card" data-category="merch">
        <div class="product-img-wrap">
          <div class="product-img" style="background: linear-gradient(135deg, #1a1a1a 0%, #0a2a1a 100%);">
            <i class="fa-solid fa-shirt product-icon"></i>
          </div>
          <span class="product-badge">Merch</span>
        </div>
        <div class="product-info">
          <h4>Makers Club Hoodie</h4>
          <p>Premium black hoodie with embroidered Makers Club logo. Unisex fit, available in S–XXL.</p>
          <div class="product-meta">
            <div class="product-rating">
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <span>(12)</span>
            </div>
            <span class="product-stock in-stock">In Stock</span>
          </div>
          <div class="product-footer">
            <span class="product-price">R 450</span>
            <button class="btn-cart" onclick="addToCart('Makers Club Hoodie', 450, 'merch')">
              <i class="fa-solid fa-plus"></i> Add to Cart
            </button>
          </div>
        </div>
      </div>

      <div class="product-card" data-category="merch">
        <div class="product-img-wrap">
          <div class="product-img" style="background: linear-gradient(135deg, #0a2a1a 0%, #0a0a0a 100%);">
            <i class="fa-solid fa-hat-cowboy product-icon"></i>
          </div>
          <span class="product-badge">Merch</span>
        </div>
        <div class="product-info">
          <h4>Makers Club Cap</h4>
          <p>Structured snapback cap with green embroidered logo. One size fits most.</p>
          <div class="product-meta">
            <div class="product-rating">
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
              <i class="fa-regular fa-star"></i>
              <span>(8)</span>
            </div>
            <span class="product-stock in-stock">In Stock</span>
          </div>
          <div class="product-footer">
            <span class="product-price">R 220</span>
            <button class="btn-cart" onclick="addToCart('Makers Club Cap', 220, 'merch')">
              <i class="fa-solid fa-plus"></i> Add to Cart
            </button>
          </div>
        </div>
      </div>

      <div class="product-card" data-category="merch">
        <div class="product-img-wrap">
          <div class="product-img" style="background: linear-gradient(135deg, #1a1a1a 0%, #1a2a00 100%);">
            <i class="fa-solid fa-mug-hot product-icon"></i>
          </div>
          <span class="product-badge">Merch</span>
        </div>
        <div class="product-info">
          <h4>Innovation Mug</h4>
          <p>Ceramic mug printed with "Innovate. Create. Impact." — perfect for the maker lifestyle.</p>
          <div class="product-meta">
            <div class="product-rating">
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <span>(20)</span>
            </div>
            <span class="product-stock in-stock">In Stock</span>
          </div>
          <div class="product-footer">
            <span class="product-price">R 180</span>
            <button class="btn-cart" onclick="addToCart('Innovation Mug', 180, 'merch')">
              <i class="fa-solid fa-plus"></i> Add to Cart
            </button>
          </div>
        </div>
      </div>

      <!-- KITS -->
      <div class="product-card" data-category="kits">
        <div class="product-img-wrap">
          <div class="product-img" style="background: linear-gradient(135deg, #0a1a2a 0%, #0a2a1a 100%);">
            <i class="fa-solid fa-microchip product-icon"></i>
          </div>
          <span class="product-badge kit-badge">Kit</span>
          <span class="product-hot">🔥 Best Seller</span>
        </div>
        <div class="product-info">
          <h4>Arduino Starter Kit</h4>
          <p>Everything a beginner needs — Arduino Uno, breadboard, LEDs, resistors, sensors, and a full project guide.</p>
          <div class="product-meta">
            <div class="product-rating">
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <span>(34)</span>
            </div>
            <span class="product-stock in-stock">In Stock</span>
          </div>
          <div class="product-footer">
            <span class="product-price">R 750</span>
            <button class="btn-cart" onclick="addToCart('Arduino Starter Kit', 750, 'kits')">
              <i class="fa-solid fa-plus"></i> Add to Cart
            </button>
          </div>
        </div>
      </div>

      <div class="product-card" data-category="kits">
        <div class="product-img-wrap">
          <div class="product-img" style="background: linear-gradient(135deg, #1a0a2a 0%, #0a1a2a 100%);">
            <i class="fa-solid fa-wifi product-icon"></i>
          </div>
          <span class="product-badge kit-badge">Kit</span>
        </div>
        <div class="product-info">
          <h4>IoT Sensor Kit</h4>
          <p>ESP32 board, temperature, humidity, soil moisture, and motion sensors bundled for IoT projects.</p>
          <div class="product-meta">
            <div class="product-rating">
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
              <i class="fa-regular fa-star"></i>
              <span>(18)</span>
            </div>
            <span class="product-stock in-stock">In Stock</span>
          </div>
          <div class="product-footer">
            <span class="product-price">R 620</span>
            <button class="btn-cart" onclick="addToCart('IoT Sensor Kit', 620, 'kits')">
              <i class="fa-solid fa-plus"></i> Add to Cart
            </button>
          </div>
        </div>
      </div>

      <div class="product-card" data-category="kits">
        <div class="product-img-wrap">
          <div class="product-img" style="background: linear-gradient(135deg, #2a1a0a 0%, #1a2a0a 100%);">
            <i class="fa-solid fa-cube product-icon"></i>
          </div>
          <span class="product-badge kit-badge">Kit</span>
          <span class="product-hot">New</span>
        </div>
        <div class="product-info">
          <h4>3D Design Bundle</h4>
          <p>TinkerCAD project workbook + 3D printed sample components + design reference cards.</p>
          <div class="product-meta">
            <div class="product-rating">
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <span>(7)</span>
            </div>
            <span class="product-stock in-stock">In Stock</span>
          </div>
          <div class="product-footer">
            <span class="product-price">R 380</span>
            <button class="btn-cart" onclick="addToCart('3D Design Bundle', 380, 'kits')">
              <i class="fa-solid fa-plus"></i> Add to Cart
            </button>
          </div>
        </div>
      </div>

      <!-- TOOLS -->
      <div class="product-card" data-category="tools">
        <div class="product-img-wrap">
          <div class="product-img" style="background: linear-gradient(135deg, #1a1a0a 0%, #0a1a1a 100%);">
            <i class="fa-solid fa-screwdriver-wrench product-icon"></i>
          </div>
          <span class="product-badge tools-badge">Tools</span>
        </div>
        <div class="product-info">
          <h4>Maker's Toolkit</h4>
          <p>Precision screwdriver set, wire stripper, breadboard jumpers, and component organiser case.</p>
          <div class="product-meta">
            <div class="product-rating">
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
              <i class="fa-regular fa-star"></i>
              <span>(11)</span>
            </div>
            <span class="product-stock in-stock">In Stock</span>
          </div>
          <div class="product-footer">
            <span class="product-price">R 290</span>
            <button class="btn-cart" onclick="addToCart('Maker\'s Toolkit', 290, 'tools')">
              <i class="fa-solid fa-plus"></i> Add to Cart
            </button>
          </div>
        </div>
      </div>

      <div class="product-card" data-category="tools">
        <div class="product-img-wrap">
          <div class="product-img" style="background: linear-gradient(135deg, #0a1a1a 0%, #1a0a1a 100%);">
            <i class="fa-solid fa-bolt product-icon"></i>
          </div>
          <span class="product-badge tools-badge">Tools</span>
        </div>
        <div class="product-info">
          <h4>Soldering Station Kit</h4>
          <p>Temperature-controlled soldering iron, solder wire, flux, sponge stand — great for electronics work.</p>
          <div class="product-meta">
            <div class="product-rating">
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <span>(9)</span>
            </div>
            <span class="product-stock low-stock">Low Stock</span>
          </div>
          <div class="product-footer">
            <span class="product-price">R 520</span>
            <button class="btn-cart" onclick="addToCart('Soldering Station Kit', 520, 'tools')">
              <i class="fa-solid fa-plus"></i> Add to Cart
            </button>
          </div>
        </div>
      </div>

    </div><!-- end products-grid -->
  </div><!-- end container -->
</div><!-- end shop-page -->

<?php get_footer(); ?>
