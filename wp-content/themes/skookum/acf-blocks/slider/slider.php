<?php
/**
 * Slider
 */

// Create class attribute allowing for custom className.
$className = 'slider';
if ( ! empty( $block['className'] ) ) {
    $className .= ' ' . $block['className'];
}
// Grab fields, make variables with the field name using underscores.

?>

<div class="<?php echo esc_attr( $className ); ?> swiper">

<?php if( have_rows('slides') ): ?>
    <div class="swiper-wrapper">
    <?php while( have_rows('slides') ): the_row(); 
        $image = get_sub_field('slide_image');
        $image_alt = get_sub_field('slide_image_alt_text');
        $title = get_sub_field('slide_title');
        $caption = get_sub_field('slide_caption');
        ?>
        
        <div class="slider__slide swiper-slide">
            
            <?php if( !empty( $title ) ): ?>
                <h2><?php echo esc_html( $title ); ?></h2>
            <?php endif; ?>

            <?php if( !empty( $image ) ): ?>
                    <img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_html( $image_alt ); ?>" loading="lazy" />
            <?php endif; ?>

            <?php if ( !empty( $caption ) ): ?>
                <p><?php echo esc_html( $caption ); ?></p>
            <?php endif; ?>

        </div>
    <?php endwhile; ?>
    </div>
    <!-- navigation buttons -->
    <div class="swiper-button-prev"></div>
    <div class="swiper-button-next"></div>

    <?php else: ?>
    <p>Add some slides...</p>
<?php endif; ?>

</div> <!-- end className -->
