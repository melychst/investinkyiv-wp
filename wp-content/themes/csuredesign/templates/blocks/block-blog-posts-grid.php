<?php
    $paged = get_query_var('paged') ? get_query_var('paged') : 1;
    $count_posts = get_field('posts_per_page');
?>
<section class="posts-grid">
    <div class="container">
        <h2 class="section-title"><?php echo get_field('title'); ?></h2>
        <div class="posts-wrap">
            <?php
                $posts = get_blog_posts($count_posts, $paged);
                if( !empty($posts) ):
                    for( $i = 0; $i < count($posts); $i++ ):
            ?>
                        <div class="post-item">
                            <div class="columns">
                                <div class="column column-left">
                                    <div class="image-wrap">
                                        <a href="<?php echo $posts[$i]['link']; ?>">
                                            <img src="<?php echo $posts[$i]['image']; ?>" alt="<?php echo $posts[$i]['title']; ?>">
                                        </a>
                                    </div>
                                </div>
                                <div class="column column-right">
                               <?php 
                                    $categories = get_the_category($posts[$i]['id']);
                                    if ( ! empty( $categories ) ):
                                ?>
                                        <div class="label"><?php echo $categories[0]->cat_name; ?></div>
                                <?php
                                    endif;
                                ?>
                                    <a href="<?php echo $posts[$i]['link']; ?>" class="post-title"><?php echo $posts[$i]['title']; ?></a>
                                    <div class="except"><?php echo get_field('excerpt', $posts[$i]['id']); ?></div>
                                </div>
                            </div>
                        </div>
            <?php
                    endfor;
                endif;
            ?>
        </div>
        <?php 
            $posts_count = wp_count_posts('post');
            $count_pages = ceil($posts_count->publish / $count_posts);
            $current_url = get_permalink();
        ?>
        <div class="pagination">
            <span class="page-item first-page">
                <a href="<?php echo $current_url; ?>"><<</a>
            </span>
            <?php
                for( $i = 1; $i < ($count_pages + 1); $i++):
            ?>
                    <span class="page-item <?php echo $i == $paged ? 'active' : ''; ?>">
                        <a href="<?php echo $current_url .'page/'. $i; ?>"><?php echo $i; ?></a>
                    </span>
            <?php
                endfor;
            ?>
            <span class="page-item last-page">
               <a href="<?php echo $current_url .'page/'. $count_pages; ?>">>></a>
            </span>
        </div>
    </div>
</section>