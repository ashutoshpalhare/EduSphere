<?php
/**
 * The front page template.
 * Mirrors the section order from the original project's App.tsx.
 *
 * @package Trimurti
 */

get_header();
?>

<main id="primary">
	<?php get_template_part( 'template-parts/front-page/hero' ); ?>
	<?php get_template_part( 'template-parts/front-page/introduction' ); ?>
	<?php get_template_part( 'template-parts/front-page/stats' ); ?>
	<?php get_template_part( 'template-parts/front-page/why-trimurti' ); ?>
	<?php get_template_part( 'template-parts/front-page/academic-journey' ); ?>
	<?php get_template_part( 'template-parts/front-page/military-training' ); ?>
	<?php get_template_part( 'template-parts/front-page/facilities' ); ?>
	<?php get_template_part( 'template-parts/front-page/sports' ); ?>
	<?php get_template_part( 'template-parts/front-page/founder' ); ?>
	<?php get_template_part( 'template-parts/front-page/testimonials' ); ?>
	<?php get_template_part( 'template-parts/front-page/gallery' ); ?>
	<?php get_template_part( 'template-parts/front-page/blog' ); ?>
	<?php get_template_part( 'template-parts/front-page/faq' ); ?>
	<?php get_template_part( 'template-parts/front-page/admissions-cta' ); ?>
</main>

<?php
get_footer();
