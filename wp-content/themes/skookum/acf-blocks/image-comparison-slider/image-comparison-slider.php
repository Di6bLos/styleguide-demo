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
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                            <path d="M505 273c9.4-9.4 9.4-24.6 0-33.9l-96-96c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l55 55L81.9 232l55-55c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0L7 239c-9.4 9.4-9.4 24.6 0 33.9l96 96c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-55-55 348.1 0-55 55c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l96-96z"/>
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