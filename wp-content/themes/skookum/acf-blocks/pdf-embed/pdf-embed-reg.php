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
				'name'              => 'pdf-embed',
                'title'             => __('PDF Embed'),
                'description'       => __('Embed a viewable PDF on the page.'),
                'render_template'   => 'acf-blocks/pdf-embed/pdf-embed.php',
                'category'          => 'embed',
                'icon'				=> 'pdf',
                'supports'          => array( 'align' => false, ),
                'example'  => array(
                    'attributes' => array(
                        'mode' => 'preview',
                        'data' => array(
                            'pdf_src_toggle'   => true,
                            'external_link_url' => "https://pdfobject.com/pdf/sample.pdf"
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
	'key' => 'group_pdf-embed',
	'title' => 'PDF Embed',
	'fields' => array(
		array(
			'key' => 'field_pdf-src-toggle',
			'label' => 'Add PDF',
			'name' => 'pdf_src_toggle',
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
			'message' => 'Click to link external url.',
			'default_value' => 0,
			'ui' => 0,
			'ui_on_text' => '',
			'ui_off_text' => '',
		),
		array(
			'key' => 'field_media-upload-file',
			'label' => 'Media Upload',
			'name' => 'media_upload_file',
			'aria-label' => '',
			'type' => 'file',
			'instructions' => '',
			'required' => 1,
			'conditional_logic' => array(
				array(
					array(
						'field' => 'field_pdf-src-toggle',
						'operator' => '!=',
						'value' => '1',
					),
				),
			),
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'return_format' => 'array',
			'library' => 'all',
			'min_size' => '',
			'max_size' => '',
			'mime_types' => 'pdf',
		),
		array(
			'key' => 'field_external-link-url',
			'label' => 'External Link',
			'name' => 'external_link_url',
			'aria-label' => '',
			'type' => 'url',
			'instructions' => '',
			'required' => 1,
			'conditional_logic' => array(
				array(
					array(
						'field' => 'field_pdf-src-toggle',
						'operator' => '==',
						'value' => '1',
					),
				),
			),
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'default_value' => '',
			'placeholder' => '',
		),
	),
	'location' => array(
		array(
			array(
				'param' => 'block',
				'operator' => '==',
				'value' => 'acf/pdf-embed',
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

