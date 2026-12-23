<?php
/**
 * Widget registry matching.
 *
 * @package ConsentGate
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * Covers ConsentGate_Widgets.
 */
final class WidgetsTest extends TestCase {

	public function test_embed_keys_include_core_and_registry(): void {
		$keys = ConsentGate_Widgets::embed_keys();
		$this->assertContains( 'google_maps', $keys );
		$this->assertContains( 'youtube', $keys );
		$this->assertContains( 'external_content', $keys );
		$this->assertContains( 'apple_maps', $keys );
		$this->assertContains( 'calendly', $keys );
	}

	public function test_widget_for_library_src(): void {
		$ig = ConsentGate_Widgets::widget_for_library_src( 'https://www.instagram.com/embed.js' );
		$this->assertIsArray( $ig );
		$this->assertSame( 'instagram', $ig['id'] );

		$tw = ConsentGate_Widgets::widget_for_library_src( 'https://platform.twitter.com/widgets.js' );
		$this->assertIsArray( $tw );
		$this->assertSame( 'twitter', $tw['id'] );

		$this->assertNull( ConsentGate_Widgets::widget_for_library_src( '' ) );
		$this->assertNull( ConsentGate_Widgets::widget_for_library_src( 'https://example.com/app.js' ) );
	}

	public function test_widget_for_inline_mapkit_and_self_scripts(): void {
		$mapkit = ConsentGate_Widgets::widget_for_inline( 'mapkit.init({ authorizationCallback: function(){} });' );
		$this->assertIsArray( $mapkit );
		$this->assertSame( 'apple_maps', $mapkit['id'] );

		$calendly = ConsentGate_Widgets::widget_for_inline( 'Calendly.initInlineWidget({ url: "x" });' );
		$this->assertIsArray( $calendly );
		$this->assertSame( 'calendly', $calendly['id'] );

		$this->assertNull(
			ConsentGate_Widgets::widget_for_inline( 'window.__CONSENTGATE__ = {}; mapkit.init({});' )
		);
	}
}
