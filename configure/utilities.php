<?php

function get_static_dir() {
	return get_template_directory_uri() . '/static';
}

function projecttheme_get_time_table_url() {
	$time_table_page = get_page_by_path( 'time-table' );
	$time_table_url  = '';

	if ( $time_table_page && 'publish' === get_post_status( $time_table_page ) ) {
		$time_table_url  = get_permalink( $time_table_page );
		$time_table_rows = function_exists( 'get_field' ) ? get_field( 'page_modules', $time_table_page->ID ) : array();

		if ( is_array( $time_table_rows ) ) {
			$module_position = 0;
			foreach ( $time_table_rows as $module ) {
				$module_position++;
				if ( empty( $module['acf_fc_layout'] ) || 'body_time_table' !== $module['acf_fc_layout'] ) {
					continue;
				}

				$section_id = ! empty( $module['id-anchor'] )
					? $module['id-anchor']
					: sprintf( 'projecttheme-section-%d-%d', $time_table_page->ID, $module_position );
				$time_table_url .= '#' . rawurlencode( $section_id );
				break;
			}
		}
	}

	if ( ! $time_table_url ) {
		$menu_locations = get_nav_menu_locations();
		if ( ! empty( $menu_locations['menu-main'] ) ) {
			$menu_items = wp_get_nav_menu_items( $menu_locations['menu-main'] );
			if ( is_array( $menu_items ) ) {
				foreach ( $menu_items as $menu_item ) {
					if ( 'time-table' === sanitize_title( $menu_item->title ) ) {
						$time_table_url = $menu_item->url;
						break;
					}
				}
			}
		}
	}

	return $time_table_url ? $time_table_url : home_url( '/time-table/' );
}
