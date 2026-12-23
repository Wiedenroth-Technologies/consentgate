<?php
/**
 * Create or update a published page from tests/e2e/.generated/upsert.json.
 *
 * Loaded via `wp eval-file` inside @wordpress/env. Do not use declare(strict_types=1):
 * WP-CLI eval-file can choke on it in some environments.
 *
 * @package ConsentGate
 */

$payload_path = dirname( __DIR__ ) . '/.generated/upsert.json';
if ( ! is_readable( $payload_path ) ) {
	fwrite( STDERR, "Missing upsert payload at {$payload_path}\n" );
	exit( 1 );
}

$raw = file_get_contents( $payload_path );
$payload = json_decode( is_string( $raw ) ? $raw : '', true );
if ( ! is_array( $payload ) ) {
	fwrite( STDERR, "Invalid upsert JSON.\n" );
	exit( 1 );
}

$slug    = isset( $payload['slug'] ) ? (string) $payload['slug'] : '';
$title   = isset( $payload['title'] ) ? (string) $payload['title'] : '';
$content = isset( $payload['content'] ) ? (string) $payload['content'] : '';
if ( '' === $slug || '' === $title ) {
	fwrite( STDERR, "Upsert payload requires slug and title.\n" );
	exit( 1 );
}

$existing = get_posts(
	array(
		'name'           => $slug,
		'post_type'      => 'page',
		'post_status'    => 'any',
		'posts_per_page' => 1,
		'fields'         => 'ids',
	)
);

$postarr = array(
	'post_type'    => 'page',
	'post_title'   => $title,
	'post_name'    => $slug,
	'post_status'  => 'publish',
	// wp_insert_post()/wp_update_post() unslash; keep JSON `\n` in block attrs.
	'post_content' => wp_slash( $content ),
);

if ( ! empty( $existing[0] ) ) {
	$postarr['ID'] = (int) $existing[0];
	$post_id       = wp_update_post( $postarr, true );
} else {
	$post_id = wp_insert_post( $postarr, true );
}

if ( is_wp_error( $post_id ) || (int) $post_id < 1 ) {
	$message = is_wp_error( $post_id ) ? $post_id->get_error_message() : 'unknown error';
	fwrite( STDERR, "Failed to upsert page {$slug}: {$message}\n" );
	exit( 1 );
}

echo (string) (int) $post_id;
