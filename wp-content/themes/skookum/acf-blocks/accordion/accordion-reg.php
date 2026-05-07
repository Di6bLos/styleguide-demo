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
				'name'              => 'accordion',
                'title'             => __('Accordion'),
                'description'       => __('Accordion with a heading and wysiwyg.'),
                'render_template'   => 'acf-blocks/accordion/accordion.php',
				'enqueue_script'	=> get_template_directory_uri() . '/acf-blocks/accordion/accordion.js',
                'category'          => 'text',
                'icon'				=> 'feedback',
                'supports'          => array( 'align' => false, ),
                'example'  => array(
                    'attributes' => array(
                        'mode' => 'preview',
                        'data' => array(
                            'accordion_title'   => "Accordion",
                            'accordion_body'    => "Accordion Body"
                        )
                    )
                )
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
		'key' => 'group_accordion', // Add name of block here with dashes, not underscores.
		'title' => 'Accordion',
		'fields' => array(
			array(
				'key' => 'field_accordion_title', 
				'label' => 'Accordion Title',
				'name' => 'accordion_title', 
				'type' => 'text',
				'aria-label' => '',
                'type' => 'text',
                'instructions' => '',
                'required' => 1,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'maxlength' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
			),
			array(
				'key' => 'field_accordion_body', 
				'label' => 'Accordion Body',
				'name' => 'accordion_body', 
				'type' => 'wysiwyg', 
				'instructions' => '',
                'required' => 1,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'tabs' => 'all',
                'toolbar' => 'basic',
                'media_upload' => 1,
                'delay' => 0,
			),
		),
		'location' => array(
			array(
				array(
					'param' => 'block',
					'operator' => '==',
					'value' => 'acf/accordion',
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
