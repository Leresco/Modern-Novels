<?php
get_header();
?>
<div class="mn-reading-progress" aria-hidden="true"><span class="mn-reading-progress-bar"></span></div>
<main class="mn-main mn-container">
<?php while ( have_posts() ) : the_post(); $novel_id = absint( get_post_meta( get_the_ID(), '_mn_chapter_novel', true ) ); $number = absint( get_post_meta( get_the_ID(), '_mn_chapter_number', true ) ); ?>
	<article <?php post_class( 'mn-chapter-article' ); ?>>
		<header class="mn-chapter-heading">
			<?php if ( $novel_id && get_post( $novel_id ) ) : ?><a class="mn-chapter-parent" href="<?php echo esc_url( get_permalink( $novel_id ) ); ?>"><?php echo esc_html( get_the_title( $novel_id ) ); ?></a><?php endif; ?>
			<h1><?php echo esc_html( sprintf( __( 'Chapter %s: ', 'modern-novels' ), number_format_i18n( $number ? $number : 1 ) ) ); ?><?php the_title(); ?></h1>
			<div class="mn-article-meta"><?php echo esc_html( get_the_date() ); ?> · <?php esc_html_e( 'By', 'modern-novels' ); ?> <?php the_author(); ?></div>
		</header>
		<?php $words = str_word_count( wp_strip_all_tags( get_the_content() ) ); $minutes = max( 1, (int) ceil( $words / 200 ) ); ?>
		<div class="mn-reading-tools" role="region" aria-label="<?php esc_attr_e( 'Reading settings', 'modern-novels' ); ?>">
			<span class="mn-reading-time"><?php echo esc_html( sprintf( _n( '%s min read', '%s min read', $minutes, 'modern-novels' ), number_format_i18n( $minutes ) ) ); ?></span>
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
		<?php if ( modern_novels_user_can_read_chapter( get_the_ID() ) ) : ?>
		<div class="mn-entry-content" data-mn-reading-content><?php the_content(); ?></div>

		<?php if ( is_user_logged_in() ) : $saved_chapters = get_user_meta( get_current_user_id(), '_mn_bookmarked_chapters', true ); $saved_chapters = is_array( $saved_chapters ) ? array_map( 'absint', $saved_chapters ) : array(); $is_saved_chapter = in_array( get_the_ID(), $saved_chapters, true ); ?>
		<form class="mn-chapter-bookmark" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="mn_reader_bookmark_chapter"><input type="hidden" name="mn_chapter_id" value="<?php echo esc_attr( get_the_ID() ); ?>"><?php wp_nonce_field( 'mn_reader_bookmark_' . get_the_ID() ); ?>
			<button type="submit"><?php echo esc_html( $is_saved_chapter ? __( 'Remove from saved chapters', 'modern-novels' ) : __( '☆ Save this chapter', 'modern-novels' ) ); ?></button>
		</form>
		<?php else : ?><p class="mn-reader-signin"><?php printf( esc_html__( '%1$sSign in%2$s to save this chapter and keep your reading history.', 'modern-novels' ), '<a href="' . esc_url( wp_login_url( get_permalink() ) ) . '">', '</a>' ); ?></p><?php endif; ?>

		<?php
		$chapter_ids = array();
		if ( $novel_id ) {
			$all_chapters = modern_novels_chapters_for_novel( $novel_id );
			while ( $all_chapters->have_posts() ) { $all_chapters->the_post(); $chapter_ids[] = get_the_ID(); }
			wp_reset_postdata();
		}
		$current_index = array_search( get_the_ID(), $chapter_ids, true );
		$previous_id = ( false !== $current_index && $current_index > 0 ) ? $chapter_ids[ $current_index - 1 ] : 0;
		$next_id = ( false !== $current_index && isset( $chapter_ids[ $current_index + 1 ] ) ) ? $chapter_ids[ $current_index + 1 ] : 0;
		?>
		<nav class="mn-chapter-controls" aria-label="<?php esc_attr_e( 'Chapter navigation', 'modern-novels' ); ?>">
			<div><?php if ( $previous_id ) : ?><a href="<?php echo esc_url( get_permalink( $previous_id ) ); ?>">← <?php esc_html_e( 'Previous chapter', 'modern-novels' ); ?></a><?php endif; ?></div>
			<div><?php if ( $novel_id ) : ?><a href="<?php echo esc_url( get_permalink( $novel_id ) ); ?>"><?php esc_html_e( 'All chapters', 'modern-novels' ); ?></a><?php endif; ?></div>
			<div><?php if ( $next_id ) : ?><a href="<?php echo esc_url( get_permalink( $next_id ) ); ?>"><?php esc_html_e( 'Next chapter', 'modern-novels' ); ?> →</a><?php endif; ?></div>
		</nav>
		<?php else : ?>
		<div class="mn-premium-gate"><span><?php esc_html_e( 'PREMIUM CHAPTER', 'modern-novels' ); ?></span><h2><?php esc_html_e( 'Continue reading with Premium', 'modern-novels' ); ?></h2><p><?php esc_html_e( 'This chapter is part of a premium novel. Sign in with an active membership to unlock the full story.', 'modern-novels' ); ?></p><?php if ( is_user_logged_in() ) : ?><a href="<?php echo esc_url( home_url( '/membership/' ) ); ?>"><?php esc_html_e( 'Membership information', 'modern-novels' ); ?></a><?php else : ?><a href="<?php echo esc_url( wp_login_url( get_permalink() ) ); ?>"><?php esc_html_e( 'Sign in to continue', 'modern-novels' ); ?></a><?php endif; ?></div>
		<?php endif; ?>
	</article>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
