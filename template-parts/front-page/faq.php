<?php
/**
 * Front page — FAQ section. Pulls from the `trimurti_faq` Custom Post Type.
 * Title = question, main editor content = answer.
 *
 * @package Trimurti
 */

$faq_query = new WP_Query( array(
	'post_type'      => 'trimurti_faq',
	'posts_per_page' => 20,
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
	'no_found_rows'  => true,
) );
$faqs = $faq_query->posts;
?>
<section class="faq-section">
	<div class="container-8xl">
		<div class="faq-grid">

			<div class="reveal">
				<div class="section-heading">
					<p class="eyebrow"><?php echo esc_html( trimurti_home( 'sections.faq.eyebrow' ) ); ?></p>
					<h2 class="section-heading__title"><?php echo esc_html( trimurti_home( 'sections.faq.title' ) ); ?></h2>
					<?php if ( trimurti_home( 'sections.faq.description' ) ) : ?>
						<p class="section-heading__desc"><?php echo esc_html( trimurti_home( 'sections.faq.description' ) ); ?></p>
					<?php endif; ?>
				</div>
			</div>

			<div>
				<?php if ( $faqs ) : ?>
					<div class="faq-accordion">
						<?php foreach ( $faqs as $i => $faq ) : ?>
							<div class="reveal faq-item <?php echo 0 === $i ? 'is-open' : ''; ?>" style="transition-delay: <?php echo esc_attr( $i * 50 ); ?>ms;">
								<button
									type="button"
									class="faq-question"
									id="trimurti-faq-question-<?php echo esc_attr( $faq->ID ); ?>"
									aria-expanded="<?php echo 0 === $i ? 'true' : 'false'; ?>"
									aria-controls="trimurti-faq-answer-<?php echo esc_attr( $faq->ID ); ?>"
								>
									<span class="faq-question__text"><?php echo esc_html( get_the_title( $faq ) ); ?></span>
									<span class="faq-question__icon">
										<span class="icon-plus"><?php trimurti_icon( 'plus' ); ?></span>
										<span class="icon-minus"><?php trimurti_icon( 'minus' ); ?></span>
									</span>
								</button>
								<div
									class="faq-answer"
									id="trimurti-faq-answer-<?php echo esc_attr( $faq->ID ); ?>"
									role="region"
									aria-labelledby="trimurti-faq-question-<?php echo esc_attr( $faq->ID ); ?>"
									aria-hidden="<?php echo 0 === $i ? 'false' : 'true'; ?>"
								>
									<div class="faq-answer__content"><?php echo apply_filters( 'the_content', $faq->post_content ); ?></div>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php else : ?>
					<p class="description">
						<?php esc_html_e( 'No FAQs added yet — add some under the "FAQs" menu in the admin sidebar.', 'trimurti' ); ?>
					</p>
				<?php endif; ?>
			</div>

		</div>
	</div>
</section>
