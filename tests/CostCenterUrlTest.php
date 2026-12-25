<?php
/**
 * Tests for the global cost center list URL setting.
 *
 * Compatible with PHP 8.1 and PHPUnit 9.5+
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

class CostCenterUrlTest extends TestCase {

	protected function setUp(): void {
		if ( ! function_exists( 'ter_sanitize_config' ) ) {
			require_once dirname( __DIR__ ) . '/includes/settings-admin.php';
		}
	}

	public function test_valid_https_url_is_kept(): void {
		$out = ter_sanitize_config( array( 'cost_center_list_url' => 'https://example.org/kst.pdf' ) );
		$this->assertSame( 'https://example.org/kst.pdf', $out['cost_center_list_url'] );
	}

	public function test_javascript_url_is_rejected(): void {
		$out = ter_sanitize_config( array( 'cost_center_list_url' => 'javascript:alert(1)' ) );
		$this->assertSame( '', $out['cost_center_list_url'] );
	}

	public function test_ftp_url_is_rejected(): void {
		$out = ter_sanitize_config( array( 'cost_center_list_url' => 'ftp://x/y.pdf' ) );
		$this->assertSame( '', $out['cost_center_list_url'] );
	}

	public function test_default_is_empty(): void {
		$defaults = ter_get_default_config();
		$this->assertArrayHasKey( 'cost_center_list_url', $defaults );
		$this->assertSame( '', $defaults['cost_center_list_url'] );
		$this->assertArrayHasKey( 'label_cost_center_list', $defaults );
	}
}
