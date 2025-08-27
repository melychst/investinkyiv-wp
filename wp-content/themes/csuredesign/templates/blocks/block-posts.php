<?php
    $posts_count = get_field('posts_count');
    $posts = get_blog_posts($posts_count);
?>
<section class="posts">
    <div class="container">
        <div class="columns">
            <div class="column column-left">
                <div class="sub-title"><?php echo get_field('title'); ?></div>
                <?php if( !empty($posts) ): ?>
                    <div class="featured-post post-wrap">
                        <div class="image-wrap">
                            <?php 
                                $last_post = $posts[0];
                                if( $last_post['image'] != '' ):
                            ?>
                            <a href="<?php echo $last_post['link']; ?>"><img src="<?php echo $last_post['image']; ?>" alt="<?php echo $last_post['title']; ?>"></a>
                            <?php endif; ?>
                        </div>
                        <div class="meta">
                            <span>By <?php echo $last_post['author']; ?></span> |
                            <span><?php echo $last_post['date']; ?></span>
                        </div>
                        <div class="title">
                            <a href="<?php echo $last_post['link']; ?>"><?php echo $last_post['title']; ?></a>
                        </div>
                        <div class="btn-wrap">
                            <a href="<?php echo $last_post['link']; ?>" class="btn primary-btn">Read more</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <div class="column column-right">
                <div class="sub-title"><?php echo get_field('subtitle'); ?>
                    <?php
                        $all_posts = get_field('all_posts_link');
                    ?>
                    <a href="<?php echo  $all_posts['url']; ?>" class="view-all">View All</a>
                </div>
                <div class="posts-wrap">
                    <?php for($i = 1; $i < count($posts); $i++ ): ?>
                    <div class="posts-list">
                        <div class="post-item">
                            <div class="title">
                                <a href="<?php echo $posts[$i]['link']; ?>"><?php echo $posts[$i]['title']; ?></a>
                            </div>                            
                            <div class="meta">
                                <span>By <?php echo $posts[$i]['author']; ?></span> |
                                <span><?php echo $posts[$i]['date']; ?></span>
                            </div>

                        </div>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
    </div>
</section>