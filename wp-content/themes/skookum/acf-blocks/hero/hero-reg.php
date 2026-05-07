<?php

/**
 * Block: Hero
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
				'name'              => 'hero',
                'title'             => __('Hero'),
                'description'       => __('Add the hero block to be used at the top of a page with a featured image.'),
                'render_template'   => 'acf-blocks/hero/hero.php',
                'category'          => 'design',
                'icon'				=> 'shield',
                'supports'          => array( 'align' => false, ),
                'example'  => array(
                    'attributes' => array(
                        'mode' => 'preview',
                        'data' => array(
                            'hero_heading'          => "Hero Block",
                            'hero_small_heading'    => "With a subtitle",
                            'hero_description'      => "A hero section often used as prominent area at the top of a webpage that grabs user's attention.",
                            'hero_background_image' => get_site_url() . "/wp-content/themes/skookum/images/block-example.jpg"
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
	'key' => 'group_hero',
	'title' => 'Hero',
	'fields' => array(
		array(
			'key' => 'field_hero-heading',
			'label' => 'Heading',
			'name' => 'hero_heading',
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
			'key' => 'field_hero-small-heading',
			'label' => 'Small heading',
			'name' => 'hero_small_heading',
			'aria-label' => '',
			'type' => 'text',
			'instructions' => 'Optional',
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
		),
		array(
			'key' => 'field_small-heading-toggle',
			'label' => 'Small heading Location',
			'name' => 'small_heading_toggle',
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
			'message' => 'Place Small heading above or below Heading.',
			'default_value' => 1,
			'ui_on_text' => 'Above',
			'ui_off_text' => 'Below',
			'ui' => 1,
		),
		array(
			'key' => 'field_hero-description',
			'label' => 'Description',
			'name' => 'hero_description',
			'aria-label' => '',
			'type' => 'textarea',
			'instructions' => 'Optional',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'default_value' => '',
			'maxlength' => '',
			'rows' => 4,
			'placeholder' => '',
			'new_lines' => '',
		),
		array(
			'key' => 'field_hero-background-image',
			'label' => 'Background Image',
			'name' => 'hero_background_image',
			'aria-label' => '',
			'type' => 'image',
			'instructions' => 'Optional',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'return_format' => 'url',
			'library' => 'all',
			'min_width' => '',
			'min_height' => '',
			'min_size' => '',
			'max_width' => '',
			'max_height' => '',
			'max_size' => '',
			'mime_types' => '',
			'preview_size' => 'medium',
		),
	),
	'location' => array(
		array(
			array(
				'param' => 'block',
				'operator' => '==',
				'value' => 'acf/hero',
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
