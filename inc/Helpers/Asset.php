<?php
/**
 * Asset path helpers.
 *
 * @package SolarPro
 */

declare(strict_types=1);

namespace SolarPro\Helpers;

defined( 'ABSPATH' ) || exit;

final class Asset {

	/**
	 * Absolute path under the theme.
	 *
	 * @param string $relative Relative path from theme root.
	 */
	public static function path( string $relative ): string {
		return get_template_directory() . '/' . ltrim( $relative, '/' );
	}

	/**
	 * URI under the theme.
	 *
	 * @param string $relative Relative path from theme root.
	 */
	public static function uri( string $relative ): string {
		return get_template_directory_uri() . '/' . ltrim( $relative, '/' );
	}
}
