<?php
    $view_option = get_field('view_option');
    if( $view_option == 'manual' ):
        $posts = get_field('posts');
    else:
        $category = get_field('category_of_posts');
        $posts = get_blog_posts(3, $paged = 1, $category);
    endif;
?>
<section class="recommended-posts">
    <div class="container">
        <div class="sub-title"><?php echo get_field('title'); ?></div>
        <div class="columns posts-wrap <?php echo count($posts) != 3 ? "justify-content-left" : ""; ?>">
            <?php
                if( !empty($posts) ):
                    foreach ($posts as $key => $post):
                        $post_id = ($view_option == 'manual') ? $post['post']->ID : $post['id'];
                        $title = get_the_title($post_id);
            ?>
                        <div class="column">
                            <div class="header">
                                <div class="image-wrap">
                                    <a href="<?php echo get_the_permalink($post_id); ?>">
                                        <img src="<?php echo get_the_post_thumbnail_url($post_id); ?>" alt="<?php echo $title; ?>">
                                    </a>
                                </div>
                                <div class="meta">
                                    <?php
                                        $author_id = get_post_field( 'post_author', $post_id );
                                        $author_obj = get_user_by('id', $author_id);
                                    ?>
                                    <span>By <?php echo $author_obj->display_name; ?></span> |
                                    <span><?php echo get_the_date('M j, Y', $post_id); ?></span>
                                </div>
                            </div>
                            <div class="body">
                                <a href="<?php echo get_the_permalink($post_id); ?>" class="title">
                                    <?php echo $title; ?>
                                </a>
                                <div class="excerpt"><?php echo get_the_excerpt($post_id); ?></div>
                            </div>
                        </div>
            <?php
                    endforeach;
                endif;
            ?>
        </div>
    </div>
</section>