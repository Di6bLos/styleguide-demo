<?php
/**
 * Alert Bar
 * 
 * This function displays an alert bar at the top of the page.
 * 
 * @package skookum
 */

function get_alert_bar() {
	$alert_bar = get_field('alert_bar_toggle', 'option');
	$alert_message = get_field('alert_message', 'option');

	if ($alert_bar) : ?>

		<div class="alert-bar">
			<div class="container">

				<span class="alert-bar__message"><?php echo wp_kses_post( $alert_message );  ?></span>
				<button class="close-btn" aria-label="Close alert message">
					<span class="close-btn__icon"></span>
				</button>
				
			</div> <!-- .container -->
		</div> <!-- .alert-bar -->
		
	<?php endif;
}