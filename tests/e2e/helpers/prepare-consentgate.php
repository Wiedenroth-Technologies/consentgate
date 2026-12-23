<?php
/**
 * Ensure ConsentGate is ready for E2E: setup marked complete, banner enabled.
 *
 * Loaded via `wp eval-file` inside @wordpress/env. No declare(strict_types=1).
 *
 * @package ConsentGate
 */

if ( ! class_exists( 'ConsentGate_Options', false ) ) {
	fwrite( STDERR, "ConsentGate_Options missing — plugin not loaded?\n" );
	exit( 1 );
}

ConsentGate_Options::mark_setup_completed();

$settings              = ConsentGate_Options::all();
$settings['enabled']   = true;
$settings['region_mode'] = 'always';
ConsentGate_Options::update( $settings );

update_option( 'consentgate_setup_completed', '1', false );

echo 'ok';
