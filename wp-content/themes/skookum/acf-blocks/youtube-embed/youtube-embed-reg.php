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
				'name'              => 'youtube-embed',
                'title'             => __('YouTube Embed'),
                'description'       => __('Embed a YouTube video on the page.'),
                'render_template'   => 'acf-blocks/youtube-embed/youtube-embed.php',
                'category'          => 'embed',
                'icon'				=> 'youtube',
                'supports'          => array( 'align' => false, ),
                'example'  => array(
                    'attributes' => array(
                        'mode' => 'preview',
                        'data' => array(
                            'youtube_src_toggle'   => true,
                            'youtube_link' => "https://www.youtube.com/embed/WHPEKLQID4U?si=-47jpEkDZ3vZSaDb"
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
	'key' => 'group_youtube-embed',
	'title' => 'YouTube Embed',
	'fields' => array(
		array(
			'key' => 'field_youtube-link',
			'label' => 'Link',
			'name' => 'youtube_link',
			'aria-label' => '',
			'type' => 'url',
			'instructions' => 'Place YouTube video url here.',
			'required' => 1,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'default_value' => '',
			'placeholder' => '',
		),
		array(
			'key' => 'field_youtube-caption',
			'label' => 'Caption',
			'name' => 'youtube_caption',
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
	),
	'location' => array(
		array(
			array(
				'param' => 'block',
				'operator' => '==',
				'value' => 'acf/youtube-embed',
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

