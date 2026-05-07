<?php
/**
 * Timeline
 */

// Create class attribute allowing for custom className.
$className = 'timeline';
if ( ! empty( $block['className'] ) ) {
    $className .= ' ' . $block['className'];
}
$has_rows = have_rows('timeline_row');

// Block preview - could not figure out how to render this block using the more traditional method using the example array in the reg so we do this.
if( !empty( $block['data']['_is_preview'] ) ) : ?>
    <figure>
        <img src="<?php echo get_site_url() . "/wp-content/themes/skookum/images/block-example-timeline.jpg" ?>" />
    </figure>
<?php
else : // If not the preview, render the block itself.

if ( $has_rows ): ?>

    <div <?php echo wp_kses_data( get_block_wrapper_attributes() ); ?>>

        <div class="<?php echo esc_attr( $className ); ?>">

            <div class="timeline__bar"></div>

            <div class="timeline-wrapper">

                <?php while( have_rows('timeline_row') ): the_row(); 
                    // Grab sub fields
                    $timeline_active_node = get_sub_field('timeline_active_node');
                    $timeline_primary_header = get_sub_field('timeline_primary_header');
                    $timeline_subheading = get_sub_field('timeline_subheading');
                    $timeline_content = get_sub_field('timeline_content');

                    if( $timeline_active_node ):
                        $header_class = 'timeline__header active';
                    else:
                        $header_class = 'timeline__header';
                    endif;
                ?>
                
                <div class="timeline__row">
                    
                    <?php if( $timeline_primary_header ): ?>
                        <h3 class="<?php echo esc_attr( $header_class ); ?>">
                            <?php echo esc_html( $timeline_primary_header ); ?>
                        </h3>
                    <?php else: ?>
                        <p>Add required fields to the Timeline block.</p>
                    <?php endif; ?>

                    <?php if( $timeline_subheading ): ?>
                        <strong class="timeline__subheading"><?php echo esc_html( $timeline_subheading ); ?></strong>
                    <?php endif; ?>

                    <?php if ( $timeline_content ): ?>
                        <div class="timeline__content">
                            <?php echo wp_kses_post( $timeline_content ); ?>
                        </div>
                    <?php endif; ?>

                </div>

                <?php endwhile; ?>

            </div> <!-- end timeline-wrapper -->

        </div> <!-- end className -->
        
    </div> <!-- end get_block_wrapper_attributes() -->

<?php else: ?>
    <p>Add required fields to the Timeline block.</p>
<?php endif;

endif; // End of statement wether we render preview or block.
