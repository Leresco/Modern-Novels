<?php get_header(); ?>
<main class="mn-main mn-container"><div class="<?php echo esc_attr( modern_novels_layout_class() ); ?>"><section>
<header class="mn-archive-intro"><?php the_archive_title( '<h1>', '</h1>' ); the_archive_description( '<div>', '</div>' ); ?></header>
<?php if ( have_posts() ) : ?><div class="mn-post-grid"><?php while ( have_posts() ) : the_post(); ?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'mn-card' ); ?>>
<?php if ( has_post_thumbnail() ) : ?><a class="mn-card-image" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'modern-novels-featured', array( 'loading' => 'lazy' ) ); ?></a><?php endif; ?>
<?php if ( get_theme_mod( 'mn_show_meta', true ) ) : ?><div class="mn-meta"><?php echo esc_html( get_the_date() ); ?> · <?php the_category( ', ' ); ?></div><?php endif; ?><h2 class="mn-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php if ( get_theme_mod( 'mn_show_excerpts', true ) ) : ?><div class="mn-excerpt"><?php the_excerpt(); ?></div><?php endif; ?>
</article><?php endwhile; ?></div><div class="mn-pagination"><?php the_posts_pagination(); ?></div>
<?php else : ?><p><?php esc_html_e( 'No stories found in this archive.', 'modern-novels' ); ?></p><?php endif; ?>
</section><?php if ( modern_novels_sidebar_enabled() ) { get_sidebar(); } ?></div></main>
<?php get_footer(); ?>
