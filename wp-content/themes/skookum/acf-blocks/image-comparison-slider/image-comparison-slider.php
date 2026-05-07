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
$image_one = get_field('image_one');
$image_one_label = get_field('image_one_label');
$image_one_alt_text = get_field('image_one_alt_text');

$image_two = get_field('image_two');
$image_two_label = get_field('image_two_label');
$image_two_alt_text = get_field('image_two_alt_text');

?>

<?php if( $image_one && $image_two ) : ?>

    <div class="<?php echo esc_attr( $className ); ?>">

        <div class="before-after-slider">

                <figure class="before-image">
                    <img src="<?php echo esc_url( $image_one['url'] ) ?>" alt="<?php echo esc_html( $image_one_alt_text ) ?>"/>

                    <?php if ( $image_one_label ) : ?>
                        <figcaption class="before-image__caption">
                            <?php echo esc_html( $image_one_label ) ?>
                        </figcaption>
                    <?php endif; ?>

                </figure> <!-- .before-image -->

                <div class="resizer">
                    <div class="resizer__icon">
                        <svg>
                            <use href="<?php echo esc_url( get_template_directory_uri() . '/icons.svg#slider-arrow-icon' ); ?>"></use>
                        </svg>
                    </div>
                </div>

                <figure class="after-image">
                    
                    <img src="<?php echo esc_url( $image_two['url'] ) ?>" alt="<?php echo esc_html( $image_two_alt_text ) ?>"/>

                    <?php if ( $image_two_label ) : ?>
                        <figcaption class="after-image__caption">
                            <?php echo esc_html( $image_two_label ) ?>
                        </figcaption>
                    <?php endif; ?>

                </figure> <!-- .after-image -->

        </div> <!-- .before-after-slider -->

    </div> <!-- .image-comparison-slider -->

<?php else: ?>
    <p>Add required fields to the Image Comparison Slider block.</p>
<?php endif; ?>