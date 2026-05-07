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
				'name'              => 'callout-box',
                'title'             => __('Callout Box'),
                'description'       => __('Simple callout box with title and content.'),
                'render_template'   => 'acf-blocks/callout-box/callout-box.php',
                'category'          => 'text',
                'icon'				=> 'format-aside',
                'supports'          => array( 'align' => false, ),
                'example'  => array(
                    'attributes' => array(
                        'mode' => 'preview',
                        'data' => array(
                            'callout_title'   => "Callout Box",
                            'callout_content' => "A callout box highlights important information or key messages on a webpage. It draws attention with a distinct design, making essential details like announcements, tips, or urgent updates easy to spot and understand."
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
	'key' => 'group_callout-box',
	'title' => 'Callout Box',
	'fields' => array(
		array(
			'key' => 'field_callout-box-title',
			'label' => 'Callout title',
			'name' => 'callout_title',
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
			'default_value' => 'Callout Title',
			'maxlength' => '',
			'placeholder' => '',
			'prepend' => '',
			'append' => '',
		),
		array(
			'key' => 'field_callout-box-content',
			'label' => 'Callout content',
			'name' => 'callout_content',
			'aria-label' => '',
			'type' => 'wysiwyg',
			'instructions' => '',
			'required' => 1,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'tabs' => 'all',
			'toolbar' => 'basic',
			'media_upload' => 1,
			'delay' => 0,
		),
		array(
			'key' => 'field_callout-link',
			'label' => 'Link',
			'name' => 'callout_link',
			'aria-label' => '',
			'type' => 'link',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'return_format' => 'array',
		),
	),
	'location' => array(
		array(
			array(
				'param' => 'block',
				'operator' => '==',
				'value' => 'acf/callout-box',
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
