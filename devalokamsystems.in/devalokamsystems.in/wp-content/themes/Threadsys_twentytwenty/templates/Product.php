<?php
/**
 * Template Name: Product
 * Template Post Type: post, page
 *
 * @package WordPress
 * @subpackage Twenty_Twenty
 * @since 1.0
 */
get_header();
?>


<main id="site-content" role="main">
	<div class="header-bg1">
		<h2>
			Products
		</h2>
			<p> <?php echo do_shortcode('[my_vc_php_output]');?></p>
	</div>
	
	<div class="container">
		<div class="row pro-padd">
<div class="col-3 procoll1">


<div id="leftsidebar" class="widget-area">
		  <nav class="sidenav">
                            <?php
                            wp_nav_menu(array(
                                'theme_location' => 'product-menu',
                                'container' => false,
                                'menu_class' => 'vertical-nav clearfix',
                            ));
                            ?>
                            </nav>
		
	</div><!-- #secondary -->



</div>


<div class="col-9 procoll2">
	


	<?php

	if ( have_posts() ) {

		while ( have_posts() ) {
			the_post();

			get_template_part( 'template-parts/content', get_post_type() );
		}
	}

	?>
			</div>
      </div><!--.row-->
	</div><!--.container-->
</main><!-- #site-content -->
	

<?php get_footer(); ?>