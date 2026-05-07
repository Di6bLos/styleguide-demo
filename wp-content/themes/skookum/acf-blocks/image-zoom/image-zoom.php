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
$alt_text = get_field( 'image_zoom_alt_text' );
?>

<?php if( $image ): ?>

    <div class="<?php echo esc_attr( $className ); ?>">

        <figure class="image-zoom">

            <img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_html( $alt_text ); ?>" loading="lazy" />
            
            <?php if( !empty( $caption ) ): ?> 
                <figcaption>
                <span class="image-zoom__caption">
					<?php echo esc_html( $caption ); ?>
				</span>
                </figcaption>
            <?php endif; ?>

            <button aria-label="Expand image" class="zoom-btn">
                <svg>
                    <use href="<?php echo esc_url( get_template_directory_uri() . '/icons.svg#expand-icon' ); ?>"></use>
                </svg>
            </button>

        </figure> <!-- .image-zoom -->

    </div> <!-- end className -->

<?php else: ?>
    <p>Add required fields to the Image Zoom block.</p>
<?php endif;
