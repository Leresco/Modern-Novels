<?php
/**
 * Magazine homepage.
 *
 * @package Modern_Novels
 */
get_header();
?>
<main class="mn-home">
	<?php get_template_part( 'template-parts/hero-slider' ); ?>
	<div class="mn-container mn-main">
		<div class="<?php echo esc_attr( modern_novels_layout_class() ); ?>">
			<section class="mn-content">
				<div class="mn-section-head"><h2 class="mn-section-heading"><?php esc_html_e( 'Latest Stories', 'modern-novels' ); ?></h2><a class="mn-view-all" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/' ) ); ?>"><?php esc_html_e( 'Explore all', 'modern-novels' ); ?> &rarr;</a></div>
				<?php
				$latest = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => absint( get_theme_mod( 'mn_home_posts', 6 ) ), 'ignore_sticky_posts' => true ) );
				if ( $latest->have_posts() ) :
				?>
					<div class="mn-post-grid">
					<?php while ( $latest->have_posts() ) : $latest->the_post(); ?>
						<article <?php post_class( 'mn-card' ); ?>>
							<?php if ( has_post_thumbnail() ) : ?><a class="mn-card-image" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'modern-novels-featured', array( 'loading' => 'lazy' ) ); ?></a><?php endif; ?>
							<?php if ( get_theme_mod( 'mn_show_meta', true ) ) : ?><div class="mn-meta"><?php echo esc_html( get_the_date() ); ?> · <?php the_category( ', ' ); ?></div><?php endif; ?>
							<h3 class="mn-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<?php if ( get_theme_mod( 'mn_show_excerpts', true ) ) : ?><div class="mn-excerpt"><?php the_excerpt(); ?></div><?php endif; ?>
						</article>
					<?php endwhile; ?>
					</div>
				<?php else : ?><p><?php esc_html_e( 'Your latest stories will appear here once you publish posts.', 'modern-novels' ); ?></p><?php endif; wp_reset_postdata(); ?>
				<?php get_template_part( 'template-parts/discovery-sections' ); ?>
				<?php get_template_part( 'template-parts/novel-discovery' ); ?>
				<?php
				$categories = get_theme_mod( 'mn_show_categories', true ) ? get_categories( array( 'number' => 4, 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC' ) ) : array();
				if ( $categories ) :
				?>
				<section class="mn-category-strip"><h2 class="mn-section-heading"><?php esc_html_e( 'Explore Categories', 'modern-novels' ); ?></h2><div class="mn-category-links">
					<?php foreach ( $categories as $category ) : ?><a href="<?php echo esc_url( get_category_link( $category ) ); ?>"><span><?php echo esc_html( $category->name ); ?></span><small><?php echo esc_html( number_format_i18n( $category->count ) ); ?> <?php esc_html_e( 'stories', 'modern-novels' ); ?></small></a><?php endforeach; ?>
				</div></section>
				<?php endif; ?>
			</section>
			<?php if ( modern_novels_sidebar_enabled() ) { get_sidebar(); } ?>
		</div>
	</div>
</main>
<?php get_footer(); ?>
