<?php
/**
 * Accessible skip link.
 *
 * @package SolarPro
 */

declare(strict_types=1);

namespace SolarPro\Setup;

use SolarPro\Core\Registrable;

defined( 'ABSPATH' ) || exit;

final class SkipLink implements Registrable {

	/**
	 * Register hooks.
	 */
	public function register(): void {
		add_action( 'wp_body_open', array( $this, 'render' ), 5 );
	}

	/**
	 * Print skip-to-content link.
	 */
	public function render(): void {
		printf(
			'<a class="solarpro-skip-link" href="#wp--skip-link--target">%s</a>',
			esc_html__( 'Skip to content', 'solarpro' )
		);
	}
}
