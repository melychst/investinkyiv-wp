<section class="site-map-columns">
    <div class="container">
        <div class="columns">
            <?php
                $columns = array('left_column', 'right_column');
                foreach( $columns as $column_name ):
                    $column_content = get_field($column_name);
                    $type_of_content = $column_content['type_of_content'];
            ?>
                <div class="column">
                    <?php 
                        if( !empty($type_of_content) ):
                            foreach( $type_of_content as $content_type ):
                    ?>
                                <div class="content-type-wrap">
                                    <div class="title"><?php echo $content_type['title']; ?></div>
                                    <?php
                                        switch( $content_type['content'] ):
                                            case 'pages':
                                                $list_of_pages = $content_type['list_of_pages'];
                                                foreach( $list_of_pages as $item ):
                                                $post_id = $item['page'];     
                                    ?>
                                                    <div class="list-item">
                                                        <a href="<?php echo get_the_permalink($post_id); ?>">
                                                            <?php echo get_the_title($post_id); ?>
                                                        </a>
                                                    </div>
                                    <?php
                                                endforeach;
                                            break;
                                            case 'blog':
                                                $list_of_categories = $content_type['list_of_categories'];
                                                if( !empty($list_of_categories) ):                                        
                                                    foreach( $list_of_categories as $category ):
                                                        echo '<div class="sub-title">'. $category['category']->name .'</div>';
                                                            $posts = get_posts_by_post_category($category['category']->term_id);
                                                            foreach( $posts as $item ):
                                    ?>
                                                                <div class="list-item">
                                                                    <a href="<?php echo $item['link']; ?>">
                                                                        <?php echo $item['title']; ?>
                                                                    </a>
                                                                </div>
                                    <?php
                                                            endforeach;
                                                    endforeach;
                                                endif;
                                            break;
                                            default:
                                                $posts = get_posts_by_post_type($content_type['content']);
                                                foreach( $posts as $i => $item ): 
                                    ?>
                                                    <div class="list-item">
                                                        <a href="<?php echo $item['link']; ?>">
                                                            <?php echo $item['title']; ?>
                                                        </a>
                                                    </div>
                                    <?php
                                                endforeach;
                                                break;
                                        endswitch;
                                    ?>                      
                                </div>




                    <?php
                            endforeach;
                        endif;
                    ?>
                    <div class="sub-title"><?php echo $left_column['subtitle']; ?></div>
                    <div class="title"><?php echo $left_column['title']; ?></div>
                    <div class="content"><?php echo $left_column['content']; ?></div>
                    <?php if( !empty($left_column['link_url']) ): ?>
                        <div class="read-more-link">
                            <a href="<?php echo $left_column['link_url']['url']; ?>"><?php echo  $left_column['link_title'] ?></a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php
                endforeach;
            ?>
        </div>
    </div>
</section>