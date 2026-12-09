<?php
/**
 * SolarPro theme bootstrap.
 *
 * @package SolarPro
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$solarpro_autoload = __DIR__ . '/vendor/autoload.php';

if ( is_readable( $solarpro_autoload ) ) {
	require $solarpro_autoload;
} else {
	spl_autoload_register(
		static function ( string $class ): void {
			$prefix = 'SolarPro\\';
			if ( 0 !== strpos( $class, $prefix ) ) {
				return;
			}

			$relative = str_replace( '\\', '/', substr( $class, strlen( $prefix ) ) );
			$file     = __DIR__ . '/inc/' . $relative . '.php';

			if ( is_readable( $file ) ) {
				require $file;
			}
		}
	);
}

( new SolarPro\Core\Theme() )->boot();
