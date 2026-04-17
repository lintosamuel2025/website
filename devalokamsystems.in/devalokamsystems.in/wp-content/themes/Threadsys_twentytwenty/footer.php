<?php
/**
 * The template for displaying the footer
 *
 * Contains the opening of the #site-footer div and all content after.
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
?>
			<footer id="site-footer" role="contentinfo" class="header-footer-group">
					<div class="container">
             

				
					
				
					
				
				
					<div class="footer-info">
						
													
				
					
			
			
					
						<div class="row">	
			
					 <div class="col-md-8 foot-cre">
					<div class="footer-credits">

						<p class="footer-copyright">&copy;
							<?php
							echo date_i18n(
								/* translators: Copyright date format, see https://secure.php.net/date */
								_x( 'Y', 'copyright date format', 'twentytwenty' )
							);
							?>
							<?php echo sam_get_theme_option( 'brand' )?>. All Rights Reserved | Powered By <a href="https://threadsysinc.com/en-in/">Threadsys</a>
						</p><!-- .footer-copyright -->

					</div><!-- .footer-credits -->
					</div><!--.col-lg-6--> 
                    
					 <div class="col-md-4 foot-cre1">
						 <div class="info-icon">
						 <div class="socbox">
							<?php if(sam_get_theme_option( 'facebook' )) { ?><a href="<?php echo sam_get_theme_option( 'facebook' )?>"><img src="https://devalokamsystems.in/wp-content/uploads/2023/02/facebook-white.png" alt="facebook"></a> <?php } ?>
							<?php if(sam_get_theme_option( 'instagram' )) { ?><a href="<?php echo sam_get_theme_option( 'instagram' )?>"><img src="https://devalokamsystems.in/wp-content/uploads/2023/02/instagram-white.png" alt="instagram"></a> <?php } ?>
							 	<?php if(sam_get_theme_option( 'youtube' )) { ?><a href="<?php echo sam_get_theme_option( 'youtube' )?>"><img src="https://devalokamsystems.in/wp-content/uploads/2023/02/youtube.png" alt="youtube"></a> <?php } ?>
						 </div>
					  </div>
						
				</div><!--.col-lg-6-->
				</div><!-- .row -->	
				
                    
					
			 
					 </div><!--.footer-info-->	
				</div><!-- .container -->		
			  
				

			</footer><!-- #site-footer -->
<div class="layerme">
	
</div>
<div class="optme">
	<div>
		
	<h3>
		Order on whatsapp
	</h3>
	
	<ul>
		<li><a href="https://api.whatsapp.com/send?phone=918089282351">Order</a></li>
	</ul>
		</div>
	<a class="clsmen">Close</a>
</div>
		<?php wp_footer(); ?>


<script>
$(document).ready(function(){
  $(".menu-modal .modal-menu li a").click(function(){
   $( ".menu-modal" ).removeClass( "active" );
 $( "html" ).removeAttr( "style" );
  });

	
	
	$(".mobtn-h, .mainbtn button, .ordbtn, .pric-bt").click(function(){
   $( ".optme" ).addClass( "opactive" );
		 $( 'body' ).addClass( 'sticbod' );
		$( ".layerme" ).addClass( "la-act" );
 $( ".sti-bot" ).removeClass( "moctive" );
	
  });
	
	$(".clsmen, .optme ul li a").click(function(){
   $( ".optme" ).removeClass( "opactive" );
		 $( "body" ).removeClass( "sticbod" );
		$( ".layerme" ).removeClass( "la-act" );
 $( ".sti-bot" ).addClass( "moctive" );
		
  });
	
	
});
	
	
</script>


	<script>
		
		jQuery(window).scroll(function() {
if (jQuery(document).scrollTop() > 50) {
    jQuery('header').addClass('stickme');
	
} else {
    jQuery('header').removeClass('stickme');
}
});
		
		</script>






<script>
$(document).ready(function(){
    // Set div display to none
    $(".menu-in-blk").click(function(){
        $("#wmpci-popup-wrp").css("display", "none");
    });
    

});
</script>

<script>
		document.getElementById("rgf").addEventListener("click", myFunction2);
	var dots = document.getElementById("std-essen");
	if (dots.style.display === "none") {
	  console.log('muhsin');
    dots.style.display = "block";
	  dots.scrollIntoView();
	  
  } else {
    dots.style.display = "none";
  }
	
function myFunction2(){
      var dots = document.getElementById("std-essen");

  if (dots.style.display === "none") {
    dots.style.display = "block";
	  dots.scrollIntoView();
	  
  } else {
    dots.style.display = "none";
  }
  
}
	
	
	   
	
	
	
function myFunction() {
  var dots = document.getElementById("dots");
  var moreText = document.getElementById("more");
  var btnText = document.getElementById("myBtn");

  if (dots.style.display === "none") {
    dots.style.display = "inline";
    btnText.innerHTML = "Read more"; 
    moreText.style.display = "none";
  } else {
    dots.style.display = "none";
    btnText.innerHTML = "Read less"; 
    moreText.style.display = "inline";
  }
}
	
	function myFunction1() {
  var dots = document.getElementById("dots1");
  var moreText = document.getElementById("more1");
  var btnText = document.getElementById("myBtn1");

  if (dots.style.display === "none") {
    dots.style.display = "inline";
    btnText.innerHTML = "Read more"; 
    moreText.style.display = "none";
  } else {
    dots.style.display = "none";
    btnText.innerHTML = "Read less"; 
    moreText.style.display = "inline";
  }
}
	
		function myFunction5() {
  var dots = document.getElementById("dots5");
  var moreText = document.getElementById("more5");
  var btnText = document.getElementById("myBtn5");

  if (dots.style.display === "none") {
    dots.style.display = "inline";
    btnText.innerHTML = "Read more"; 
    moreText.style.display = "none";
  } else {
    dots.style.display = "none";
    btnText.innerHTML = "Read less"; 
    moreText.style.display = "inline";
  }
}
		function myFunction3() {
  var dots = document.getElementById("dots3");
  var moreText = document.getElementById("more3");
  var btnText = document.getElementById("myBtn3");

  if (dots.style.display === "none") {
    dots.style.display = "inline";
    btnText.innerHTML = "Read more"; 
    moreText.style.display = "none";
  } else {
    dots.style.display = "none";
    btnText.innerHTML = "Read less"; 
    moreText.style.display = "inline";
  }
}
		function myFunction4() {
  var dots = document.getElementById("dots4");
  var moreText = document.getElementById("more4");
  var btnText = document.getElementById("myBtn4");

  if (dots.style.display === "none") {
    dots.style.display = "inline";
    btnText.innerHTML = "Read more"; 
    moreText.style.display = "none";
  } else {
    dots.style.display = "none";
    btnText.innerHTML = "Read less"; 
    moreText.style.display = "inline";
  }
}
		function myFunction6() {
  var dots = document.getElementById("dots6");
  var moreText = document.getElementById("more6");
  var btnText = document.getElementById("myBtn6");

  if (dots.style.display === "none") {
    dots.style.display = "inline";
    btnText.innerHTML = "Read more"; 
    moreText.style.display = "none";
  } else {
    dots.style.display = "none";
    btnText.innerHTML = "Read less"; 
    moreText.style.display = "inline";
  }
}
	
</script>






	</body>
</html>
