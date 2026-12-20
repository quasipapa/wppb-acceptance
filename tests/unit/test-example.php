<?php
/**
 * Smoke tests for the example plugin bootstrap.
 *
 * @package WPPBACCEPTANCE
 */

/**
 * Tests the example plugin bootstrap.
 */
class Test_Example extends \PHPUnit\Framework\TestCase {

	/**
	 * The version constant matches the plugin header version.
	 *
	 * @return void
	 */
	public function test_version_constant_is_defined(): void {
		$this->assertSame( '0.1.0', WPPBACCEPTANCE_VERSION );
	}

	/**
	 * The block registration callback exists after loading the bootstrap.
	 *
	 * @return void
	 */
	public function test_register_block_function_exists(): void {
		$this->assertTrue(
			function_exists( 'wppb_acceptance_register_block' )
		);
	}
}
