<?php

/**
 * Block: Ticker Tape
 */

// Create class attribute allowing for custom className.
$className = 'ticker-tape';
if ( ! empty( $block['className'] ) ) {
	$className .= ' ' . $block['className'];
}

// Block preview - could not figure out how to render this block using the more traditional method using the example array in the reg so we do this.
if( !empty( $block['data']['_is_preview'] ) ) : ?>
    <figure>
        <img src="<?php echo get_site_url() . "/wp-content/themes/skookum/images/block-example-ticker-tape.jpg" ?>" />
    </figure>
<?php
else : // If not the preview, render the block itself.

if ( get_field( 'ticker_entries' ) ) : ?>

	<div <?php echo wp_kses_data( get_block_wrapper_attributes() ); ?>>
		
		<div class="<?php echo esc_attr( $className ); ?> alignfull">

			<?php $ticker_scroll_speed = get_field( 'ticker_scroll_speed' ); ?>
			<div 
				class="ticker-tape__inner"
				style="animation-duration: <?php echo esc_attr($ticker_scroll_speed); ?>s;"
			>

			<?php
			if ( have_rows( 'ticker_entries' ) ):
				// Loop through rows.
				while ( have_rows( 'ticker_entries' ) ) : the_row();
					$ticker_entry = get_sub_field( 'ticker_entry' );
					?>

					<span><?php echo esc_html( $ticker_entry ); ?></span>
					
				<?php
				endwhile;
			endif; ?>

			</div> <!-- .ticker-tape__inner -->

		</div> <!-- .ticker-tape -->
		
	</div> <!-- end get_block_wrapper_attributes() -->

<?php else : ?>
	<p>Add required fields to the Ticker Tape block.</p>
<?php endif;

endif; // End of statement wether we render preview or block.
