<?php
/**
 * Register theme blocks from /blocks.
 *
 * @package SolarPro
 */

declare(strict_types=1);

namespace SolarPro\Blocks;

use SolarPro\Core\Registrable;

defined( 'ABSPATH' ) || exit;

final class RegisterBlocks implements Registrable {

	/**
	 * Register hooks.
	 */
	public function register(): void {
		add_action( 'init', array( $this, 'register_blocks' ) );
	}

	/**
	 * Auto-register each block folder that contains block.json.
	 */
	public function register_blocks(): void {
		$blocks_dir = get_template_directory() . '/blocks';

		if ( ! is_dir( $blocks_dir ) ) {
			return;
		}

		$entries = scandir( $blocks_dir );
		if ( false === $entries ) {
			return;
		}

		foreach ( $entries as $entry ) {
			if ( '.' === $entry || '..' === $entry ) {
				continue;
			}

			$block_json = $blocks_dir . '/' . $entry . '/block.json';
			if ( is_readable( $block_json ) ) {
				register_block_type( $blocks_dir . '/' . $entry );
			}
		}
	}
}
