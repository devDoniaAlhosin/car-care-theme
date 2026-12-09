<?php
/**
 * Theme bootstrap — registers services.
 *
 * @package SolarPro
 */

declare(strict_types=1);

namespace SolarPro\Core;

use SolarPro\Assets\Enqueue;
use SolarPro\Blocks\RegisterBlocks;
use SolarPro\Performance\Cleanup;
use SolarPro\Security\Hardening;
use SolarPro\Setup\SkipLink;
use SolarPro\Setup\ThemeSupports;

defined( 'ABSPATH' ) || exit;

final class Theme {

	/**
	 * Ordered list of Registrable services.
	 *
	 * @var class-string<Registrable>[]
	 */
	private const SERVICES = array(
		ThemeSupports::class,
		SkipLink::class,
		Enqueue::class,
		RegisterBlocks::class,
		Hardening::class,
		Cleanup::class,
	);

	/**
	 * Boot all theme services.
	 */
	public function boot(): void {
		foreach ( self::SERVICES as $service ) {
			( new $service() )->register();
		}
	}
}
