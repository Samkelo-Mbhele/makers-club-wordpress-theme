<?php
/**
 * Makers Club Theme - index.php
 * Fallback template — WordPress requires this file to exist.
 * The homepage is handled by front-page.php
 */
get_header(); ?>

<main class="container" style="padding: 140px 24px 80px; min-height: 60vh;">
  <?php if (have_posts()) : ?>
    <?php while (have_posts()) : the_post(); ?>
      <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
        <h1><?php the_title(); ?></h1>
        <div><?php the_content(); ?></div>
      </article>
    <?php endwhile; ?>
  <?php else : ?>
    <p style="color: var(--light);">No content found.</p>
  <?php endif; ?>
</main>

<?php get_footer(); ?>
