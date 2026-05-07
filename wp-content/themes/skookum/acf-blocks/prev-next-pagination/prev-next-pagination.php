<?php

/**
 * Block: Prev/Next Pagination
 */

global $post;
$prev_post = get_previous_post();
$next_post = get_next_post();
?>

<?php if ( ! $post->post_parent ) : ?>
    <?php if ( is_admin() ) : ?>
        <p class="missing-block-error">This page does not have any previous or next pages.</p>
    <?php endif; ?>
<?php return; 
endif; ?>

<div <?php echo wp_kses_data( get_block_wrapper_attributes( ['class' => 'prev-next-pagination'] ) ); ?>>

    <?php // Get the previous post
        if ( $prev_post->post_parent ) :
            $prev_title = get_the_title( $prev_post->ID );
            $prev_url = get_permalink( $prev_post->ID );

            // Previous page text translation
            $previous_page_text = get_field( 'translate_previous_' . get_page_lang(), 'option' );
            $previous_page_text = $previous_page_text ? $previous_page_text : 'Navigate to previous page';
    ?>
        <a aria-label="<?php echo esc_attr( $previous_page_text ) ?>, <?php echo esc_attr( $prev_title ) ?>" href="<?php echo esc_url( $prev_url ); ?>" class="prev-next-pagination__link prev">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.2 288 416 288c17.7 0 32-14.3 32-32s-14.3-32-32-32l-306.7 0L214.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z"/></svg> 
            <?php echo esc_html( $prev_title ); ?>
        </a>
    <?php endif; ?>

    <?php // Get the next post
        if ( $next_post->post_parent ) :
            $next_title = get_the_title( $next_post->ID );
            $next_url = get_permalink( $next_post->ID );

            // Next page text translation
            $next_page_text = get_field( 'translate_next_' . get_page_lang(), 'option' );
            $next_page_text = $next_page_text ? $next_page_text : 'Navigate to next page';
    ?>  

        <a aria-label="<?php echo esc_attr( $next_page_text ) ?>, <?php echo esc_attr( $next_title ) ?>" href="<?php echo esc_url( $next_url ); ?>" class="prev-next-pagination__link next">
            <?php echo esc_html( $next_title ); ?> 
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"/></svg>
        </a>
    <?php endif; ?>
    
</div> <!-- .prev-next-pagination -->

<?php
