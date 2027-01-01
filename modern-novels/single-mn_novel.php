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
				<?php if ( 'premium' === get_post_meta( get_the_ID(), '_mn_novel_access', true ) ) : ?><span class="mn-premium-label"><?php esc_html_e( 'Premium novel', 'modern-novels' ); ?></span><?php endif; ?>
				<span class="mn-novel-status"><?php echo esc_html( 'completed' === $status ? __( 'Completed', 'modern-novels' ) : __( 'Ongoing', 'modern-novels' ) ); ?></span>
				<h1><?php the_title(); ?></h1>
				<?php if ( $author ) : ?><p class="mn-novel-author"><?php echo esc_html( sprintf( __( 'Written by %s', 'modern-novels' ), $author ) ); ?></p><?php endif; ?>
				<div class="mn-entry-content"><?php the_content(); ?></div>
			</div>
		</header>
		<?php $chapters = modern_novels_chapters_for_novel( get_the_ID() ); ?>
		<section class="mn-reader-community" id="mn-reader-reviews">
			<div class="mn-rating-summary"><?php $rating_data = modern_novels_novel_rating_data( get_the_ID() ); ?>
				<strong><?php echo esc_html( $rating_data['count'] ? number_format_i18n( $rating_data['average'], 1 ) . ' / 5' : __( 'Not rated yet', 'modern-novels' ) ); ?></strong>
				<span><?php echo esc_html( sprintf( _n( '%s reader rating', '%s reader ratings', $rating_data['count'], 'modern-novels' ), number_format_i18n( $rating_data['count'] ) ) ); ?></span>
			</div>
			<?php echo modern_novels_reader_bookmark_button( get_the_ID() ); ?>
			<?php if ( is_user_logged_in() ) : $user_ratings = get_post_meta( get_the_ID(), '_mn_reader_ratings', true ); $user_ratings = is_array( $user_ratings ) ? $user_ratings : array(); ?>
				<form class="mn-rating-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="mn_rate_novel"><input type="hidden" name="novel_id" value="<?php echo esc_attr( get_the_ID() ); ?>">
					<?php wp_nonce_field( 'mn_rate_novel_' . get_the_ID() ); ?>
					<label for="mn-rating"><?php esc_html_e( 'Your rating', 'modern-novels' ); ?></label>
					<select id="mn-rating" name="rating" required><option value=""><?php esc_html_e( 'Choose a rating', 'modern-novels' ); ?></option><?php for ( $i = 5; $i >= 1; $i-- ) : ?><option value="<?php echo esc_attr( $i ); ?>" <?php selected( isset( $user_ratings[ get_current_user_id() ] ) ? $user_ratings[ get_current_user_id() ] : 0, $i ); ?>><?php echo esc_html( $i . ' / 5' ); ?></option><?php endfor; ?></select>
					<button type="submit"><?php esc_html_e( 'Submit rating', 'modern-novels' ); ?></button>
				</form>
			<?php else : ?><p><?php echo wp_kses_post( sprintf( __( '<a href="%s">Sign in</a> to rate and save this novel.', 'modern-novels' ), esc_url( wp_login_url( get_permalink() ) ) ) ); ?></p><?php endif; ?>
			<h2 class="mn-section-heading"><?php esc_html_e( 'Reader reviews', 'modern-novels' ); ?></h2>
			<?php if ( comments_open() || get_comments_number() ) : comments_template(); else : ?><p><?php esc_html_e( 'Reader reviews are currently closed.', 'modern-novels' ); ?></p><?php endif; ?>
		</section>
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
