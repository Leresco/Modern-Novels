<footer class="mn-footer"><div class="mn-container">
<div class="mn-footer-grid">
<?php for ( $i = 1; $i <= 3; $i++ ) : ?><div><?php if ( is_active_sidebar( 'footer-' . $i ) ) { dynamic_sidebar( 'footer-' . $i ); } ?></div><?php endfor; ?>
</div>
<div class="mn-footer-navigation">
<?php if ( has_nav_menu( 'footer' ) ) : ?>
<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'mn-footer-menu', 'depth' => 2 ) ); ?>
<?php else : ?>
<?php modern_novels_footer_policy_links(); ?>
<?php endif; ?>
</div>
<?php if ( get_theme_mod( 'mn_show_social_footer', true ) ) { echo modern_novels_social_links( 'mn-social-links mn-footer-social' ); } ?>
<div class="mn-footer-bottom"><?php $mn_footer_text = get_theme_mod( 'mn_footer_text', '' ); $mn_copyright = $mn_footer_text ? $mn_footer_text : sprintf( '© %1$s %2$s. %3$s', wp_date( 'Y' ), get_bloginfo( 'name' ), __( 'All rights reserved.', 'modern-novels' ) ); echo esc_html( $mn_copyright ); ?></div>
</div></footer>
<?php wp_footer(); ?></body></html>
