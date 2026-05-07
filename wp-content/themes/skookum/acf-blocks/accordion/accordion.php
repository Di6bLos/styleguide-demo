<?php
/**
 * Block: Accordion
 */

// Create class attribute allowing for custom className.
$className = 'accordion';
if ( ! empty( $block['className'] ) ) {
    $className .= ' ' . $block['className'];
}

// Grab fields, make variables with the field name using underscores.
$accordion_heading = get_field( 'accordion_heading' );
$accordion_content  = get_field( 'accordion_content' );
?>

<?php if ( $accordion_heading && $accordion_content ) : ?>
    
    <div <?php echo wp_kses_data( get_block_wrapper_attributes() ); ?>>

        <div class="<?php echo esc_attr( $className ); ?>">

            <div class="accordion__container">

                <div class="accordion__title">
                    <?php echo esc_html( $accordion_heading ); ?>

                    <button class="accordion__button" aria-expanded="false" aria-controls="accordion-content" aria-label="Expand section"> 
                        <span></span>
                        <span></span>
                    </button>
                </div> <!-- .accordion__title -->
                
                <div class="accordion__content">
                    <div class="accordion__content-inner">
                        <?php echo wp_kses_post( $accordion_content ); ?>
                    </div>
                </div> <!-- .accordion__content -->

            </div> <!-- .accordion__container -->

        </div> <!-- end className -->
        
    </div> <!-- end get_block_wrapper_attributes() -->

<?php else: ?>
    <p>Add required fields to the Accordion block.</p>
<?php endif; 
