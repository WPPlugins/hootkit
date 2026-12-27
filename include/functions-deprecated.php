<?php
/**
 * Deprecated Functions
 * This file is loaded at after_setup_theme@89
 */
global $hootkit_theme_customize;
$hootkit_theme_customize = apply_filters( 'hootkit_clspace_bridge', 'Hoot', 'customize' );
$hootkit_theme_customize = empty( $hootkit_theme_customize ) || ! is_string( $hootkit_theme_customize ) ? 'Hoot' : $hootkit_theme_customize;
if ( class_exists( $hootkit_theme_customize . '_Customize' ) ) {
	$hootkit_theme_customize = $hootkit_theme_customize . '_Customize';
} elseif ( class_exists( $hootkit_theme_customize . '_FW_Customize' ) ) {
	$hootkit_theme_customize = $hootkit_theme_customize . '_FW_Customize';
}
global $hootkit_theme_list;
$hootkit_theme_list = apply_filters( 'hootkit_clspace_bridge', 'Hoot', 'list' );
if ( class_exists( $hootkit_theme_list . '_List' ) ) {
	$hootkit_theme_list = $hootkit_theme_list . '_List';
} elseif ( class_exists( $hootkit_theme_list . '_FW_List' ) ) {
	$hootkit_theme_list = $hootkit_theme_list . '_FW_List';
}
if ( ! function_exists( 'hootkit_fnspace_bridge' ) ) :
function hootkit_fnspace_bridge( $fn, $default='', ...$args ) {
	if ( defined( 'HOOT_DEBUG' ) ) {
		_deprecated_function( __FUNCTION__, '3.0.0', "{$fn}()" );
		return $default;
	} else {
		static $prefix = '';
		if ( empty( $prefix ) ) {
			$prefix = apply_filters( 'hootkit_fnspace_bridge', $prefix );
			$prefix = ! empty( $prefix ) && is_string( $prefix ) ? $prefix : '';
		}
		$target = $prefix . '_' . $fn;
		if ( function_exists( $target ) ) {
			return $target( ...$args );
		} else {
			_deprecated_function( __FUNCTION__, '3.0.0', "{$target}()" );
			return $default;
		}
	}
}
endif;

if ( ! function_exists( 'hootkit_theme_abouttags' ) ) :
function hootkit_theme_abouttags( ...$args ) {
	return hootkit_fnspace_bridge( 'abouttag', '', ...$args );
}
endif;

if ( !function_exists( 'hoot_dashboard' ) ):
function hoot_dashboard( ...$args ) {
	return hootkit_fnspace_bridge( 'fw_dashboard', '', ...$args );
}
endif;

/* template-functions.php */

if ( !function_exists( 'hootkit_thumbnail_size' ) ):
function hootkit_thumbnail_size( $size = '', $crop = NULL, $default = 'full' ) {
	_deprecated_function( __FUNCTION__, '3.0.0', 'hoot_thumbnail_size()' );
	return hootkit_fnspace_bridge( 'fw_thumbnail_size', $default, $size, $crop );
}
endif;
if ( !function_exists( 'hoot_thumbnail_size' ) ):
function hoot_thumbnail_size( ...$args ) {
	return hootkit_fnspace_bridge( 'fw_thumbnail_size', 'full', ...$args );
}
endif;

if ( !function_exists( 'hootkit_post_thumbnail' ) ):
function hootkit_post_thumbnail( $classes = '', $size = '', $microdata = false, $link = '', $crop = NULL, $default = 'full' ) {
	_deprecated_function( __FUNCTION__, '3.0.0', 'hoot_post_thumbnail()' );
	return hootkit_fnspace_bridge( 'fw_post_thumbnail', $default, $classes, $size, $microdata, $link, $crop );
}
endif;
if ( !function_exists( 'hoot_post_thumbnail' ) ):
function hoot_post_thumbnail( ...$args ) {
	return hootkit_fnspace_bridge( 'fw_post_thumbnail', 'full', ...$args );
}
endif;

