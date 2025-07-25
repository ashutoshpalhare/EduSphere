<?php
/**
 * Front page — Academic Journey section (#academics).
 *
 * @package Trimurti
 */
$stages = trimurti_home( 'academic.stages', array() );
$exams  = trimurti_home( 'academic.exams', array() );
$count  = count( $stages );
?>
<section id="academics" class="academic-section">
	<div class="container-8xl">
		<div class="reveal section-heading">
			<p class="eyebrow"><?php echo esc_html( trimurti_home( 'sections.academic.eyebrow' ) ); ?></p>
			<h2 class="section-heading__title"><?php echo esc_html( trimurti_home( 'sections.academic.title' ) ); ?></h2>
			<?php if ( trimurti_home( 'sections.academic.description' ) ) : ?>
				<p class="section-heading__desc"><?php echo esc_html( trimurti_home( 'sections.academic.description' ) ); ?></p>
			<?php endif; ?>
		</div>

		<div class="journey-grid">
			<?php foreach ( $stages as $i => $stage ) : ?>
				<div class="reveal" style="transition-delay: <?php echo esc_attr( $i * 120 ); ?>ms;">
					<div class="journey-item">
						<?php if ( $i < $count - 1 ) : ?>
							<div class="journey-connector"><?php trimurti_icon( 'arrow-right' ); ?></div>
						<?php endif; ?>
						<div class="journey-card">
							<div class="journey-icon"><?php trimurti_icon( 'graduation-cap' ); ?></div>
							<h3 class="journey-level"><?php echo esc_html( $stage['level'] ); ?></h3>
							<p class="journey-grades"><?php echo esc_html( $stage['grades'] ); ?></p>
							<p class="journey-desc"><?php echo esc_html( $stage['description'] ); ?></p>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="reveal" style="transition-delay:200ms;">
			<div class="exams-panel">
				<div class="exams-panel__top">
					<div class="exams-panel__intro">
						<p class="eyebrow-light"><?php esc_html_e( 'Competitive Preparation', 'trimurti' ); ?></p>
						<h3><?php echo esc_html( trimurti_home( 'academic.panel_heading' ) ); ?></h3>
					</div>
					<div class="exams-grid">
						<?php foreach ( $exams as $exam ) : ?>
							<div class="exam-item">
								<div class="exam-name"><?php echo esc_html( $exam['name'] ); ?></div>
								<p class="exam-desc"><?php echo esc_html( $exam['description'] ); ?></p>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
				<div class="exams-panel__bottom">
					<a href="#academics" class="exams-panel__link">
						<?php esc_html_e( 'Explore Academics', 'trimurti' ); ?>
						<?php trimurti_icon( 'arrow-right' ); ?>
					</a>
				</div>
			</div>
		</div>
	</div>
</section>
