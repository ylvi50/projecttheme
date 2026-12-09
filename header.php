<!DOCTYPE HTML>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="profile" href="http://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<!-- Google Analytics 4 -->
<script type="text/plain"
data-cookieconsent="statistics"
src="https://www.googletagmanager.com/gtag/js?id=G-ZNVRS7D1YW">
</script>
<script type="text/plain"
data-cookieconsent="statistics">
window.dataLayer = window.dataLayer || [];
function gtag() {
dataLayer.push(arguments);
}
gtag('js', new Date());
gtag('config', 'G-ZNVRS7D1YW');
</script>

<script id="Cookiebot" src="https://consent.cookiebot.com/uc.js" data-cbid="fb9d669e-591b-418e-bff1-4d5b127a21b2" data-blockingmode="auto" type="text/javascript"></script>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">

  <header id="masthead" class="site-header">
  <div class="site-header__main">
    <div class="site-branding">
      <?php get_template_part( 'template-parts/components/logo' ); ?>
      <form class="header-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
        <label class="header-search__label" for="header-search-input"><?php esc_html_e( 'Search', 'textdomaintomodify' ); ?></label>
        <input
          id="header-search-input"
          class="header-search__input"
          type="search"
          name="s"
          value="<?php echo esc_attr( get_search_query() ); ?>"
          placeholder="<?php esc_attr_e( 'Value', 'textdomaintomodify' ); ?>"
        >
        <button class="header-search__button" type="submit" aria-label="<?php esc_attr_e( 'Search', 'textdomaintomodify' ); ?>">
          <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
            <circle cx="10.8" cy="10.8" r="6.3"></circle>
            <path d="m16 16 4.5 4.5"></path>
          </svg>
        </button>
      </form>
    </div><!-- .site-branding -->

    <nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Main navigation', 'textdomaintomodify' ); ?>">
        <button
          class="menu-toggle"
          type="button"
          aria-controls="menu-main"
          aria-expanded="false"
        >
          <span class="menu-toggle-label"><?php esc_html_e( 'Menu', 'textdomaintomodify' ); ?></span>
          <span class="menu-toggle-icon" aria-hidden="true">
            <span></span>
            <span></span>
            <span></span>
          </span>
        </button>
        <?php
        wp_nav_menu(
          array(
            'theme_location' => 'menu-main',
            'menu_id'        => 'menu-main',
            'menu_class'     => 'main-menu',
            'container_class' => 'main-menu-container',
          )
        );
        ?>
      </nav><!-- #site-navigation -->
    </div><!-- .site-header__main -->
  </header><!-- #masthead -->

  <div id="content" class="site-content">
