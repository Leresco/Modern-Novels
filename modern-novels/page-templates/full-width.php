<?php
/**
 * Template Name: Full Width
 * Template Post Type: page
 */
get_header();
?>
<main class="mn-main mn-container mn-page-full">
<?php while ( have_posts() ) : the_post(); ?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'mn-page-content' ); ?>>
<h1 class="mn-page-title"><?php the_title(); ?></h1>
<?php if ( has_post_thumbnail() ) : ?><figure class="mn-featured-image"><?php the_post_thumbnail( 'full' ); ?></figure><?php endif; ?>
<div class="mn-entry-content"><?php the_content(); wp_link_pages( array( 'before' => '<nav class="mn-pagination">' . esc_html__( 'Pages:', 'modern-novels' ), 'after' => '</nav>' ) ); ?></div>
<?php if ( comments_open() || get_comments_number() ) : ?><section class="mn-comments"><?php comments_template(); ?></section><?php endif; ?>
</article>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
