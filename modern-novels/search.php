<?php get_header(); ?>
<main class="mn-main mn-container"><div class="<?php echo esc_attr( modern_novels_layout_class() ); ?>"><section>
<header class="mn-archive-intro"><h1><?php printf( esc_html__( 'Search results for: %s', 'modern-novels' ), '<span>' . esc_html( get_search_query() ) . '</span>' ); ?></h1><p><?php esc_html_e( 'Browse stories matching your search.', 'modern-novels' ); ?></p></header>
<?php if ( have_posts() ) : ?><p class="mn-search-summary"><?php esc_html_e( 'Results', 'modern-novels' ); ?>: <?php echo esc_html( (string) $wp_query->found_posts ); ?></p><div class="mn-post-grid"><?php while ( have_posts() ) : the_post(); ?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'mn-card' ); ?>>
<?php if ( has_post_thumbnail() ) : ?><a class="mn-card-image" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'modern-novels-featured', array( 'loading' => 'lazy' ) ); ?></a><?php endif; ?>
<?php if ( get_theme_mod( 'mn_show_meta', true ) ) : ?><div class="mn-meta"><?php echo esc_html( get_the_date() ); ?></div><?php endif; ?><h2 class="mn-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php if ( get_theme_mod( 'mn_show_excerpts', true ) ) : ?><div class="mn-excerpt"><?php the_excerpt(); ?></div><?php endif; ?>
</article><?php endwhile; ?></div><div class="mn-pagination"><?php the_posts_pagination(); ?></div>
<?php else : ?><p><?php esc_html_e( 'No results found. Try another search term.', 'modern-novels' ); ?></p><?php get_search_form(); ?><?php endif; ?>
</section><?php if ( modern_novels_sidebar_enabled() ) { get_sidebar(); } ?></div></main>
<?php get_footer(); ?>
