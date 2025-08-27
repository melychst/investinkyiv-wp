<section class="duble-columns">
    <div class="container">
        <div class="columns">
            <?php
                $columns_layout = get_field('columns_layout');
                $columns = explode("_", $columns_layout );
                $column_image = get_field('column_image');
                $column_content = get_field('column_content');
                foreach( $columns  as $key => $column ):
                    switch( $column ):
                        case 'image':
                ?>
                            <div class="column column-left column-image">
                                <?php if( $column_image['image'] ): ?>
                                    <div class="image-wrap image-wrap-bg">
                                        <img src="<?php echo $column_image['image']['url']; ?>" alt="<?php echo $column_image['image']['alt']; ?>">
                                    </div>
                                <?php endif; ?>
                            </div>                
                <?php
                            break;
                        case 'content':
                ?>
                            <div class="coumn column-right column-content">
                                <?php if ($column_content['subtitle'] != ''): ?>
                                    <h3 class="section-name"><?php echo $column_content['subtitle']; ?></h3>
                                <?php endif; ?>
                                <?php if ($column_content['title'] != ''): ?>
                                    <?php $post_type = get_post_type(); ?>
                                    <?php if ( $post_type == 'services' || $post_type == 'case-studies' ): ?>
                                        <h1 class="section-title"><?php echo $column_content['title']; ?></h1>
                                    <?php else: ?>
                                        <h2 class="section-title"><?php echo $column_content['title']; ?></h2>
                                    <?php endif; ?>
                                <?php endif; ?>
                                <div class="content"><?php echo $column_content['content']; ?></div>
                                <?php 
                                    if( !empty($column_content['list'] ) ):
                                ?>
                                    <div class="list-icons">
                                        <?php foreach( $column_content['list'] as $key => $item): ?>
                                            <div class="icon-item">
                                                <div class="icon-wrap">
                                                    <?php if( $item['icon'] ): ?>
                                                        <img src="<?php echo $item['icon']['url']; ?>" alt="<?php echo $item['title']; ?>">
                                                    <?php endif; ?>
                                                </div>
                                                <div class="name"><?php echo $item['title']; ?></div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                                <?php if( ($column_content['button_title'] != '') && ($column_content['button_link'] != '') ): ?>
                                    <div class="btn-wrap">
                                        <a href="<?php echo $column_content['button_link']['url']; ?>" class="btn primary-btn"><?php echo $column_content['button_title']; ?></a>
                                    </div>
                                <?php endif; ?>
                            </div>            
            <?php
                            break;
                        default:
                            break;
                    endswitch;
                endforeach;
            ?>
        </div>
    </div>
</section>