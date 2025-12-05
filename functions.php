<?php
/**
 * awesomegroup functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package awesomegroup
 * @since awesomegroup 1.0
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
  session_start();
}

require_once get_stylesheet_directory() . '/theme-constants/common.php';
require_once get_stylesheet_directory() . '/theme-functions/common.php';


add_theme_support('menus');
add_theme_support('post-thumbnails');

function remove_comments_menu() {
    remove_menu_page('edit-comments.php');
}
add_action('admin_menu', 'remove_comments_menu');
// Media configuring
if (current_user_can('manage_options')) {
  if (is_admin()) {
    update_option('thumbnail_size_w', 150);
    update_option('thumbnail_size_h', 150);
    update_option('thumbnail_crop', 1);

    update_option('medium_size_w', 300);
    update_option('medium_size_h', 300);

    update_option('large_size_w', 1024);
    update_option('large_size_h', 1024);

    if (function_exists('add_image_size')) {
      add_image_size('mobile_s', 480, 480);
      add_image_size('mobile_m', 576, 576);
      add_image_size('mobile', 770, 770);
      add_image_size('laptop', 1300, 1300);
      add_image_size('desktop', 1920, 1920);
      add_image_size('double', 2880, 2880);
      add_image_size('retina', 5120, 5120);
    }
  }
}

$webp_support = false;
if (!empty($_SERVER['HTTP_ACCEPT'])) {
  $webp_support = (bool) preg_match('/image\/{1}webp/', $_SERVER['HTTP_ACCEPT']);
}

if (!defined('WEBP_SUPPORT')) {
  define('WEBP_SUPPORT', $webp_support);
}

add_action('admin_init', 'action_admin_init');
function action_admin_init()
{
  wp_add_inline_script( 'jquery', 'const pvrAjax = ' . json_encode( array(
    'url' => admin_url( 'admin-ajax.php' ),
    'nonce' => wp_create_nonce('pvr_nonce'),
  ) ) );

  wp_add_inline_script( 'jquery', 'var homeUrl = ' . json_encode(get_site_url()) );
}
function wpdocs_register_block_patterns() {
    register_block_pattern_category( 'awesome', array(
      'label' => __( 'awesome', 'awesomegroup' )
    ) );
    register_block_pattern(
        'awesomegroup/titleH2_wrapped',
        array(
            'title'         => __( 'Title H2 wrapped', 'awesomegroup' ),
            'description'   => _x( 'Title H2 wrapped 1600px', 'Block pattern description', 'awesomegroup' ),
            'content'       => '<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1600px"}} -->
                                <div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--40)">
                                <!-- wp:heading {"style":{"typography":{"fontStyle":"normal","fontWeight":"700"}}} -->
                                <h2 class="wp-block-heading" style="font-style:normal;font-weight:700">our Story</h2>
                                <!-- /wp:heading --></div>
                                <!-- /wp:group -->',
            'categories'    => array( 'awesome'),
            'keywords'      => array( 'title' )
        )
    );
    remove_theme_support('core-block-patterns');
}
add_action( 'init', 'wpdocs_register_block_patterns' );


// Security part 
// This snippet blocks unauthenticated access to the /wp-json/wp/v2/users/ endpoint, preventing username enumeration
add_filter('rest_authentication_errors', function ($result) {
  if (!is_user_logged_in()) {
    $request_uri = $_SERVER['REQUEST_URI'] ?? '';
    if (preg_match('#^/wp-json/wp/v2/users/?#', $request_uri)) {
      return new WP_Error('rest_forbidden', __('REST API access restricted.'), ['status' => 403]);
    }
  }
  return $result;
});




require_once get_stylesheet_directory() . '/inc/cache-control.php';
require_once get_stylesheet_directory() . '/inc/posts-deleting.php';
require_once get_stylesheet_directory() . '/inc/enqueue-scripts.php';
require_once get_stylesheet_directory() . '/inc/custom-posts.php';
require_once get_stylesheet_directory() . '/inc/metaboxes.php';
require_once get_stylesheet_directory() . '/inc/options.php';
require_once get_stylesheet_directory() . '/inc/term-fields.php';

require_once get_stylesheet_directory() . '/inc/ajax/common.php';
require_once get_stylesheet_directory() . '/inc/ajax/options.php';
require_once get_stylesheet_directory() . '/inc/ajax/contact.php';
require_once get_stylesheet_directory() . '/inc/ajax/news.php';