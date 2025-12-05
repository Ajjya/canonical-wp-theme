<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
  exit;
}

// ------------------- posts deleting -----------------------
add_action('before_delete_post', 'delete_post', 10, 1);
add_action('wp_trash_post', 'trash_post', 10, 1);

function delete_post($post_id)
{
  restrict_page_deletion($post_id);
}

function trash_post($post_id)
{
  restrict_page_deletion($post_id);
}
// --------------------

// disable pages deleting
function restrict_page_deletion($post_id)
{
  if (!empty(STATIC_SLUGS) && is_array(STATIC_SLUGS)) {
    foreach (STATIC_SLUGS as $slug) {
      $cur_page = get_page_by_path($slug);
      if (!empty($cur_page->ID)) {
        if ($post_id === $cur_page->ID) {
          echo 'You are not authorized to delete this page.';
          die();
        }
      }
    }
  }
}
