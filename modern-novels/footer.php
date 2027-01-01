<footer class="mn-footer"><div class="mn-container"><div class="mn-footer-grid">
<?php for ( $i = 1; $i <= 3; $i++ ) : ?><div><?php if ( is_active_sidebar( 'footer-' . $i ) ) { dynamic_sidebar( 'footer-' . $i ); } ?></div><?php endfor; ?>
</div><?php if ( get_theme_mod( 'mn_show_social_footer', true ) ) { echo modern_novels_social_links( 'mn-social-links mn-footer-social' ); } ?><div class="mn-footer-bottom"><?php $mn_footer_text = get_theme_mod( 'mn_footer_text', '' ); echo esc_html( $mn_footer_text ? $mn_footer_text : get_bloginfo( 'name' ) . ' · ' . __( 'All rights reserved.', 'modern-novels' ) ); ?></div></div></footer>
<?php wp_footer(); ?></body></html>
