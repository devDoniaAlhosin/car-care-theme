<?php
/**
 * Front-end and editor asset enqueue.
 *
 * @package SolarPro
 */

declare(strict_types=1);

namespace SolarPro\Assets;

use SolarPro\Core\Registrable;

defined( 'ABSPATH' ) || exit;

final class Enqueue implements Registrable {

	private const HANDLE_GLOBAL = 'solarpro-global';
	private const HANDLE_CARD   = 'solarpro-component-card';
	private const HANDLE_APP    = 'solarpro-app';

	/**
	 * Register hooks.
	 */
	public function register(): void {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_front' ) );
		add_action( 'enqueue_block_editor_assets', array( $this, 'enqueue_editor' ) );
		add_filter( 'script_loader_tag', array( $this, 'defer_theme_scripts' ), 10, 3 );
	}

	/**
	 * Enqueue front-end CSS/JS.
	 */
	public function enqueue_front(): void {
		$theme_uri = get_template_directory_uri();
		$theme_dir = get_template_directory();
		$version   = $this->asset_version( $theme_dir . '/assets/dist/css/global.css' );

		wp_enqueue_style(
			self::HANDLE_GLOBAL,
			$theme_uri . '/assets/dist/css/global.css',
			array(),
			$version
		);

		wp_enqueue_style(
			self::HANDLE_CARD,
			$theme_uri . '/assets/dist/css/components/card.css',
			array( self::HANDLE_GLOBAL ),
			$this->asset_version( $theme_dir . '/assets/dist/css/components/card.css' )
		);

		$script_path = $theme_dir . '/assets/dist/js/app.js';
		if ( is_readable( $script_path ) ) {
			wp_enqueue_script(
				self::HANDLE_APP,
				$theme_uri . '/assets/dist/js/app.js',
				array(),
				$this->asset_version( $script_path ),
				true
			);
		}
	}

	/**
	 * Load global styles in the block editor.
	 */
	public function enqueue_editor(): void {
		$theme_uri = get_template_directory_uri();
		$theme_dir = get_template_directory();

		wp_enqueue_style(
			self::HANDLE_GLOBAL . '-editor',
			$theme_uri . '/assets/dist/css/global.css',
			array(),
			$this->asset_version( $theme_dir . '/assets/dist/css/global.css' )
		);
	}

	/**
	 * Add defer to theme scripts.
	 *
	 * @param string $tag    Script HTML.
	 * @param string $handle Script handle.
	 * @param string $src    Script URL.
	 */
	public function defer_theme_scripts( string $tag, string $handle, string $src ): string {
		if ( self::HANDLE_APP !== $handle || false !== strpos( $tag, ' defer' ) ) {
			return $tag;
		}

		return str_replace( ' src', ' defer src', $tag );
	}

	/**
	 * Filemtime-based version for cache busting.
	 *
	 * @param string $path Absolute file path.
	 */
	private function asset_version( string $path ): string {
		if ( ! is_readable( $path ) ) {
			return wp_get_theme()->get( 'Version' ) ?: '1.0.0';
		}

		return (string) filemtime( $path );
	}
}
