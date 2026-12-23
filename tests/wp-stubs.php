<?php
/**
 * Minimal WordPress stubs for ConsentGate unit tests (no DB).
 *
 * @package ConsentGate
 */

declare(strict_types=1);

if ( ! defined( 'ARRAY_A' ) ) {
	define( 'ARRAY_A', 'ARRAY_A' );
}
if ( ! defined( 'OBJECT' ) ) {
	define( 'OBJECT', 'OBJECT' );
}

/**
 * Mutable WordPress function stubs for focused unit tests.
 */
final class ConsentGate_Test_Wp_State {
	/** @var array<string, mixed> */
	public static array $data = array();

	public static function reset(): void {
		self::$data = array(
			'is_admin'           => false,
			'doing_cron'         => false,
			'doing_ajax'         => false,
			'customize_preview'  => false,
			'is_preview'         => false,
			'is_feed'            => false,
			'logged_in'          => false,
			'caps'               => array(),
			'filters'            => array(),
			'options'            => array(),
			'home_url'           => 'https://example.com',
			'services_included'  => array(),
			'trust_geo_headers'  => false,
			'block_external'     => true,
			'allowlist'          => array(),
			'purpose_statistics' => 'with_consent',
			'purpose_marketing'  => 'with_consent',
			'purpose_preferences'=> 'with_consent',
			'url_passthrough'    => true,
			'advanced_consent'   => false,
			'salt'               => 'test-auth-salt',
			'service_rows'       => array(),
		);
		$_GET     = array();
		$_REQUEST = array();
		$_SERVER  = array_intersect_key(
			$_SERVER,
			array_flip( array( 'PHP_SELF', 'SCRIPT_NAME', 'REQUEST_URI', 'SERVER_NAME', 'SERVER_PORT', 'HTTP_HOST' ) )
		);

		global $wpdb;
		$wpdb = new ConsentGate_Test_Wpdb();

		if ( class_exists( 'ConsentGate_Options', false ) ) {
			ConsentGate_Options::flush_cache();
		}
	}
}

/**
 * Minimal $wpdb stand-in for ConsentGate_Services reads.
 */
final class ConsentGate_Test_Wpdb {
	/** @var string */
	public $prefix = 'wp_';

	/**
	 * @param string $query Query.
	 * @return string
	 */
	public function prepare( $query, ...$args ) {
		unset( $args );
		return (string) $query;
	}

	/**
	 * @param string $query  Query.
	 * @param string $output Output type.
	 * @return array<int, array<string, mixed>>
	 */
	public function get_results( $query, $output = OBJECT ) {
		unset( $query, $output );
		return ConsentGate_Test_Wp_State::$data['service_rows'];
	}
}

ConsentGate_Test_Wp_State::reset();

if ( ! function_exists( 'apply_filters' ) ) {
	/**
	 * @param string $hook  Hook.
	 * @param mixed  $value Value.
	 * @return mixed
	 */
	function apply_filters( $hook, $value ) {
		if ( isset( ConsentGate_Test_Wp_State::$data['filters'][ $hook ] ) && is_callable( ConsentGate_Test_Wp_State::$data['filters'][ $hook ] ) ) {
			return ( ConsentGate_Test_Wp_State::$data['filters'][ $hook ] )( $value );
		}
		return $value;
	}
}

if ( ! function_exists( 'is_admin' ) ) {
	/**
	 * @return bool
	 */
	function is_admin() {
		return (bool) ConsentGate_Test_Wp_State::$data['is_admin'];
	}
}

if ( ! function_exists( 'wp_doing_cron' ) ) {
	/**
	 * @return bool
	 */
	function wp_doing_cron() {
		return (bool) ConsentGate_Test_Wp_State::$data['doing_cron'];
	}
}

if ( ! function_exists( 'wp_doing_ajax' ) ) {
	/**
	 * @return bool
	 */
	function wp_doing_ajax() {
		return (bool) ConsentGate_Test_Wp_State::$data['doing_ajax'];
	}
}

if ( ! function_exists( 'is_customize_preview' ) ) {
	/**
	 * @return bool
	 */
	function is_customize_preview() {
		return (bool) ConsentGate_Test_Wp_State::$data['customize_preview'];
	}
}

if ( ! function_exists( 'is_preview' ) ) {
	/**
	 * @return bool
	 */
	function is_preview() {
		return (bool) ConsentGate_Test_Wp_State::$data['is_preview'];
	}
}

if ( ! function_exists( 'is_feed' ) ) {
	/**
	 * @return bool
	 */
	function is_feed() {
		return (bool) ConsentGate_Test_Wp_State::$data['is_feed'];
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
		return (bool) ConsentGate_Test_Wp_State::$data['logged_in'];
	}
}

if ( ! function_exists( 'current_user_can' ) ) {
	/**
	 * @param string $cap Capability.
	 * @param mixed  ...$args Optional.
	 * @return bool
	 */
	function current_user_can( $cap, ...$args ) {
		unset( $args );
		return ! empty( ConsentGate_Test_Wp_State::$data['caps'][ $cap ] );
	}
}

