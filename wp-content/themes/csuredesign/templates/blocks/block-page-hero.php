<section class="page-hero">
    <div class="container bg-line">
        <div class="hero-wrap">
            <h1><?php echo get_field('title'); ?></h1>
            <?php
                $subtitle = get_field('subtitle');
                if( $subtitle != '' ):
            ?>
                    <h2><?php echo $subtitle; ?></h2>
            <?php
                endif;

                $description = get_field('description');
                if( $description != '' ):
            ?>
                    <div class="description"><?php echo get_field('description'); ?></div>
            <?php
                endif;

                $btn_title = get_field('button_title');
                $btn_link = get_field('button_link');
                if( ($btn_title != '') && !empty($btn_link) ):
            ?>
                    <div class="btn-wrap">
                        <a href="<?php echo $btn_link['url']; ?>" class="btn primary-btn"><?php echo $btn_title; ?></a>
                    </div>
            <?php
                endif;
            ?>
        </div>
    </div>
</section>