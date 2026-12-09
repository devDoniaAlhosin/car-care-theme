<?php
/**
 * Lightweight security hardening.
 *
 * @package SolarPro
 */

declare(strict_types=1);

namespace SolarPro\Security;

use SolarPro\Core\Registrable;

defined( 'ABSPATH' ) || exit;

final class Hardening implements Registrable {

	/**
	 * Register hooks.
	 */
	public function register(): void {
		add_filter( 'xmlrpc_enabled', '__return_false' );
		add_filter( 'wp_headers', array( $this, 'security_headers' ) );
		remove_action( 'wp_head', 'wp_generator' );
	}

	/**
	 * Send conservative security headers on front-end responses.
	 *
	 * @param array<string, string> $headers Existing headers.
	 * @return array<string, string>
	 */
	public function security_headers( array $headers ): array {
		if ( is_admin() ) {
			return $headers;
		}

		$headers['X-Content-Type-Options'] = 'nosniff';
		$headers['Referrer-Policy']        = 'strict-origin-when-cross-origin';
		$headers['X-Frame-Options']        = 'SAMEORIGIN';

		return $headers;
	}
}
