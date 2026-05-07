<?php
/**
 * Block: Callout Box
 */

// Grab fields, make variables with the field name using underscores.
$callout_box_heading = get_field( 'callout_box_heading' );
$callout_box_content = get_field( 'callout_box_content' );
$callout_box_link = get_field('callout_box_link');
?>

<?php if ( ! $callout_box_heading || ! $callout_box_content ) : ?>
	<p class="missing-block-error">Add required fields to the Callout block.</p>
<?php return; 
endif; ?>

<div <?php echo wp_kses_data( get_block_wrapper_attributes( ['class' => 'callout-box'] ) ); ?>>

	<h2 class="callout-box__title h3" >
		<?php echo esc_html( $callout_box_heading ); ?>
	</h2>

	<div class="callout-box__content" >
		<?php echo wp_kses_post( $callout_box_content ) ?>

		<?php 
		if( $callout_box_link ): 
		$callout_box_link_url = $callout_box_link['url'];
		$callout_box_link_title = $callout_box_link['title'];
		$callout_box_link_target = $callout_box_link['target'] ? $callout_box_link['target'] : '_self';
		?>
			<div class="callout-box__button">
				<a class="btn" href="<?php echo esc_url( $callout_box_link_url ); ?>" target="<?php echo esc_attr( $callout_box_link_target ); ?>">
					<?php echo esc_html( $callout_box_link_title ); ?>
				</a>
			</div>
		<?php endif; ?>
	
	</div> <!-- .callout-box__title -->
	
</div> <!-- .callout-box -->

<?php
