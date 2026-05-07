<?php

/**
 * Block: Ticker Tape
 */

// Create class attribute allowing for custom className.
$className = 'ticker-tape';
if ( ! empty( $block['className'] ) ) {
	$className .= ' ' . $block['className'];
}
// Grab fields, make variables with the field name using underscores.
?>

<?php if ( get_field( 'ticker_entries' ) ) : ?>
	
	<div class="<?php echo esc_attr( $className ); ?> full-width">

		<?php $scroll_speed = get_field( 'ticker_scroll_speed' ); ?>
		<div 
			class="ticker-tape__inner"
			style="animation-duration: <?php echo esc_attr($scroll_speed); ?>s;"
		>

		<?php
		if ( have_rows( 'ticker_entries' ) ):
			// Loop through rows.
			while ( have_rows( 'ticker_entries' ) ) : the_row();
				$entry = get_sub_field( 'ticker_entry' );
		        ?>

				<span><?php echo esc_html( $entry ); ?></span>
                
			<?php
			endwhile;
		endif; ?>

		</div> <!-- .ticker-tape__inner -->

	</div> <!-- .ticker-tape -->

<?php else : ?>
	<p>Add required fields to the Ticker Tape block.</p>
<?php endif;
