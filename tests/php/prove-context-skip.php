<?php
/**
 * Lightweight proof for ConsentGate_Context skip rules (no WordPress bootstrap).
 *
 * Run: php tests/php/prove-context-skip.php
 *
 * @package ConsentGate
 */

declare(strict_types=1);

$cg_test = array(
	'is_admin'          => false,
	'doing_cron'        => false,
	'doing_ajax'        => false,
	'customize_preview' => false,
	'is_preview'        => false,
	'is_feed'           => false,
	'logged_in'         => false,
	'caps'              => array(),
	'filters'           => array(),
);

/**
 * @param string $message Assertion label.
 * @param bool   $ok      Result.
 */
function cg_assert( string $message, bool $ok ): void {
	if ( ! $ok ) {
		fwrite( STDERR, "FAIL: {$message}\n" );
		exit( 1 );
	}
	echo "OK: {$message}\n";
}

// Minimal WordPress stubs used by ConsentGate_Context.
if ( ! function_exists( 'apply_filters' ) ) {
	/**
	 * @param string $hook  Hook.
	 * @param mixed  $value Value.
	 * @return mixed
	 */
	function apply_filters( $hook, $value ) {
		global $cg_test;
		if ( isset( $cg_test['filters'][ $hook ] ) && is_callable( $cg_test['filters'][ $hook ] ) ) {
			return ( $cg_test['filters'][ $hook ] )( $value );
		}
		return $value;
	}
}
if ( ! function_exists( 'is_admin' ) ) {
	/**
	 * @return bool
	 */
	function is_admin() {
		global $cg_test;
		return (bool) $cg_test['is_admin'];
	}
}
if ( ! function_exists( 'wp_doing_cron' ) ) {
	/**
	 * @return bool
	 */
	function wp_doing_cron() {
		global $cg_test;
		return (bool) $cg_test['doing_cron'];
	}
}
if ( ! function_exists( 'wp_doing_ajax' ) ) {
	/**
	 * @return bool
	 */
	function wp_doing_ajax() {
		global $cg_test;
		return (bool) $cg_test['doing_ajax'];
	}
}
if ( ! function_exists( 'is_customize_preview' ) ) {
	/**
	 * @return bool
	 */
	function is_customize_preview() {
		global $cg_test;
		return (bool) $cg_test['customize_preview'];
	}
}
if ( ! function_exists( 'is_preview' ) ) {
	/**
	 * @return bool
	 */
	function is_preview() {
		global $cg_test;
		return (bool) $cg_test['is_preview'];
	}
}
if ( ! function_exists( 'is_feed' ) ) {
	/**
	 * @return bool
	 */
	function is_feed() {
		global $cg_test;
		return (bool) $cg_test['is_feed'];
	}
}
if ( ! function_exists( 'is_robots' ) ) {
	/**
	 * @return bool
	 */
	function is_robots() {
		return false;
	}
}
if ( ! function_exists( 'is_trackback' ) ) {
	/**
	 * @return bool
	 */
	function is_trackback() {
		return false;
	}
}
if ( ! function_exists( 'is_embed' ) ) {
	/**
	 * @return bool
	 */
	function is_embed() {
		return false;
	}
}
if ( ! function_exists( 'is_user_logged_in' ) ) {
	/**
	 * @return bool
	 */
	function is_user_logged_in() {
		global $cg_test;
		return (bool) $cg_test['logged_in'];
	}
}
if ( ! function_exists( 'current_user_can' ) ) {
	/**
	 * @param string $cap     Capability.
	 * @param mixed  ...$args Optional object id etc.
	 * @return bool
	 */
	function current_user_can( $cap, ...$args ) {
		global $cg_test;
		unset( $args );
		return ! empty( $cg_test['caps'][ $cap ] );
	}
}
if ( ! function_exists( 'wp_unslash' ) ) {
	/**
	 * @param string $value Value.
	 */
	function wp_unslash( $value ) {
		return is_string( $value ) ? stripslashes( $value ) : $value;
	}
}
if ( ! function_exists( 'sanitize_key' ) ) {
	/**
	 * @param string $key Key.
	 */
	function sanitize_key( $key ) {
		$key = strtolower( (string) $key );
		return preg_replace( '/[^a-z0-9_\-]/', '', $key ) ?? '';
	}
}
if ( ! function_exists( 'sanitize_text_field' ) ) {
	/**
	 * @param string $str Value.
	 */
	function sanitize_text_field( $str ) {
		return trim( strip_tags( (string) $str ) );
	}
}

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

require_once dirname( __DIR__, 2 ) . '/includes/class-consentgate-context.php';

/**
 * Reset mutable request state between cases.
 */
function cg_reset_request(): void {
	global $cg_test;
	$cg_test['is_admin']          = false;
	$cg_test['doing_cron']        = false;
	$cg_test['doing_ajax']        = false;
	$cg_test['customize_preview'] = false;
	$cg_test['is_preview']        = false;
	$cg_test['is_feed']           = false;
	$cg_test['logged_in']         = false;
	$cg_test['caps']              = array();
	$cg_test['filters']           = array();
	$_GET                         = array();
	$_REQUEST                     = array();
}

