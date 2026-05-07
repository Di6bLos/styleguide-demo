<?php
/**
 * Demo
 */

// Create class attribute allowing for custom className.
$className = 'demo';
if ( ! empty( $block['className'] ) ) {
    $className .= ' ' . $block['className'];
}
// Grab fields, make variables with the field name using underscores.
$demo_field = get_field( 'demo-field' );

?>

<div id="<?php echo esc_attr( $className ); ?>" class="<?php echo esc_attr( $className ); ?>">

    <h3>Test out an ACF field: <?php echo esc_html( $demo_field ); ?></h3>
  
</div> <!-- end className -->
