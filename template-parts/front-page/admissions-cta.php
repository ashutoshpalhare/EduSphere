<?php
/**
 * Front page — Admissions CTA section (#admissions).
 *
 * @package Trimurti
 */
$admissions_img = trimurti_home_image( 'admissions', 'trimurti-hero' );
?>
<section id="admissions" class="admissions-section">
	<div class="admissions-bg">
		<?php if ( ! empty( $admissions_img['id'] ) ) : ?>
			<?php echo wp_get_attachment_image( $admissions_img['id'], 'trimurti-hero', false, array( 'alt' => $admissions_img['alt'], 'loading' => 'lazy', 'sizes' => '100vw' ) ); ?>
		<?php else : ?>
			<img src="<?php echo esc_url( $admissions_img['url'] ); ?>" alt="<?php echo esc_attr( $admissions_img['alt'] ); ?>" loading="lazy" />
		<?php endif; ?>
		<div class="admissions-bg__overlay"></div>
	</div>

	<div class="container-8xl">
		<div class="reveal admissions-content">
			<p class="eyebrow-light"><?php esc_html_e( 'Admissions Open', 'trimurti' ); ?></p>
			<h2><?php echo esc_html( trimurti_home( 'admissions.heading' ) ); ?></h2>
			<p class="desc"><?php echo esc_html( trimurti_home( 'admissions.description' ) ); ?></p>

			<div class="admissions-ctas">
				<a href="<?php echo esc_url( trimurti_home( 'admissions.primary_url' ) ); ?>" class="btn btn-gold">
					<?php echo esc_html( trimurti_home( 'admissions.primary_label' ) ); ?>
					<?php trimurti_icon( 'arrow-right', 'btn-icon' ); ?>
				</a>
				<a href="<?php echo esc_url( trimurti_home( 'admissions.secondary_url' ) ); ?>" class="btn btn-ghost-light">
					<?php echo esc_html( trimurti_home( 'admissions.secondary_label' ) ); ?>
				</a>
			</div>

			<div class="admissions-contact-row">
				<a href="tel:<?php echo esc_attr( get_theme_mod( 'trimurti_phone', '+91 00000 00000' ) ); ?>" class="admissions-contact-link">
					<?php trimurti_icon( 'phone' ); ?>
					<?php esc_html_e( 'Call Admissions Office', 'trimurti' ); ?>
				</a>
				<a href="mailto:<?php echo esc_attr( get_theme_mod( 'trimurti_email', 'info@trimurtieducation.com' ) ); ?>" class="admissions-contact-link">
					<?php trimurti_icon( 'mail' ); ?>
					<?php echo esc_html( get_theme_mod( 'trimurti_email', 'info@trimurtieducation.com' ) ); ?>
				</a>
			</div>
		</div>
	</div>
</section>
