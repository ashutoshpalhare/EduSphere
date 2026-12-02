<?php
/**
 * Front page — Sports & Student Life section (#sports).
 *
 * @package Trimurti
 */
$sports_img = trimurti_home_image( 'sports', 'trimurti-wide' );
$items      = trimurti_home( 'sports.items', array() );
?>
<section id="sports" class="sports-section">
	<div class="container-8xl sports-grid">

		<div class="reveal">
			<div class="sports-image-wrap img-zoom">
				<?php if ( ! empty( $sports_img['id'] ) ) : ?>
			<?php echo wp_get_attachment_image( $sports_img['id'], 'trimurti-wide', false, array( 'alt' => $sports_img['alt'], 'loading' => 'lazy', 'sizes' => '(min-width: 1024px) 50vw, 100vw' ) ); ?>
		<?php else : ?>
			<img src="<?php echo esc_url( $sports_img['url'] ); ?>" alt="<?php echo esc_attr( $sports_img['alt'] ); ?>" loading="lazy" />
		<?php endif; ?>
				<div class="sports-image-wrap__gradient"></div>
			</div>
		</div>

		<div class="reveal" style="transition-delay:100ms;">
			<div>
				<p class="eyebrow"><?php echo esc_html( trimurti_home( 'sections.sports.eyebrow' ) ); ?></p>
				<h2 class="section-heading__title"><?php echo esc_html( trimurti_home( 'sections.sports.title' ) ); ?></h2>
				<p class="section-heading__desc"><?php echo esc_html( trimurti_home( 'sports.description' ) ); ?></p>

				<div class="sports-list">
					<?php foreach ( $items as $item ) : ?>
						<div class="sport-item">
							<span class="sport-icon"><?php trimurti_icon( 'dumbbell' ); ?></span>
							<div>
								<h3 class="sport-title"><?php echo esc_html( $item['title'] ); ?></h3>
								<p class="sport-desc"><?php echo esc_html( $item['description'] ); ?></p>
							</div>
						</div>
					<?php endforeach; ?>
				</div>

				<a href="<?php echo esc_url( trimurti_home( 'sports.cta_url' ) ); ?>" class="section-link" style="margin-top:2rem;">
					<?php echo esc_html( trimurti_home( 'sports.cta_label' ) ); ?>
					<?php trimurti_icon( 'arrow-right', 'btn-icon' ); ?>
				</a>
			</div>
		</div>

	</div>
</section>
