<?php
/**
 * Google Consent Mode boot script.
 *
 * @package ConsentGate
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * Covers ConsentGate_Consent_Mode::boot_script.
 */
final class ConsentModeTest extends TestCase {

	protected function setUp(): void {
		parent::setUp();
		ConsentGate_Test_Wp_State::reset();
	}

	public function test_boot_script_defaults_denied_and_restores_local_storage(): void {
		ConsentGate_Test_Wp_State::$data['options'][ CONSENTGATE_OPTION_KEY ] = array(
			'url_passthrough'              => true,
			'google_advanced_consent_mode' => false,
		);

		$script = ConsentGate_Consent_Mode::boot_script();

		$this->assertStringContainsString( 'ad_storage:"denied"', $script );
		$this->assertStringContainsString( 'analytics_storage:"denied"', $script );
		$this->assertStringContainsString( 'wait_for_update:500', $script );
		$this->assertStringContainsString( 'url_passthrough",true', $script );
		$this->assertStringContainsString( 'localStorage.getItem("consentgate.v1")', $script );
		$this->assertStringContainsString( '__CONSENTGATE_RESTORED__', $script );
	}

	public function test_advanced_consent_mode_increases_wait(): void {
		ConsentGate_Test_Wp_State::$data['options'][ CONSENTGATE_OPTION_KEY ] = array(
			'url_passthrough'              => false,
			'google_advanced_consent_mode' => true,
		);
		ConsentGate_Options::flush_cache();

		$script = ConsentGate_Consent_Mode::boot_script();
		$this->assertStringContainsString( 'wait_for_update:2000', $script );
		$this->assertStringContainsString( 'url_passthrough",false', $script );
	}
}
