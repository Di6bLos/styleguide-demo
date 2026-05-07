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
$small_heading = get_field( 'hero_small_heading' );
$toggle = get_field( 'small_heading_toggle' );
$description = get_field( 'hero_description' );
$background_image = get_field( 'hero_background_image' );
?>

<?php if ( $heading ) : ?>

    <div 
    <?php if ( $background_image ) : ?>
        class="<?php echo esc_attr( $className ); ?> alignfull background-image" 
        style="background-image: url('<?php echo esc_url( $background_image ); ?>'), linear-gradient(to bottom, rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.5))"
    <?php else : ?>
        class="<?php echo esc_attr( $className ); ?> alignfull"
    <?php endif; ?>
    >

        <div class="container">
            <?php if ( $small_heading && $toggle ) : ?>
                <span class="small_heading">
                    <?php echo wp_kses_post( $small_heading ); ?>
                </span>
            <?php endif; ?>

            <h2 class="h1">
                <?php echo wp_kses_post( $heading ); ?>
            </h2>

            <?php if ( $small_heading && ! $toggle ) : ?>
                <span class="small_heading">
                    <?php echo wp_kses_post( $small_heading ); ?>
                </span>
            <?php endif; ?>

            <?php if ( $description ) : ?>
                <p class="description">
                    <?php echo wp_kses_post( $description ); ?>
                </p>
            <?php endif; ?>

        </div> <!-- .wrapper -->

    </div> <!-- end className -->

<?php else : ?>
    <p>Add required fields to the Hero block.</p>
<?php endif;
