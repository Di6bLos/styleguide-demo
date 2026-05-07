<?php
/**
 * Featured image function
 * 
 * This function displays the featured image as the header background image
 * 
 * @package skookum
 */

function get_featured_image() {
	
    if ( has_post_thumbnail() ) : // Display featured image as header background image 

        $featured_image = get_the_post_thumbnail_url( get_the_ID() ); ?>

        <div 
            class="entry-header featured-image" 
            style="background-image: url(<?php echo esc_url( $featured_image ); ?>);" 
        >

            <?php 
            $title_class = has_block( 'acf/hero' ) ? 'hide' : '';

            the_title( '<h1 class="entry-title ' . esc_attr( $title_class ) . '">', '</h1>' ); 
            ?>

            <?php
            $scroll_down = get_field( 'scroll_down_toggle', 'options' );

            if ( $scroll_down ) : ?>
                <div class="scroll-down">
                    <button class="scroll-down__btn" aria-label="Scroll down">
                        <svg class="scroll-down__icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z"/></svg>
                    </button>
                </div>
            <?php endif; ?>

        </div><!-- .entry-header.featured-image -->


    <?php else : ?>

        <div class="entry-header">
            <div class="container">
                <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
            </div>
        </div><!-- .entry-header -->

    <?php endif; // End featured image header 
}
