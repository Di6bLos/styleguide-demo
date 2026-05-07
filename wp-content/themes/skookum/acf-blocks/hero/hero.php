<?php
/**
 * Block: Hero
 *
 * More info: https://www.advancedcustomfields.com/resources/blocks/
 *
 * @package skookum;
 */

// Create class attribute allowing for custom className.
$className = 'hero';
if (! empty($block['className'])) {
	$className .= ' ' . $block['className'];
}

// Create variables from ACF fields.
$heading = get_field( 'hero_heading' );
$description = get_field( 'hero_description' );
$alt_text = get_field( 'hero_featured_image_alt_text' );

// Get feature image url.
$featured_image = get_the_post_thumbnail_url( get_the_ID() );

// Get post parent and create variable for breadcrumbs.
$parent = get_post_parent( $post_id );
?>

<?php if ( $heading ) : ?>

    <div class="<?php echo esc_attr( $className ); ?>">
        
        <div class="page-title">

            <?php // Breadcrumb conditional for markup and adding a class to the h1 should breadcrumbs exist.
            if ( $parent ) {
                $parent_title = '<span class="crumb">' . $parent->post_title . '</span> / ';
                echo wp_kses_post( $parent_title );
            } 
            else {
                $parent_title = ''; // nothing.
            }
            ?>

            <h1 class="crumb">
                <?php echo esc_html( get_the_title() ); ?>
            </h1>  
            
        </div> <!-- .page-title -->

        <div class="wrapper">

            <h2 class="h1">
                <?php echo wp_kses_post( $heading ); ?>
            </h2>

            <?php if ( $description ) : ?>
                <p>
                    <?php echo wp_kses_post( $description ); ?>
                </p>
            <?php endif; ?>

        </div> <!-- .wrapper -->

        <?php 

        if ( has_post_thumbnail() ) : // Display featured image as header background image ?>

            <img src="<?php echo esc_url( $featured_image ); ?>" alt="<?php echo esc_html( $alt_text ); ?>" class="hero-image" loading="lazy" />

        <?php endif; // End featured image header ?>

    </div> <!-- end className -->

<?php else : ?>
    <p>Add required fields to the Hero block.</p>
<?php endif;
