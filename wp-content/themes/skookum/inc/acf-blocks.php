<?php
/**
 * Register ACF blocks.
 *
 * @link https://www.advancedcustomfields.com/resources/blocks/
 */
function skookum_register_acf_blocks() {
	/**
     * @link https://developer.wordpress.org/reference/functions/register_block_type/
     */
    register_block_type( get_template_directory() . '/acf-blocks/callout-box' );
}
add_action( 'init', 'skookum_register_acf_blocks' );