<?php

/**
 * Normalize public content for matching header search terms.
 */
function projecttheme_normalize_search_text( $text ) {
	$text = html_entity_decode(
		wp_strip_all_tags( (string) $text ),
		ENT_QUOTES,
		get_bloginfo( 'charset' )
	);
	$text = remove_accents( $text );
	$text = strtolower( $text );
	$text = preg_replace( '/[^a-z0-9]+/', ' ', $text );

	return trim( $text );
}

/**
 * Collect human-readable strings from ACF field values.
 */
function projecttheme_collect_search_text( $value, $key = '' ) {
	$excluded_keys = array(
		'acf_fc_layout',
		'background',
		'container',
		'id-anchor',
		'padding_y',
		'show-on',
		'target',
		'url',
	);

	if ( in_array( $key, $excluded_keys, true ) || 0 === strpos( (string) $key, '_' ) ) {
		return array();
	}

	if ( is_string( $value ) ) {
		$text = trim( html_entity_decode( wp_strip_all_tags( $value ), ENT_QUOTES, get_bloginfo( 'charset' ) ) );

		return '' !== $text ? array( $text ) : array();
	}

	if ( ! is_array( $value ) ) {
		return array();
	}

	$text_values = array();
	foreach ( $value as $child_key => $child_value ) {
		$text_values = array_merge( $text_values, projecttheme_collect_search_text( $child_value, $child_key ) );
	}

	return $text_values;
}

/**
 * Build a short snippet from the ACF value most relevant to the query.
 */
function projecttheme_search_snippet( $text_values, $tokens ) {
	$best_text  = '';
	$best_score = 0;

	foreach ( $text_values as $text ) {
		$normalized = projecttheme_normalize_search_text( $text );
		$score      = 0;

		foreach ( $tokens as $token ) {
			if ( false !== strpos( $normalized, $token ) ) {
				$score++;
			}
		}

		if ( $score > $best_score ) {
			$best_score = $score;
			$best_text  = $text;
		}

		if ( $score === count( $tokens ) ) {
			break;
		}
	}

	return $best_text ? wp_html_excerpt( $best_text, 180, '…' ) : '';
}

/**
 * Search all published public content, including ACF flexible-content fields.
 */
function projecttheme_rest_search( WP_REST_Request $request ) {
	$term = wp_html_excerpt( sanitize_text_field( $request->get_param( 'term' ) ), 100, '' );
	$query = projecttheme_normalize_search_text( $term );
	$tokens = array_values(
		array_filter(
			explode( ' ', $query ),
			static function ( $token ) {
				return strlen( $token ) > 1;
			}
		)
	);

	if ( ! $tokens ) {
		return rest_ensure_response( array() );
	}

	$post_types = get_post_types( array( 'public' => true ), 'names' );
	unset( $post_types['attachment'] );

	$posts = get_posts(
		array(
			'post_type'              => $post_types,
			'post_status'            => 'publish',
			'posts_per_page'         => -1,
			'orderby'                => 'title',
			'order'                  => 'ASC',
			'no_found_rows'          => true,
			'update_post_meta_cache' => true,
			'update_post_term_cache' => false,
		)
	);

	$results = array();

	foreach ( $posts as $post ) {
		if ( $post->post_password ) {
			continue;
		}

		$title        = get_the_title( $post );
		$title_search = projecttheme_normalize_search_text( $title );
		$acf_fields   = function_exists( 'get_fields' ) ? get_fields( $post->ID ) : array();
		$acf_fields   = is_array( $acf_fields ) ? $acf_fields : array();
		$page_modules = isset( $acf_fields['page_modules'] ) && is_array( $acf_fields['page_modules'] )
			? $acf_fields['page_modules']
			: array();

		$content_values = array_merge(
			array( $post->post_content, $post->post_excerpt ),
			projecttheme_collect_search_text( $acf_fields )
		);
		$content_search = projecttheme_normalize_search_text( implode( ' ', $content_values ) );
		$combined_search = trim( $title_search . ' ' . $content_search );
		$matches_all = true;

		foreach ( $tokens as $token ) {
			if ( false === strpos( $combined_search, $token ) ) {
				$matches_all = false;
				break;
			}
		}

		if ( ! $matches_all ) {
			continue;
		}

		$best_module = null;
		$best_score  = -1;
		$module_position = 0;

		foreach ( $page_modules as $module ) {
			$module_position++;
			$module_parts = projecttheme_collect_search_text( $module );
			$module_text  = projecttheme_normalize_search_text( implode( ' ', $module_parts ) );
			$score        = 0;

			foreach ( $tokens as $token ) {
				if ( false !== strpos( $module_text, $token ) ) {
					$score++;
				}
			}

			if ( count( $tokens ) === $score && $score > $best_score ) {
				$best_score  = $score;
				$best_module = array(
					'index' => $module_position,
					'data'  => $module,
					'parts' => $module_parts,
				);
			}
		}

		$score = 0;
		foreach ( $tokens as $token ) {
			if ( false !== strpos( $title_search, $token ) ) {
				$score += 20;
			}
		}
		if ( '' !== $query && false !== strpos( $title_search, $query ) ) {
			$score += 50;
		}
		if ( $best_score > 0 ) {
			$score += $best_score * 10;
		}

		$url = get_permalink( $post );
		if ( ! $url ) {
			continue;
		}
		if ( $best_module && isset( $best_module['data']['id-anchor'] ) && $best_module['data']['id-anchor'] ) {
			$anchor = $best_module['data']['id-anchor'];
		} elseif ( $best_module && 'page' === $post->post_type ) {
			$anchor = sprintf( 'projecttheme-section-%d-%d', $post->ID, $best_module['index'] );
		} else {
			$anchor = '';
		}

		if ( $anchor ) {
			$url .= '#' . rawurlencode( $anchor );
		}

		$snippet_parts = $best_module ? $best_module['parts'] : $content_values;
		$results[] = array(
			'title'   => $title,
			'url'     => esc_url_raw( $url ),
			'excerpt' => projecttheme_search_snippet( $snippet_parts, $tokens ),
			'score'   => $score,
		);
	}

	usort(
		$results,
		static function ( $left, $right ) {
			return $right['score'] <=> $left['score'];
		}
	);

	$results = array_slice( $results, 0, 8 );
	foreach ( $results as &$result ) {
		unset( $result['score'] );
	}

	return rest_ensure_response( $results );
}

function projecttheme_register_search_route() {
	register_rest_route(
		'projecttheme/v1',
		'/search',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'projecttheme_rest_search',
			'permission_callback' => '__return_true',
			'args'                => array(
				'term' => array(
					'required'          => true,
					'sanitize_callback' => static function ( $value ) {
						return is_string( $value ) ? sanitize_text_field( $value ) : $value;
					},
					'validate_callback' => static function ( $value ) {
						return is_string( $value );
					},
				),
			),
		)
	);
}
add_action( 'rest_api_init', 'projecttheme_register_search_route' );
