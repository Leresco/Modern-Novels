<?php
if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="mn-comments">
<?php if ( have_comments() ) : ?>
	<h2 class="mn-section-heading"><?php
		printf(
			esc_html( _nx( 'One response to %2$s', '%1$s responses to %2$s', get_comments_number(), 'comments title', 'modern-novels' ) ),
			number_format_i18n( get_comments_number() ),
			'<span>' . esc_html( get_the_title() ) . '</span>'
		);
	?></h2>
	<ol class="comment-list">
		<?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 48 ) ); ?>
	</ol>
	<?php the_comments_pagination( array( 'prev_text' => esc_html__( 'Older comments', 'modern-novels' ), 'next_text' => esc_html__( 'Newer comments', 'modern-novels' ) ) ); ?>
<?php endif; ?>
<?php if ( ! comments_open() && get_comments_number() ) : ?>
	<p><?php esc_html_e( 'Comments are closed.', 'modern-novels' ); ?></p>
<?php endif; ?>
<?php comment_form(); ?>
</div>
