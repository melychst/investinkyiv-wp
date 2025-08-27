<?php get_header(); ?>
  <main id="main" class="site-main">
    <?php if( have_posts() ):
        $columns = array('image', 'content');
        while( have_posts() ):
            the_post();
            $post_id = get_the_ID();  
            // $post = get_post(123); // ID поста
            $blocks = parse_blocks($post->post_content);
            foreach ($blocks as $block) {
                if ($block['blockName'] === 'acf/duble-columns') {
                    $section_name = $block['attrs']['data']['column_content_subtitle'];
                }
            }
    ?>
        <section class="duble-columns">
            <div class="container">
                <div class="columns">
                    <?php
                        foreach( $columns  as $key => $column ):
                            switch( $column ):
                                case 'image':
                        ?>
                                    <div class="column column-left column-image">
                                        <?php if( has_post_thumbnail() ): ?>
                                            <div class="image-wrap image-wrap-bg">
                                                <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php echo $column_image['image']['alt']; ?>">
                                            </div>
                                        <?php endif; ?>
                                    </div>                
                        <?php
                                    break;
                                case 'content':
                        ?>
                                    <div class="coumn column-right column-content">
                                        <?php if ($section_name != ''): ?>
                                            <h3 class="section-name"><?php echo $section_name; ?></h3>
                                        <?php endif; ?>
                                        <h2 class="section-title"><?php the_title() ?></h2>
                                        <div class="content"><?php echo get_field('custom_post_description'); ?></div>
                                        <div class="btn-wrap">
                                            <a href="<?php echo get_the_permalink(); ?>" class="btn primary-btn">Learn more</a>
                                        </div>
                                    </div>            
                    <?php
                                    break;
                                default:
                                    break;
                            endswitch;
                        endforeach;
                        $columns = array_reverse($columns);
                    ?>
                </div>
            </div>
        </section>
    <?php
            endwhile;
        endif; 
    ?>
  </main><!-- .site-main -->
<?php get_footer(); ?>
