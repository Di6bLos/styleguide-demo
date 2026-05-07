<?php
/**
 * Template part for displaying results in search pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package skookum
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class('entry'); ?>>
	<?php
	if ( has_post_thumbnail() ) :
	?>
		<div class="entry-thumbnail">
			<?php skookum_post_thumbnail(); ?>
		</div>
	<?php
	endif;
	?>

	<div class="entry-content container--constrained">

		<header class="entry-header">

			<?php the_title( sprintf( '<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h2>' ); ?>

			<?php if ( 'post' === get_post_type() ) : ?>

                <div class="entry-meta">
                    <?php
                    skookum_posted_on();
                    skookum_posted_by();
                    ?>
                </div>

			<?php endif; ?>

		</header> <!-- .entry-header -->
		
		<div class="entry-summary">
			<?php the_excerpt(); ?>
		</div>

		<?php
		if ( 'post' === get_post_type() ) :
		?>
			<footer class="entry-footer">
				<?php skookum_post_categories(); ?>
			</footer>
		<?php
		endif;
		?>

	</div> <!-- .entry-content -->
	
</article><!-- #post-<?php the_ID(); ?> -->
