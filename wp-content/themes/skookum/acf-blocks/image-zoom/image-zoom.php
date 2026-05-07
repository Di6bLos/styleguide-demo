<?php
/**
 * Block: Image Zoom
 */

// Create id attribute allowing for custom "anchor" value or none.
if ( ! empty( $block['anchor'] ) ) :
    $id = 'id=' . $block['anchor'];
else : $id = '';
endif;

// Create class attribute allowing for custom className.
$className = 'image-zoom-wrapper';
if ( ! empty( $block['className'] ) ) {
    $className .= ' ' . $block['className'];
}
// Grab fields, make variables with the field name using underscores.
$image_zoom = get_field( 'image_zoom' );
$image_zoom_thumbnail = get_field( 'image_zoom_thumbnail' );
$image_zoom_caption = get_field( 'image_zoom_caption' );
$image_zoom_alt_text = get_field( 'image_zoom_alt_text' );
$icon = get_template_directory_uri() . '/icons/expand-icon.svg';
?>

<?php if( ! $image_zoom || ! $image_zoom_thumbnail ): ?>
    <p class="missing-block-error">Add required fields to the Image Zoom block.</p>
<?php return; 
endif; ?>

<div <?php echo wp_kses_data( get_block_wrapper_attributes() ); echo esc_attr( $id ); ?>>

    <div class="<?php echo esc_attr( $className ); ?>">

        <figure class="image-zoom">

            <div class="image-zoom__wrapper">

                <img 
                    src="<?php echo esc_url( $image_zoom_thumbnail['url'] ); ?>" 
                    alt="<?php echo esc_attr( $image_zoom_alt_text ); ?>" 
                    data-large-image="<?php echo esc_url( $image_zoom['url'] ); ?>"
                    loading="lazy" 
                />

                <button aria-label="Expand image" class="zoom-btn">
                    <span class="zoom-btn__icon">
                        <img src="<?php echo esc_url( $icon ); ?>" alt="Click to expand.">
                    </span>
                </button>

            </div> <!-- .image-zoom__wrapper -->

            <?php if( !empty( $image_zoom_caption ) ): ?> 
                <figcaption>
                    <span class="image-zoom__caption">
                        <?php echo esc_html( $image_zoom_caption ); ?>
                    </span>
                </figcaption>
            <?php endif; ?>

        </figure> <!-- .image-zoom -->

    </div> <!-- end className -->
    
</div> <!-- end get_block_wrapper_attributes() -->

<?php
