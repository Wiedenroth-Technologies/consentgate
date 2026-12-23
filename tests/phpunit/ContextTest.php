<?php
/**
 * Context skip rules (ported from prove-context-skip.php).
 *
 * @package ConsentGate
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * Covers ConsentGate_Context without a WordPress bootstrap.
 */
final class ContextTest extends TestCase {

	protected function setUp(): void {
		parent::setUp();
		ConsentGate_Test_Wp_State::reset();
	}

	private function as_editor(): void {
		ConsentGate_Test_Wp_State::$data['logged_in']          = true;
		ConsentGate_Test_Wp_State::$data['caps']['edit_posts'] = true;
	}

	public function test_frontend_visitor_is_not_skipped(): void {
		$this->assertFalse( ConsentGate_Context::detect_skip() );
	}

	public function test_admin_skips_blocking(): void {
		ConsentGate_Test_Wp_State::$data['is_admin'] = true;
		$this->assertTrue( ConsentGate_Context::detect_skip() );
	}

	public function test_anonymous_preview_does_not_skip(): void {
		$_GET['preview'] = 'true';
		ConsentGate_Test_Wp_State::$data['is_preview'] = true;
		$this->assertFalse( ConsentGate_Context::detect_skip() );
		$this->assertTrue( ConsentGate_Context::is_preview_context() );
	}

	public function test_anonymous_builder_flags_do_not_skip(): void {
		$_GET['et_fb'] = '1';
		$this->assertFalse( ConsentGate_Context::detect_skip() );

		ConsentGate_Test_Wp_State::reset();
		$_GET['elementor-preview'] = '1';
		$this->assertFalse( ConsentGate_Context::detect_skip() );

		ConsentGate_Test_Wp_State::reset();
		$_GET['fl_builder'] = '1';
		$this->assertFalse( ConsentGate_Context::detect_skip() );
	}

	public function test_editor_with_preview_skips(): void {
		$this->as_editor();
		$_GET['preview'] = 'true';
		ConsentGate_Test_Wp_State::$data['is_preview'] = true;
		$this->assertTrue( ConsentGate_Context::detect_skip() );
	}

	public function test_editor_with_builder_flags_skips(): void {
		$this->as_editor();
		$_GET['bricks'] = 'run';
		$this->assertTrue( ConsentGate_Context::detect_skip() );
	}

	public function test_editor_on_normal_frontend_is_not_skipped(): void {
		$this->as_editor();
		$this->assertFalse( ConsentGate_Context::detect_skip() );
	}

	public function test_query_value_is_sanitized(): void {
		$_GET['et_fb'] = '1<script>';
		$this->assertSame( '1script', ConsentGate_Context::query_value( 'et_fb' ) );
	}

	public function test_skip_blocking_filter_can_force_skip(): void {
		ConsentGate_Test_Wp_State::$data['filters']['consentgate_skip_blocking'] = static function ( $skip ) {
			unset( $skip );
			return true;
		};
		$this->assertTrue( ConsentGate_Context::should_skip_blocking() );
	}

	public function test_builder_ajax_requires_edit_capability(): void {
		ConsentGate_Test_Wp_State::$data['doing_ajax'] = true;
		$_REQUEST['action'] = 'et_fb_ajax_render';
		$this->assertFalse( ConsentGate_Context::detect_skip() );

		ConsentGate_Test_Wp_State::reset();
		$this->as_editor();
		ConsentGate_Test_Wp_State::$data['doing_ajax'] = true;
		$_REQUEST['action'] = 'et_fb_ajax_render';
		$this->assertTrue( ConsentGate_Context::detect_skip() );
	}
}
