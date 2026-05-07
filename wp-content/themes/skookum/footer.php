<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package skookum
 */

?>

	<footer id="colophon" class="site-footer">
		<div class="site-info">
			
		</div><!-- .site-info -->
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

<nav id="footer-navigation" class="footer-navigation">
    <?php
    wp_nav_menu(
        array(
            'menu_id'        => 'footer-menu',
            'menu_class'     => 'menu footer-menu',
        )
    );
    ?>
</nav><!-- #site-navigation -->


<?php // Image Zoom
if ( has_block( 'acf/image-zoom' ) ) : ?>
   
    <div class="zoom-overlay">

        <div class="button-container">
            <button class="zoom-out btn">–</button>
            <button class="zoom-in btn">+</button>
            <button class="close-btn btn">Close</button>
        </div>

        <div class="zoom-content">
            <img class="zoom-image">
        </div>

        <div class="caption"></div>
    </div> <!-- .zoom-overlay -->

<?php endif;
// End Image Zoom 
?>

</body>
</html>
