<?php
/**
 * Block: Image Zoom
 */

// Create class attribute allowing for custom className.
$className = 'image-zoom-wrapper';
if ( ! empty( $block['className'] ) ) {
    $className .= ' ' . $block['className'];
}
// Grab fields, make variables with the field name using underscores.
$image = get_field( 'image_zoom' );
$caption = get_field( 'image_caption' );
$icon = get_template_directory_uri() . '/icons/expand-icon.svg';

?>

<div class="<?php echo esc_attr( $className ); ?>">

    <?php if( !empty( $image ) ): ?>

        <figure class="image-zoom">
            <img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( $image['alt'] ); ?>" loading="lazy" />
            
            <figcaption>
				<?php if( !empty( $caption ) ): ?> 
                <span class="image-zoom__caption">
					<?php echo esc_html( $caption ); ?>
				</span>
				<?php endif; ?>
            </figcaption>

            <button aria-label="Expand image" class="zoom-btn">
                <span class="zoom-btn__icon">
                    <img src="<?php echo esc_url( $icon ); ?>" alt="Click to expand.">
                </span>
            </button>

        </figure>

    <?php else: ?>
        <p>Add an image...</p>
    <?php endif; ?>

</div>
