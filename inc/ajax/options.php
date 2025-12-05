<?php
/*
 * File: options.php
 * Project: wp-pvr-theme-template
 * File Created: Thursday, 4th June 2020 11:46:05 am
 * Author: povverster (povverster@gmail.com)
 * GitHub: https://github.com/povverster
 * -----
 * Last Modified: Friday, 5th June 2020 10:22:04 am
 * Modified By: povverster (povverster@gmail.com>)
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
  exit;
}

if (wp_doing_ajax()) {
  // Remove OG image
  add_action('wp_ajax_remove_og_image', 'remove_og_image_callback');
  function remove_og_image_callback()
  {
    check_ajax_referer('pvr_nonce', 'nonce_code');

    if (empty($_POST['og_image']) || !is_string($_POST['og_image'])) {
      header400();
      header_json();
      echo json_encode(['code' => 'wrong_removing', 'message' => 'Wrong post']);
      die();
    }

    $filepath = rtrim(ABSPATH, '/') . '/' . ltrim($_POST['og_image'], '/');
    if (is_file($filepath)) {
      unlink($filepath);
    }

    unlink($filepath);
    delete_option('og_image');

    header200();
    header_json();
    echo json_encode(['status' => 'success']);
    die();
  }

  // Remove main logo
  add_action('wp_ajax_remove_main_logo_image', 'remove_main_logo_image_callback');
  function remove_main_logo_image_callback()
  {
    check_ajax_referer('pvr_nonce', 'nonce_code');

    if (empty($_POST['main_logo_image']) || !is_string($_POST['main_logo_image'])) {
      header400();
      header_json();
      echo json_encode(['code' => 'wrong_removing', 'message' => 'Wrong post']);
      die();
    }

    $filepath = rtrim(ABSPATH, '/') . '/' . ltrim($_POST['main_logo_image'], '/');
    if (is_file($filepath)) {
      unlink($filepath);
    }

    unlink($filepath);
    delete_option('main_logo_image');

    header200();
    header_json();
    echo json_encode(['status' => 'success']);
    die();
  }

  // Remove footer logo
  add_action('wp_ajax_remove_footer_logo_image', 'remove_footer_logo_image_callback');
  function remove_footer_logo_image_callback()
  {
    check_ajax_referer('pvr_nonce', 'nonce_code');

    if (empty($_POST['footer_logo_image']) || !is_string($_POST['footer_logo_image'])) {
      header400();
      header_json();
      echo json_encode(['code' => 'wrong_removing', 'message' => 'Wrong post']);
      die();
    }

    $filepath = rtrim(ABSPATH, '/') . '/' . ltrim($_POST['footer_logo_image'], '/');
    if (is_file($filepath)) {
      unlink($filepath);
    }

    unlink($filepath);
    delete_option('footer_logo_image');

    header200();
    header_json();
    echo json_encode(['status' => 'success']);
    die();
  }
}

if (wp_doing_ajax()) {
add_action('wp_ajax_remove_file', 'remove_file_callback');
add_action('wp_ajax_nopriv_remove_file' , 'remove_file_callback'); 
function remove_file_callback()
{
  if (
    empty($_POST['client_file']) || !is_string($_POST['client_file']) || 
    empty($_POST['postid']) || !is_string($_POST['postid']) 
  ) {
    header400();
    header_json();
    echo json_encode(['code' => 'wrong_removing', 'message' => 'Wrong post']);
    die();
  }

  

  $filepath = ltrim($_POST['client_file']);
  
  if (is_file($filepath)) {
    unlink($filepath);
  }

  unlink($filepath);
  update_post_meta($_POST['postid'], 'files', '');

  header200();
  header_json();
  echo json_encode(['status' => 'success']);
  die();
  }
}
