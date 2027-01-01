<footer class="mn-footer"><div class="mn-container"><div class="mn-footer-grid">
<?php for ( $i = 1; $i <= 3; $i++ ) : ?><div><?php if ( is_active_sidebar( 'footer-' . $i ) ) { dynamic_sidebar( 'footer-' . $i ); } ?></div><?php endfor; ?>
</div><div class="mn-footer-bottom"><?php echo esc_html( get_bloginfo( 'name' ) ); ?> · <?php esc_html_e( 'All rights reserved.', 'modern-novels' ); ?></div></div></footer>
<?php wp_footer(); ?></body></html>
