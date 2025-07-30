<?php
/**
 * Front page — Founder section (#founder).
 *
 * @package Trimurti
 */
$founder_img = trimurti_home_image( 'founder', 'trimurti-portrait' );
?>
<section id="founder" class="founder-section">
	<div class="container-8xl founder-grid">

		<div class="founder-image-wrap">
			<div class="founder-frame-tl"></div>
			<div class="founder-frame-br"></div>
			<div class="founder-image">
				<img src="<?php echo esc_url( $founder_img['url'] ); ?>" alt="<?php echo esc_attr( $founder_img['alt'] ); ?>" loading="lazy" />
				<div class="founder-image__gradient"></div>
			</div>
			<div class="founder-nameplate">
				<p class="founder-name"><?php echo esc_html( trimurti_home( 'founder.name' ) ); ?></p>
				<p class="founder-role"><?php echo esc_html( trimurti_home( 'founder.role' ) ); ?></p>
			</div>
		</div>

		<div>
			<div class="founder-quote-icon"><?php trimurti_icon( 'quote' ); ?></div>
			<p class="eyebrow founder-eyebrow"><?php esc_html_e( "Founder's Message", 'trimurti' ); ?></p>
			<h2 class="founder-heading"><?php echo esc_html( trimurti_home( 'founder.heading' ) ); ?></h2>
			<div class="founder-divider"></div>
			<blockquote class="founder-message"><?php echo esc_html( trimurti_home( 'founder.message' ) ); ?></blockquote>

			<div class="founder-signature-row">
				<span class="founder-signature-line"></span>
				<span class="founder-signature-name"><?php echo esc_html( trimurti_home( 'founder.name' ) ); ?></span>
				<span class="founder-signature-line"></span>
			</div>

			<a href="<?php echo esc_url( trimurti_home( 'founder.cta_url' ) ); ?>" class="btn btn-secondary founder-cta">
				<span><?php echo esc_html( trimurti_home( 'founder.cta_label' ) ); ?></span>
				<?php trimurti_icon( 'arrow-right', 'btn-icon' ); ?>
			</a>
		</div>

	</div>
</section>
