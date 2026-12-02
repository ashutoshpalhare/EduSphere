<?php
/**
 * The footer for the theme.
 *
 * @package Trimurti
 */

$socials = array(
	array( 'facebook', get_theme_mod( 'trimurti_social_facebook', '' ), __( 'Facebook', 'trimurti' ) ),
	array( 'instagram', get_theme_mod( 'trimurti_social_instagram', '' ), __( 'Instagram', 'trimurti' ) ),
	array( 'youtube', get_theme_mod( 'trimurti_social_youtube', '' ), __( 'YouTube', 'trimurti' ) ),
);
?>

	<footer class="site-footer" id="contact">
		<div class="footer-main">
			<div class="container-8xl">
				<div class="footer-grid">

					<div class="footer-brand">
						<div class="footer-brand__logo">
							<span class="site-logo__icon"><?php trimurti_icon( 'shield' ); ?></span>
							<span class="site-logo__text"><?php bloginfo( 'name' ); ?></span>
						</div>
						<p class="footer-tagline"><?php echo esc_html( get_theme_mod( 'trimurti_footer_tagline', 'Where Education Builds Character, Discipline & Leadership' ) ); ?></p>

						<?php
						$has_social = false;
						foreach ( $socials as $s ) {
							if ( ! empty( $s[1] ) ) {
								$has_social = true;
								break;
							}
						}
						?>
						<?php if ( $has_social ) : ?>
							<div class="footer-socials">
								<?php foreach ( $socials as $s ) : ?>
									<?php if ( ! empty( $s[1] ) ) : ?>
										<a class="footer-social-link" href="<?php echo esc_url( $s[1] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $s[2] ); ?>">
											<?php trimurti_icon( $s[0] ); ?>
										</a>
									<?php endif; ?>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>

					<div class="footer-links">
						<h3 class="footer-col-title"><?php esc_html_e( 'Quick Links', 'trimurti' ); ?></h3>
						<ul class="footer-links-grid">
							<?php
							$menu_locations = get_nav_menu_locations();
							$footer_menu_id = ! empty( $menu_locations['footer'] )
								? $menu_locations['footer']
								: ( ! empty( $menu_locations['primary'] ) ? $menu_locations['primary'] : 0 );
							$footer_menu_items = $footer_menu_id ? wp_get_nav_menu_items( $footer_menu_id ) : false;

							if ( $footer_menu_items ) {
								foreach ( $footer_menu_items as $item ) {
									printf(
										'<li><a class="footer-link" href="%s">%s</a></li>',
										esc_url( $item->url ),
										esc_html( $item->title )
									);
								}
							} else {
								$defaults = array(
									array( 'Home', home_url( '/' ) ),
									array( 'About Us', home_url( '/about-us/' ) ),
									array( 'Academics', home_url( '/academics/' ) ),
									array( 'Military Training', home_url( '/academics/' ) ),
									array( 'Facilities', home_url( '/facilities/' ) ),
									array( 'Sports', home_url( '/sports/' ) ),
									array( 'Gallery', home_url( '/gallery/' ) ),
									array( 'Blogs', home_url( '/blogs/' ) ),
									array( 'Contact', home_url( '/contact-us/' ) ),
								);
								foreach ( $defaults as $link ) {
									printf(
										'<li><a class="footer-link" href="%s">%s</a></li>',
										esc_url( $link[1] ),
										esc_html( $link[0] )
									);
								}
							}
							?>
						</ul>
					</div>

					<div class="footer-contact">
						<h3 class="footer-col-title"><?php esc_html_e( 'Contact', 'trimurti' ); ?></h3>
						<ul class="footer-contact-list">
							<li class="footer-contact-item">
								<?php trimurti_icon( 'map-pin' ); ?>
								<span><?php echo esc_html( get_theme_mod( 'trimurti_address', 'Trimurti Pawan Pratishthan, Maharashtra, India' ) ); ?></span>
							</li>
							<li class="footer-contact-item">
								<?php trimurti_icon( 'phone' ); ?>
								<a href="tel:<?php echo esc_attr( get_theme_mod( 'trimurti_phone', '+91 00000 00000' ) ); ?>">
									<?php echo esc_html( get_theme_mod( 'trimurti_phone', '+91 00000 00000' ) ); ?>
								</a>
							</li>
							<li class="footer-contact-item">
								<?php trimurti_icon( 'mail' ); ?>
								<a href="mailto:<?php echo esc_attr( get_theme_mod( 'trimurti_email', 'info@trimurtieducation.com' ) ); ?>">
									<?php echo esc_html( get_theme_mod( 'trimurti_email', 'info@trimurtieducation.com' ) ); ?>
								</a>
							</li>
						</ul>
						<a class="btn btn-gold footer-cta" href="<?php echo esc_url( get_theme_mod( 'trimurti_primary_cta_url', '#admissions' ) ); ?>">
							<?php echo esc_html( get_theme_mod( 'trimurti_primary_cta_label', 'Admissions' ) ); ?>
							<?php trimurti_icon( 'arrow-right', 'btn-icon' ); ?>
						</a>
					</div>

				</div>
			</div>
		</div>

		<div class="footer-bottom">
			<div class="container-8xl">
				<div class="footer-bottom__inner">
					<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'trimurti' ); ?></p>
					<p><?php echo wp_kses_post( get_theme_mod( 'trimurti_footer_strapline', 'Trimurti Pawan Pratishthan &middot; Education &middot; Discipline &middot; Leadership' ) ); ?></p>
				</div>
			</div>
		</div>
	</footer>

	<div class="sticky-mobile-cta">
		<div class="sticky-mobile-cta__inner">
			<a href="tel:<?php echo esc_attr( get_theme_mod( 'trimurti_phone', '+91 00000 00000' ) ); ?>" class="sticky-mobile-cta__call" aria-label="<?php esc_attr_e( 'Call admissions', 'trimurti' ); ?>">
				<?php trimurti_icon( 'phone' ); ?>
			</a>
			<a href="<?php echo esc_url( get_theme_mod( 'trimurti_primary_cta_url', '#admissions' ) ); ?>" class="sticky-mobile-cta__enquire">
				<?php esc_html_e( 'Enquire Now', 'trimurti' ); ?>
			</a>
		</div>
	</div>

<?php wp_footer(); ?>
</body>
</html>
