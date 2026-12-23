<?php
/**
 * Options sanitizers and allowlist matching.
 *
 * @package ConsentGate
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * Covers ConsentGate_Options pure helpers.
 */
final class OptionsSanitizeTest extends TestCase {

	protected function setUp(): void {
		parent::setUp();
		ConsentGate_Test_Wp_State::reset();
	}

	public function test_sanitize_policy(): void {
		$this->assertSame( 'without_consent', ConsentGate_Options::sanitize_policy( 'without_consent' ) );
		$this->assertSame( 'with_consent', ConsentGate_Options::sanitize_policy( 'with_consent' ) );
		$this->assertSame( 'with_consent', ConsentGate_Options::sanitize_policy( 'bogus' ) );
	}

	public function test_sanitize_category(): void {
		$this->assertSame( 'necessary', ConsentGate_Options::sanitize_category( 'necessary' ) );
		$this->assertSame( 'statistics', ConsentGate_Options::sanitize_category( 'statistics' ) );
		$this->assertSame( 'marketing', ConsentGate_Options::sanitize_category( 'marketing' ) );
		$this->assertSame( 'preferences', ConsentGate_Options::sanitize_category( 'preferences' ) );
		$this->assertSame( 'marketing', ConsentGate_Options::sanitize_category( 'tracking' ) );
	}

	public function test_locale_from_tag(): void {
		$this->assertSame( 'de', ConsentGate_Options::locale_from_tag( 'de_DE' ) );
		$this->assertSame( 'de', ConsentGate_Options::locale_from_tag( 'de_DE_formal' ) );
		$this->assertSame( 'en', ConsentGate_Options::locale_from_tag( 'en_US' ) );
		$this->assertSame( 'en', ConsentGate_Options::locale_from_tag( 'en_GB' ) );
		$this->assertSame( '', ConsentGate_Options::locale_from_tag( 'fr_FR' ) );
	}

	public function test_sanitize_allowlist_host(): void {
		$this->assertSame( 'example.com', ConsentGate_Options::sanitize_allowlist_host( 'https://www.Example.com/path' ) );
		$this->assertSame( 'example.com', ConsentGate_Options::sanitize_allowlist_host( 'www.example.com' ) );
		$this->assertSame( '*.example.com', ConsentGate_Options::sanitize_allowlist_host( '*.Example.com' ) );
		$this->assertSame( '', ConsentGate_Options::sanitize_allowlist_host( 'localhost' ) );
		$this->assertSame( '', ConsentGate_Options::sanitize_allowlist_host( '' ) );
	}

	public function test_host_matches_allowlist_entry(): void {
		$this->assertTrue( ConsentGate_Options::host_matches_allowlist_entry( 'cdn.example.com', 'example.com' ) );
		$this->assertTrue( ConsentGate_Options::host_matches_allowlist_entry( 'example.com', 'example.com' ) );
		$this->assertTrue( ConsentGate_Options::host_matches_allowlist_entry( 'a.b.example.com', '*.example.com' ) );
		$this->assertFalse( ConsentGate_Options::host_matches_allowlist_entry( 'evil.com', 'example.com' ) );
		$this->assertFalse( ConsentGate_Options::host_matches_allowlist_entry( 'example.com.evil.net', 'example.com' ) );
	}

	public function test_default_texts_have_required_keys(): void {
		$de = ConsentGate_Options::default_texts_de();
		$en = ConsentGate_Options::default_texts_en();
		foreach ( array( 'title', 'acceptAll', 'rejectAll', 'customize', 'save' ) as $key ) {
			$this->assertArrayHasKey( $key, $de );
			$this->assertArrayHasKey( $key, $en );
			$this->assertNotSame( '', $de[ $key ] );
			$this->assertNotSame( '', $en[ $key ] );
		}
	}
}
