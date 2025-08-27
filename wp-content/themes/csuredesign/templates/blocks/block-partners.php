<section class="partners">
    <div class="container">
        <h2 class="section-title"><?php echo get_field('title'); ?></h2>
        <div id="partners-slider" class="owl-carousel">
            <?php
                $logos = get_field('logos');
                if( !empty($logos) ):
                    foreach ($logos as $key => $logo):
                        if( $logo['logo'] ):
            ?>
                    <div class="partner-item">
                        <div class="image-wrap">
                            <img src="<?php echo $logo['logo']['url']; ?>" alt="<?php echo $logo['logo']['alt']; ?>">
                        </div>
                    </div>            
            <?php
                        endif;
                    endforeach;
                endif;
            ?>
        </div>
    </div>
</section>