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


$image_two = get_field('image_two');
$image_two_label = get_field('image_two_label');

?>

<div class="<?php echo esc_attr( $className ); ?>">

    <div class="image-comparison" data-component="image-comparison-slider">

        <div class="image-comparison__slider-wrapper">

            <label for="image-comparison-range" class="image-comparison__label">Move image comparison slider</label>

            <input type="range" min="0" max="100" value="50" class="image-comparison__range" id="image-compare-range" data-image-comparison-range="" aria-label="slider arrow">

            <div class="image-comparison__image-wrapper image-comparison__image-wrapper--overlay" data-image-comparison-overlay="">

                <figure class="image-comparison__figure image-comparison__figure--overlay">

                    <picture class="image-comparison__picture">

                        <img src="<?php echo esc_url( $image_one['url'] ); ?>" class="image-comparison__image" alt="<?php echo esc_attr( $image_one['alt'] ); ?>" loading="lazy" />

                    </picture>

                    <?php if ( ! empty( $image_one_label ) ) : ?>

                        <figcaption class="image-comparison__caption image-comparison__caption--before">

                            <span class="image-comparison__caption-body"><?php echo esc_html( $image_one_label ); ?></span>
                            
                        </figcaption>

                    <?php endif; ?>

                </figure>

            </div> <!-- .image-comparison__image-wrapper -->

            <div class="image-comparison__slider" data-image-comparison-slider="">

                <span class="image-comparison__thumb" data-image-comparison-thumb="">

                    <svg xmlns="http://www.w3.org/2000/svg" height="28" width="28" viewBox="0 0 512 512">
                        <path d="M504.3 273.6c4.9-4.5 7.7-10.9 7.7-17.6s-2.8-13-7.7-17.6l-112-104c-7-6.5-17.2-8.2-25.9-4.4s-14.4 12.5-14.4 22l0 56-192 0 0-56c0-9.5-5.7-18.2-14.4-22s-18.9-2.1-25.9 4.4l-112 104C2.8 243 0 249.3 0 256s2.8 13 7.7 17.6l112 104c7 6.5 17.2 8.2 25.9 4.4s14.4-12.5 14.4-22l0-56 192 0 0 56c0 9.5 5.7 18.2 14.4 22s18.9 2.1 25.9-4.4l112-104z"/>
                    </svg>
                    
                </span>

            </div> <!-- .image-comparison__slider -->

            <div class="image-comparison__image-wrapper">

                <figure class="image-comparison__figure">

                    <picture class="image-comparison__picture">

                        <img src="<?php echo esc_url( $image_two['url'] ); ?>" class="image-comparison__image" alt="<?php echo esc_attr( $image_two['alt'] ); ?>" loading="lazy" />

                    </picture>

                    <?php if ( ! empty( $image_two_label ) ) : ?>

                        <figcaption class="image-comparison__caption image-comparison__caption--after">

                            <span class="image-comparison__caption-body"><?php echo esc_html( $image_two_label ); ?></span>

                        </figcaption>
                        
                    <?php endif; ?>

                </figure>

            </div> <!-- .image-comparison__image-wrapper -->

        </div> <!-- .image-comparison__slider-wrapper -->

    </div> <!-- .image-comparison -->

</div> <!-- .image-comparison-slider -->
