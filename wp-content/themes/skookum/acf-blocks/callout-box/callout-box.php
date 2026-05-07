<?php
/**
 * Block: Callout Box
 */

// Create class attribute allowing for custom className.
$className = 'callout-box';
if ( ! empty( $block['className'] ) ) {
    $className .= ' ' . $block['className'];
}
// Grab fields, make variables with the field name using underscores.
$title_field = get_field( 'callout_title' );
$content_field = get_field( 'callout_content' );
?>

<?php if ( $title_field && $content_field ) : ?>
	
	<div class="<?php echo esc_attr( $className ); ?>">

		<h2 class="<?php echo esc_attr( $className ); ?>__title" >
			<?php echo esc_html( $title_field ); ?>
		</h2>

		<div class="<?php echo esc_attr( $className ); ?>__content" >
			<?php echo wp_kses_post( $content_field ) ?>
		</div>
	
	</div> <!-- end className -->

<?php else : ?>
	<p>Add required fields to the Callout block.</p>
<?php endif;
