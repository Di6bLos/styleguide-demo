<?php

/**
 * Breadcrumbs Block
 */

// Create class attribute allowing for custom className.
$className = 'breadcrumbs';
if (!empty($block['className'])) {
    $className .= ' ' . $block['className'];
}

$current_post_id = get_the_ID();
$ancestors = get_post_ancestors( $current_post_id );
$reverse_ancestors = array_reverse( $ancestors );
?>

<?php if ( $current_post_id && $ancestors ) : ?>

    <div class="<?php echo esc_attr( $className ); ?>">

    <?php
    
        foreach ( $reverse_ancestors as $ancestor_id ) {
            $url = esc_url( get_permalink( $ancestor_id ) );
            $title = esc_html( get_the_title( $ancestor_id ) );

            echo wp_kses_post( '<a href="' . $url . '">' . $title . '</a> <span>></span> ' );
        }
     ?> 
    </div> <!-- end className -->

<?php else: ?>
    <p>This page does not have any parent pages and thus this block has no function.</p>
<?php endif; 
