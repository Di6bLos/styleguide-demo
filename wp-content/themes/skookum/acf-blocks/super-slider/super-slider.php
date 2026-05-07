<?php
/**
 * Block: Slider
 */

// Create id attribute allowing for custom "anchor" value or none.
if ( ! empty( $block['anchor'] ) ) :
    $id = 'id=' . $block['anchor'];
else : $id = '';
endif;
?>

<div <?php echo wp_kses_data( get_block_wrapper_attributes( ['class' => 'super-slider swiper'] ) ); echo esc_attr( $id ); ?>>

    <div class="swiper-wrapper">
        <InnerBlocks
            allowedBlocks='<?php echo wp_json_encode([ "acf/super-slider-child" ]); ?>'
            template='<?php echo wp_json_encode([ ["acf/super-slider-child"] ]); ?>'
        />
    </div>

    <!-- navigation buttons -->
    <button class="swiper-button-prev">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
            <path d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 246.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z"/>
        </svg>
    </button>
    
    <button class="swiper-button-next">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
            <path d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z"/>
        </svg>
    </button>

</div> <!-- .super-slider .swiper -->

<?php
