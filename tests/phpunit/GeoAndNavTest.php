<?php
/**
 * Geo region helpers and nav open-URL detection.
 *
 * @package ConsentGate
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * Covers ConsentGate_Geo and ConsentGate_Nav.
 */
final class GeoAndNavTest extends TestCase {

	protected function setUp(): void {
		parent::setUp();
		ConsentGate_Test_Wp_State::reset();
	}

	public function test_geo_without_trust_headers_treats_as_eu(): void {
		ConsentGate_Test_Wp_State::$data['options'][ CONSENTGATE_OPTION_KEY ] = array(
			'trust_geo_headers' => false,
		);
		$this->assertSame( '', ConsentGate_Geo::visitor_country() );
		$this->assertTrue( ConsentGate_Geo::visitor_in_eu() );
	}

	public function test_geo_with_cloudflare_header(): void {
		ConsentGate_Test_Wp_State::$data['options'][ CONSENTGATE_OPTION_KEY ] = array(
			'trust_geo_headers' => true,
		);
		ConsentGate_Options::flush_cache();
		$_SERVER['HTTP_CF_IPCOUNTRY'] = 'DE';
		$this->assertSame( 'DE', ConsentGate_Geo::visitor_country() );
		$this->assertTrue( ConsentGate_Geo::visitor_in_eu() );

		$_SERVER['HTTP_CF_IPCOUNTRY'] = 'US';
		$this->assertSame( 'US', ConsentGate_Geo::visitor_country() );
		$this->assertFalse( ConsentGate_Geo::visitor_in_eu() );
	}

	public function test_geo_ignores_placeholder_codes(): void {
		ConsentGate_Test_Wp_State::$data['options'][ CONSENTGATE_OPTION_KEY ] = array(
			'trust_geo_headers' => true,
		);
		ConsentGate_Options::flush_cache();
		$_SERVER['HTTP_CF_IPCOUNTRY'] = 'XX';
		$this->assertSame( '', ConsentGate_Geo::visitor_country() );
		$this->assertTrue( ConsentGate_Geo::visitor_in_eu() );
	}

	public function test_nav_is_open_url(): void {
		$this->assertTrue( ConsentGate_Nav::is_open_url( '#consentgate' ) );
		$this->assertTrue( ConsentGate_Nav::is_open_url( 'https://example.com/page#consentgate' ) );
		$this->assertFalse( ConsentGate_Nav::is_open_url( '' ) );
		$this->assertFalse( ConsentGate_Nav::is_open_url( 'https://example.com/page#other' ) );
		$this->assertFalse( ConsentGate_Nav::is_open_url( '/cookies' ) );
	}
}
