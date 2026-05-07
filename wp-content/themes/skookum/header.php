<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package skookum
 */

 $featured_image = get_the_post_thumbnail_url( $post->ID );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'skookum' ); ?></a>

	<header id="masthead" class="site-header">
		<div class="site-branding">
			<?php
			the_custom_logo();
			if ( is_front_page() && is_home() ) :
				?>
				<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
				<?php
			else :
				?>
				<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
				<?php
			endif;
			$skookum_description = get_bloginfo( 'description', 'display' );
			if ( $skookum_description || is_customize_preview() ) :
				?>
				<p class="site-description"><?php echo $skookum_description; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
			<?php endif; ?>
		</div><!-- .site-branding -->

		<!-- Display featured image as header background image -->
		<?php if ( has_post_thumbnail() ) : ?>

			<div 
				class="entry-header featured-image" 
				style="background-image: url(<?php echo esc_url( $featured_image ) ?>" >
				
				<div class="entry-header__content">
					<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
					
					<?php if ( 'post' === get_post_type() ) : ?>
						<div class="entry-meta">
							<?php
							skookum_posted_on();
							?>
						</div><!-- .entry-meta -->
					<?php endif; ?>
				</div>

			</div><!-- .entry-header.featured-image -->

		<?php else : ?>

			<div class="entry-header">
				<div class="entry-header__content">
					<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
					<?php if ( 'post' === get_post_type() ) : ?>
						<div class="entry-meta">
							<?php
							skookum_posted_on();
							?>
						</div><!-- .entry-meta -->
					<?php endif; ?>
				</div>
			</div><!-- .entry-header -->

		<?php endif; ?>
		<!-- End featured image header -->

		<nav id="site-navigation" class="main-navigation">
			<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false"><?php esc_html_e( 'Menu', 'skookum' ); ?></button>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'menu-1',
					'menu_id'        => 'primary-menu',
					'menu_class'     => 'menu primary-menu',
				)
			);
			?>
		</nav><!-- #site-navigation -->
	</header><!-- #masthead -->
