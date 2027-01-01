<?php
/**
 * Homepage novel discovery sections.
 *
 * @package Modern_Novels
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$mn_recent_novels = modern_novels_novel_discovery_query( array( 'posts_per_page' => 4, 'orderby' => 'modified', 'order' => 'DESC' ) );
$mn_trending_novels = modern_novels_novel_discovery_query( array( 'posts_per_page' => 4, 'orderby' => 'comment_count', 'order' => 'DESC' ) );
?>
<section class="mn-home-novels">
	<div class="mn-section-head"><h2 class="mn-section-heading"><?php esc_html_e( 'Recently Updated Novels', 'modern-novels' ); ?></h2><a class="mn-view-all" href="<?php echo esc_url( get_post_type_archive_link( 'mn_novel' ) ); ?>"><?php esc_html_e( 'Explore library', 'modern-novels' ); ?> →</a></div>
	<div class="mn-novel-grid">
	<?php while ( $mn_recent_novels->have_posts() ) : $mn_recent_novels->the_post(); ?>
		<article class="mn-novel-card"><a class="mn-novel-cover" href="<?php the_permalink(); ?>"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'medium', array( 'loading' => 'lazy' ) ); } ?></a><div class="mn-novel-card-body"><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><p class="mn-novel-author"><?php echo esc_html( get_the_modified_date() ); ?></p></div></article>
	<?php endwhile; ?>
	</div>
	<?php wp_reset_postdata(); ?>
	<div class="mn-section-head mn-trending-heading"><h2 class="mn-section-heading"><?php esc_html_e( 'Trending Novels', 'modern-novels' ); ?></h2></div>
	<div class="mn-novel-grid">
	<?php while ( $mn_trending_novels->have_posts() ) : $mn_trending_novels->the_post(); ?>
		<article class="mn-novel-card"><a class="mn-novel-cover" href="<?php the_permalink(); ?>"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'medium', array( 'loading' => 'lazy' ) ); } ?></a><div class="mn-novel-card-body"><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><p class="mn-novel-author"><?php echo esc_html( sprintf( _n( '%s reader review', '%s reader reviews', get_comments_number(), 'modern-novels' ), number_format_i18n( get_comments_number() ) ) ); ?></p></div></article>
	<?php endwhile; ?>
	</div>
	<?php wp_reset_postdata(); ?>
</section>
