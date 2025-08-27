<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<div class="container">
		<?php
			$title = get_the_title();
		?>
		<h1 class="title"><?php echo $title; ?></h1>
		<div class="meta">
			<span class="date">Posted on <?php echo get_the_date('F j, Y');?></span>
			<span class="time"><?php echo get_field('time_to_read'); ?></span>
		</div>
		<?php
			$thumbnail = get_the_post_thumbnail_url();
			if( $thumbnail ):
		?>
				<div class="post-hero">
					<div class="image-wrap">
						<img src="<?php echo $thumbnail; ?>" alt="<?php echo $title; ?>">
					</div>
				</div>
		<?php
			endif;
		?>

		<?php the_content(); ?>
		
		<!-- <div class="entry-content"> -->
		<!-- </div>.entry-content -->
	</div>
</article><!-- #post-<?php the_ID(); ?> -->
