<?php
/**
 * Front page — Stats section.
 *
 * @package Trimurti
 */
$stats = trimurti_home( 'stats', array() );
?>
<section class="stats-section">
	<div class="stats-section__bg"></div>
	<div class="stats-section__line"></div>
	<div class="container-8xl">
		<div class="stats-grid">
			<?php foreach ( $stats as $i => $stat ) : ?>
				<div class="reveal" style="transition-delay: <?php echo esc_attr( $i * 150 ); ?>ms;">
					<div class="stat-card" data-count-end="<?php echo esc_attr( (int) $stat['number'] ); ?>">
						<div class="stat-number">
							<span class="stat-number-value">0</span><span class="stat-suffix"><?php echo esc_html( $stat['suffix'] ); ?></span>
						</div>
						<p class="stat-label"><?php echo esc_html( $stat['label'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
