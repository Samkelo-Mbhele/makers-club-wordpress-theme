<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php $img = get_template_directory_uri() . '/images/'; ?>

<nav class="navbar" id="navbar">
  <div class="nav-inner">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="nav-logo-wrap">
      <?php if (has_custom_logo()) : ?>
        <?php the_custom_logo(); ?>
      <?php else : ?>
        <img src="<?php echo esc_url($img . 'logo-flag.jpg'); ?>" alt="The Makers Club" class="theme-logo logo-flag"/>
        <img src="<?php echo esc_url($img . 'logo-mono.jpg'); ?>" alt="The Makers Club" class="theme-logo logo-mono"/>
      <?php endif; ?>
    </a>
    <ul class="nav-links" id="navLinks">
      <li><a href="<?php echo esc_url(home_url('/#about')); ?>">About</a></li>
      <li><a href="<?php echo esc_url(home_url('/#workshops')); ?>">Workshops</a></li>
      <li><a href="<?php echo esc_url(home_url('/#projects')); ?>">Projects</a></li>
      <li><a href="<?php echo esc_url(home_url('/#gallery')); ?>">Gallery</a></li>
      <li><a href="<?php echo esc_url(home_url('/#partners')); ?>">Partners</a></li>
      <li><a href="<?php echo esc_url(home_url('/#contact')); ?>">Contact</a></li>
      <li><a href="<?php echo esc_url(home_url('/book')); ?>" class="nav-cta">Book Now</a></li>
    </ul>
    <button class="hamburger" id="hamburger" aria-label="Toggle Menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>
