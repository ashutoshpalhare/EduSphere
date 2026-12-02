<?php
/**
 * Front page — Military Training section (#military-training).
 *
 * @package Trimurti
 */
$military_bg = trimurti_home_image( 'military', 'trimurti-hero' );
$values      = trimurti_home( 'military.values', array() );
?>
<section id="military-training" class="military-section">
	<div class="military-bg">
		<?php if ( ! empty( $military_bg['id'] ) ) : ?>
			<?php echo wp_get_attachment_image( $military_bg['id'], 'trimurti-hero', false, array( 'alt' => $military_bg['alt'], 'loading' => 'lazy', 'sizes' => '100vw' ) ); ?>
		<?php else : ?>
			<img src="<?php echo esc_url( $military_bg['url'] ); ?>" alt="<?php echo esc_attr( $military_bg['alt'] ); ?>" loading="lazy" />
		<?php endif; ?>
		<div class="military-bg__overlay"></div>
	</div>

	<div class="container-8xl military-grid">
		<div>
			<div class="reveal section-heading variant-light">
				<p class="eyebrow-light"><?php echo esc_html( trimurti_home( 'sections.military.eyebrow' ) ); ?></p>
				<h2 class="section-heading__title"><?php echo esc_html( trimurti_home( 'sections.military.title' ) ); ?></h2>
			</div>

			<div class="reveal" style="transition-delay:100ms;">
				<p class="military-desc"><?php echo esc_html( trimurti_home( 'military.description' ) ); ?></p>
			</div>

			<div class="reveal" style="transition-delay:200ms;">
				<div class="military-badge">
					<div class="military-badge__icon"><span><?php echo esc_html( trimurti_home( 'military.badge_short' ) ); ?></span></div>
					<p class="military-badge__text"><?php echo wp_kses_post( trimurti_home( 'military.badge_text' ) ); ?></p>
				</div>
			</div>

			<div class="reveal" style="transition-delay:300ms;">
				<a href="<?php echo esc_url( trimurti_home( 'military.cta_url' ) ); ?>" class="btn btn-gold military-cta">
					<?php echo esc_html( trimurti_home( 'military.cta_label' ) ); ?>
					<?php trimurti_icon( 'arrow-right', 'btn-icon' ); ?>
				</a>
			</div>
		</div>

		<div class="military-values-grid">
			<?php foreach ( $values as $i => $value ) : ?>
				<div class="reveal" style="transition-delay: <?php echo esc_attr( $i * 80 ); ?>ms;">
					<div class="value-card">
						<h3 class="value-title"><?php echo esc_html( $value['title'] ); ?></h3>
						<p class="value-desc"><?php echo esc_html( $value['description'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
