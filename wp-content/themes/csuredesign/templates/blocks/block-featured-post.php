<?php
    $posts = get_blog_posts(1);
    $featured_post = get_field('featured_post');
    if( $featured_post ):
        $image_url = get_the_post_thumbnail_url($featured_post->ID);
?>
    <section class="featured-post">
        <div class="container bg-line">
            <div class="columns">
                <div class="column column-left">
                    <h1 class="title"><?php echo $featured_post->post_title; ?></h1>
                    <span class="label">Featured Post</span>
                    <div class="meta">
                        By <span><?php echo get_the_author($featured_post->ID); ?></span> | <?php echo get_the_date('M j, Y', $featured_post->ID) ?>
                    </div>
                    <div class="excerpt"><?php echo get_the_excerpt($featured_post->ID); ?></div>
                    <div class="btn-wrap">
                        <a href="<?php echo get_the_permalink($featured_post->ID); ?>" class="btn primary-btn">Read the Full Article</a>
                    </div>
                </div>
                <div class="column column-right">
                    <?php if( $image_url ): ?>
                        <div class="image-wrap">
                            <img src="<?php echo $image_url; ?>" alt="<?php echo $featured_post->post_title; ?>">
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
<?php
    endif;
?>