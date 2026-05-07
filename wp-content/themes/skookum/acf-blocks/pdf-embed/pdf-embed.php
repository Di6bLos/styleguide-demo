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
$pdf_link_toggle = get_field( 'pdf_src_toggle' );
$pdf_media_upload_file = get_field( 'pdf_media_upload_file' );
$pdf_external_link_url = get_field( 'pdf_external_link_url' );
?>

<?php if ( $pdf_media_upload_file || $pdf_external_link_url ) : ?>
	
	<div <?php echo wp_kses_data( get_block_wrapper_attributes() ); ?>>

		<div class="<?php echo esc_attr( $className ); ?>">

			<iframe 
				class="<?php echo esc_attr( $className ) ?>__iframe" 
				width="100%" 
				height="100%"
				type="application/pdf"

				<?php if ( $pdf_link_toggle ) : ?>
					src="<?php echo esc_url( $pdf_external_link_url ) ?>"
				<?php else : ?>
					src="<?php echo esc_url( $pdf_media_upload_file['url'] ) ?>" 
				<?php endif; ?>
				>
			</iframe>

		</div> <!-- end className -->
		
	</div> <!-- end get_block_wrapper_attributes() -->

<?php else : ?>

	<p>Please upload a PDF file or provide an external link to display a PDF.</p>

<?php endif;
