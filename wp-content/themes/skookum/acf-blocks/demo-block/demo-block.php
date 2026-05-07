<?php
/**
 * Demo
 */

// Create class attribute allowing for custom className.
$className = 'about';
if ( ! empty( $block['className'] ) ) {
    $className .= ' ' . $block['className'];
}
// Grab fields, make variables.
$test_field = get_field( 'test' );

?>

<div id="<?php echo esc_attr( $className ); ?>" class="<?php echo esc_attr( $className ); ?>">

    <h3>Test out an ACF field: <?php echo esc_html( $test_field ); ?></h3>
  
</div> <!-- end className -->
