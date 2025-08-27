<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Francois+One&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Lato:wght@100;300;400;700;900&display=swap" rel="stylesheet">
	<link rel="profile" href="https://gmpg.org/xfn/11" />
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
	<header>
		<div class="top-mobile-row">
			<div class="container">
				<div class="columns">
					<div class="column column-left">
						<?php
							$phone = get_field('phone_number', 'option');
							if( $phone ):
						?>
							<div class="btn-wrap phone-link">
								<a href="tel:<?php echo $phone; ?>">Sales: <?php echo $phone; ?></a>
							</div>
						<?php
							endif;
						?>
					</div>
					<div class="column column-right">
						<?php
							$btn_title = get_field('button_title', 'option');
							$btn_link = get_field('button_link', 'option');
							if( $btn_title && $btn_link  ):
						?>
								<a href="<?php echo $btn_link['url']; ?>"><?php echo $btn_title; ?></a>
						<?php
							endif;
						?>						
					</div>
				</div>				
			</div>
		</div>
		<div class="container">
			<div class="header-wrap">
				<div class="columns">
					<div class="column column-left">
						<a href="<?php echo HOME_URL; ?>">
							<?php
								$logo = get_field('logo_header', 'option');
								if( $logo ):
							?>
									<div class="img-wrap">
										<img src="<?php echo $logo['url']; ?>" alt="<?php echo bloginfo(); ?>">
									</div>
							<?php
								endif;
							?>
						</a>
					</div>
					<div class="column column-center">
						<div class="navigation">
							<ul class="main-navigation">
							<?php
								$navigation =  get_main_navigation_menu( 'primary');
								$page_id = get_the_ID();
								$current_page_url = get_the_permalink($page_id);
								$current_child_menu = '';
								// echo $page_id;
								// print_r($navigation);
								if( !empty($navigation) ):
									foreach($navigation as $key => $item):
										$object_id = $item['object_id'];
										$nav_page_url = $item['url'];
										$current_menu = set_current_menu_item($page_id, $object_id, $current_page_url, $nav_page_url);
										if( !empty( $item['children']) ):
											$current_child_menu = set_current_child_menu_item( $page_id, $item['children'] ); 
										endif;
							?>
										<li class="parent-nav <?php echo !empty( $item['children'] ) ? "has-child " : "";  ?><?php echo $current_menu; ?><?php echo $current_child_menu; ?>">
											<a href="<?php echo $item['url']; ?>"><?php echo $item['title']; ?></a>
											<?php if( !empty( $item['children']) ): ?>
												
												<div class="sub-navigation">
													<div class="sub-columns">
														<div class="column column-navigation">
															<?php 
																foreach( $item['children'] as $key_child => $child ): 
																	$child_object_id = $child['object_id'];
																	$current_child_menu = set_current_menu_item($page_id, $child_object_id); 
															?>
																<div class="item <?php echo $current_child_menu; ?>">
																	<div class="name">
																		<a href="<?php echo $child['url']; ?>"><?php echo $child['title']; ?></a>
																	</div>
																	<div class="description"><?php echo $child['excerpt']; ?></div>
																</div>																	
															<?php
																$current_child_menu = '';
																endforeach; 
															?>
														</div>
														<div class="column column-content">
															<div class="sub-columns">
																<?php
																	$nav_content = get_field('mega_navigation_content', 'option');
																	if( $nav_content ):
																?>
																		<div class="columns">
																			<div class="column column-left">
																				<div class="image-wrap">
																					<?php if( isset($nav_content['image']) ): ?>
																						<img src="<?php echo $nav_content['image']['url']; ?>" alt="<?php echo $nav_content['image']['alt']; ?>">
																					<?php endif; ?>
																				</div>																				
																			</div>
																			<div class="column column-right">
																				<div class="content">
																					<p><?php echo $nav_content['description']; ?></p>
																					<div class="read-more">
																						<a href="<?php echo $nav_content['link_url']; ?>"><?php echo $nav_content['link_title']; ?></a>
																					</div>
																				</div>																			
																			</div>																				
																		</div>
																<?php
																	endif;
																?>
															</div>
														</div>
													</div>
												</div>  
											<?php endif; ?>
										</li>
							<?php
									endforeach;
								endif;
							?>
							</ul>
						</div> 
					</div>
					<div class="column column-right">
						<?php
							$btn_title = get_field('button_title', 'option');
							$btn_link = get_field('button_link', 'option');
							if( $btn_title && $btn_link  ):
						?>
							<div class="btn-wrap">
								<a href="<?php echo $btn_link['url']; ?>" class="btn primary-btn"><?php echo $btn_title; ?></a>
							</div>
						<?php
							endif;
						?>
						<?php
							$phone = get_field('phone_number', 'option');
							if( $phone ):
						?>
							<div class="btn-wrap phone-link">
								<a href="tel:<?php echo $phone; ?>">Sales: <?php echo $phone; ?></a>
							</div>
						<?php
							endif;
						?>
						<div class="burger-navigation">
							<span></span>
						</div>
					</div>
				</div>
			</div>            
		</div>
		<div class="mobile-navigation">
			<div class="container">
				<ul class="main-navigation-wrap">
					<?php
						$navigation =  get_main_navigation_menu( 'primary');
						if( !empty($navigation) ):
							foreach($navigation as $key => $item):
					?>
								<li class="parent-nav <?php echo !empty( $item['children'] ) ? "has-child" : "";  ?>">
									<a href="<?php echo $item['url']; ?>"><?php echo $item['title']; ?></a>
									<span></span>
									<?php if( !empty( $item['children']) ): ?>
										<div class="sub-navigation">
											<div class="sub-columns">
												<div class="column column-navigation">
													<?php foreach( $item['children'] as $key_child => $child ): ?>
														<div class="item">
															<div class="name">
																<a href="<?php echo $child['url']; ?>"><?php echo $child['title']; ?></a>
															</div>
														</div>																	
													<?php endforeach; ?>
												</div>
											</div>
										</div>  
									<?php endif; ?>
								</li>
					<?php
							endforeach;
						endif;
					?>
				</ul>				
			</div>

		</div>
	</header>
