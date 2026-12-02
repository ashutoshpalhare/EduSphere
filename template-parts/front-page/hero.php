<?php
/**
 * Front page — Hero section.
 *
 * @package Trimurti
 */
$hero  = trimurti_home_image( 'hero', 'trimurti-hero' );
?>
<section id="home" class="hero">
	<div class="hero__bg">
		<?php if ( ! empty( $hero['id'] ) ) : ?>
			<?php echo wp_get_attachment_image( $hero['id'], 'trimurti-hero', false, array( 'alt' => $hero['alt'], 'fetchpriority' => 'high', 'loading' => false, 'sizes' => '100vw' ) ); ?>
		<?php else : ?>
			<img src="<?php echo esc_url( $hero['url'] ); ?>" alt="<?php echo esc_attr( $hero['alt'] ); ?>" fetchpriority="high" />
		<?php endif; ?>
		<div class="hero__overlay-1"></div>
		<div class="hero__overlay-2"></div>
		<div class="hero__overlay-3"></div>
	</div>

	<div class="hero__content">
		<div class="container-8xl">
			<div class="hero__inner">

				<div class="hero__eyebrow">
					<span class="eyebrow-light"><?php echo esc_html( trimurti_home( 'hero.eyebrow' ) ); ?></span>
				</div>

				<h1 class="hero__title"><?php echo esc_html( trimurti_home( 'hero.title' ) ); ?></h1>

				<div class="hero__accent"></div>

				<p class="hero__desc"><?php echo esc_html( trimurti_home( 'hero.description' ) ); ?></p>

				<div class="hero__ctas">
					<a href="<?php echo esc_url( trimurti_home( 'hero.primary_url' ) ); ?>" class="btn btn-gold">
						<span><?php echo esc_html( trimurti_home( 'hero.primary_label' ) ); ?></span>
						<?php trimurti_icon( 'arrow-right', 'btn-icon' ); ?>
					</a>
					<a href="<?php echo esc_url( trimurti_home( 'hero.secondary_url' ) ); ?>" class="btn btn-ghost-light">
						<?php echo esc_html( trimurti_home( 'hero.secondary_label' ) ); ?>
					</a>
				</div>

				<div class="hero__trust">
					<span><?php esc_html_e( 'Residential Campus', 'trimurti' ); ?></span>
					<span class="dot">&bull;</span>
					<span><?php esc_html_e( 'Military-Style Discipline', 'trimurti' ); ?></span>
					<span class="dot">&bull;</span>
					<span><?php esc_html_e( 'Holistic Development', 'trimurti' ); ?></span>
				</div>
			</div>
		</div>
	</div>

	<div class="hero__scroll">
		<button type="button" aria-label="<?php esc_attr_e( 'Scroll to next section', 'trimurti' ); ?>" onclick="document.getElementById('about').scrollIntoView({behavior:'smooth'})">
			<span><?php esc_html_e( 'Scroll', 'trimurti' ); ?></span>
			<?php trimurti_icon( 'chevron-down', 'animate-bounce' ); ?>
		</button>
	</div>
</section>
