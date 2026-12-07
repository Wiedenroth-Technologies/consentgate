<?php
/**
 * Request context: when ConsentGate must not block or show the banner.
 *
 * @package ConsentGate
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class ConsentGate_Context
 */
class ConsentGate_Context {

	/**
	 * Query keys that indicate a page-builder / live-editor view.
	 *
	 * A matching query var alone never skips blocking unless the user can edit.
	 *
	 * @var array<int, string>
	 */
	private const BUILDER_QUERY_KEYS = array(
		'et_fb',
		'et_pb_preview',
		'et_bfb',
		'elementor-preview',
		'elementor_library',
		'fl_builder',
		'fl_builder_preview',
		'brickspreview',
		'ct_builder',
		'ct_template',
		'vc_editable',
		'vc_action',
		'breakdance',
		'breakdance_iframe',
		'breakdance_data',
		'brizy-edit',
		'brizy_edit',
		'tve',
		'tve_block_preview',
		'fb-edit',
		'so_live_editor',
		'siteorigin_panels_live_editor',
	);

	/**
	 * AJAX action prefixes used by common builders.
	 *
	 * @var array<int, string>
	 */
	private const BUILDER_AJAX_PREFIXES = array(
		'et_',
		'et_fb',
		'elementor',
		'fl_builder',
		'bricks_',
		'oxy_',
		'ct_',
		'vc_',
		'breakdance',
		'brizy',
		'tve_',
		'fusion_',
		'so_panels',
		'siteorigin_panels',
	);

	/**
	 * Whether ConsentGate may rewrite/block scripts and show the banner.
	 */
	public static function should_block(): bool {
		if ( ! ConsentGate_Options::get( 'enabled', true ) ) {
			return false;
		}

		if ( ConsentGate_Frontend::is_scan_request() ) {
			return false;
		}

		if ( self::should_skip_blocking() ) {
			return false;
		}

		return true;
	}

	/**
	 * True when backend, builders, editors, or previews must stay untouched.
	 *
	 * Filter: `consentgate_skip_blocking`.
	 */
	public static function should_skip_blocking(): bool {
		$skip = self::detect_skip();

		/**
		 * Whether ConsentGate should skip all blocking and the consent banner.
		 *
		 * @param bool $skip True to leave the page untouched.
		 */
		return (bool) apply_filters( 'consentgate_skip_blocking', $skip );
	}

	/**
	 * Detect skip contexts without applying the public filter.
	 */
	public static function detect_skip(): bool {
		// Backend / system contexts. is_admin() also covers admin-ajax.php.
		if ( is_admin() ) {
			return true;
		}

		if ( function_exists( 'wp_doing_cron' ) && wp_doing_cron() ) {
			return true;
		}

		if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
			return true;
		}

		if ( function_exists( 'wp_is_serving_rest_request' ) && wp_is_serving_rest_request() ) {
			return true;
		}

		if ( function_exists( 'is_feed' ) && is_feed() ) {
			return true;
		}

		if ( function_exists( 'is_robots' ) && is_robots() ) {
			return true;
		}

		if ( function_exists( 'is_trackback' ) && is_trackback() ) {
			return true;
		}

		if ( function_exists( 'is_embed' ) && is_embed() ) {
			return true;
		}

		/*
		 * Preview, Customizer, builders and editor canvases can be triggered via
		 * public query vars (e.g. ?preview=true). Never trust those without edit rights.
		 */
		if ( ! self::user_can_use_builder() ) {
			return false;
		}

		if ( self::is_preview_context() ) {
			return true;
		}

		if ( function_exists( 'is_customize_preview' ) && is_customize_preview() ) {
			return true;
		}

		if ( self::is_builder_view() ) {
			return true;
		}

