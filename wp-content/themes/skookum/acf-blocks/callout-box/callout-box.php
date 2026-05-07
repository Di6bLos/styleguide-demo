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
$callout_box_header = get_field( 'callout_box_header' );
$callout_box_content = get_field( 'callout_box_content' );
?>

<?php if ( $callout_box_header && $callout_box_content ) : ?>
	
	<div class="<?php echo esc_attr( $className ); ?>">

		<h2 class="<?php echo esc_attr( $className ); ?>__title" >
			<?php echo esc_html( $callout_box_header ); ?>
		</h2>

		<div class="<?php echo esc_attr( $className ); ?>__content" >
			<?php echo wp_kses_post( $callout_box_content ) ?>
		</div>
	
	</div> <!-- end className -->

<?php else : ?>
	<p>Add required fields to the Callout block.</p>
<?php endif;
