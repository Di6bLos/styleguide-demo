<?php
/**
 * Block: Slider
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
				'name'              => 'slider',
                'title'             => __('Slider'),
                'description'       => __('Image slider with title and content.'),
                'render_template'   => 'acf-blocks/slider/slider.php',
				'enqueue_assets'    => function() {
					    wp_enqueue_style( 'swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), '11.1.1' );
						wp_enqueue_script( 'swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), '11.1.1', true );
						wp_enqueue_script( 'skookum-slider', get_template_directory_uri() . '/acf-blocks/slider/slider.js', array(), _S_VERSION, true );
				},
                'category'          => 'media',
                'icon'				=> 'images-alt2',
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
	'key' => 'group_slider',
	'title' => 'Slider',
	'fields' => array(
		array(
			'key' => 'field_slider-slides',
			'label' => 'Slides',
			'name' => 'slides',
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
			'max' => 6,
			'collapsed' => '',
			'button_label' => 'Add Slide',
			'rows_per_page' => 20,
			'sub_fields' => array(
				array(
					'key' => 'field_slide-image',
					'label' => 'Slide Image',
					'name' => 'slide_image',
					'aria-label' => '',
					'type' => 'image',
					'instructions' => '',
					'required' => 1,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '',
						'class' => '',
						'id' => '',
					),
					'return_format' => 'array',
					'library' => 'all',
					'min_width' => '',
					'min_height' => '',
					'min_size' => '',
					'max_width' => '',
					'max_height' => '',
					'max_size' => 1,
					'mime_types' => 'jpeg, jpg, png',
					'preview_size' => 'medium',
					'parent_repeater' => 'field_slider-slides',
				),
                array(
					'key' => 'field_slide-image-alt-text',
					'label' => 'Slide Image Alt Text',
					'name' => 'slide_image_alt_text',
					'aria-label' => '',
					'type' => 'textarea',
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
					'rows' => '1',
					'placeholder' => '',
					'new_lines' => '',
					'parent_repeater' => 'field_slider-slides',
				),
				array(
					'key' => 'field_slide-title',
					'label' => 'Slide Title',
					'name' => 'slide_title',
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
					'parent_repeater' => 'field_slider-slides',
				),
				array(
					'key' => 'field_slide-caption',
					'label' => 'Slide Caption',
					'name' => 'slide_caption',
					'aria-label' => '',
					'type' => 'textarea',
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
					'rows' => '',
					'placeholder' => '',
					'new_lines' => '',
					'parent_repeater' => 'field_slider-slides',
				),
			),
		),
	),
	'location' => array(
		array(
			array(
				'param' => 'block',
				'operator' => '==',
				'value' => 'acf/slider',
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