		if ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() && self::is_builder_ajax() ) {
			return true;
		}

		if ( self::is_editor_iframe_request() ) {
			return true;
		}

		return false;
	}

	/**
	 * Post preview / revision preview (query vars or is_preview()).
	 *
	 * Presence alone is not a privilege check — callers must gate with user_can_use_builder().
	 */
	public static function is_preview_context(): bool {
		if ( function_exists( 'is_preview' ) && is_preview() ) {
			return true;
		}

		if ( self::has_truthy_query( 'preview' ) ) {
			return true;
		}

		if ( '' !== self::query_value( 'preview_id' ) ) {
			return true;
		}

		if ( isset( $_GET['preview_nonce'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Presence only; capability gated by caller.
			$nonce = sanitize_text_field( wp_unslash( (string) $_GET['preview_nonce'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Presence only; capability gated by caller.
			if ( '' !== $nonce ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Logged-in user who may edit posts or the current post.
	 */
	public static function user_can_use_builder(): bool {
		if ( ! is_user_logged_in() ) {
			return false;
		}

		if ( current_user_can( 'edit_posts' ) ) {
			return true;
		}

		$post_id = self::current_post_id();
		return $post_id > 0 && current_user_can( 'edit_post', $post_id );
	}

	/**
	 * Whether the current request looks like a page builder / live editor.
	 */
	public static function is_builder_view(): bool {
		if ( self::has_builder_query_flag() ) {
			return true;
		}

		if ( function_exists( 'et_core_is_fb_enabled' ) && et_core_is_fb_enabled() ) {
			return true;
		}

		if ( function_exists( 'et_fb_is_enabled' ) && et_fb_is_enabled() ) {
			return true;
		}

		if ( function_exists( 'bricks_is_builder' ) && bricks_is_builder() ) {
			return true;
		}

		if ( function_exists( 'bricks_is_builder_call' ) && bricks_is_builder_call() ) {
			return true;
		}

		if ( class_exists( '\Elementor\Plugin', false ) ) {
			$plugin = \Elementor\Plugin::$instance ?? null;
			if ( is_object( $plugin ) ) {
				if ( isset( $plugin->preview ) && is_object( $plugin->preview ) && method_exists( $plugin->preview, 'is_preview_mode' ) && $plugin->preview->is_preview_mode() ) {
					return true;
				}
				if ( isset( $plugin->editor ) && is_object( $plugin->editor ) && method_exists( $plugin->editor, 'is_edit_mode' ) && $plugin->editor->is_edit_mode() ) {
					return true;
				}
			}
		}

		if ( class_exists( 'FLBuilderModel', false ) && method_exists( 'FLBuilderModel', 'is_builder_active' ) && FLBuilderModel::is_builder_active() ) {
			return true;
		}

		if ( defined( 'SHOW_CT_BUILDER' ) || ( defined( 'OXYGEN_IFRAME' ) && OXYGEN_IFRAME ) ) {
			return true;
		}

		if ( function_exists( '\Breakdance\isRequestFromBuilderIframe' ) && \Breakdance\isRequestFromBuilderIframe() ) {
			return true;
		}

		if ( function_exists( '\Breakdance\isRequestFromBuilderMainWindow' ) && \Breakdance\isRequestFromBuilderMainWindow() ) {
			return true;
		}

		if ( defined( 'BRZY_IS_EDITING' ) || ( function_exists( 'brizy_is_editor' ) && brizy_is_editor() ) ) {
			return true;
		}

		if ( defined( 'TVE_IN_ARCHITECT' ) && TVE_IN_ARCHITECT ) {
			return true;
		}

		if ( function_exists( 'fusion_is_preview_frame' ) && fusion_is_preview_frame() ) {
			return true;
		}

		if ( function_exists( 'fusion_is_builder_frame' ) && fusion_is_builder_frame() ) {
			return true;
		}

		return false;
	}

	/**
	 * Builder-related admin-ajax request.
	 */
	public static function is_builder_ajax(): bool {
		$action = self::request_action();
		if ( '' === $action ) {
			return self::has_builder_query_flag();
		}

		foreach ( self::BUILDER_AJAX_PREFIXES as $prefix ) {
			if ( str_starts_with( $action, $prefix ) ) {
				return true;
			}
		}

		return self::has_builder_query_flag();
	}

	/**
	 * Gutenberg / site-editor iframe or similar canvas request.
	 */
	public static function is_editor_iframe_request(): bool {
		if ( defined( 'IFRAME_REQUEST' ) && IFRAME_REQUEST ) {
			return true;
		}

		$context = self::query_value( 'context' );
		if ( 'edit' === $context ) {
			return true;
		}

		// Block / site editor canvas often sets these.
		if ( '' !== self::query_value( 'wp_site_editor' ) || '' !== self::query_value( 'canvas' ) ) {
			return true;
		}

		return false;
	}

	/**
	 * Whether a known builder query flag is present (sanitized; not a privilege check).
	 */
	public static function has_builder_query_flag(): bool {
		foreach ( self::BUILDER_QUERY_KEYS as $key ) {
			if ( self::has_truthy_query( $key ) ) {
				return true;
			}
		}

		// Bricks uses bricks=run rather than a bare flag.
		if ( 'run' === self::query_value( 'bricks' ) ) {
			return true;
		}

		return false;
	}

	/**
	 * Sanitized query value via sanitize_key.
	 *
	 * @param string $key Query key.
	 */
	public static function query_value( string $key ): string {
		if ( ! isset( $_GET[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only context detection.
			return '';
		}

		return sanitize_key( wp_unslash( (string) $_GET[ $key ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only context detection.
	}

	/**
	 * Whether a query key is present and not an explicit falsey value.
	 *
	 * @param string $key Query key.
	 */
	public static function has_truthy_query( string $key ): bool {
		if ( ! isset( $_GET[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only context detection.
			return false;
		}

		$raw = sanitize_key( wp_unslash( (string) $_GET[ $key ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only context detection.
		if ( '' === $raw ) {
			// Present but empty (e.g. ?et_fb) — treat as active flag.
			return true;
		}

		return ! in_array( $raw, array( '0', 'false', 'no', 'off' ), true );
	}

	/**
	 * Current post ID when available.
	 */
	private static function current_post_id(): int {
		$post_id = self::query_value( 'post' );
		if ( '' !== $post_id && ctype_digit( $post_id ) ) {
			return (int) $post_id;
		}

		$preview_id = self::query_value( 'preview_id' );
		if ( '' !== $preview_id && ctype_digit( $preview_id ) ) {
			return (int) $preview_id;
		}

		$elementor = self::query_value( 'elementor-preview' );
		if ( '' !== $elementor && ctype_digit( $elementor ) ) {
			return (int) $elementor;
		}

		if ( function_exists( 'get_the_ID' ) ) {
			$id = (int) get_the_ID();
			if ( $id > 0 ) {
				return $id;
			}
		}

		return 0;
	}

	/**
	 * Sanitized AJAX / admin-post action name.
	 */
	private static function request_action(): string {
		if ( isset( $_REQUEST['action'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only context detection.
			return sanitize_key( wp_unslash( (string) $_REQUEST['action'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only context detection.
		}

		return '';
	}
}
