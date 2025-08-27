<?php get_header(); ?>
  <main id="main" class="site-main">
    <?php if( have_posts() ):
      while( have_posts() ):
        the_post();
        get_template_part( 'templates/pages/content', 'custom');
      endwhile; ?>
    <?php endif; ?>
  </main><!-- .site-main -->
<?php get_footer(); ?>
