<?php
/**
 * Catalog matching and key normalization.
 *
 * @package ConsentGate
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * Covers ConsentGate_Catalog pure helpers.
 */
final class CatalogTest extends TestCase {

	protected function setUp(): void {
		parent::setUp();
		ConsentGate_Test_Wp_State::reset();
	}

	public function test_canonical_key_aliases(): void {
		$this->assertSame( 'google_analytics', ConsentGate_Catalog::canonical_key( 'ga' ) );
		$this->assertSame( 'google_analytics', ConsentGate_Catalog::canonical_key( 'ga4' ) );
		$this->assertSame( 'google_analytics', ConsentGate_Catalog::canonical_key( 'google-analytics' ) );
		$this->assertSame( 'meta_pixel', ConsentGate_Catalog::canonical_key( 'facebook' ) );
		$this->assertSame( 'meta_pixel', ConsentGate_Catalog::canonical_key( 'meta' ) );
		$this->assertSame( 'matomo', ConsentGate_Catalog::canonical_key( 'piwik' ) );
		$this->assertSame( 'youtube', ConsentGate_Catalog::canonical_key( 'youtube' ) );
	}

	public function test_by_key_resolves_alias(): void {
		$entry = ConsentGate_Catalog::by_key( 'ga4' );
		$this->assertIsArray( $entry );
		$this->assertSame( 'google_analytics', $entry['key'] );
		$this->assertSame( 'statistics', $entry['category'] );
	}

	public function test_entry_for_src_matches_hosts(): void {
		$yt = ConsentGate_Catalog::entry_for_src( 'https://www.youtube.com/embed/abc123' );
		$this->assertIsArray( $yt );
		$this->assertSame( 'youtube', $yt['key'] );

		$ga = ConsentGate_Catalog::entry_for_src( 'https://www.google-analytics.com/analytics.js' );
		$this->assertIsArray( $ga );
		$this->assertSame( 'google_analytics', $ga['key'] );

		$maps = ConsentGate_Catalog::entry_for_src( 'https://maps.googleapis.com/maps/api/js?key=x' );
		$this->assertIsArray( $maps );
		$this->assertSame( 'google_maps', $maps['key'] );
	}

	public function test_covers_and_empty_src(): void {
		$this->assertTrue( ConsentGate_Catalog::covers( 'https://player.vimeo.com/video/1' ) );
		$this->assertFalse( ConsentGate_Catalog::covers( '' ) );
		$this->assertNull( ConsentGate_Catalog::entry_for_src( '' ) );
	}

	public function test_logo_file_fallback(): void {
		$this->assertSame( 'logo-google-ads.svg', ConsentGate_Catalog::logo_file( 'google_ads' ) );
		$this->assertSame( 'logo-placeholder.svg', ConsentGate_Catalog::logo_file( 'unknown_service' ) );
	}

	public function test_label_locale(): void {
		$this->assertSame(
			'WordPress (session, security)',
			ConsentGate_Catalog::label( 'wordpress_essential', 'WordPress (Sitzung, Sicherheit)', 'en' )
		);
		$this->assertSame(
			'WordPress (Sitzung, Sicherheit)',
			ConsentGate_Catalog::label( 'wordpress_essential', 'WordPress (Sitzung, Sicherheit)', 'de' )
		);
	}
}
