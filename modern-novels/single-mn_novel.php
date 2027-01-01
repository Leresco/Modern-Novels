<?php
get_header();
?>
<main class="mn-main mn-container">
<?php while ( have_posts() ) : the_post(); ?>
	<nav class="mn-breadcrumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'modern-novels' ); ?></a> / <a href="<?php echo esc_url( get_post_type_archive_link( 'mn_novel' ) ); ?>"><?php esc_html_e( 'Novels', 'modern-novels' ); ?></a> / <?php the_title(); ?></nav>
	<article <?php post_class( 'mn-article mn-novel-page' ); ?>>
		<header class="mn-novel-detail">
			<div class="mn-novel-detail-cover"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large' ); } ?></div>
			<div>
				<?php $status = get_post_meta( get_the_ID(), '_mn_novel_status', true ); $author = get_post_meta( get_the_ID(), '_mn_novel_author', true ); ?>
				<span class="mn-novel-status"><?php echo esc_html( 'completed' === $status ? __( 'Completed', 'modern-novels' ) : __( 'Ongoing', 'modern-novels' ) ); ?></span>
				<h1><?php the_title(); ?></h1>
				<?php if ( $author ) : ?><p class="mn-novel-author"><?php echo esc_html( sprintf( __( 'Written by %s', 'modern-novels' ), $author ) ); ?></p><?php endif; ?>
				<div class="mn-entry-content"><?php the_content(); ?></div>
			</div>
		</header>
		<?php $chapters = modern_novels_chapters_for_novel( get_the_ID() ); ?>
		<section class="mn-novel-chapters">
			<h2 class="mn-section-heading"><?php esc_html_e( 'Chapters', 'modern-novels' ); ?> <span>(<?php echo esc_html( number_format_i18n( $chapters->found_posts ) ); ?>)</span></h2>
			<?php if ( $chapters->have_posts() ) : ?>
				<ol class="mn-novel-chapter-list">
				<?php while ( $chapters->have_posts() ) : $chapters->the_post(); $number = absint( get_post_meta( get_the_ID(), '_mn_chapter_number', true ) ); ?>
					<li><a href="<?php the_permalink(); ?>"><span><span class="mn-chapter-number"><?php echo esc_html( sprintf( __( 'Chapter %s', 'modern-novels' ), number_format_i18n( $number ) ) ); ?></span> · <?php the_title(); ?></span><span aria-hidden="true">›</span></a></li>
				<?php endwhile; ?>
				</ol>
			<?php else : ?><p><?php esc_html_e( 'Chapters for this novel will appear here when published.', 'modern-novels' ); ?></p><?php endif; wp_reset_postdata(); ?>
		</section>
	</article>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