if ( ! function_exists( 'wp_unslash' ) ) {
	/**
	 * @param mixed $value Value.
	 * @return mixed
	 */
	function wp_unslash( $value ) {
		return is_string( $value ) ? stripslashes( $value ) : $value;
	}
}

if ( ! function_exists( 'sanitize_key' ) ) {
	/**
	 * @param string $key Key.
	 * @return string
	 */
	function sanitize_key( $key ) {
		$key = strtolower( (string) $key );
		return preg_replace( '/[^a-z0-9_\-]/', '', $key ) ?? '';
	}
}

if ( ! function_exists( 'sanitize_text_field' ) ) {
	/**
	 * @param string $str Value.
	 * @return string
	 */
	function sanitize_text_field( $str ) {
		return trim( strip_tags( (string) $str ) );
	}
}

if ( ! function_exists( 'sanitize_email' ) ) {
	/**
	 * @param string $email Email.
	 * @return string
	 */
	function sanitize_email( $email ) {
		return filter_var( (string) $email, FILTER_SANITIZE_EMAIL ) ?: '';
	}
}

if ( ! function_exists( 'is_email' ) ) {
	/**
	 * @param string $email Email.
	 * @return string|false
	 */
	function is_email( $email ) {
		return filter_var( (string) $email, FILTER_VALIDATE_EMAIL ) ?: false;
	}
}

if ( ! function_exists( 'sanitize_hex_color' ) ) {
	/**
	 * @param string $color Color.
	 * @return string|null
	 */
	function sanitize_hex_color( $color ) {
		$color = (string) $color;
		if ( preg_match( '/^#([A-Fa-f0-9]{3}){1,2}$/', $color ) ) {
			return $color;
		}
		return null;
	}
}

if ( ! function_exists( 'esc_url_raw' ) ) {
	/**
	 * @param string $url URL.
	 * @return string
	 */
	function esc_url_raw( $url ) {
		return filter_var( (string) $url, FILTER_SANITIZE_URL ) ?: '';
	}
}

if ( ! function_exists( 'wp_parse_url' ) ) {
	/**
	 * @param string   $url       URL.
	 * @param int|null $component Component.
	 * @return mixed
	 */
	function wp_parse_url( $url, $component = -1 ) {
		// phpcs:ignore WordPress.WP.AlternativeFunctions.parse_url_parse_url -- test stub.
		return parse_url( $url, $component );
	}
}

if ( ! function_exists( 'home_url' ) ) {
	/**
	 * @param string $path Path.
	 * @return string
	 */
	function home_url( $path = '' ) {
		$home = rtrim( (string) ConsentGate_Test_Wp_State::$data['home_url'], '/' );
		$path = (string) $path;
		if ( '' === $path ) {
			return $home;
		}
		return $home . '/' . ltrim( $path, '/' );
	}
}

if ( ! function_exists( 'get_option' ) ) {
	/**
	 * @param string $key     Option key.
	 * @param mixed  $default Default.
	 * @return mixed
	 */
	function get_option( $key, $default = false ) {
		return ConsentGate_Test_Wp_State::$data['options'][ $key ] ?? $default;
	}
}

if ( ! function_exists( 'update_option' ) ) {
	/**
	 * @param string $key   Option key.
	 * @param mixed  $value Value.
	 * @param mixed  $autoload Autoload.
	 * @return bool
	 */
	function update_option( $key, $value, $autoload = null ) {
		unset( $autoload );
		ConsentGate_Test_Wp_State::$data['options'][ $key ] = $value;
		return true;
	}
}

if ( ! function_exists( 'wp_parse_args' ) ) {
	/**
	 * @param mixed                $args     Args.
	 * @param array<string, mixed> $defaults Defaults.
	 * @return array<string, mixed>
	 */
	function wp_parse_args( $args, $defaults = array() ) {
		if ( is_object( $args ) ) {
			$args = get_object_vars( $args );
		} elseif ( ! is_array( $args ) ) {
			parse_str( (string) $args, $args );
		}
		return array_merge( $defaults, $args );
	}
}

if ( ! function_exists( 'wp_salt' ) ) {
	/**
	 * @param string $scheme Scheme.
	 * @return string
	 */
	function wp_salt( $scheme = 'auth' ) {
		unset( $scheme );
		return (string) ConsentGate_Test_Wp_State::$data['salt'];
	}
}

if ( ! function_exists( '__' ) ) {
	/**
	 * @param string $text   Text.
	 * @param string $domain Domain.
	 * @return string
	 */
	function __( $text, $domain = 'default' ) {
		unset( $domain );
		return (string) $text;
	}
}

if ( ! function_exists( 'esc_html__' ) ) {
	/**
	 * @param string $text   Text.
	 * @param string $domain Domain.
	 * @return string
	 */
	function esc_html__( $text, $domain = 'default' ) {
		return __( $text, $domain );
	}
}
