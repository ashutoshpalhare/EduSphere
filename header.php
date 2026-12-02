<?php
/**
 * The header for the theme.
 *
 * @package Trimurti
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'trimurti' ); ?></a>

<header class="site-header" id="masthead">
	<div class="container-8xl">
		<div class="site-header__inner">

			<div class="site-logo">
				<span class="site-logo__icon">
					<?php if ( has_custom_logo() ) : ?>
						<?php the_custom_logo(); ?>
					<?php else : ?>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> home">
							<?php trimurti_icon( 'shield' ); ?>
						</a>
					<?php endif; ?>
				</span>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo__text">
					<?php bloginfo( 'name' ); ?>
				</a>
			</div>

			<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'trimurti' ); ?>">
				<?php trimurti_primary_nav( 'primary-nav' ); ?>
			</nav>

			<div class="header-ctas">
				<a class="link-cta" href="<?php echo esc_url( get_theme_mod( 'trimurti_secondary_cta_url', '#contact' ) ); ?>">
					<?php echo esc_html( get_theme_mod( 'trimurti_secondary_cta_label', 'Book a Campus Visit' ) ); ?>
				</a>
				<a class="btn btn-gold" href="<?php echo esc_url( get_theme_mod( 'trimurti_primary_cta_url', '#admissions' ) ); ?>">
					<?php echo esc_html( get_theme_mod( 'trimurti_primary_cta_label', 'Admissions' ) ); ?>
				</a>
			</div>

			<button type="button" class="mobile-menu-toggle" aria-controls="mobile-menu" aria-label="<?php esc_attr_e( 'Open menu', 'trimurti' ); ?>" aria-expanded="false">
				<?php trimurti_icon( 'menu' ); ?>
			</button>

		</div>
	</div>
</header>

<div class="mobile-menu" id="mobile-menu">
	<div class="mobile-menu__overlay"></div>
	<div class="mobile-menu__panel">
		<div class="mobile-menu__header">
			<span><?php bloginfo( 'name' ); ?></span>
			<button type="button" class="mobile-menu__close" aria-label="<?php esc_attr_e( 'Close menu', 'trimurti' ); ?>">
				<?php trimurti_icon( 'x' ); ?>
			</button>
		</div>
		<nav class="mobile-nav" aria-label="<?php esc_attr_e( 'Mobile primary', 'trimurti' ); ?>">
			<?php trimurti_primary_nav( 'mobile-nav' ); ?>
		</nav>
		<div class="mobile-menu__ctas">
			<a class="btn btn-gold" href="<?php echo esc_url( get_theme_mod( 'trimurti_primary_cta_url', '#admissions' ) ); ?>">
				<?php echo esc_html( get_theme_mod( 'trimurti_primary_cta_label', 'Admissions' ) ); ?>
			</a>
			<a class="btn-outline-light" href="<?php echo esc_url( get_theme_mod( 'trimurti_secondary_cta_url', '#contact' ) ); ?>">
				<?php echo esc_html( get_theme_mod( 'trimurti_secondary_cta_label', 'Book a Campus Visit' ) ); ?>
			</a>
		</div>
	</div>
</div>
