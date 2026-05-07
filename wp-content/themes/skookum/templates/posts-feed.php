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

    <div class="container">

        <?php the_content(); ?> 

        <?php if ( function_exists( 'FWP' ) ) : ?>
            <div class="facetwp-filters">
                <!-- Facets below are default placeholders. -->
                <?php echo facetwp_display( 'facet', 'categories' ); ?>
            </div>
        <?php else : ?>
            <p>The plugin, <a href="https://facetwp.com/" target="_blank">FacetWP</a> does not exist or is not activated. Please install and activate the plugin to use this template.</p>
        <?php endif; ?>

        <div class="fwp">

            <div class="posts">

                <?php
                $args = [
                    'post_type' => 'post',
                    'posts_per_page' => 6,
                    'facetwp' => true,
                ];
                $query = new WP_Query( $args );
                    
                if ( $query->have_posts() ) :
                    while ( $query->have_posts() ) :
                        $query->the_post(); 

                        $permalink = get_permalink( $query->ID );
						$title = get_the_title( $query->ID );
                        $thumbnail = get_the_post_thumbnail_url( $query->ID ) ? get_the_post_thumbnail_url( $query->ID ) : get_template_directory_uri() . '/screenshot.png';
						$date = get_the_date( 'F j, Y', $query->ID );
						$categories = get_the_category( $query->ID );
						$category_list = join( ', ', wp_list_pluck( $categories, 'name' ) );
                        ?>

						<div class="posts__card">

							<div class="posts__image">
								<img src="<?php echo esc_url( $thumbnail ); ?>" alt="" loading="lazy" />
							</div>

							<div class="posts__content">
								<span class="posts__categories"><?php echo wp_kses_post( $category_list )  ?></span>
								<a href="<?php echo esc_url( $permalink ); ?>">
									<h3><?php echo esc_html( $title ); ?></h3>
								</a>
								<span class="posts__date"><?php echo $date ?></span>
							</div> <!-- .posts__content -->

						</div> <!-- .posts__card -->

                        <?php 
                    endwhile;
                endif; 
                ?>	

            </div><!-- .posts --> 

            <?php if( $query->found_posts > 4 ): ?>
                
                <div class="pagination">
                    <?php echo facetwp_display( 'facet', 'pagination' ); ?>
                </div>

            <?php endif; ?>
                    
        </div><!-- .fwp -->

    </div> <!-- .container -->

</main><!-- #main -->

<?php

 get_footer();
