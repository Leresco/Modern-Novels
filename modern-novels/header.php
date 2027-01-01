<?php ?><!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo( 'charset' ); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php if ( get_theme_mod( 'mn_show_topbar', true ) ) : ?><div class="mn-topbar"><div class="mn-container mn-topbar-inner"><?php if ( get_theme_mod( 'mn_show_header_tagline', true ) ) : ?><span><?php echo esc_html( get_bloginfo( 'description' ) ); ?></span><?php endif; ?><span><?php echo esc_html( wp_date( get_option( 'date_format' ) ) ); ?></span></div></div><?php endif; ?>
<header class="mn-header"><div class="mn-container mn-header-inner"><div><?php if ( has_custom_logo() ) { the_custom_logo(); } else { ?><a class="mn-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?><span>.</span></a><?php } ?><?php if ( get_theme_mod( 'mn_show_header_description', true ) ) : ?><p class="mn-description"><?php bloginfo( 'description' ); ?></p><?php endif; ?></div><?php if ( get_theme_mod( 'mn_show_social_header', true ) ) { echo modern_novels_social_links( 'mn-social-links mn-header-social' ); } ?></div></header>
<nav class="mn-nav-wrap" aria-label="<?php esc_attr_e( 'Main navigation', 'modern-novels' ); ?>"><div class="mn-container mn-nav-inner">
<button class="mn-mobile-toggle" type="button" aria-expanded="false" aria-controls="mn-primary-menu"><?php esc_html_e( 'Menu', 'modern-novels' ); ?></button>
<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_id' => 'mn-primary-menu', 'menu_class' => 'mn-menu', 'fallback_cb' => false ) ); ?>
<?php if ( get_theme_mod( 'mn_show_search', true ) ) : ?><form class="mn-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>"><label class="screen-reader-text" for="mn-search-field"><?php esc_html_e( 'Search', 'modern-novels' ); ?></label><input id="mn-search-field" type="search" name="s" placeholder="<?php esc_attr_e( 'Search…', 'modern-novels' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>"><button type="submit"><?php esc_html_e( 'Search', 'modern-novels' ); ?></button></form><?php endif; ?>
</div></nav>\n<?php modern_novels_news_ticker(); ?>
