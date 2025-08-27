<section class="home-hero">
    <div class="container">
        <div class="columns">
            <div class="column column-content">
                <h1><?php echo get_field('title'); ?></h1>
                <div class="description"><?php echo get_field('description'); ?></div>
                <?php 
                    $btn_title = get_field('btn_title');
                    if($btn_title != ''): 
                ?>
                <?php endif; ?>
                <div class="btn-wrap">
                    <a href="<?php echo get_field('btn_link'); ?>" class="btn primary-btn"><?php echo $btn_title; ?></a>
                </div>
            </div>           
            <div class="column column-image">
                <?php
                    $img = get_field('image');
                    if( $img ):
                ?> 
                    <div class="image-wrap image-wrap-bg">
                        <img src="<?php echo $img['url']; ?>" alt="<?php echo $img['alt']; ?>">
                    </div>
                <?php
                    endif;
                ?>    
            </div>
        </div>
    </div>
</section>