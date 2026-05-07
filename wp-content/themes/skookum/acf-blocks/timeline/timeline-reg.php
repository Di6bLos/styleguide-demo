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
				'name'              => 'timeline',
                'title'             => __('Timeline'),
                'description'       => __('Timeline with date, title, and content.'),
                'render_template'   => 'acf-blocks/timeline/timeline.php',
                'category'          => 'text',
                'icon'				=> 'clock',
                'supports'          => array( 'align' => false, ),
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
add_action( 'acf/include_fields', function() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
	'key' => 'group_timeline',
	'title' => 'Timeline',
	'fields' => array(
		array(
			'key' => 'field_timeline-row',
			'label' => 'Time',
			'name' => 'timeline_row',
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
			'layout' => 'row',
			'pagination' => 0,
			'min' => 0,
			'max' => 0,
			'collapsed' => '',
			'button_label' => 'Add Time',
			'rows_per_page' => 20,
			'sub_fields' => array(
				array(
					'key' => 'field_timeline-active-node',
					'label' => 'Active',
					'name' => 'timeline_active_node',
					'aria-label' => '',
					'type' => 'true_false',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '',
						'class' => '',
						'id' => '',
					),
					'message' => '',
					'default_value' => 0,
					'ui' => 0,
					'ui_on_text' => '',
					'ui_off_text' => '',
					'parent_repeater' => 'field_timeline-row',
				),
				array(
					'key' => 'field_timeline-primary-header',
					'label' => 'Primary Header',
					'name' => 'timeline_primary_header',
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
					'parent_repeater' => 'field_timeline-row',
				),
				array(
					'key' => 'field_timeline-sub-header',
					'label' => 'Sub Header',
					'name' => 'timeline_sub_header',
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
					'parent_repeater' => 'field_timeline-row',
				),
				array(
					'key' => 'field_timeline-content',
					'label' => 'Content',
					'name' => 'timeline_content',
					'aria-label' => '',
					'type' => 'wysiwyg',
					'instructions' => '',
					'required' => 0,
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
					'parent_repeater' => 'field_timeline-row',
				),
			),
		),
	),
	'location' => array(
		array(
			array(
				'param' => 'block',
				'operator' => '==',
				'value' => 'acf/timeline',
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
