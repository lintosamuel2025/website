<?php
/**
 * Header file for the Twenty Twenty WordPress default theme.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WordPress
 * @subpackage Twenty_Twenty
 * @since 1.0.0
 */
$twitter = sam_get_theme_option( 'twitter' );
$facebook = sam_get_theme_option( 'facebook' );
$instagram = sam_get_theme_option( 'instagram' );

?><!DOCTYPE html>

<html class="no-js" <?php language_attributes(); ?>>

	<head>
		
		

		
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@200;300;400;600;700;800;900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Tangerine:wght@400;700&display=swap" rel="stylesheet">
		
		
		
		
		<meta charset="<?php bloginfo( 'charset' ); ?>">
		<meta name="viewport" content="width=device-width, initial-scale=1.0" >
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

		<link rel="profile" href="https://gmpg.org/xfn/11">
		<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/codes/bootstrap.min.css">
<script src="<?php echo get_template_directory_uri(); ?>/assets/codes/bootstrap.min.js"></script>
	
			<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.2.2/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.1.3/owl.carousel.min.js"></script>
			<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.1.3/assets/owl.carousel.min.css">
		
		
		<!-- Add fancyBox -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css" type="text/css" media="screen" />
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>
		
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
		<?php wp_head(); ?>
		
		
		
		

	</head>

	<body <?php body_class(); ?>>

		<?php
		wp_body_open();
		?>

		<header id="site-header" class="header-footer-group" role="banner">
						
			
			<div class="container">
				
		

			<div class="header-inner section-inner head-mar">
				
				<div class="he-row row">
					<div class="col-md-5 nomob f-menu">
								<div class="header-navigation-wrapper">

					<?php
					if ( has_nav_menu( 'primary' ) || ! has_nav_menu( 'expanded' ) ) {
						?>

							<nav class="primary-menu-wrapper" aria-label="<?php esc_attr_e( 'Horizontal', 'twentytwenty' ); ?>" role="navigation">

								<ul class="primary-menu reset-list-style">

						

<li class="menu-item menu-item-type-custom menu-item-object-custom"><a href="https://devalokamsystems.threadsys.in/">Home</a></li>

<li class="menu-item menu-item-type-custom menu-item-object-custom"><a href="#about-us">About</a></li>
									<li class="menu-item menu-item-type-custom menu-item-object-custom"><a href="#products">Products</a></li>
<li class="menu-item menu-item-type-custom menu-item-object-custom"><a href="#solution">Services</a></li>

								
								</ul>

							</nav><!-- .primary-menu-wrapper -->

						<?php
					}

				
					?>

				</div><!-- .header-navigation-wrapper -->
					</div>
					<div class="col-md-2">
							<div class="header-titles-wrapper">


					<div class="header-titles">

						<?php
							// Site title or logo.
							twentytwenty_site_logo();
						?>

					</div><!-- .header-titles -->

					<button class="toggle nav-toggle mobile-nav-toggle" data-toggle-target=".menu-modal"  data-toggle-body-class="showing-menu-modal" aria-expanded="false" data-set-focus=".close-nav-toggle">
						<span class="toggle-inner">
							<span class="toggle-icon">
								<?php twentytwenty_the_theme_svg( 'ellipsis' ); ?>
							</span>
							
						</span>
					</button><!-- .nav-toggle -->

				</div><!-- .header-titles-wrapper -->
						
					</div>
					<div class="col-md-5 nomob s-menu">
						<div class="header-navigation-wrapper">

					<?php
					if ( has_nav_menu( 'primary' ) || ! has_nav_menu( 'expanded' ) ) {
						?>

							<nav class="primary-menu-wrapper" aria-label="<?php esc_attr_e( 'Horizontal', 'twentytwenty' ); ?>" role="navigation">

								<ul class="primary-menu reset-list-style">

						

						


<li class="menu-item menu-item-type-custom menu-item-object-custom"><a href="#gallery-sec">Gallery</a></li>
									<li class="menu-item menu-item-type-custom menu-item-object-custom"><a href="#Vendors">Vendors</a></li>
<li class="menu-item menu-item-type-custom menu-item-object-custom"><a href="#contact-us">Contact us</a></li>

									
								
								<a  class="ordbtn">ORDER NOW</a>
								</ul>

							</nav><!-- .primary-menu-wrapper -->

						<?php
					}

				
					?>

				</div><!-- .header-navigation-wrapper -->
			
					</div>
				</div>
				
	
				
	

	
	
	
	
	
	
	
	

			</div><!-- .header-inner -->
				
				</div>
		

			
			
		</header><!-- #site-header -->
<div class="sti-bot moctive">
	<a class="mobtn-h">Order Now</a>
		</div>
		<?php
		// Output the menu modal.
		get_template_part( 'template-parts/modal-menu' );
