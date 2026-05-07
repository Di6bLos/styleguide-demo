<?php
/**
 * Block: Image Comparison Slider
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
				'name'              => 'image-comparison-slider',
                'title'             => __('Image Comparison Slider'),
                'description'       => __('Compare two images with captions using a vertical slider.'),
                'render_template'   => 'acf-blocks/image-comparison-slider/image-comparison-slider.php',
                'enqueue_script'	=> get_template_directory_uri() . '/acf-blocks/image-comparison-slider/image-comparison-slider.js',
                'category'          => 'media',
                'icon'				=> 'image-flip-horizontal',
                'supports'          => array( 'align' => false, ),
                'example'  => array(
                    'attributes' => array(
                        'mode' => 'preview',
                        'data' => array(
                            'image_one' => array(
                                'url' => get_site_url() . "/wp-content/themes/skookum/images/block-example.jpg", // Not rendering...
                            ),
                            'image_two' => array(
                                'url' => get_site_url() . "/wp-content/themes/skookum/images/block-example.jpg" // Not rendering...
                            )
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
	'key' => 'group_image-comparison-slider', // Add name of block here with dashes, not underscores.
	'title' => 'Image Comparison Slider',
	'fields' => array(
        
		array(
            'key'            => 'field_image-one',
            'label'          => 'Image One',
            'name'           => 'image_one',
            'type'           => 'image',
            'instructions'   => '',
            'required'       => 1,
            'return_format'  => 'array',
            'preview_size'   => 'medium',
            'library'        => 'all',
            'min_width'      => '',
            'min_height'     => '',
            'min_size'       => '',
            'max_width'      => '',
            'max_height'     => '',
            'max_size'       => '1MB',
            'mime_types'     => 'jpg, jpeg, png, webp',
		),
        array(
            'key'            => 'field_image-one-label',
            'label'          => 'Image One Label',
            'name'           => 'image_one_label',
            'type'           => 'text',
            'instructions'   => '',
            'required'       => 0,
            'default_value'  => '',
            'placeholder'    => '',
            'prepend'        => '',
            'append'         => '',
            'maxlength'      => '',
        ),
        array(
            'key' => 'field_image-one-alt-text',
            'label' => 'Image One Alt Text',
            'name' => 'image_one_alt_text',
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
            'rows' => '1',
            'placeholder' => '',
            'new_lines' => '',
            'parent_repeater' => '',
        ),
        array(
            'key'            => 'field_image-two',
            'label'          => 'Image Two',
            'name'           => 'image_two',
            'type'           => 'image',
            'instructions'   => '',
            'required'       => 1,
            'return_format'  => 'array',
            'preview_size'   => 'medium',
            'library'        => 'all',
            'min_width'      => '',
            'min_height'     => '',
            'min_size'       => '',
            'max_width'      => '',
            'max_height'     => '',
            'max_size'       => '1MB',
            'mime_types'     => 'jpg, jpeg, png, webp',
		),
        array(
            'key'            => 'field_image-two-label',
            'label'          => 'Image Two Label',
            'name'           => 'image_two_label',
            'type'           => 'text',
            'instructions'   => '',
            'required'       => 0,
            'default_value'  => '',
            'placeholder'    => '',
            'prepend'        => '',
            'append'         => '',
            'maxlength'      => '',
        ),
        array(
            'key' => 'field_image-two-alt-text',
            'label' => 'Image Two Alt Text',
            'name' => 'image_two_alt_text',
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
            'rows' => '1',
            'placeholder' => '',
            'new_lines' => '',
            'parent_repeater' => '',
        ),
	),
	'location' => array(
		array(
			array(
				'param' => 'block',
				'operator' => '==',
				'value' => 'acf/image-comparison-slider',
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
