<?php get_header(); ?>
<main class="mn-main mn-container"><div class="<?php echo esc_attr( modern_novels_layout_class() ); ?>"><section>
<header class="mn-archive-intro"><div class="mn-author-box"><?php echo get_avatar( get_the_author_meta( 'ID' ), 72 ); ?><div><h1><?php the_author(); ?></h1><p><?php echo esc_html( get_the_author_meta( 'description' ) ); ?></p><?php echo modern_novels_author_social_links( get_the_author_meta( 'ID' ) ); ?></div></div></header>
<?php if ( have_posts() ) : ?><div class="mn-post-grid"><?php while ( have_posts() ) : the_post(); ?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'mn-card' ); ?>>
<?php if ( has_post_thumbnail() ) : ?><a class="mn-card-image" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'modern-novels-featured', array( 'loading' => 'lazy' ) ); ?></a><?php endif; ?>
<?php if ( get_theme_mod( 'mn_show_meta', true ) ) : ?><div class="mn-meta"><?php echo esc_html( get_the_date() ); ?></div><?php endif; ?><h2 class="mn-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php if ( get_theme_mod( 'mn_show_excerpts', true ) ) : ?><div class="mn-excerpt"><?php the_excerpt(); ?></div><?php endif; ?>
</article><?php endwhile; ?></div><div class="mn-pagination"><?php the_posts_pagination(); ?></div>
<?php else : ?><p><?php esc_html_e( 'This author has not published any stories yet.', 'modern-novels' ); ?></p><?php endif; ?>
</section><?php if ( modern_novels_sidebar_enabled() ) { get_sidebar(); } ?></div></main>
<?php get_footer(); ?>
