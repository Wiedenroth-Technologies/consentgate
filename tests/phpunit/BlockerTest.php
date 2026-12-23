<?php
/**
 * Blocker host extraction and category resolution.
 *
 * @package ConsentGate
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * Covers ConsentGate_Blocker helpers without a WordPress DB.
 */
final class BlockerTest extends TestCase {

	protected function setUp(): void {
		parent::setUp();
		ConsentGate_Test_Wp_State::reset();
	}

	public function test_hosts_from_evidence_extracts_urls(): void {
		$hosts = ConsentGate_Blocker::hosts_from_evidence(
			'Seen on https://www.Hotjar.com/script.js and https://static.hotjar.com/c.js'
		);
		$this->assertContains( 'hotjar.com', $hosts );
		$this->assertContains( 'static.hotjar.com', $hosts );
	}

	public function test_hosts_from_evidence_bare_host(): void {
		$hosts = ConsentGate_Blocker::hosts_from_evidence( 'cdn.example.com' );
		$this->assertSame( array( 'cdn.example.com' ), $hosts );
	}

	public function test_category_for_key_uses_catalog_defaults(): void {
		$this->assertSame( 'marketing', ConsentGate_Blocker::category_for_key( 'youtube' ) );
		$this->assertSame( 'statistics', ConsentGate_Blocker::category_for_key( 'google_analytics' ) );
		$this->assertSame( '', ConsentGate_Blocker::category_for_key( 'wordpress_essential' ) );
		$this->assertSame( '', ConsentGate_Blocker::category_for_key( 'does_not_exist' ) );
	}

	public function test_category_for_key_respects_stored_service_override(): void {
		ConsentGate_Test_Wp_State::$data['service_rows'] = array(
			array(
				'service_key' => 'youtube',
				'category'    => 'preferences',
				'policy'      => 'with_consent',
				'included'    => 1,
			),
		);

		$this->assertSame( 'preferences', ConsentGate_Blocker::category_for_key( 'youtube' ) );
	}

	public function test_category_for_key_empty_when_without_consent(): void {
		ConsentGate_Test_Wp_State::$data['service_rows'] = array(
			array(
				'service_key' => 'youtube',
				'category'    => 'marketing',
				'policy'      => 'without_consent',
				'included'    => 1,
			),
		);

		$this->assertSame( '', ConsentGate_Blocker::category_for_key( 'youtube' ) );
	}

	public function test_category_for_embed_youtube(): void {
		$this->assertSame(
			'marketing',
			ConsentGate_Blocker::category_for_embed( 'https://www.youtube.com/embed/dQw4w9WgXcQ' )
		);
	}

	public function test_category_for_src_from_rules(): void {
		ConsentGate_Test_Wp_State::$data['service_rows'] = array();
		$cat = ConsentGate_Blocker::category_for_src( 'https://www.google-analytics.com/g/collect' );
		$this->assertSame( 'statistics', $cat );
	}
}
