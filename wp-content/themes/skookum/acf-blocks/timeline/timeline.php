<?php
/**
 * Timeline
 */

// Create class attribute allowing for custom className.
$className = 'timeline';
if ( ! empty( $block['className'] ) ) {
    $className .= ' ' . $block['className'];
}
?>

<div class="<?php echo esc_attr( $className ); ?>">

    <div class="timeline__bar"></div>

    <?php if( have_rows('timeline_row') ): ?>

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
                
                <?php if( !empty( $primary_header ) ): ?>

                    <h3 class="<?php echo esc_attr( $header_class ); ?>">
                        <?php echo esc_html( $primary_header ); ?>
                    </h3>

                <?php endif; ?>

                <?php if( !empty( $sub_header ) ): ?>

                    <strong class="timeline__sub-header"><?php echo esc_html( $sub_header ); ?></strong>

                <?php endif; ?>

                <?php if ( !empty( $content ) ): ?>

                    <div class="timeline__content">
                        <?php echo wp_kses_post( $content ); ?>
                    </div>

                <?php endif; ?>

            </div>

            <?php endwhile; ?>

        </div> <!-- end timeline-wrapper -->

        <?php else: ?>

        <p>Add some rows...</p>

    <?php endif; ?>

</div> <!-- end className -->
