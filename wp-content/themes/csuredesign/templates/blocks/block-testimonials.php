<section class="testimonials">
    <div class="container">
        <h3 class="section-name"><?php echo get_field('subtitle'); ?></h3>
        <h2 class="section-title"><?php echo get_field('title'); ?></h2>
        <div class="content"><?php echo get_field('content'); ?></div>
        <div id="testimonials-slider">
            <?php echo do_shortcode("[trustindex no-registration=google]"); ?>
        </div>            
    </div>
</section>