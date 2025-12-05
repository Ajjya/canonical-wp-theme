<?php
if (!defined('ABSPATH')) {
  exit;
}
?>
<?php

$recaptcha_public = get_option('recaptcha_public') ?? '';
$main_logo_image = home_url() . get_option('main_logo_image') ?? '';

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/x-icon"
    href="<?php echo get_site_url(); ?>/favicon<?php if (strpos(get_site_url(), 'dev.88.eu'))
         echo '_dev' ?>.ico" />

  <title>
    <?php
    bloginfo('name');
    if (!empty($post->post_title)) {
      echo ' - ' . $post->post_title;
    }
    ?>
  </title>
<script src="https://cdn.userway.org/widget.js" data-account="1vaq7fZhcv"></script>
  <?php if ($recaptcha_public) { ?>
    <script src="https://www.google.com/recaptcha/api.js?render=<?php echo $recaptcha_public; ?>"
      nonce="<?php echo $csp_nonce; ?>"></script>
  <?php } ?>
  <?php wp_head(); ?>
  <style>
    #wpadminbar {
      display: none;
    }
  </style>
 
</head>

<body <?php body_class(); ?>>
  <?php echo get_sidebar("loader"); ?>
  <div class="font_preload" style="opacity: 0">
    <span style="font-family: 'Gotham', sans-serif; user-select: none; pointer-events: none;" role="none presentation"></span>
    <span style="font-family: 'Gotham Book', sans-serif; user-select: none; pointer-events: none;" role="none presentation"></span>
  </div>
    <header class="accent_bg_2">
      <div class="top_head">
        <div class="has-global-padding">
          <div class="wrapper">
         
              <div id="top-nav" class="top_menu_wrap" >
                <?php
                $args = array(
                  'theme_location' => '',
                  'menu' => 'top-menu',
                  'container' => '',
                  'container_class' => '',
                  'container_id' => '',
                  'menu_class' => 'menu_head_top',
                  'menu_id' => '',
                  'echo' => true,
                  'fallback_cb' => 'wp_page_menu',
                  'before' => '',
                  'after' => '',
                  'link_before' => '',
                  'link_after' => '',
                  'items_wrap' => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                  'depth' => 0,
                  'walker' => ''
                );
                wp_nav_menu($args);
                ?>
              </div>
            
          </div>
        </div>    
      </div>

    <div class="header_main dark_bg">
      <div class="has-global-padding">
        <div class="wrapper">
          <div class="main_head">
            <a class="logo_head"  href="<?php echo home_url(); ?>">
              <img src="<?php echo $main_logo_image ?>" alt="logo">
            </a>
            <div id="main-nav" class="main_menu_wrap" data-aos="fade-left" data-aos-duration="500">
              <?php
              $args = array(
                'theme_location' => '',
                'menu' => 'main-menu',
                'container' => '',
                'container_class' => '',
                'container_id' => '',
                'menu_class' => 'menu_head',
                'menu_id' => '',
                'echo' => true,
                'fallback_cb' => 'wp_page_menu',
                'before' => '',
                'after' => '',
                'link_before' => '',
                'link_after' => '',
                'items_wrap' => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                'depth' => 0,
                'walker' => ''
              );
              wp_nav_menu($args);
              ?>
            </div>
            <a class="toggle" href="#">
              <div class="burger_wrap">
                <span class="menu-toggle-bar"></span>
              </div>
              <div class="toggle_text">
                Menu
              </div>
            </a>
          </div>
        </div>
      </div>    
    </div>

  </header>