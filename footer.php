<!-- FOOTER -->
<footer class="footer">
  <div class="container">
    <div class="footer-top">
      <div class="footer-brand">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="nav-logo">
          <span class="logo-the">The</span>
          <span class="logo-makers">Makers</span>
          <span class="logo-club">Club</span>
        </a>
        <p>Innovate. Create. Impact.<br/>KwaZulu-Natal, South Africa · Est. 2025</p>
      </div>
      <div class="footer-links">
        <h5>Navigate</h5>
        <a href="<?php echo esc_url(home_url('/#about')); ?>">About</a>
        <a href="<?php echo esc_url(home_url('/#workshops')); ?>">Workshops</a>
        <a href="<?php echo esc_url(home_url('/#projects')); ?>">Projects</a>
        <a href="<?php echo esc_url(home_url('/#shop')); ?>">Shop</a>
        <a href="<?php echo esc_url(home_url('/#contact')); ?>">Contact</a>
      </div>
      <div class="footer-links">
        <h5>Projects</h5>
        <a href="<?php echo esc_url(home_url('/#projects')); ?>">SoilSenzu</a>
        <a href="<?php echo esc_url(home_url('/#projects')); ?>">MineSphere</a>
        <a href="<?php echo esc_url(home_url('/#projects')); ?>">AquaMagna</a>
      </div>
      <div class="footer-links">
        <h5>Contact</h5>
        <a href="tel:+27681141745">+27 68 114 1745</a>
        <a href="mailto:themakersclubpr@outlook.com">themakersclubpr@outlook.com</a>
        <a href="https://www.themakersclub.co.za" target="_blank" rel="noopener">www.themakersclub.co.za</a>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; <?php echo date('Y'); ?> The Makers Club. All rights reserved.</p>
      <p>Built with ❤️ in KwaZulu-Natal</p>
    </div>
  </div>
</footer>

<!-- BACK TO TOP -->
<button class="back-to-top" id="backToTop" aria-label="Back to top" onclick="window.scrollTo({top:0,behavior:'smooth'})">
  <i class="fa-solid fa-arrow-up"></i>
</button>

<?php wp_footer(); ?>
</body>
</html>
