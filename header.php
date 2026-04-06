<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<nav id="navbar">
  <div class="container">
    <div class="nav-inner">
      <a href="<?php echo esc_url( home_url('/') ); ?>" class="nav-logo">
        <?php if ( has_custom_logo() ) : the_custom_logo(); else : ?>
          <img src="<?php echo get_template_directory_uri(); ?>/images/logo.svg" alt="Aces Aircraft Logo" width="66" height="44" style="display:block;width:66px;height:44px;" />
        <?php endif; ?>
        <div>
          <span class="nav-brand-name">Aces Aircraft</span>
          <span class="nav-brand-sub">Maintenance &middot; Minden, NV</span>
        </div>
      </a>
      <ul class="nav-links">
        <li><a href="#services">Services</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
      <a href="#contact" class="btn btn-primary nav-cta">Contact Us</a>
      <button class="hamburger" id="hamburger" aria-label="Open menu"><span></span><span></span><span></span></button>
    </div>
  </div>
  <div class="mobile-menu" id="mobile-menu">
    <ul>
      <li><a href="#services">Services</a></li>
      <li><a href="#about">About</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
    <a href="#contact" class="btn btn-primary">Contact Us</a>
  </div>
</nav>
