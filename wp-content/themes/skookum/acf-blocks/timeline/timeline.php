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

    <div class="<?php echo esc_attr( $className ); ?>">

        <div class="timeline__bar"></div>

        <div class="timeline-wrapper">

            <?php while( have_rows('timeline_row') ): the_row(); 
                // Grab sub fields
                $active_node = get_sub_field('timeline_active_node');
                $primary_header = get_sub_field('timeline_primary_header');
                $sub_header = get_sub_field('timeline_sub_header');
                $content = get_sub_field('timeline_content');

                if( $active_node ):
                    $header_class = 'timeline__header active';
                else:
                    $header_class = 'timeline__header';
                endif;
            ?>
            
            <div class="timeline__row">
                
                <?php if( $primary_header ): ?>
                    <h3 class="<?php echo esc_attr( $header_class ); ?>">
                        <?php echo esc_html( $primary_header ); ?>
                    </h3>
                <?php else: ?>
                    <p>Add required fields to the Timeline block.</p>
                <?php endif; ?>

                <?php if( $sub_header ): ?>
                    <strong class="timeline__sub-header"><?php echo esc_html( $sub_header ); ?></strong>
                <?php endif; ?>

                <?php if ( $content ): ?>
                    <div class="timeline__content">
                        <?php echo wp_kses_post( $content ); ?>
                    </div>
                <?php endif; ?>

            </div>

            <?php endwhile; ?>

        </div> <!-- end timeline-wrapper -->

    </div> <!-- end className -->

<?php else: ?>
    <p>Add required fields to the Timeline block.</p>
<?php endif;

endif; // End of statement wether we render preview or block.
