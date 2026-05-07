<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package skookum
 */

get_header();
?>

	<main id="primary" class="site-main">

        <div class="container">

            <?php
            while ( have_posts() ) :
                the_post();

                get_template_part( 'template-parts/content', get_post_type() );

            endwhile; // End of the loop.

            $post_nav = get_field( 'post_navigation_toggle', 'options' );
            if ( $post_nav ) :
                the_post_navigation(
                    array(
                        'prev_text' => '<span>' . esc_html__( 'Previous:', 'skookum' ) . '</span> <span class="title">%title</span>',
                        'next_text' => '<span>' . esc_html__( 'Next:', 'skookum' ) . '</span> <span class="title">%title</span>',
                    )
                );
            endif;
            ?>

        </div><!-- .container -->

	</main><!-- #main -->

<?php
get_footer();
