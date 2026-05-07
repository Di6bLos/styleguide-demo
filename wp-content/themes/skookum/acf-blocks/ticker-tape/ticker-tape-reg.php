<?php

/**
 * Block: Ticker Tape
 *
 * More info: https://www.advancedcustomfields.com/resources/blocks/
 *
 * @package skookum;
 */

// Kick out if unavailable.
if (! function_exists('acf_register_block_type')) {
	return;
}

/**
 * Register action.
 * Change func name to match block register function below.
 */
add_action(
	'acf/init',
	function () {
		/**
		 * Check out the options here: https://www.advancedcustomfields.com/resources/acf_register_block_type/
		 */
		acf_register_block_type(
			array(
				'name'              => 'ticker-tape',
				'title'             => __('Ticker Tape'),
				'description'       => __('Ticker tape with multiple entries.'),
				'render_template'   => 'acf-blocks/ticker-tape/ticker-tape.php',
				'category'          => 'layout',
				'icon'				=> 'leftright',
				'supports'          => array('align' => false,),
				'enqueue_assets'    => function () {
					wp_enqueue_script('skookum-ticker-tape', get_template_directory_uri() . '/acf-blocks/ticker-tape/ticker-tape.js', array(), _S_VERSION, true);
				},
                'example'  => array( // Using the alternate method wrapping the block in a conditional and rendering an image if preview or the block if not.
                    'attributes' => array(
                    'mode' => 'preview',
                    'data' => array(
                            '_is_preview'   => 'true'
                        )
                    )
                ),
			)
		);
	}
);

/**
 * Register block fields.
 */
add_action('acf/include_fields', function () {
	if (! function_exists('acf_add_local_field_group')) {
		return;
	}

	acf_add_local_field_group(array(
		'key' => 'group_ticker-tape',
		'title' => 'Ticker Tape',
		'fields' => array(
			array(
				'key' => 'field_ticket-scroll-speed',
				'label' => 'Scroll speed',
				'name' => 'ticker_scroll_speed',
				'aria-label' => '',
				'type' => 'range',
				'instructions' => '',
				'required' => 0,
				'conditional_logic' => 0,
				'wrapper' => array(
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'default_value' => 40,
				'min' => 10,
				'max' => 80,
				'step' => '',
				'prepend' => '',
				'append' => 'sec',
			),
			array(
				'key' => 'field_ticker-entries',
				'label' => 'Entries',
				'name' => 'ticker_entries',
				'aria-label' => '',
				'type' => 'repeater',
				'instructions' => '',
				'required' => 1,
				'conditional_logic' => 0,
				'wrapper' => array(
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'layout' => 'table',
				'pagination' => 0,
				'min' => 0,
				'max' => 12,
				'collapsed' => '',
				'button_label' => 'Add Entry',
				'rows_per_page' => 10,
				'sub_fields' => array(
					array(
						'key' => 'field_ticker-entry',
						'label' => 'Entry',
						'name' => 'ticker_entry',
						'aria-label' => '',
						'type' => 'text',
						'instructions' => '',
						'required' => 0,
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
						'parent_repeater' => 'field_ticker-entries',
					),
				),
			),
		),
		'location' => array(
			array(
				array(
					'param' => 'block',
					'operator' => '==',
					'value' => 'acf/ticker-tape',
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
	));
});
