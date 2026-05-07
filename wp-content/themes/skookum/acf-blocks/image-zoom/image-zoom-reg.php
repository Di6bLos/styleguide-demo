<?php
/**
 * Block: Image Zoom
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
				'name'              => 'image-zoom',
                'title'             => __('Image Zoom'),
                'description'       => __('Add zoom effect to an image.'),
                'render_template'   => 'acf-blocks/image-zoom/image-zoom.php',
				'enqueue_assets'	=> function() {
					if ( !is_admin() ) {
						wp_enqueue_script( 'skookum-image-zoom', get_template_directory_uri() . '/acf-blocks/image-zoom/image-zoom.js', array(), _S_VERSION, true );
					}
				},
                'category'          => 'media',
                'icon'				=> 'plus-alt',
                'supports'          => array( 'align' => false, ),
                'example'  => array(
                    'attributes' => array(
                        'mode' => 'preview',
                        'data' => array(
                            'image_zoom' => array(
                                'url' => get_site_url() . "/wp-content/themes/skookum/images/block-example.jpg"
                            ),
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
	'key' => 'group_image_zoom',
	'title' => 'Image Zoom',
	'fields' => array(
		array(
			'key' => 'field_image-thumbnail',
			'label' => 'Image Thumbnail',
			'name' => 'image_thumbnail',
			'aria-label' => '',
			'type' => 'image',
			'instructions' => 'Image preview that will be displayed before zooming.',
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
			'max_size' => '',
			'mime_types' => '',
			'preview_size' => 'medium',
		),
		array(
			'key' => 'field_image-zoom',
			'label' => 'Image Zoom',
			'name' => 'image_zoom',
			'aria-label' => '',
			'type' => 'image',
			'instructions' => 'Image that will be displayed when zoomed.',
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
			'max_size' => '',
			'mime_types' => '',
			'preview_size' => 'medium',
		),
		array(
			'key' => 'field_image-caption',
			'label' => 'Image Caption',
			'name' => 'image_caption',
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
		),
		array(
			'key' => 'field_image-zoom-alt-text',
			'label' => 'Image Alt Text',
			'name' => 'image_zoom_alt_text',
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
				'value' => 'acf/image-zoom',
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
