<?php
/**
 * Template Name: Posts Feed
 *
 * More info: https://www.advancedcustomfields.com/resources/blocks/
 *
 * @package skookum;
 */

get_header();
?>

<main id="primary" class="site-main">

    <div class="post-feed-page-content container">

        <?php the_content(); ?> 

    </div> <!-- .container -->


    <div class="fwp">

        <?php if ( function_exists( 'FWP' ) ) : ?>

            <aside class="facetwp-filters">
                <!-- Facets below are default placeholders. -->
                <?php echo facetwp_display( 'facet', 'categories' ); ?>

                <div class="facetwp-category-controls">
                    <button class="btn" onclick="FWP.refresh()">Submit</button>
                    <?php echo do_shortcode( '[facetwp facet="reset"]' ); ?>
                </div>
            </aside>

        <?php else : ?>
            <p>The plugin, <a href="https://facetwp.com/" target="_blank">FacetWP</a> does not exist or is not activated. Please install and activate the plugin to use this template.</p>
        <?php endif; ?>

        <div class="posts">

            <?php
            $args = [
                'post_type'      => 'post',
                'posts_per_page' => 6,
                'facetwp'        => true,
            ];
            $query = new WP_Query( $args );
                
            if ( $query->have_posts() ) :
                while ( $query->have_posts() ) :
                    $query->the_post(); 

                    $permalink     = get_permalink( $query->ID );
                    $title         = get_the_title( $query->ID );
                    $thumbnail     = get_the_post_thumbnail_url( $query->ID );
                    $date          = get_the_date( 'F j, Y', $query->ID );
                    $categories    = get_the_category( $query->ID );
                    $category_list = join( ', ', wp_list_pluck( $categories, 'name' ) );
                    // Show shorter excerpt if thumbnail exists to balance the card layout
                    $excerpt       = $thumbnail ? wp_trim_words( get_the_excerpt( $query->ID ), 15 ) : wp_trim_words( get_the_excerpt( $query->ID ), 35 );
                    ?>

                    <div class="posts__card">
                        
                        <div class="posts__content">

                            <div class="posts__categories">
                                <?php echo wp_kses_post( $category_list ); ?>
                            </div>
                            
                            <a href="<?php echo esc_url( $permalink ); ?>">
                                <h3><?php echo esc_html( $title ); ?></h3>
                            </a>
                            
                            <div class="posts__date"><?php echo esc_html( $date ); ?></div>
                            
                            <?php if ( $excerpt ) : ?>

                                <div class="posts__excerpt">
                                    <p><?php echo wp_kses_post( $excerpt ); ?></p>
                                </div>
                                
                            <?php endif; ?>

                        </div> <!-- .posts__content -->

                        <?php if ( $thumbnail ) : ?>

                            <div class="posts__image">
                                <img src="<?php echo esc_url( $thumbnail ); ?>" alt="" loading="lazy" />
                            </div> <!-- .posts__image -->

                        <?php endif; ?>

                    </div> <!-- .posts__card -->

                    <?php 
                endwhile;
            endif; 
            ?>	

        </div><!-- .posts --> 

        <?php if ( $query->found_posts > 6 ) : ?>
            
            <div class="pagination">
                <?php echo facetwp_display( 'facet', 'pagination' ); ?>
            </div>

        <?php endif; ?>
                
    </div><!-- .fwp -->

</main><!-- #main -->

<?php

get_footer();
