<aside class="mn-sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'modern-novels' ); ?>">
<?php if ( is_active_sidebar( 'sidebar-1' ) ) { dynamic_sidebar( 'sidebar-1' ); } else { ?><section class="widget"><h2 class="widget-title"><?php esc_html_e( 'About this site', 'modern-novels' ); ?></h2><p><?php esc_html_e( 'Add widgets from Appearance and Widgets to customize this area.', 'modern-novels' ); ?></p></section><?php } ?>
</aside>
