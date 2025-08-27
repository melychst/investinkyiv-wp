<?php
    $left_column = get_field('left_column');
    $right_column = get_field('right_column');
?>
<section class="content-columns">
    <div class="container bg-line">
        <div class="columns">
            <div class="column column-left">
                <div class="sub-title"><?php echo $left_column['subtitle']; ?></div>
                <div class="title"><?php echo $left_column['title']; ?></div>
                <div class="content"><?php echo $left_column['content']; ?></div>
                <?php if( !empty($left_column['link_url']) ): ?>
                    <div class="read-more-link">
                        <a href="<?php echo $left_column['link_url']['url']; ?>"><?php echo  $left_column['link_title'] ?></a>
                    </div>
                <?php endif; ?>
            </div>
            <div class="column column-left">
            <div class="sub-title"><?php echo $right_column['subtitle']; ?></div>
                <div class="title"><?php echo $right_column['title']; ?></div>
                <div class="content"><?php echo $right_column['content']; ?></div>
                <?php if( !empty($right_column['link_url']) ): ?>
                    <div class="read-more-link">
                        <a href="<?php echo $right_column['link_url']['url']; ?>"><?php echo  $right_column['link_title'] ?></a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>