/**
 * Mark the current stub user as an editor with edit_posts.
 */
function cg_as_editor(): void {
	global $cg_test;
	$cg_test['logged_in']          = true;
	$cg_test['caps']['edit_posts'] = true;
}

cg_reset_request();
cg_assert( 'frontend visitor is not skipped', false === ConsentGate_Context::detect_skip() );

cg_reset_request();
$cg_test['is_admin'] = true;
cg_assert( 'is_admin skips blocking', true === ConsentGate_Context::detect_skip() );

// Anonymous must never bypass via preview / builder query args.
cg_reset_request();
$_GET['preview'] = 'true';
$cg_test['is_preview'] = true;
cg_assert( 'anonymous with ?preview=true does not skip', false === ConsentGate_Context::detect_skip() );

cg_reset_request();
$_GET['preview']    = 'true';
$_GET['preview_id'] = '42';
$_GET['preview_nonce'] = 'abc123';
cg_assert( 'anonymous with preview params does not skip', false === ConsentGate_Context::detect_skip() );
cg_assert( 'preview params are detected as preview context', true === ConsentGate_Context::is_preview_context() );

cg_reset_request();
$cg_test['customize_preview'] = true;
cg_assert( 'anonymous customize preview does not skip', false === ConsentGate_Context::detect_skip() );

cg_reset_request();
$_GET['et_fb'] = '1';
cg_assert( 'anonymous with ?et_fb=1 does not skip', false === ConsentGate_Context::detect_skip() );

cg_reset_request();
$_GET['elementor-preview'] = '1';
cg_assert( 'anonymous with ?elementor-preview=1 does not skip', false === ConsentGate_Context::detect_skip() );

cg_reset_request();
$_GET['fl_builder'] = '1';
cg_assert( 'anonymous with ?fl_builder does not skip', false === ConsentGate_Context::detect_skip() );

cg_reset_request();
$_GET['bricks'] = 'run';
cg_assert( 'anonymous with ?bricks=run does not skip', false === ConsentGate_Context::detect_skip() );

cg_reset_request();
$_GET['ct_builder'] = 'true';
cg_assert( 'anonymous with ?ct_builder=true does not skip', false === ConsentGate_Context::detect_skip() );

cg_reset_request();
$cg_test['logged_in'] = true;
$_GET['preview']      = 'true';
$cg_test['is_preview'] = true;
cg_assert( 'logged-in user without edit rights and preview does not skip', false === ConsentGate_Context::detect_skip() );

// Editors with the same flags may skip.
cg_reset_request();
cg_as_editor();
$_GET['preview']       = 'true';
$cg_test['is_preview'] = true;
cg_assert( 'editor with ?preview=true skips blocking', true === ConsentGate_Context::detect_skip() );

cg_reset_request();
cg_as_editor();
$cg_test['customize_preview'] = true;
cg_assert( 'editor customize preview skips blocking', true === ConsentGate_Context::detect_skip() );

cg_reset_request();
cg_as_editor();
$_GET['et_fb'] = '1';
cg_assert( 'editor with ?et_fb=1 skips blocking', true === ConsentGate_Context::detect_skip() );

cg_reset_request();
cg_as_editor();
$_GET['elementor-preview'] = '1';
cg_assert( 'editor with ?elementor-preview=1 skips blocking', true === ConsentGate_Context::detect_skip() );

cg_reset_request();
cg_as_editor();
$_GET['fl_builder'] = '1';
cg_assert( 'editor with ?fl_builder skips blocking', true === ConsentGate_Context::detect_skip() );

cg_reset_request();
cg_as_editor();
$_GET['bricks'] = 'run';
cg_assert( 'editor with ?bricks=run skips blocking', true === ConsentGate_Context::detect_skip() );

cg_reset_request();
cg_as_editor();
$_GET['ct_builder'] = 'true';
cg_assert( 'editor with ?ct_builder=true skips blocking', true === ConsentGate_Context::detect_skip() );

cg_reset_request();
cg_as_editor();
cg_assert( 'editor on normal frontend is not skipped', false === ConsentGate_Context::detect_skip() );

cg_reset_request();
$_GET['et_fb'] = '1<script>';
cg_assert( 'query values are passed through sanitize_key', '1script' === ConsentGate_Context::query_value( 'et_fb' ) );

cg_reset_request();
$cg_test['filters']['consentgate_skip_blocking'] = static function ( $skip ) {
	return true;
};
cg_assert( 'consentgate_skip_blocking filter can force skip', true === ConsentGate_Context::should_skip_blocking() );

cg_reset_request();
cg_as_editor();
$cg_test['doing_ajax'] = true;
$_REQUEST['action']    = 'et_fb_ajax_render';
cg_assert( 'builder AJAX with edit_posts skips blocking', true === ConsentGate_Context::detect_skip() );

cg_reset_request();
$cg_test['doing_ajax'] = true;
$_REQUEST['action']    = 'et_fb_ajax_render';
cg_assert( 'anonymous builder AJAX does not skip', false === ConsentGate_Context::detect_skip() );

echo "All context skip proofs passed.\n";
exit( 0 );
