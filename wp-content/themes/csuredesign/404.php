<?php get_header(); ?>
    <main id="main" class="site-main">
        <section class="page-404">
            <div class="container">
                <h1>404</h1>
                <div class="description"><?php echo get_field('description_404', 'option'); ?></div>
                <?php
                    $btn_title = get_field('btn_title_404', 'option'); 
                    $btn_link = get_field('btn_link_404', 'option'); 
                    if( $btn_title != '' && !empty($btn_link) ):
                ?>
                        <div class="btn-wrap">
                            <a href="<?php echo $btn_link['url']; ?>" class="btn primary-btn"><?php echo $btn_title; ?></a>
                        </div>
                <?php
                    endif;
                ?>
            </div>
        </section>
    </main><!-- .site-main -->
<?php get_footer(); ?>
