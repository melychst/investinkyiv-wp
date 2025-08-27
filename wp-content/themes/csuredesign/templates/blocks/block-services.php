<section class="services">
    <?php
        $bg_image = get_field('background_image');
        if( $bg_image ):
    ?>
            <div class="img-wrap-bg">
                <img src="<?php echo $bg_image['url']; ?>" alt="<?php echo $bg_image['alt']; ?>">
            </div>
    <?php
        endif;
    ?>
    <div class="container">
        <h3 class="section-name"><?php echo get_field('subtitle'); ?></h3>
        <div class="section-content">
            <h2 class="section-title"><?php echo get_field('title'); ?></h2>
            <div class="content-wrap grid-wrap">
                <?php
                    $services = get_field('services');
                    if( $services ):
                        foreach( $services as $key => $service ):
                            if( $service['service'] ):
                                $link = get_the_permalink($service['service']->ID);
                ?>
                                <div class="item">
                                    <?php
                                        if( $service['icon'] ):
                                    ?>
                                            <div class="img-wrap">
                                                <img src="<?php echo $service['icon']['url']; ?>" alt="<?php echo $service['service']->post_title; ?>" class="item-logo">
                                            </div>
                                    <?php
                                        endif;
                                    ?>
                                    <div class="content">
                                        <div class="name"><?php echo $service['service']->post_title; ?></div>
                                        <div class="description"><?php echo $service['service']->post_excerpt; ?></div>
                                        <div class="btn-wrap">
                                            <a href="<?php echo $link; ?>" class="btn primary-btn">Read more</a>
                                        </div>
                                    </div>
                                </div>
                <?php
                            endif;
                        endforeach;
                    endif;
                ?>
            </div>
        </div>
    </div>
</section>
