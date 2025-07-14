<?php
/**
 * The template for displaying 404 pages (not found).
 *
 * @package Trimurti
 */

get_header();
?>

<main id="primary">
	<section class="not-found-section">
		<div>
			<p class="code">404</p>
			<h1><?php esc_html_e( 'Page Not Found', 'trimurti' ); ?></h1>
			<p><?php esc_html_e( "The page you're looking for doesn't exist or may have moved.", 'trimurti' ); ?></p>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary">
				<?php esc_html_e( 'Back to Homepage', 'trimurti' ); ?>
				<?php trimurti_icon( 'arrow-right', 'btn-icon' ); ?>
			</a>
		</div>
	</section>
</main>

<?php
get_footer();
