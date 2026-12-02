<?php
/**
 * Front page — Introduction section (#about).
 *
 * @package Trimurti
 */
$intro = trimurti_home_image( 'intro', 'trimurti-wide' );
$highlights = trimurti_home( 'intro.highlights', array() );
?>
<section id="about" class="section-intro">
	<div class="container-8xl">
		<div class="intro__grid">

			<div class="reveal">
				<div class="intro__image-wrap">
					<div class="img-zoom">
						<?php if ( ! empty( $intro['id'] ) ) : ?>
			<?php echo wp_get_attachment_image( $intro['id'], 'trimurti-wide', false, array( 'alt' => $intro['alt'], 'loading' => 'lazy', 'sizes' => '(min-width: 1024px) 50vw, 100vw' ) ); ?>
		<?php else : ?>
			<img src="<?php echo esc_url( $intro['url'] ); ?>" alt="<?php echo esc_attr( $intro['alt'] ); ?>" loading="lazy" />
		<?php endif; ?>
					</div>
					<div class="intro__decor-1"></div>
					<div class="intro__decor-2"></div>
				</div>
			</div>

			<div class="reveal" style="transition-delay:100ms;">
				<div>
					<p class="eyebrow"><?php echo esc_html( trimurti_home( 'intro.eyebrow' ) ); ?></p>
					<h2 class="intro__heading"><?php echo esc_html( trimurti_home( 'intro.heading' ) ); ?></h2>
					<div class="intro__paragraphs">
						<p><?php echo esc_html( trimurti_home( 'intro.paragraph_1' ) ); ?></p>
						<p><?php echo esc_html( trimurti_home( 'intro.paragraph_2' ) ); ?></p>
					</div>

					<div class="intro__highlights">
						<?php foreach ( $highlights as $hl ) : ?>
							<div class="intro__highlight">
								<span class="value"><?php echo esc_html( $hl['value'] ); ?></span>
								<span class="label"><?php echo esc_html( $hl['label'] ); ?></span>
							</div>
						<?php endforeach; ?>
					</div>

					<a href="<?php echo esc_url( trimurti_home( 'intro.cta_url' ) ); ?>" class="btn btn-primary intro__cta">
						<?php echo esc_html( trimurti_home( 'intro.cta_label' ) ); ?>
						<?php trimurti_icon( 'arrow-right', 'btn-icon' ); ?>
					</a>
				</div>
			</div>

		</div>
	</div>
</section>
