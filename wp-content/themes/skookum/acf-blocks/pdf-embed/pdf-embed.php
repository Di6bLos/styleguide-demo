<?php
/**
 * Block: PDF Embed
 */

// Create class attribute allowing for custom className.
$className = 'pdf-embed';
if ( ! empty( $block['className'] ) ) {
    $className .= ' ' . $block['className'];
}
// Grab fields, make variables with the field name using underscores.
$link_toggle = get_field( 'pdf_src_toggle' );
$file = get_field( 'media_upload_file' );
$external_link = get_field( 'external_link_url' );
?>

<?php if ( $file || $external_link ) : ?>
	
<div class="<?php echo esc_attr( $className ); ?>">

	<iframe 
		class="<?php echo esc_attr($className) ?>__iframe" 
		width="100%" 
		height="100%"
		type="application/pdf"

		<?php if ( $link_toggle ) : ?>
			src="<?php echo esc_url($external_link) ?>"
		<?php else : ?>
			src="<?php echo esc_url($file['url']) ?>" 
		<?php endif; ?>
		>
	</iframe>

</div> <!-- end className -->

<?php else : ?>

	<p>Please upload a PDF file or provide an external link to display a PDF.</p>

<?php endif;
