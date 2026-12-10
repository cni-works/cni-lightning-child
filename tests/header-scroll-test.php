<?php
/**
 * Regression test for Lightning's fixed-header spacing on transparent pages.
 */

define( 'ABSPATH', __DIR__ . '/' );

function add_action( $hook, $callback, $priority = 10 ) {}
function add_filter( $hook, $callback, $priority = 10 ) {}

function is_front_page() {
	return $GLOBALS['test_front_page'];
}

function get_theme_mod( $name, $default = false ) {
	return $GLOBALS['test_theme_mods'][ $name ] ?? $default;
}

require dirname( __DIR__ ) . '/inc/header-settings.php';

$lightning_options = array(
	'header_scroll'            => true,
	'add_header_offset_margin' => true,
);

$cases = array(
	'transparent front page'     => array( true, true, 'logo-nav', true, false ),
	'regular front page'         => array( true, false, 'logo-nav', true, true ),
	'interior page'              => array( false, true, 'logo-nav', true, true ),
	'transparent without fixing' => array( true, true, 'none', false, false ),
);

foreach ( $cases as $label => list( $front_page, $transparent, $layout, $scroll, $margin ) ) {
	$GLOBALS['test_front_page'] = $front_page;
	$GLOBALS['test_theme_mods'] = array(
		'lightning_child_header_transparent_front_page' => $transparent,
		'lightning_child_header_scroll_layout'           => $layout,
	);

	$options = lightning_child_filter_header_scroll_options( $lightning_options );
	if ( $scroll !== $options['header_scroll'] || $margin !== $options['add_header_offset_margin'] ) {
		throw new RuntimeException( "Unexpected scroll options for {$label}." );
	}
}

echo "Header scroll tests passed.\n";
