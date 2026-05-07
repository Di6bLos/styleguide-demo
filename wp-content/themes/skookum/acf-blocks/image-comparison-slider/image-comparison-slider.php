<?php
/**
 * Image Comparison Slider
 */

// Create class attribute allowing for custom className.
$className = 'image-comparison-slider';
if ( ! empty( $block['className'] ) ) {
    $className .= ' ' . $block['className'];
}

// Grab fields, make variables with the field name using underscores.
$image_comparison_image_one = get_field('image_comparison_image_one');
$image_comparison_image_one_caption = get_field('image_comparison_image_one_caption');
$image_comparison_image_one_alt_text = get_field('image_comparison_image_one_alt_text');

$image_comparison_image_two = get_field('image_comparison_image_two');
$image_comparison_image_two_caption = get_field('image_comparison_image_two_caption');
$image_comparison_image_two_alt_text = get_field('image_comparison_image_two_alt_text');

?>

<?php if( $image_comparison_image_one && $image_comparison_image_two ) : ?>

    <div <?php echo wp_kses_data( get_block_wrapper_attributes() ); ?>>

        <div class="<?php echo esc_attr( $className ); ?>">

            <div class="before-after-slider">

                    <figure class="before-image">
                        <img src="<?php echo esc_url( $image_comparison_image_one['url'] ) ?>" alt="<?php echo esc_html( $image_comparison_image_one_alt_text ) ?>"/>

                        <?php if ( $image_comparison_image_one_caption ) : ?>
                            <figcaption class="before-image__caption">
                                <?php echo esc_html( $image_comparison_image_one_caption ) ?>
                            </figcaption>
                        <?php endif; ?>

                    </figure> <!-- .before-image -->

                    <div class="resizer">
                        <div class="resizer__icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                <path d="M505 273c9.4-9.4 9.4-24.6 0-33.9l-96-96c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l55 55L81.9 232l55-55c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0L7 239c-9.4 9.4-9.4 24.6 0 33.9l96 96c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-55-55 348.1 0-55 55c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l96-96z"/>
                            </svg>
                        </div>
                    </div>

                    <figure class="after-image">
                        
                        <img src="<?php echo esc_url( $image_comparison_image_two['url'] ) ?>" alt="<?php echo esc_html( $image_comparison_image_two_alt_text ) ?>"/>

                        <?php if ( $image_comparison_image_two_caption ) : ?>
                            <figcaption class="after-image__caption">
                                <?php echo esc_html( $image_comparison_image_two_caption ) ?>
                            </figcaption>
                        <?php endif; ?>

                    </figure> <!-- .after-image -->

            </div> <!-- .before-after-slider -->

        </div> <!-- .image-comparison-slider -->
        
    </div> <!-- end get_block_wrapper_attributes() -->

<?php else: ?>
    <p>Add required fields to the Image Comparison Slider block.</p>
<?php endif; ?>