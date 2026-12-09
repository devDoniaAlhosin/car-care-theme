<?php
/**
 * Theme supports, menus, and image sizes.
 *
 * @package SolarPro
 */

declare(strict_types=1);

namespace SolarPro\Setup;

use SolarPro\Core\Registrable;

defined( 'ABSPATH' ) || exit;

final class ThemeSupports implements Registrable {

	/**
	 * Register hooks.
	 */
	public function register(): void {
		add_action( 'after_setup_theme', array( $this, 'setup' ) );
	}

	/**
	 * Declare theme supports and register menus / image sizes.
	 */
	public function setup(): void {
		load_theme_textdomain( 'solarpro', get_template_directory() . '/languages' );

		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'align-wide' );

		register_nav_menus(
			array(
				'primary' => __( 'Primary', 'solarpro' ),
				'footer'  => __( 'Footer', 'solarpro' ),
			)
		);

		add_image_size( 'solarpro-card', 640, 400, true );
		add_image_size( 'solarpro-hero', 1600, 900, true );
	}
}
