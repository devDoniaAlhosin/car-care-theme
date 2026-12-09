<?php
/**
 * CTA Banner block render.
 *
 * @package SolarPro
 *
 * @var array<string, mixed> $attributes Block attributes.
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$heading       = isset( $attributes['heading'] ) ? (string) $attributes['heading'] : '';
$text          = isset( $attributes['text'] ) ? (string) $attributes['text'] : '';
$button_label  = isset( $attributes['buttonLabel'] ) ? (string) $attributes['buttonLabel'] : '';
$button_url    = isset( $attributes['buttonUrl'] ) ? (string) $attributes['buttonUrl'] : '#';
$wrapper_attrs = get_block_wrapper_attributes(
	array(
		'class' => 'solarpro-cta-banner',
	)
);
?>
<section <?php echo $wrapper_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WP core helper. ?>>
	<div class="solarpro-cta-banner__inner">
		<?php if ( '' !== $heading ) : ?>
			<h2 class="solarpro-cta-banner__heading"><?php echo esc_html( $heading ); ?></h2>
		<?php endif; ?>

		<?php if ( '' !== $text ) : ?>
			<p class="solarpro-cta-banner__text"><?php echo esc_html( $text ); ?></p>
		<?php endif; ?>

		<?php if ( '' !== $button_label ) : ?>
			<p class="solarpro-cta-banner__actions">
				<a class="solarpro-cta-banner__button wp-element-button" href="<?php echo esc_url( $button_url ); ?>">
					<?php echo esc_html( $button_label ); ?>
				</a>
			</p>
		<?php endif; ?>
	</div>
</section>
