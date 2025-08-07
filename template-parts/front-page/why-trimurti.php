<?php
/**
 * Front page — Why Trimurti (features) section.
 *
 * @package Trimurti
 */
$features = trimurti_home( 'features', array() );
$icon_map = array(
	'BookOpen' => 'book-open',
	'Shield'   => 'shield',
	'Compass'  => 'compass',
	'Trophy'   => 'trophy',
);
?>
<section class="why-section">
	<div class="container-8xl">
		<div class="reveal section-heading">
			<p class="eyebrow"><?php echo esc_html( trimurti_home( 'sections.why.eyebrow' ) ); ?></p>
			<h2 class="section-heading__title"><?php echo esc_html( trimurti_home( 'sections.why.title' ) ); ?></h2>
			<?php if ( trimurti_home( 'sections.why.description' ) ) : ?>
				<p class="section-heading__desc"><?php echo esc_html( trimurti_home( 'sections.why.description' ) ); ?></p>
			<?php endif; ?>
		</div>

		<div class="features-grid">
			<?php foreach ( $features as $i => $feature ) :
				$icon = isset( $icon_map[ $feature['icon'] ] ) ? $icon_map[ $feature['icon'] ] : 'book-open';
				?>
				<div class="reveal" style="transition-delay: <?php echo esc_attr( $i * 100 ); ?>ms;">
					<div class="feature-item">
						<div class="feature-item__top">
							<span class="feature-icon"><?php trimurti_icon( $icon ); ?></span>
							<span class="feature-number"><?php echo esc_html( $feature['number'] ); ?></span>
						</div>
						<h3 class="feature-title"><?php echo esc_html( $feature['title'] ); ?></h3>
						<p class="feature-desc"><?php echo esc_html( $feature['description'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