if ( !function_exists( 'hoot_meta_info' ) ):
function hoot_meta_info( ...$args ) {
	return hootkit_fnspace_bridge( 'fw_meta_info', array(), ...$args );
}
endif;
if ( !function_exists( 'hoot_display_meta_info' ) ):
function hoot_display_meta_info( ...$args ) {
	return hootkit_fnspace_bridge( 'fw_display_meta_info', '', ...$args );
}
endif;

/* hoot-library-icons.php */

if ( !function_exists( 'hoot_sanitize_fa' ) ):
function hoot_sanitize_fa( ...$args ) {
	return hootkit_fnspace_bridge( 'fw_sanitize_fa', '', ...$args );
}
endif;
if ( !function_exists( 'hoot_enum_icons' ) ):
function hoot_enum_icons( ...$args ) {
	return hootkit_fnspace_bridge( 'fw_enum_icons', array(), ...$args );
}
endif;
if ( !function_exists( 'hoot_enum_social_profiles' ) ):
function hoot_enum_social_profiles( ...$args ) {
	return hootkit_fnspace_bridge( 'fw_enum_social_profiles', array(), ...$args );
}
endif;
if ( !function_exists( 'hoot_fonticons_list' ) ):
function hoot_fonticons_list( ...$args ) {
	return hootkit_fnspace_bridge( 'fw_fonticons_list', array(), ...$args );
}
endif;

/* hoot-library.php */

if ( !function_exists( 'hoot_sanitize_html_classes' ) ):
function hoot_sanitize_html_classes( ...$args ) {
	return hootkit_fnspace_bridge( 'fw_sanitize_html_classes', '', ...$args );
}
endif;
if ( !function_exists( 'hoot_attr' ) ):
function hoot_attr( ...$args ) {
	return hootkit_fnspace_bridge( 'fw_attr', '', ...$args );
}
endif;
if ( !function_exists( 'hoot_get_attr' ) ):
function hoot_get_attr( ...$args ) {
	return hootkit_fnspace_bridge( 'fw_get_attr', '', ...$args );
}
endif;
if ( !function_exists( 'hoot_get_excerpt' ) ):
function hoot_get_excerpt( ...$args ) {
	return hootkit_fnspace_bridge( 'fw_get_excerpt', '', ...$args );
}
endif;
if ( !function_exists( 'hoot_getexcerpt_customlength' ) ):
function hoot_getexcerpt_customlength( ...$args ) {
	return hootkit_fnspace_bridge( 'fw_getexcerpt_customlength', '', ...$args );
}
endif;

global $hoot_data;
if ( !isset( $hoot_data ) || !is_object( $hoot_data ) )
	$hoot_data = new stdClass();

