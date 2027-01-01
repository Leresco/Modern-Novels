<?php
/**
 * Featured homepage slider.
 *
 * @package Modern_Novels
 */
$mn_hero = new WP_Query( array(
	'post_type'           => 'post',
	'posts_per_page'      => absint( get_theme_mod( 'mn_hero_slides', 5 ) ),
	'ignore_sticky_posts' => true,
	'meta_query'          => array( array( 'key' => '_thumbnail_id', 'compare' => 'EXISTS' ) ),
) );
if ( $mn_hero->have_posts() ) :
?>
<section class="mn-hero mn-container" aria-label="<?php esc_attr_e( 'Featured stories', 'modern-novels' ); ?>">
	<div class="mn-slider" data-mn-slider data-mn-autoplay="<?php echo get_theme_mod( 'mn_hero_autoplay', true ) ? 'true' : 'false'; ?>" data-mn-interval="<?php echo esc_attr( absint( get_theme_mod( 'mn_hero_interval', 6 ) ) * 1000 ); ?>">
		<div class="mn-slides">
			<?php $mn_index = 0; while ( $mn_hero->have_posts() ) : $mn_hero->the_post(); ?>
				<article class="mn-slide<?php echo 0 === $mn_index ? ' is-active' : ''; ?>" data-mn-slide aria-hidden="<?php echo 0 === $mn_index ? 'false' : 'true'; ?>">
					<a class="mn-slide-image" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'large', array( 'loading' => 0 === $mn_index ? 'eager' : 'lazy' ) ); ?></a>
					<div class="mn-slide-shade"></div>
					<div class="mn-slide-copy"><span class="mn-slide-kicker"><?php esc_html_e( 'Featured Story', 'modern-novels' ); ?></span><div class="mn-slide-meta"><?php echo esc_html( get_the_date() ); ?><?php if ( get_the_category() ) : ?> · <?php the_category( ', ' ); ?><?php endif; ?></div><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p><a class="mn-slide-read" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read story', 'modern-novels' ); ?> &rarr;</a></div>
				</article>
			<?php $mn_index++; endwhile; ?>
		</div>
		<?php if ( $mn_index > 1 ) : ?>
		<div class="mn-slider-controls"><button type="button" class="mn-slider-prev" aria-label="<?php esc_attr_e( 'Previous featured story', 'modern-novels' ); ?>">&#8592;</button><div class="mn-slider-dots"><?php for ( $i = 0; $i < $mn_index; $i++ ) : ?><button type="button" data-mn-dot="<?php echo esc_attr( $i ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Show featured story %d', 'modern-novels' ), $i + 1 ) ); ?>" class="<?php echo 0 === $i ? 'is-active' : ''; ?>"></button><?php endfor; ?></div><button type="button" class="mn-slider-next" aria-label="<?php esc_attr_e( 'Next featured story', 'modern-novels' ); ?>">&#8594;</button></div>
		<?php endif; ?>
	</div>
</section>
<?php endif; wp_reset_postdata(); ?>
