<?php
/**
 * Registrable service contract.
 *
 * @package SolarPro
 */

declare(strict_types=1);

namespace SolarPro\Core;

defined( 'ABSPATH' ) || exit;

interface Registrable {

	/**
	 * Hook the service into WordPress.
	 */
	public function register(): void;
}
