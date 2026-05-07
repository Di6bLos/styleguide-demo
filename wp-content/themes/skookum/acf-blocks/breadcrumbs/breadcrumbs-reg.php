<?php

/**
 * Block: Breadcrumbs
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
				'name'              => 'breadcrumbs',
				'title'             => __('Breadcrumbs'),
				'description'       => __('Add breadcrumbs.'),
				'render_template'   => 'acf-blocks/breadcrumbs/breadcrumbs.php',
				'category'          => 'design',
				'icon'		        => 'admin-links',
                'example'  => array(
                    'attributes' => array(
                        'mode' => 'preview',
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
        'key' => 'group_breadcrumb_description',
        'title' => 'Breadcrumbs Description',
        'fields' => array(
            array(
                'key' => 'field_breadcrumbs_description',
                'label' => 'Description',
                'name' => 'breadcrumbs_description',
                'type' => 'message',
                'message' => 'This block does not support any inputs, add the block and it will add links based on page&#39;s parents.',
                'esc_html' => 0,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'block',
                    'operator' => '==',
                    'value' => 'acf/breadcrumbs',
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
