<?php
/**
 * Template for registering an ACF-powered block.
 *
 * More info: https://www.advancedcustomfields.com/resources/blocks/
 *
 * @package skookum;
 */

// Kick out if unavailable.
if ( ! function_exists( 'acf_register_block_type' ) ) {
	return;
}

/**
 * Register action.
 * Change func name to match block register function below.
 */
add_action(
	'acf/init',
	function() {
		/**
		 * Check out the options here: https://www.advancedcustomfields.com/resources/acf_register_block_type/
		 */
		acf_register_block_type(
			array(
				'name'              => 'accordion-block',
                'title'             => __('Accordion block'),
                'description'       => __('Accordion Block for your everyday needs'),
                'render_template'   => 'acf-blocks/accordion/accordion-block.php',
                'category'          => 'widgets',
                'icon'				=> 'format-aside',
                'supports'          => array( 'align' => false, ),
			)
		);
	}
);

/**
 * Register block fields.
 */
add_action( 'acf/include_fields', function() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
		'key' => 'group_accordion-block', // Add name of block here with dashes, not underscores.
		'title' => 'Accordion Block',
		'fields' => array(
			array(
				'key' => 'field_accordion_title', 
				'label' => 'Accordion Title',
				'name' => 'accordion_title', 
				'type' => 'text',
				'required' => 1, 
			),
			array(
				'key' => 'field_accordion_body', 
				'label' => 'Accordion Body',
				'name' => 'accordion_body', 
				'type' => 'textarea', 
				'required' => 1, 
			),
		),
		'location' => array(
			array(
				array(
					'param' => 'block',
					'operator' => '==',
					'value' => 'acf/accordion-block',
				),
			),
		),
		'menu_order' => 0,
		'position' => 'normal',
		'style' => 'default',
		'label_placement' => 'top',
		'instruction_placement' => 'label',
		'hide_on_screen' => '',
		'active' => true,
		'description' => '',
		'show_in_rest' => 0,
	) );
	
} );

?>