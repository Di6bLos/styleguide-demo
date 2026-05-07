<?php
/**
 * Block: Slider
 */

// Create class attribute allowing for custom className.
$className = 'slider';
if ( ! empty( $block['className'] ) ) {
    $className .= ' ' . $block['className'];
}

// Block preview - could not figure out how to render this block using the more traditional method using the example array in the reg so we do this.
if( !empty( $block['data']['_is_preview'] ) ) : ?>
    <figure>
        <img src="<?php echo get_site_url() . "/wp-content/themes/skookum/images/block-example.jpg" ?>" />
    </figure>
<?php
else : // If not the preview, render the block itself.

if ( get_field( 'slider_slides' ) ): ?>

    <div <?php echo wp_kses_data( get_block_wrapper_attributes() ); ?>>

        <div class="<?php echo esc_attr( $className ); ?> swiper">

        <?php if( have_rows( 'slider_slides' ) ): ?>

            <div class="swiper-wrapper">

                <?php while( have_rows( 'slider_slides' ) ): the_row(); 
                    $slide_image = get_sub_field( 'slide_image' );
                    $slide_image_alt_text = get_sub_field( 'slide_image_alt_text' );
                    $slide_title = get_sub_field( 'slide_title' );
                    $slide_caption = get_sub_field( 'slide_caption' );
                    ?>
                    
                    <div class="slider__slide swiper-slide">
                        
                        <?php if( $slide_title ): ?>
                            <h2><?php echo esc_html( $slide_title ); ?></h2>
                        <?php endif; ?>

                        <?php if( $slide_image ): ?>
                                <img src="<?php echo esc_url( $slide_image['url'] ); ?>" alt="<?php echo esc_html( $slide_image_alt_text ); ?>" loading="lazy" />
                        <?php endif; ?>

                        <?php if ( $slide_caption ): ?>
                            <p><?php echo esc_html( $slide_caption ); ?></p>
                        <?php endif; ?>

                        <?php if ( ! $slide_image || ! $slide_image_alt_text) : // This is only for validation of the fields in the backend. ?>
                            <p>Add required fields to the Slider block.</p>
                        <?php endif; ?>

                    </div>
                <?php endwhile; 
            endif ?>
            
            </div> <!-- .swiper-wrapper -->

            <!-- navigation buttons -->
            <div class="swiper-button-prev">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><path d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 246.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z"/></svg>
            </div>
            <div class="swiper-button-next">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><path d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z"/></svg>
            </div>
            
        </div> <!-- end className -->

    </div> <!-- end block wrapper attributes -->

<?php else: ?>
    <p>Add required fields to the Slider block.</p>
<?php endif;

endif; // End of statement wether we render preview or block.
