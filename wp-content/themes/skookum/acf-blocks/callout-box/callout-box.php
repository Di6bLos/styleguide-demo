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
$callout_box_heading = get_field( 'callout_box_heading' );
$callout_box_content = get_field( 'callout_box_content' );
$callout_box_link = get_field('callout_box_link');
?>

<?php if ( ! $callout_box_heading || ! $callout_box_content ) : ?>
	<p class="missing-block-error">Add required fields to the Callout block.</p>
<?php return; 
endif; ?>

<div <?php echo wp_kses_data( get_block_wrapper_attributes() ); ?>>
	
	<div class="<?php echo esc_attr( $className ); ?>">

		<h2 class="<?php echo esc_attr( $className ); ?>__title h3" >
			<?php echo esc_html( $callout_box_heading ); ?>
		</h2>

		<div class="<?php echo esc_attr( $className ); ?>__content" >
			<?php echo wp_kses_post( $callout_box_content ) ?>
	
			<?php 
			if( $callout_box_link ): 
			$callout_box_link_url = $callout_box_link['url'];
			$callout_box_link_title = $callout_box_link['title'];
			$callout_box_link_target = $callout_box_link['target'] ? $callout_box_link['target'] : '_self';
			?>
				<div class="<?php echo esc_attr( $className ); ?>__button">
					<a class="btn" href="<?php echo esc_url( $callout_box_link_url ); ?>" target="<?php echo esc_attr( $callout_box_link_target ); ?>">
						<?php echo esc_html( $callout_box_link_title ); ?>
					</a>
				</div>
			<?php endif; ?>
		</div>
	
	</div> <!-- end className -->
	
</div> <!-- end get_block_wrapper_attributes() -->

<?php
