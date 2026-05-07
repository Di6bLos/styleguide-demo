<?php
/**
 * Block: Super Slider Child
 */

$allowed_blocks = wp_json_encode([
    'core/image',
    'acf/image-zoom',
    'acf/vimeo-embed',
    'acf/youtube-embed',
]);
?>

<div <?php echo wp_kses_data( get_block_wrapper_attributes( ['class' => 'swiper-slide'] ) ); ?>>
    <InnerBlocks allowedBlocks=<?php echo esc_attr( $allowed_blocks ); ?> />
    <?php if ( is_admin() ) : ?>
        <p>Make sure to add one block inside this slider, duplicate this block to add more slides</p>
    <?php endif; ?>
</div>

<?php