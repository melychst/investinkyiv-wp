<?php

function register_blocks_categories( $categories ) {

$categories = array_merge( $categories, array( array(
        'slug' => 'csuredesign',
        'title' => __( 'CSU' )
    ) ) );

    
    return $categories;
}
add_action( version_compare('5.8', get_bloginfo('version'), '<=' ) ? 'block_categories_all' : 'block_categories', 'register_blocks_categories');

function custom_acf_init() {

    $blocksArray = array(
        'Home hero',
        'Services',
        'Duble columns',
        'Partners',
        'Posts',
        'Content columns',
        'Testimonials',
        'Content column',
        'Page hero',
        'Page content',
        'Blog posts grid',
        'Featured post',
        'Recommended posts',
        'Post content',
        'Contact form',
        'Site map',
    );
    // check function exists
    if( function_exists('acf_register_block_type') ) {

        foreach($blocksArray as $blk){
          $str_title = sanitize_file_name(strtolower($blk));

          acf_register_block_type(array(
            'name' => sanitize_file_name(strtolower($blk)),
            'title' => $blk,
            'description' => $blk,
            'render_callback' => 'custom_acf_block_render_callback',
            'category' => 'csuredesign',
            'icon' => 'block-default',
            'keywords' => array('builder', 'revo'),
            'anchor' => true,
            'reusable' => false,
            'multiple' => false,
            'inserter' => true,
            'html' => false,
            'className' => true,
            'customClassName' => true,
            'mode' => 'edit',
            'supports' => array('mode' => false),
          ));

        }

    }
}
add_action('acf/init', 'custom_acf_init');

function custom_acf_block_render_callback($block) {

	// convert name ("acf/testimonial") into path friendly slug ("testimonial")
	$slug = str_replace('acf/', '', $block['name']);

	// include a template part from within the "partials/block" folder
	if(file_exists(STYLESHEETPATH . "/templates/blocks/block-{$slug}.php")) {
		include(STYLESHEETPATH . "/templates/blocks/block-{$slug}.php");
    }
}

function add_excerpt_support_for_pages() {
    add_post_type_support( 'page', 'excerpt' );
}
add_action( 'init', 'add_excerpt_support_for_pages' );

add_action( version_compare('5.8', get_bloginfo('version'), '<=' ) ? 'block_categories_all' : 'block_categories', 'register_blocks_categories');


function register_custom_post_types(){
    $args = array(
		'labels' => array(
			'menu_name' => 'Services'
		),
		'public' => true,
		'menu_icon' => 'dashicons-portfolio',
        'show_ui' => true,
        'show_in_rest' => true,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'has_archive' => true,
        'rewrite' => array('slug' => 'services'),
	);
	register_post_type( 'services', $args );   
    
    $args = array(
		'labels' => array(
			'menu_name' => 'Case studies'
		),
		'public' => true,
		'menu_icon' => 'dashicons-portfolio',
        'show_ui' => true,
        'show_in_rest' => true,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'has_archive' => true,
        'rewrite' => array('slug' => 'case-studies'),
	);
	register_post_type( 'case-studies', $args ); 
}

add_action('init', 'register_custom_post_types');

add_filter('post_link', 'custom_post_permalink', 10, 2);
function custom_post_permalink($permalink, $post) {
    if ($post->post_type === 'post') {
        return home_url('/blog/' . $post->post_name . '/');
    }
    return $permalink;
}

add_action('init', 'custom_post_rewrite_rule');
function custom_post_rewrite_rule() {
    add_rewrite_rule(
        '^blog/([^/]+)/?$',
        'index.php?name=$matches[1]&post_type=post',
        'top'
    );
}

