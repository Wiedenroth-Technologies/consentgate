<?php
/**
 * iframe gate decision (catalog + allowlist).
 *
 * @package ConsentGate
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * Covers ConsentGate_Frontend::iframe_gate_decision.
 */
final class FrontendIframeGateTest extends TestCase {

	protected function setUp(): void {
		parent::setUp();
		ConsentGate_Test_Wp_State::reset();
		ConsentGate_Test_Wp_State::$data['options'][ CONSENTGATE_OPTION_KEY ] = array(
			'enabled'                  => true,
			'block_external_embeds'    => true,
			'external_embed_allowlist' => array(),
			'purpose_statistics'       => 'with_consent',
			'purpose_marketing'        => 'with_consent',
			'purpose_preferences'      => 'with_consent',
		);
	}

	public function test_skips_non_http_and_relative(): void {
		$this->assertNull( ConsentGate_Frontend::iframe_gate_decision( 'about:blank' ) );
		$this->assertNull( ConsentGate_Frontend::iframe_gate_decision( 'javascript:void(0)' ) );
		$this->assertNull( ConsentGate_Frontend::iframe_gate_decision( '#section' ) );
		$this->assertNull( ConsentGate_Frontend::iframe_gate_decision( 'data:text/html,hi' ) );
		$this->assertNull( ConsentGate_Frontend::iframe_gate_decision( '/local/path' ) );
	}

	public function test_skips_same_site_host(): void {
		$this->assertNull(
			ConsentGate_Frontend::iframe_gate_decision( 'https://example.com/embed/widget' )
		);
		$this->assertNull(
			ConsentGate_Frontend::iframe_gate_decision( 'https://www.example.com/embed/widget' )
		);
	}

	public function test_gates_youtube_as_marketing(): void {
		$decision = ConsentGate_Frontend::iframe_gate_decision( 'https://www.youtube.com/embed/abc' );
		$this->assertIsArray( $decision );
		$this->assertSame( 'marketing', $decision['category'] );
		$this->assertSame( 'youtube', $decision['kind'] );
		$this->assertSame( 'youtube.com', $decision['host'] );
	}

	public function test_unknown_external_gated_as_external_content(): void {
		$decision = ConsentGate_Frontend::iframe_gate_decision( 'https://weird-tracker.example.org/frame' );
		$this->assertIsArray( $decision );
		$this->assertSame( 'external_content', $decision['kind'] );
		$this->assertSame( 'marketing', $decision['category'] );
	}

	public function test_allowlist_bypasses_unknown_external(): void {
		ConsentGate_Test_Wp_State::$data['options'][ CONSENTGATE_OPTION_KEY ]['external_embed_allowlist'] = array(
			'*.example.org',
		);
		ConsentGate_Options::flush_cache();

		$this->assertNull(
			ConsentGate_Frontend::iframe_gate_decision( 'https://weird-tracker.example.org/frame' )
		);
	}

	public function test_block_external_embeds_off_allows_unknown(): void {
		ConsentGate_Test_Wp_State::$data['options'][ CONSENTGATE_OPTION_KEY ]['block_external_embeds'] = false;
		ConsentGate_Options::flush_cache();

		$this->assertNull(
			ConsentGate_Frontend::iframe_gate_decision( 'https://weird-tracker.example.org/frame' )
		);
	}
}
