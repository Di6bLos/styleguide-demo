<?php

	/* 
	Tooltip syntax: [tooltip data="Tooltip content here"] Content [/tooltip]
	*/
	add_shortcode('tooltip', function( $atts, $content = null ) {
		$attributes = shortcode_atts( array(
			'data' => 'Tooltip content here',
		), $atts );

		$data = sanitize_textarea_field( $attributes['data'] );
		$content = sanitize_textarea_field( $content );

		return (
			'<span class="tooltip" 
				data-tooltip="' . esc_attr( $data ) . '">' . esc_html( $content ) . 
				'<sup class="tooltip__icon"> ? </sup>
			</span>'
		);
	});

?>