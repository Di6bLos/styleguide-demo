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

// Set the query variable for use in other templates
set_query_var('image_zoom_caption', $caption);
?>

<div class="<?php echo esc_attr( $className ); ?>">
    <?php if( !empty( $image ) ): ?>

        <figure>
            <img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( $image['alt'] ); ?>" class="zoom-trigger" />

            <figcaption>

                <span class="caption-text"><?php echo esc_html( $caption ); ?></span>

                    <span class="caption-append">
                        <?php if( !empty( $caption ) ): ?> |  <?php endif; ?>
                        Click on image to enlarge
                    </span>

            </figcaption>

        </figure>

    <?php else: ?>
        <p>Add an image...</p>
    <?php endif; ?>

</div>
