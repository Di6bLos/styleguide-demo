<?php
/**
 * Demo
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

<div class="<?php echo esc_attr( $className ); ?>">

    <div class="accordion__container">

        <div class="accordion__title">

            <!-- Let's use a button for the accordion toggle === accessibility! -->
            <button aria-expanded="false" aria-controls="accordion-content" aria-label="Expand section"> 
                <span></span>
                <span></span>
            </button>

            <?php echo esc_html( $accordion_title ); ?>
        </div>
        
        <div class="accordion__content">
            <?php echo wp_kses_post( $accordion_body ); ?>
        </div>

    </div>

</div> <!-- end className -->
