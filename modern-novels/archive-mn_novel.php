<?php
get_header();
$mn_q = isset( $_GET['novel_search'] ) ? sanitize_text_field( wp_unslash( $_GET['novel_search'] ) ) : '';
$mn_author = isset( $_GET['novel_author'] ) ? sanitize_text_field( wp_unslash( $_GET['novel_author'] ) ) : '';
$mn_status = isset( $_GET['novel_status'] ) ? sanitize_key( wp_unslash( $_GET['novel_status'] ) ) : '';
$mn_sort = isset( $_GET['novel_sort'] ) ? sanitize_key( wp_unslash( $_GET['novel_sort'] ) ) : 'latest';
$mn_args = array( 'post_type' => 'mn_novel', 'post_status' => 'publish', 'posts_per_page' => 12, 'paged' => max( 1, get_query_var( 'paged' ) ), 's' => $mn_q );
if ( in_array( $mn_status, array( 'ongoing', 'completed' ), true ) ) {
	$mn_args['meta_query'] = array( array( 'key' => '_mn_novel_status', 'value' => $mn_status, 'compare' => '=' ) );
}
if ( $mn_author ) {
	$mn_args['meta_query'] = isset( $mn_args['meta_query'] ) ? array( 'relation' => 'AND', $mn_args['meta_query'], array( 'key' => '_mn_novel_author', 'value' => $mn_author, 'compare' => 'LIKE' ) ) : array( array( 'key' => '_mn_novel_author', 'value' => $mn_author, 'compare' => 'LIKE' ) );
}
if ( 'popular' === $mn_sort ) { $mn_args['orderby'] = 'comment_count'; $mn_args['order'] = 'DESC'; }
elseif ( 'title' === $mn_sort ) { $mn_args['orderby'] = 'title'; $mn_args['order'] = 'ASC'; }
else { $mn_args['orderby'] = 'date'; $mn_args['order'] = 'DESC'; }
$mn_novels = new WP_Query( $mn_args );
?>
<main class="mn-main mn-container">
	<header class="mn-archive-intro"><h1><?php post_type_archive_title(); ?></h1><p><?php esc_html_e( 'Find your next favourite story. Search by title or narrow the library by author and status.', 'modern-novels' ); ?></p></header>
	<form class="mn-novel-filters" method="get" action="<?php echo esc_url( get_post_type_archive_link( 'mn_novel' ) ); ?>">
		<label><span><?php esc_html_e( 'Novel title', 'modern-novels' ); ?></span><input type="search" name="novel_search" value="<?php echo esc_attr( $mn_q ); ?>" placeholder="<?php esc_attr_e( 'Search titles…', 'modern-novels' ); ?>"></label>
		<label><span><?php esc_html_e( 'Author', 'modern-novels' ); ?></span><input type="search" name="novel_author" value="<?php echo esc_attr( $mn_author ); ?>" placeholder="<?php esc_attr_e( 'Author name…', 'modern-novels' ); ?>"></label>
		<label><span><?php esc_html_e( 'Status', 'modern-novels' ); ?></span><select name="novel_status"><option value=""><?php esc_html_e( 'All novels', 'modern-novels' ); ?></option><option value="ongoing" <?php selected( $mn_status, 'ongoing' ); ?>><?php esc_html_e( 'Ongoing', 'modern-novels' ); ?></option><option value="completed" <?php selected( $mn_status, 'completed' ); ?>><?php esc_html_e( 'Completed', 'modern-novels' ); ?></option></select></label>
		<label><span><?php esc_html_e( 'Sort by', 'modern-novels' ); ?></span><select name="novel_sort"><option value="latest" <?php selected( $mn_sort, 'latest' ); ?>><?php esc_html_e( 'Latest', 'modern-novels' ); ?></option><option value="popular" <?php selected( $mn_sort, 'popular' ); ?>><?php esc_html_e( 'Most discussed', 'modern-novels' ); ?></option><option value="title" <?php selected( $mn_sort, 'title' ); ?>><?php esc_html_e( 'Title A–Z', 'modern-novels' ); ?></option></select></label>
		<button type="submit"><?php esc_html_e( 'Find novels', 'modern-novels' ); ?></button>
	</form>
	<?php if ( $mn_novels->have_posts() ) : ?><div class="mn-novel-grid">
	<?php while ( $mn_novels->have_posts() ) : $mn_novels->the_post(); $status = get_post_meta( get_the_ID(), '_mn_novel_status', true ); $author = get_post_meta( get_the_ID(), '_mn_novel_author', true ); $rating = modern_novels_novel_rating_data( get_the_ID() ); $chapters = modern_novels_chapters_for_novel( get_the_ID(), 1 ); ?>
		<article <?php post_class( 'mn-novel-card' ); ?>>
			<a class="mn-novel-cover" href="<?php the_permalink(); ?>"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); } ?></a>
			<div class="mn-novel-card-body"><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<?php if ( $author ) : ?><p class="mn-novel-author"><?php echo esc_html( sprintf( __( 'By %s', 'modern-novels' ), $author ) ); ?></p><?php endif; ?>
				<span class="mn-novel-status"><?php echo esc_html( 'completed' === $status ? __( 'Completed', 'modern-novels' ) : __( 'Ongoing', 'modern-novels' ) ); ?></span>
				<p class="mn-novel-rating"><?php echo esc_html( $rating['count'] ? sprintf( __( '★ %1$s/5 · %2$s ratings', 'modern-novels' ), number_format_i18n( $rating['average'], 1 ), number_format_i18n( $rating['count'] ) ) : __( 'Not yet rated', 'modern-novels' ) ); ?></p>
				<?php if ( has_excerpt() ) : ?><div class="mn-novel-description"><?php the_excerpt(); ?></div><?php endif; ?>
				<?php echo modern_novels_reader_bookmark_button( get_the_ID() ); ?>
			</div>
		</article>
	<?php endwhile; ?></div>
	<div class="mn-pagination"><?php echo wp_kses_post( paginate_links( array( 'total' => $mn_novels->max_num_pages ) ) ); ?></div>
	<?php else : ?><p><?php esc_html_e( 'No novels matched your search. Try another title, author or status.', 'modern-novels' ); ?></p><?php endif; wp_reset_postdata(); ?>
</main>
<?php get_footer(); ?>
