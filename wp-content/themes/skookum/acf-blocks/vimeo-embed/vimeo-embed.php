<?php
/**
 * Block: Vimeo Embed
 */

// Create class attribute allowing for custom className.
$className = 'vimeo-embed';
if ( ! empty( $block['className'] ) ) {
    $className .= ' ' . $block['className'];
}
// Grab fields, make variables with the field name using underscores.
$vimeo_url = get_field( 'vimeo_link' );

// Replace the vimeo URL with the embed URL.
$embed_url = explode( '/', $vimeo_url );
$embed_url = 'https://player.vimeo.com/video/' . end( $embed_url );

$caption = get_field( 'vimeo_caption' );
?>

<!-- If the URL is empty or invalid, video player will display error message. -->
<div class="<?php echo esc_attr( $className ); ?>">

	<figure>
		<iframe
			class="<?php echo esc_attr( $className ) ?>__iframe"
			width="100%"
			height="100%"
			frameborder="0"
			src="<?php echo esc_url( $embed_url ) ?>"
			>
		</iframe>

		<?php if ( $caption ) : ?>
			<figcaption>
				<?php echo esc_html( $caption ) ?>
			</figcaption>
		<?php endif; ?>
	</figure>

</div> <!-- end className -->

<?php
