<?php
/**
 * Block: YouTube Embed
 */

// Create class attribute allowing for custom className.
$className = 'youtube-embed';
if ( ! empty( $block['className'] ) ) {
    $className .= ' ' . $block['className'];
}
// Grab fields, make variables with the field name using underscores.

$youtube_url = get_field( 'youtube_link' );
// Replace the YouTube URL with the embed URL.
$find = array( 'youtube.com/watch?v=', 'youtu.be/' );
$replace = 'youtube.com/embed/';
$embed_url = str_replace( $find, $replace, $youtube_url );
// Remove any additional query strings. If there are none (false), return the URL.
$embed_url = substr( $embed_url, 0, strpos( $embed_url, '&' ) )?: $youtube_url;

$caption = get_field( 'youtube_caption' );
?>

<?php if ( $embed_url ) : ?>
	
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

<?php else : ?>

	<p>Please add a YouTube link to display the video.</p>

<?php endif;
