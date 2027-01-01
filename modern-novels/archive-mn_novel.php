<?php
get_header();
?>
<main class="mn-main mn-container">
	<header class="mn-archive-intro">
		<h1><?php post_type_archive_title(); ?></h1>
		<p><?php esc_html_e( 'Discover ongoing and completed stories from our novel library.', 'modern-novels' ); ?></p>
	</header>
	<?php if ( have_posts() ) : ?>
		<div class="mn-novel-grid">
		<?php while ( have_posts() ) : the_post(); $status = get_post_meta( get_the_ID(), '_mn_novel_status', true ); $author = get_post_meta( get_the_ID(), '_mn_novel_author', true ); ?>
			<article <?php post_class( 'mn-novel-card' ); ?>>
				<a class="mn-novel-cover" href="<?php the_permalink(); ?>"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); } ?></a>
				<div class="mn-novel-card-body">
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<?php if ( $author ) : ?><p class="mn-novel-author"><?php echo esc_html( sprintf( __( 'By %s', 'modern-novels' ), $author ) ); ?></p><?php endif; ?>
					<span class="mn-novel-status"><?php echo esc_html( 'completed' === $status ? __( 'Completed', 'modern-novels' ) : __( 'Ongoing', 'modern-novels' ) ); ?></span>
					<?php if ( has_excerpt() ) : ?><div class="mn-novel-description"><?php the_excerpt(); ?></div><?php endif; ?>
				</div>
			</article>
		<?php endwhile; ?>
		</div>
		<nav class="mn-pagination"><?php the_posts_pagination(); ?></nav>
	<?php else : ?><p><?php esc_html_e( 'No novels have been published yet.', 'modern-novels' ); ?></p><?php endif; ?>
</main>
<?php get_footer(); ?>
