<?php
/**
 * Front-end performance cleanup.
 *
 * @package SolarPro
 */

declare(strict_types=1);

namespace SolarPro\Performance;

use SolarPro\Core\Registrable;

defined( 'ABSPATH' ) || exit;

final class Cleanup implements Registrable {

	/**
	 * Register hooks.
	 */
	public function register(): void {
		add_action( 'init', array( $this, 'disable_emojis' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'dequeue_block_library_when_unused' ), 100 );
	}

	/**
	 * Remove emoji scripts/styles on the front end.
	 */
	public function disable_emojis(): void {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	}

	/**
	 * Avoid loading block CSS on views that do not need it.
	 * Kept conservative: only strip classic global styles duplication risk.
	 */
	public function dequeue_block_library_when_unused(): void {
		if ( is_admin() ) {
			return;
		}

		// Intentionally empty hook point for site-specific conditional dequeues.
	}
}
