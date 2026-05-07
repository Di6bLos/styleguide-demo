<?php
/**
 * Pulling in the ACF Blocks and functions here.
 *
 *
 * @package skookum;
 */

if ( function_exists( 'acf_add_local_field_group' ) ) : 
	require get_template_directory() . '/acf-blocks/accordion/accordion-reg.php';
	require get_template_directory() . '/acf-blocks/callout-box/callout-box-reg.php';
	require get_template_directory() . '/acf-blocks/slider/slider-reg.php';
	require get_template_directory() . '/acf-blocks/image-zoom/image-zoom-reg.php';
	require get_template_directory() . '/acf-blocks/image-comparison-slider/image-comparison-slider-reg.php';
	require get_template_directory() . '/acf-blocks/timeline/timeline-reg.php';
	require get_template_directory() . '/acf-blocks/hero/hero-reg.php';
	require get_template_directory() . '/acf-blocks/ticker-tape/ticker-tape-reg.php';
	require get_template_directory() . '/acf-blocks/pdf-embed/pdf-embed-reg.php';
	require get_template_directory() . '/acf-blocks/youtube-embed/youtube-embed-reg.php';
	require get_template_directory() . '/acf-blocks/breadcrumbs/breadcrumbs-reg.php';
	require get_template_directory() . '/acf-blocks/vimeo-embed/vimeo-embed-reg.php';
endif;

?>