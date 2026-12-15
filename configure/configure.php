<?php

// MENUS
function _custom_theme_register_menu() {
    register_nav_menus(
        array(
            'menu-main' => __( 'Menu principal' ),
            'menu-footer' => __( 'Menu footer' ),
        )
    );
}
add_action( 'init', '_custom_theme_register_menu' );

function projecttheme_main_menu_icon( $item_output, $item, $depth, $args ) {
    if ( empty( $args->theme_location ) || 'menu-main' !== $args->theme_location ) {
        return $item_output;
    }

    $icons = array(
        'time-table' => '<svg class="main-menu__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="16" rx="2"></rect><path d="M8 3v4m8-4v4M3 10h18"></path></svg>',
        'sports'     => '<svg class="main-menu__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="8" r="5"></circle><path d="m8.5 12-1.5 9 5-3 5 3-1.5-9"></path></svg>',
        'premises'   => '<svg class="main-menu__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m12 3 9 5v8l-9 5-9-5V8l9-5Zm0 9 9-4M12 12 3 8m9 4v9"></path></svg>',
        'contact'    => '<svg class="main-menu__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"></path></svg>',
    );
    $icon_key = sanitize_title( $item->title );

    if ( ! isset( $icons[ $icon_key ] ) ) {
        return $item_output;
    }

    $anchor_end = strpos( $item_output, '>' );
    if ( false === $anchor_end ) {
        return $item_output;
    }

    return substr_replace( $item_output, $icons[ $icon_key ], $anchor_end + 1, 0 );
}
add_filter( 'walker_nav_menu_start_el', 'projecttheme_main_menu_icon', 10, 4 );

function projecttheme_contact_menu_link( $atts, $item, $args ) {
    if (
        empty( $args->theme_location )
        || 'menu-main' !== $args->theme_location
        || 'contact' !== sanitize_title( $item->title )
    ) {
        return $atts;
    }

    $atts['href'] = '#colophon';

    return $atts;
}
add_filter( 'nav_menu_link_attributes', 'projecttheme_contact_menu_link', 10, 3 );

function projecttheme_redirect_page_searches() {
    if ( ! is_search() ) {
        return;
    }

    $search_routes = array(
        'sports'     => 'sports',
        'premises'   => 'premises',
        'time-table' => 'time-table',
        'timetable'  => 'time-table',
    );
    $search_term = sanitize_title( get_search_query( false ) );
    $matched_destinations = array();

    foreach ( $search_routes as $route_term => $route_destination ) {
        if ( false !== strpos( '-' . $search_term . '-', '-' . $route_term . '-' ) ) {
            $matched_destinations[] = $route_destination;
        }
    }

    $matched_destinations = array_unique( $matched_destinations );

    if ( 1 !== count( $matched_destinations ) ) {
        return;
    }

    $destination = reset( $matched_destinations );
    $menu_locations = get_nav_menu_locations();

    if ( ! empty( $menu_locations['menu-main'] ) ) {
        $menu_items = wp_get_nav_menu_items( $menu_locations['menu-main'] );

        if ( is_array( $menu_items ) ) {
            foreach ( $menu_items as $menu_item ) {
                if ( $destination !== sanitize_title( $menu_item->title ) ) {
                    continue;
                }

                if ( wp_safe_redirect( $menu_item->url ) ) {
                    exit;
                }
            }
        }
    }

    $pages = get_pages( array( 'post_status' => 'publish' ) );

    if ( ! is_array( $pages ) ) {
        return;
    }

    foreach ( $pages as $page ) {
        if (
            $destination === sanitize_title( $page->post_title )
            || $destination === $page->post_name
        ) {
            if ( wp_safe_redirect( get_permalink( $page ) ) ) {
                exit;
            }
        }
    }
}
add_action( 'template_redirect', 'projecttheme_redirect_page_searches' );

function custom_setup() {
    // Images
    add_theme_support( 'post-thumbnails' );

    // Title tags
    add_theme_support('title-tag');

    // Languages
    load_theme_textdomain('textdomaintomodify', get_template_directory() . '/languages');

    // HTML 5 - Example : deletes type="*" in scripts and style tags
    add_theme_support( 'html5', [ 'script', 'style' ] );

    // Remove SVG and global styles
    remove_action('wp_enqueue_scripts', 'wp_enqueue_global_styles');
    remove_action('wp_body_open', 'wp_global_styles_render_svg_filters' );

    // Remove wp_footer actions which add's global inline styles
    remove_action('wp_footer', 'wp_enqueue_global_styles', 1);

    // Remove render_block filters which adds unnecessary stuff
    remove_filter('render_block', 'wp_render_duotone_support');
    remove_filter('render_block', 'wp_restore_group_inner_container');
    remove_filter('render_block', 'wp_render_layout_support_flag');

    // Remove useless WP image sizes
    remove_image_size( '1536x1536' );
    remove_image_size( '2048x2048' );

    // Custom image sizes
    add_image_size( 'extra-large', 1920, 1920, false );
}
add_action('after_setup_theme', 'custom_setup');

/**
 * Set the theme's recommended WordPress media sizes once.
 */
function projecttheme_configure_media_sizes() {
    if ( get_option( 'projecttheme_media_sizes_version' ) === '1' ) {
        return;
    }

    update_option( 'thumbnail_size_w', 150 );
    update_option( 'thumbnail_size_h', 150 );
    update_option( 'thumbnail_crop', 1 );
    update_option( 'medium_size_w', 500 );
    update_option( 'medium_size_h', 500 );
    update_option( 'large_size_w', 1000 );
    update_option( 'large_size_h', 1000 );
    update_option( 'projecttheme_media_sizes_version', '1' );
}
add_action( 'after_switch_theme', 'projecttheme_configure_media_sizes' );

function projecttheme_image_size_names( $sizes ) {
    $sizes['extra-large'] = __( 'Extra groß (max. 1920 × 1920)', 'textdomaintomodify' );

    return $sizes;
}
add_filter( 'image_size_names_choose', 'projecttheme_image_size_names' );

// Giving credits
function remove_footer_admin () {
    echo 'Theme Autorin: <a href="https://www.tanja-kobler.com" target="_blank">Tanja Kobler</a>';
}
add_filter('admin_footer_text', 'remove_footer_admin');

// Move Yoast to bottom
function yoasttobottom() {
    return 'low';
}
add_filter( 'wpseo_metabox_prio', 'yoasttobottom');

// Remove WP Emoji
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );
remove_action('wp_head', 'wp_generator');

// delete wp-embed.js from footer
function my_deregister_scripts() {
    wp_deregister_script( 'wp-embed' );
}
add_action( 'wp_footer', 'my_deregister_scripts' );


// add SVG to allowed file uploads
function add_file_types_to_uploads($mime_types) {
    $mime_types['svg'] = 'image/svg+xml';

    return $mime_types;
}
add_action('upload_mimes', 'add_file_types_to_uploads', 1, 1);

//disable update emails
add_filter( 'auto_plugin_update_send_email', '__return_false' );
add_filter( 'auto_theme_update_send_email', '__return_false' );

// disable Gutenberg for all post types
add_filter( 'use_block_editor_for_post_type', '__return_false' );