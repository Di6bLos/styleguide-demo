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
$accordion_title = get_field( 'accordion_title' );
$accordion_body  = get_field( 'accordion_body' );
?>

<?php if ( $accordion_title && $accordion_body ) : ?>

    <div class="<?php echo esc_attr( $className ); ?>">

        <div class="accordion__container">

            <div class="accordion__title">
                <?php echo esc_html( $accordion_title ); ?>

                <!-- Let's use a button for the accordion toggle === accessibility! -->
                <button class="accordion__button" aria-expanded="false" aria-controls="accordion-content" aria-label="Expand section"> 
                    <span></span>
                    <span></span>
                </button>
            </div> <!-- .accordion__title -->
            
            <div class="accordion__content">
                <div class="accordion__content-inner">
                    <?php echo wp_kses_post( $accordion_body ); ?>
                </div>
            </div> <!-- .accordion__content -->

        </div> <!-- .accordion__container -->

    </div> <!-- end className -->

<?php else: ?>
    <p>Add required fields to the Accordion block.</p>
<?php endif; 
