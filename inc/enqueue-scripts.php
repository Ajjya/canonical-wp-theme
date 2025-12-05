<?php
declare(strict_types=1);

if (!defined('ABSPATH')) {
  exit;
}

add_action('wp_enqueue_scripts', function () {
  $page_id = get_the_ID();
  $page = get_post($page_id);

  $recaptcha_public = get_option('recaptcha_public');

  wp_enqueue_script( 'jquery' );

  wp_deregister_script('common');
  wp_deregister_script('loader');
  wp_deregister_script('menu');
  wp_deregister_script('nav');
  wp_deregister_script('responsive-image');

  wp_deregister_script('swiper_lib');
  wp_deregister_script('swiper');
  wp_deregister_script('common_form');
  wp_deregister_script('sweetalert');
  wp_deregister_script('scrollpoli');
  wp_deregister_script('scrollto');
  wp_deregister_script('news');
  wp_deregister_script('contact');
  wp_deregister_script('map');
  wp_deregister_script('team');
  wp_deregister_script('team-members-4-js');

  wp_enqueue_script('common', get_stylesheet_directory_uri() . '/assets/js/common.js', ['jquery'], FVER, true);
  wp_enqueue_script('loader', get_stylesheet_directory_uri() . '/assets/js/loader.js', ['jquery'], FVER, true);
  wp_enqueue_script('menu', get_stylesheet_directory_uri() . '/assets/libs/hc-offcanvas-nav-master/dist/hc-offcanvas-nav.js', [], FVER, true);
  wp_enqueue_script('nav', get_stylesheet_directory_uri() . '/assets/js/nav.js', ['menu'], FVER, true);
  wp_enqueue_script('responsive-image', get_stylesheet_directory_uri() . '/assets/libs/responsiveImages.js', ['jquery'], FVER, true);

  wp_enqueue_script('scrollpoli', get_stylesheet_directory_uri() . '/assets/libs/smoothscroll-master/src/smoothscroll.js', [], FVER, true);
  wp_enqueue_script('scrollto', get_stylesheet_directory_uri() . '/assets/js/scrollToA.js', ['scrollpoli'], FVER, true);
  wp_enqueue_script('swiper_lib', 'https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js', [], FVER );
  wp_enqueue_script('swiper', get_stylesheet_directory_uri() . '/assets/js/swiper.js', ['swiper_lib'], FVER);
  wp_enqueue_script('common_form', get_stylesheet_directory_uri() . '/assets/js/common_form.js', ['jquery'], FVER);
  wp_enqueue_script('formError', get_stylesheet_directory_uri() . '/assets/libs/formError/form-error.js', ['jquery'], FVER);
  wp_enqueue_script('sweetalert', get_stylesheet_directory_uri() . '/assets/libs/sweetalert/sweetalert2.all.min.js', [], FVER, true);
   
  wp_enqueue_script('contact', get_stylesheet_directory_uri() . '/assets/js/contact.js', ['loader', 'common', 'common_form', 'sweetalert'], FVER, true);
  wp_enqueue_script('news', get_stylesheet_directory_uri() . '/assets/js/news.js', [], FVER, true);
  wp_enqueue_script('map', get_stylesheet_directory_uri() . '/assets/js/map.js', [], FVER, true);

    if (
    is_page('our-people') ||
    (is_singular('business') && $page_id && $page->post_type === 'business')
  ) {
    wp_enqueue_style(
      'team-members-4-css',
      get_stylesheet_directory_uri() . '/assets/css/team-members-4.css',
      [],
      '1.0'
    );

    // Masonry is bundled in WP
    wp_enqueue_script('masonry');

    wp_enqueue_script(
      'team-members-4-js',
      get_stylesheet_directory_uri() . '/assets/js/team-members-4.js',
      ['jquery', 'masonry'],
      '1.1',
      true
    );
  } else{
    wp_enqueue_script('team', get_stylesheet_directory_uri() . '/assets/js/team.js', [], FVER, true);
  }

  
  wp_localize_script(
    'contact',
    'pvrAjax',
    [
      'url' => admin_url('admin-ajax.php'),
      'nonce' => wp_create_nonce('pvr_nonce')
    ]
  );
  if (is_page('contact-us')) {
    wp_localize_script('common_form', 'directory_uri', array('site_url' => site_url()));
  }

  wp_localize_script('common', 'ln_vars', array(
    'm_before_send' => esc_html__('Please check the fields marked by error sign before form sending.', 'polo'),
    'm_send_with_error' => esc_html__('Message was sent, but some errors was happend:', 'polo'),
    'm_success_send' => esc_html__('Message sent successfully.', 'polo'),
    'm_field_required' => esc_html__('This field is required', 'polo'),
    'm_not_valid_email' => esc_html__('Not valid email', 'polo'),
    'm_not_valid_number' => esc_html__('Not valid number', 'polo'),
    'm_min_val' => esc_html__('Min value is ', 'polo'),
    'm_max_val' => esc_html__('Max value is ', 'polo'),
    'm_not_valid_val_only_digits' => esc_html__('Not valid value, only digits required', 'polo'),
    'm_check_required' => esc_html__('This field is required to be checked', 'polo'),
    'm_max_file_size' => esc_html__('Maximum allowed size is 2GB.', 'polo'),
    'm_files_format' => esc_html__('Only PDF, TXT, PNG, GIF, CSV, HTML, SVG & ZIP files are allowed to upload.', 'polo'),
    'm_val_required' => esc_html__('Value is required', 'polo'),
    'm_not_valid_phone' => esc_html__('Not valid phone number', 'polo'),
    'm_not_valid_phone_only_digits' => esc_html__('Not valid phone number, only digits required', 'polo'),
    'm_password_format' => esc_html__('Password (UpperCase, LowerCase, Number and min 6 Chars)', 'polo'),
    'm_not_eq_pass' => esc_html__('Passwords is not equal', 'polo'),
    'm_smthg_wrong' => esc_html__('Something wrong.', 'polo'),
    'm_bot_suspect' => esc_html__('Suspicious activity from your IP.<br />Please try later.', 'polo'),
  ));

  if ($recaptcha_public) {
    wp_localize_script(
      'contact',
      'recaptchaPublic',
      array($recaptcha_public)
    );
  }

  wp_localize_script(
    'common_form',
    'fe_root',
    array(get_stylesheet_directory_uri() . '/assets/libs/formError/')
  );

  wp_localize_script(
    'common_form',
    'homeUrl',
    array(get_site_url())
  );

  wp_localize_script(
    'common_form',
    'stylesheetUrl',
    array(get_stylesheet_directory_uri())
  );
  wp_deregister_style('fonts');
  wp_deregister_style('menu');
  wp_deregister_style('styles');
  wp_deregister_style('sweetalert');
  wp_deregister_style('aoscss');
  wp_deregister_style('swipercss');

  wp_enqueue_style('fonts', get_stylesheet_directory_uri() . '/assets/css/full_fonts.css', [], FVER);
  wp_enqueue_style('menu', get_stylesheet_directory_uri() . '/assets/libs/hc-offcanvas-nav-master/dist/hc-offcanvas-nav.css', [], FVER);
  wp_enqueue_style('sweetalert', get_stylesheet_directory_uri() . '/assets/libs/sweetalert/sweetalert2.min.css', [], FVER, true);
  // wp_enqueue_style('aoscss', get_stylesheet_directory_uri() . '/assets/libs/aos/dist/aos.css', [], FVER);
  wp_enqueue_style('swipercss', 'https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css', [], FVER, false);
  wp_enqueue_style('styles', get_stylesheet_directory_uri() . '/assets/css/styles.css', [], FVER);

});
// Enqueues editor-style.css in the editors.
if ( ! function_exists( 'awesomegroup_editor_style' ) ) :
  /**
   * Enqueues editor-style.css in the editors.
   *
   * @since awesomegroup 1.0
   *
   * @return void
   */
  function awesomegroup_editor_style() {
    add_editor_style( get_parent_theme_file_uri( 'assets/css/editor-style.css' ) );
  }
endif;
add_action( 'after_setup_theme', 'awesomegroup_editor_style' );

function add_nonce_to_scripts($attr)
{
  if (!isset($attr['type']) || 'text/javascript' !== $attr['type']) {
    return $attr;
  }
  return array(
    'type' => 'text/javascript',
    'nonce' => get_option('csp_nonce'),
  );
}
add_filter('wp_inline_script_attributes', 'add_nonce_to_scripts');


function wporg_my_wp_script_attributes($attr)
{
  if (!isset($attr['nonce'])) {
    $attr['nonce'] = get_option('csp_nonce');
  }
  return $attr;
}
add_filter('wp_script_attributes', 'wporg_my_wp_script_attributes');
