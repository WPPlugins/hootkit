<?php
/**
 * Theme Demo Packs Manifest
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

return apply_filters( 'hootkitimport_demopacks_manifest', array(
	'cdn_base' => 'https://cdn.wphoot.com/',
	'cdn_url' => 'https://cdn.wphoot.com/themedemos/v5/',

	'magazine-lume' => array(
		'demos'    => array( 'lume-base', 'lume-classico' ),
		'demospro' => array(  ),
		'list'     => array( 'lume-base', 'lume-classico' ),
	),
	'magazine-lume-premium' => array(
		'demos'    => array( 'lume-base-premium', 'lume-classico-premium' )
	),
	'lume-base' => array(
		'name' => !defined( 'MAGLUME_PREMIUM_VERSION' ) ? __( 'Lume Base (Free)', 'hootkit' ) : __( 'Lume Base (Premium)', 'hootkit' ),
		'img' => 'lume-base.jpg',
		'thumb' => 'lume-base-thumb.jpg',
		'preview' => 'https://demosites.wphoot.com/magazine-lume/',
		'plugins' => array( 'hootkit', 'contact-form-7', 'breadcrumb-navxt', 'woocommerce', 'newsletter' )
	),
	'lume-classico' => array(
		'name' => !defined( 'MAGLUME_PREMIUM_VERSION' ) ? __( 'Lume Classico (Free)', 'hootkit' ) : __( 'Lume Classico (Premium)', 'hootkit' ),
		'img' => 'lume-classico.jpg',
		'thumb' => 'lume-classico-thumb.jpg',
		'preview' => 'https://demosites.wphoot.com/lume-classico/',
		'plugins' => array( 'hootkit', 'contact-form-7', 'breadcrumb-navxt', 'woocommerce', 'newsletter' )
	),

	'magazine-booster' => array(
		'demos'    => array( 'booster-base' ),
		'demospro' => array(  ),
		'list'     => array( 'booster-base' ),
	),
	'magazine-booster-premium' => array(
		'demos'    => array( 'booster-base-premium' )
	),
	'booster-base' => array(
		'name' => !defined( 'MAGBOOST_PREMIUM_VERSION' ) ? __( 'Booster Base (Free)', 'hootkit' ) : __( 'Booster Base (Premium)', 'hootkit' ),
		'img' => 'booster-base.jpg',
		'thumb' => 'booster-base-thumb.jpg',
		'preview' => 'https://demosites.wphoot.com/magazine-booster/',
		'plugins' => array( 'hootkit', 'contact-form-7', 'breadcrumb-navxt', 'woocommerce', 'newsletter' )
	),

) );
