<?php

function get_main_navigation_menu( $current_menu ) {

    $locations = get_nav_menu_locations();

    $array_menu = wp_get_nav_menu_items($locations[$current_menu]);

	$menu = array();

	foreach ($array_menu as $m) {
		if (empty($m->menu_item_parent)) {
			$menu[$m->ID] = array();
			$menu[$m->ID]['ID']      =   $m->ID;
			$menu[$m->ID]['title']       =   $m->title;
			$menu[$m->ID]['url']         =   $m->url;
            $menu[$m->ID]['object']   =   $m->object;
            $menu[$m->ID]['object_id']   =   $m->object_id;
			$menu[$m->ID]['children']    =   array();
		}
	}

	$submenu = array();

	foreach ($array_menu as $m) {
		if ($m->menu_item_parent) {
			$submenu[$m->ID] = array();
			$submenu[$m->ID]['ID']       =   $m->ID;
			$submenu[$m->ID]['title']    =   $m->title;
			$submenu[$m->ID]['url']  =   $m->url;
            $submenu[$m->ID]['object']   =   $m->object;
            $submenu[$m->ID]['object_id']   =   $m->object_id;
            $submenu[$m->ID]['excerpt']  =   get_the_excerpt( $m->object_id );
			$menu[$m->menu_item_parent]['children'][$m->ID] = $submenu[$m->ID];
		}
	}

    return $menu;
}

function get_blog_posts($count, $paged = 1, $category = false){
    $posts = array();
    $args = array(
        'post_type' => 'post',
        'posts_per_page' => $count,
        'paged' => $paged,
    );

    if( $category ):
        $args['category__in'] = array($category);
    endif;

    $the_query = new WP_Query($args);

    if( $the_query->have_posts() ):
        while( $the_query->have_posts() ):
            $the_query->the_post();
            $post_id = get_the_ID();
            $post['id'] = $post_id;
            $post['title'] = get_the_title();
            $post['link'] = get_the_permalink($post_id);
            $post['image'] = get_the_post_thumbnail_url($post_id);
            $post['excerpt'] = get_the_excerpt($post_id);
            $post['date'] = get_the_date('M j, Y', $post_id);
            $post['author'] = get_the_author($post_id);
            array_push($posts, $post);
        endwhile;
        wp_reset_postdata();
    endif;

    return $posts;
}

function set_current_menu_item($page_id, $object_id, $current_page_url = '', $nav_page_url = ''){
    $current_menu_item = '';

    if ($page_id == $object_id):
        $current_menu_item = 'current-menu-item';
    endif;
        
    if ( str_contains($current_page_url, "/blog/") && ($current_page_url != '') && str_contains($nav_page_url, "/blog/") ):

        $current_menu_item = 'current-menu-item fff';
    endif;  

    return $current_menu_item;
}

function set_current_child_menu_item($page_id, $children){
    $current_child_menu_item = '';
    foreach( $children as $key => $child ):
        if ( $page_id == $child['object_id'] ):
            $current_child_menu_item = 'current-menu-item';
        endif;    
    endforeach;

    return $current_child_menu_item;
}

function get_posts_by_post_type( $post_type ){
    $posts = array();
    $args = array(
        'post_type' => $post_type,
        'posts_per_page' => -1,
    );

    $the_query = new WP_Query($args);

    if( $the_query->have_posts() ):
        while( $the_query->have_posts() ):
            $the_query->the_post();
            $post_id = get_the_ID();
            $post['id'] = $post_id;
            $post['title'] = get_the_title();
            $post['link'] = get_the_permalink($post_id);
            
            array_push($posts, $post);
        endwhile;
        wp_reset_postdata();
    endif;

    return $posts;
}

function get_posts_by_post_category( $category_id ){
    $posts = array();
    $args = array(
        'post_type' => 'post',
        'posts_per_page' => -1,
        'category__in' => array($category_id),
    );

    $the_query = new WP_Query($args);

    if( $the_query->have_posts() ):
        while( $the_query->have_posts() ):
            $the_query->the_post();
            $post_id = get_the_ID();
            $post['id'] = $post_id;
            $post['title'] = get_the_title();
            $post['link'] = get_the_permalink($post_id);
            
            array_push($posts, $post);
        endwhile;
        wp_reset_postdata();
    endif;

    return $posts;
}