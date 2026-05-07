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
$thumbnail = get_field( 'image_thumbnail' );
$caption = get_field( 'image_caption' );
$alt_text = get_field( 'image_zoom_alt_text' );
$icon = get_template_directory_uri() . '/icons/expand-icon.svg';
?>

<?php if( $image ): ?>

    <div class="<?php echo esc_attr( $className ); ?>">

        <figure class="image-zoom">

            <div class="image-zoom__wrapper">

                <img 
                    src="<?php echo esc_url( $thumbnail['url'] ); ?>" 
                    alt="<?php echo esc_html( $alt_text ); ?>" 
                    data-large-image="<?php echo esc_url( $image['url'] ); ?>"
                    loading="lazy" 
                />

                <button aria-label="Expand image" class="zoom-btn">
                    <span class="zoom-btn__icon">
                        <img src="<?php echo esc_url( $icon ); ?>" alt="Click to expand.">
                    </span>
                </button>

            </div> <!-- .image-zoom__wrapper -->

            <?php if( !empty( $caption ) ): ?> 
                <figcaption>
                    <span class="image-zoom__caption">
                        <?php echo esc_html( $caption ); ?>
                    </span>
                </figcaption>
            <?php endif; ?>

        </figure> <!-- .image-zoom -->

    </div> <!-- end className -->

<?php else: ?>
    <p>Add required fields to the Image Zoom block.</p>
<?php endif;
