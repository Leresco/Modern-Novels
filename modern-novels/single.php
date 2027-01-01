<?php
get_header();
?>
<div class="mn-reading-progress" aria-hidden="true"><span class="mn-reading-progress-bar"></span></div>
<main class="mn-main mn-container">
<?php while ( have_posts() ) : the_post(); ?>
<div class="<?php echo esc_attr( modern_novels_layout_class() ); ?>">
<div>
<nav class="mn-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumbs', 'modern-novels' ); ?>"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'modern-novels' ); ?></a> / <?php the_category( ', ' ); ?></nav>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'mn-article' ); ?>>
<header class="mn-article-header">
<?php $categories = get_the_category(); if ( ! empty( $categories ) ) : ?><a class="mn-article-category" href="<?php echo esc_url( get_category_link( $categories[0]->term_id ) ); ?>"><?php echo esc_html( $categories[0]->name ); ?></a><?php endif; ?>
<h1 class="mn-article-title"><?php the_title(); ?></h1>
<div class="mn-article-meta"><?php echo esc_html( get_the_date() ); ?> · <?php esc_html_e( 'By', 'modern-novels' ); ?> <?php the_author_posts_link(); ?> · <?php comments_number( esc_html__( 'No comments', 'modern-novels' ), esc_html__( '1 comment', 'modern-novels' ), esc_html__( '% comments', 'modern-novels' ) ); ?></div>
</header>
<?php if ( has_post_thumbnail() ) : ?><figure class="mn-featured-image"><?php the_post_thumbnail( 'large' ); ?></figure><?php endif; ?>
<?php
$mn_word_count = str_word_count( wp_strip_all_tags( strip_shortcodes( get_post_field( 'post_content', get_the_ID() ) ) ) );
$mn_reading_minutes = max( 1, (int) ceil( $mn_word_count / 200 ) );
?>
<div class="mn-reading-tools" role="region" aria-label="<?php esc_attr_e( 'Reading settings', 'modern-novels' ); ?>">
<span class="mn-reading-time"><?php echo esc_html( sprintf( _n( '%s min read', '%s min read', $mn_reading_minutes, 'modern-novels' ), number_format_i18n( $mn_reading_minutes ) ) ); ?></span>
<div class="mn-reading-actions">
<span class="mn-reading-label"><?php esc_html_e( 'Text size', 'modern-novels' ); ?></span>
<button type="button" data-mn-font="decrease" aria-label="<?php esc_attr_e( 'Decrease text size', 'modern-novels' ); ?>">A−</button>
<button type="button" data-mn-font="increase" aria-label="<?php esc_attr_e( 'Increase text size', 'modern-novels' ); ?>">A+</button>
<span class="mn-reading-label"><?php esc_html_e( 'Reading mode', 'modern-novels' ); ?></span>
<button type="button" data-mn-mode="light" aria-pressed="true"><?php esc_html_e( 'Light', 'modern-novels' ); ?></button>
<button type="button" data-mn-mode="sepia" aria-pressed="false"><?php esc_html_e( 'Sepia', 'modern-novels' ); ?></button>
<button type="button" data-mn-mode="dark" aria-pressed="false"><?php esc_html_e( 'Dark', 'modern-novels' ); ?></button>
<button type="button" class="mn-focus-toggle" data-mn-focus aria-pressed="false"><?php esc_html_e( 'Focus reading', 'modern-novels' ); ?></button>
</div>
</div>
<div class="mn-entry-content" data-mn-reading-content><?php the_content(); wp_link_pages( array( 'before' => '<nav class="mn-pagination">' . esc_html__( 'Pages:', 'modern-novels' ), 'after' => '</nav>' ) ); ?></div>
<section class="mn-share"><h2><?php esc_html_e( 'Share this story', 'modern-novels' ); ?></h2><?php $mn_share_url = rawurlencode( get_permalink() ); $mn_share_title = rawurlencode( get_the_title() ); ?><a class="mn-share-button mn-share-facebook" href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . $mn_share_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Facebook', 'modern-novels' ); ?></a><a class="mn-share-button mn-share-x" href="<?php echo esc_url( 'https://twitter.com/intent/tweet?url=' . $mn_share_url . '&text=' . $mn_share_title ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Post on X', 'modern-novels' ); ?></a><a class="mn-share-button mn-share-whatsapp" href="<?php echo esc_url( 'https://api.whatsapp.com/send?text=' . $mn_share_title . '%20' . $mn_share_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'WhatsApp', 'modern-novels' ); ?></a></section>
<div class="mn-post-taxonomies"><?php esc_html_e( 'Filed under:', 'modern-novels' ); ?> <?php the_category( ', ' ); ?> <?php the_tags( ' · ' . esc_html__( 'Tags: ', 'modern-novels' ), ', ' ); ?></div>
<section class="mn-author-box"><div class="mn-author-avatar"><?php echo get_avatar( get_the_author_meta( 'ID' ), 72 ); ?></div><div><h2><?php the_author(); ?></h2><p><?php echo esc_html( get_the_author_meta( 'description' ) ? get_the_author_meta( 'description' ) : __( 'Author at ', 'modern-novels' ) . get_bloginfo( 'name' ) ); ?></p><?php echo modern_novels_author_social_links( get_the_author_meta( 'ID' ) ); ?></div></section>
<nav class="mn-post-navigation" aria-label="<?php esc_attr_e( 'Post navigation', 'modern-novels' ); ?>"><div><?php previous_post_link( '%link', '<small>' . esc_html__( 'Previous story', 'modern-novels' ) . '</small><strong>%title</strong>' ); ?></div><div><?php next_post_link( '%link', '<small>' . esc_html__( 'Next story', 'modern-novels' ) . '</small><strong>%title</strong>' ); ?></div></nav>
<?php
$related_categories = wp_get_post_categories( get_the_ID() );
if ( $related_categories ) :
$related = new WP_Query( array( 'category__in' => $related_categories, 'post__not_in' => array( get_the_ID() ), 'posts_per_page' => 3, 'ignore_sticky_posts' => true ) );
if ( $related->have_posts() ) : ?>
<section class="mn-related"><h2 class="mn-section-heading"><?php esc_html_e( 'Related Stories', 'modern-novels' ); ?></h2><div class="mn-related-grid">
<?php while ( $related->have_posts() ) : $related->the_post(); ?><article <?php post_class( 'mn-card' ); ?>><?php if ( has_post_thumbnail() ) : ?><a class="mn-card-image" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'modern-novels-featured', array( 'loading' => 'lazy' ) ); ?></a><?php endif; ?><div class="mn-meta"><?php echo esc_html( get_the_date() ); ?></div><h3 class="mn-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3></article><?php endwhile; ?>
</div></section><?php endif; wp_reset_postdata(); endif; ?>
<?php
$mn_chapter_categories = wp_get_post_categories( get_the_ID() );
$mn_chapter_query = new WP_Query( array(
	'post_type' => 'post',
	'posts_per_page' => 2,
	'post_status' => 'publish',
	'category__in' => $mn_chapter_categories,
	'post__not_in' => array( get_the_ID() ),
	'date_query' => array( array( 'column' => 'post_date', 'before' => get_post_field( 'post_date', get_the_ID() ) ) ),
	'orderby' => 'date',
	'order' => 'DESC',
	'ignore_sticky_posts' => true,
) );
if ( $mn_chapter_query->have_posts() ) : ?>
<nav class="mn-chapter-navigation" aria-label="<?php esc_attr_e( 'More chapters in this category', 'modern-novels' ); ?>">
<h2><?php esc_html_e( 'Continue reading', 'modern-novels' ); ?></h2>
<?php while ( $mn_chapter_query->have_posts() ) : $mn_chapter_query->the_post(); ?>
<a href="<?php the_permalink(); ?>"><?php esc_html_e( 'Earlier chapter or story:', 'modern-novels' ); ?> <strong><?php the_title(); ?></strong></a>
<?php endwhile; ?>
</nav>
<?php endif; wp_reset_postdata(); ?>
<?php if ( comments_open() || get_comments_number() ) : ?><section class="mn-comments"><?php comments_template(); ?></section><?php endif; ?>
</article>
</div><?php if ( modern_novels_sidebar_enabled() ) { get_sidebar(); } ?>
</div>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
