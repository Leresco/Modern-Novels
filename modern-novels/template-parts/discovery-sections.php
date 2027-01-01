<?php
/**
 * Homepage editorial discovery sections.
 *
 * @package Modern_Novels
 */
$count = absint( get_theme_mod( 'mn_discovery_count', 4 ) );
$count = min( 8, max( 2, $count ) );
?>
<section class="mn-discovery" aria-label="<?php esc_attr_e( 'Discover more stories', 'modern-novels' ); ?>">
	<div class="mn-discovery-grid">
		<?php if ( get_theme_mod( 'mn_show_editors_picks', true ) ) : ?>
		<section class="mn-discovery-panel">
			<h2 class="mn-section-heading"><?php esc_html_e( 'Editor’s Picks', 'modern-novels' ); ?></h2>
			<?php
			$sticky = get_option( 'sticky_posts' );
			$picks_args = array( 'post_type' => 'post', 'posts_per_page' => $count, 'ignore_sticky_posts' => true );
			if ( $sticky ) { $picks_args['post__in'] = $sticky; $picks_args['orderby'] = 'post__in'; }
			else { $picks_args['orderby'] = 'date'; }
			$picks = new WP_Query( $picks_args );
			?>
			<?php if ( $picks->have_posts() ) : ?><div class="mn-discovery-list">
				<?php while ( $picks->have_posts() ) : $picks->the_post(); ?>
				<article class="mn-discovery-item">
					<?php if ( has_post_thumbnail() ) : ?><a class="mn-discovery-thumb" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'thumbnail', array( 'loading' => 'lazy' ) ); ?></a><?php endif; ?>
					<div><?php if ( get_theme_mod( 'mn_show_meta', true ) ) : ?><div class="mn-meta"><?php echo esc_html( get_the_date() ); ?></div><?php endif; ?><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3></div>
				</article>
				<?php endwhile; ?>
			</div><?php else : ?><p class="mn-discovery-empty"><?php esc_html_e( 'Featured stories will appear here.', 'modern-novels' ); ?></p><?php endif; wp_reset_postdata(); ?>
		</section>
		<?php endif; ?>
		<?php if ( get_theme_mod( 'mn_show_popular_reads', true ) ) : ?>
		<section class="mn-discovery-panel">
			<h2 class="mn-section-heading"><?php esc_html_e( 'Popular Reads', 'modern-novels' ); ?></h2>
			<?php
			$popular = new WP_Query( array(
				'post_type' => 'post',
				'posts_per_page' => $count,
				'orderby' => 'comment_count',
				'order' => 'DESC',
				'ignore_sticky_posts' => true,
			) );
			?>
			<?php if ( $popular->have_posts() ) : ?><div class="mn-discovery-list">
				<?php $rank = 1; while ( $popular->have_posts() ) : $popular->the_post(); ?>
				<article class="mn-discovery-item">
					<?php if ( has_post_thumbnail() ) : ?><a class="mn-discovery-thumb" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'thumbnail', array( 'loading' => 'lazy' ) ); ?></a><?php endif; ?>
					<div><?php if ( get_theme_mod( 'mn_show_meta', true ) ) : ?><div class="mn-meta"><span class="mn-discovery-number"><?php echo esc_html( $rank ); ?></span><?php echo esc_html( get_the_date() ); ?></div><?php endif; ?><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3></div>
				</article>
				<?php $rank++; endwhile; ?>
			</div><?php else : ?><p class="mn-discovery-empty"><?php esc_html_e( 'Popular stories will appear here as readers engage.', 'modern-novels' ); ?></p><?php endif; wp_reset_postdata(); ?>
		</section>
		<?php endif; ?>
	</div>
</section>