if ( !function_exists( 'hoot_data'  ) ):
function hoot_data( $key = '', $subkey = '' ) {
	$prevtn = hootkit_fnspace_bridge( 'fw_data', 'prevtn', $key, $subkey );
	if ( $prevtn !== 'prevtn' ) {
		return $prevtn;
	}

	global $hoot_data;

	// Return entire data object if no key provided
	if ( ! $key ) {
		return $hoot_data;
	}

	// Return data value
	elseif ( $key && is_string( $key ) ) {
		if ( isset( $hoot_data->$key ) ) {

			if ( !$subkey || ( !is_string( $subkey ) && !is_integer( $subkey ) ) )
				return $hoot_data->$key;

			if ( is_object( $hoot_data->$key ) )
				return ( isset( $hoot_data->$key->$subkey ) ) ? $hoot_data->$key->$subkey : null;

			if ( is_array( $hoot_data->$key ) ) {
				$arr = $hoot_data->$key;
				return ( isset( $arr[ $subkey ] ) ) ? $arr[ $subkey ] : null;
			}

		} else {

			// $key has not been set in $hoot_data
			return null;

		}
	}

	// $key provided but isn't a string - Nothing!

}
endif;
if ( !function_exists( 'hoot_get_data'  ) ):
function hoot_get_data( $key = '', $subkey = '' ) {
	$prevtn = hootkit_fnspace_bridge( 'fw_get_data', 'prevtn', $key, $subkey );
	if ( $prevtn !== 'prevtn' ) {
		return $prevtn;
	}

	return hoot_data( $key, $subkey );
}
endif;
if ( !function_exists( 'hoot_set_data'  ) ):
function hoot_set_data( $key, $value, $override = true ) {
	$prevtn = hootkit_fnspace_bridge( 'fw_set_data', 'prevtn', $key, $value, $override );
	if ( $prevtn !== 'prevtn' ) {
		return $prevtn;
	}

	global $hoot_data;
	if ( !is_string( $key ) || empty( $key ) )
		return false;
	if ( !isset( $hoot_data->$key ) || $override ) {
		$hoot_data->$key = $value;
		return true;
	}
	return false;
}
endif;
if ( !function_exists( 'hoot_unset_data'  ) ):
function hoot_unset_data( $key ) {
	$prevtn = hootkit_fnspace_bridge( 'fw_unset_data', 'prevtn', $key );
	if ( $prevtn !== 'prevtn' ) {
		return $prevtn;
	}

	global $hoot_data;
	if ( !is_string( $key ) || empty( $key ) )
		return false;
	if ( isset( $hoot_data->$key ) ) {
		unset( $hoot_data->$key );
		return true;
	}
	return false;
}
endif;
if ( !function_exists( 'hoot_get_widget'  ) ):
function hoot_get_widget( ...$args ) {
	return hootkit_fnspace_bridge( 'fw_get_widget', '', ...$args );
}
endif;
if ( !function_exists( 'hoot_get_mod'  ) ):
function hoot_get_mod( $name, $default = NULL ) {
	return hootkit_fnspace_bridge( 'fw_get_mod', $default, $name, $default );
}
endif;
if ( !function_exists( 'hoot_register_sidebar'  ) ):
function hoot_register_sidebar( ...$args ) {
	return hootkit_fnspace_bridge( 'fw_register_sidebar', '', ...$args );
}
endif;
if ( !function_exists( 'hoot_remove_readmore_link'  ) ):
function hoot_remove_readmore_link( ...$args ) {
	return hootkit_fnspace_bridge( 'fw_remove_readmore_link', '', ...$args );
}
endif;
if ( !function_exists( 'hoot_reinstate_readmore_link'  ) ):
function hoot_reinstate_readmore_link( ...$args ) {
	return hootkit_fnspace_bridge( 'fw_reinstate_readmore_link', '', ...$args );
}
endif;
if ( !function_exists( 'hoot_trim_content' ) ):
function hoot_trim_content( $raw, $words ) {
	return hootkit_fnspace_bridge( 'fw_trim_content', $raw, $raw, $words );
}
endif;
if ( !function_exists( 'hoot_list_products_category' ) ):
function hoot_list_products_category( ...$args ) {
	return hootkit_fnspace_bridge( 'fw_list_products_category', array(), ...$args );
}
endif;


if ( !class_exists( 'Hoot_List' ) ):
class Hoot_List {
	protected static function call( $method, $args = array(), $default='' ) {
		global $hootkit_theme_list;
		if ( $hootkit_theme_list && is_callable( array( $hootkit_theme_list, $method ) ) ) {
			return call_user_func_array( array( $hootkit_theme_list, $method ), $args );
		}
		_deprecated_function( $method, '3.0.0', 'hootlist_' . $method . '()' );
		return $default;
	}

	static function listlength() {
		return self::call( 'listlength', array(), 99 );
	}
	static function countval( $number ) {
		return self::call( 'countval', array( $number ), 99 );
	}
	static function get_pages( $number = 0, $post_type = 'page' ){
		return self::call( 'get_pages', array( $number, $post_type ), array() );
	}
	static function get_posts( $number = 0 ){
		return self::call( 'get_posts', array( $number ), array() );
	}
	static function get_terms( $number = 0, $taxonomy = 'category' ){
		return self::call( 'get_terms', array( $number, $taxonomy ), array() );
	}
	static function categories( $number = false ){
		return self::call( 'categories', array( $number ), array() );
	}
	static function tags( $number = false ){
		return self::call( 'tags', array( $number ), array() );
	}
	static function pages( $number = false ){
		return self::call( 'pages', array( $number ), array() );
	}
	static function posts( $number = false ){
		return self::call( 'posts', array( $number ), array() );
	}
	static function cpt( $post_type = 'page', $number = false ){
		return self::call( 'cpt', array( $post_type, $number ), array() );
	}
}
endif;
