<?php
declare(strict_types=1);

if (!defined('ABSPATH')) {
  exit;
}
 register_taxonomy(
  'awesome_author',
  'post',
  [
    'labels' => [
      'name' => __('Authors'),
      'singular_name' => __('Author'),
    ],
    'hierarchical' => true,
    'show_admin_column' => true,
    'show_in_rest' => true
  ]
);
register_post_type(
  'office',
  [
    'labels' => [
      'name' => __('Offices'),
      'singular_name' => __('Office'),
      'add_new' => __('Add Office'),
      'add_new_item' => __('Add new Office'),
      'edit' => __('Edit'),
      'edit_item' => __('Edit Office'),
      'new_item' => __('New Office'),
      'view' => __('View Office'),
      'view_item' => __('View one Office'),
      'search_items' => __('Search Office'),
      'not_found' => __('Offices are not found'),
      'not_found_in_trash' => __('There are no Offices in the trash')
    ],
    'show_ui' => true,
    'show_in_rest' => true,
    'publicly_queryable' => false,
    'exclude_from_search' => true,
    'show_in_nav_menus' => false,
    'supports' => ['title','editor'],
    'taxonomies' => ['company']
  ]
);

register_post_type(
  'career',
  [
    'labels' => [
      'name' => __('Careers'),
      'singular_name' => __('Career'),
      'add_new' => __('Add Career'),
      'add_new_item' => __('Add new Career'),
      'edit' => __('Edit'),
      'edit_item' => __('Edit Career'),
      'new_item' => __('New Career'),
      'view' => __('View Career'),
      'view_item' => __('View one Career'),
      'search_items' => __('Search Careers'),
      'not_found' => __('Careers are not found'),
      'not_found_in_trash' => __('There are no Careers in the trash')
    ],
    'show_ui' => true,
    'show_in_rest' => true,
    'publicly_queryable' => true,
    'exclude_from_search' => true,
    'show_in_nav_menus' => false,
    'supports' => ['title', 'editor', 'excerpt', 'page-attributes'],
    'hierarchical' => false,
    'taxonomies' => ['location', 'company']
  ]
);

  register_taxonomy(
    'location',
    'career',
    [
      'labels' => [
        'name' => __('Location'),
        'singular_name' => __('Location'),
      ],
      'hierarchical' => true,
      'show_admin_column' => true,
      'show_in_rest' => true
    ]
  );
    register_taxonomy(
    'company',
    array('career','office'),
    [
      'labels' => [
        'name' => __('Company'),
        'singular_name' => __('Company'),
      ],
      'hierarchical' => true,
      'show_admin_column' => true,
      'show_in_rest' => true
    ]
  );
  // -------------------------------------------


register_post_type(
  'business',
  [
    'labels' => [
      'name' => __('Business'),
      'singular_name' => __('Business'),
      'add_new' => __('Add Business'),
      'add_new_item' => __('Add new Business'),
      'edit' => __('Edit'),
      'edit_item' => __('Edit Business'),
      'new_item' => __('New Business'),
      'view' => __('View Business'),
      'view_item' => __('View one Business'),
      'search_items' => __('Search Business'),
      'not_found' => __('Businesses are not found'),
      'not_found_in_trash' => __('There are no Businesses in the trash')
    ],
    'show_ui' => true,
    'show_in_rest' => true,
    'publicly_queryable' => true,
    'exclude_from_search' => true,
    'show_in_nav_menus' => false,
    'supports' => ['title', 'editor', 'excerpt', 'thumbnail', 'page-attributes']
  ]
);
register_post_type(
  'event',
  [
    'labels' => [
      'name' => __('Event'),
      'singular_name' => __('Event'),
      'add_new' => __('Add Event'),
      'add_new_item' => __('Add new Event'),
      'edit' => __('Edit'),
      'edit_item' => __('Edit Event'),
      'new_item' => __('New Event'),
      'view' => __('View Event'),
      'view_item' => __('View one Event'),
      'search_items' => __('Search Event'),
      'not_found' => __('Events are not found'),
      'not_found_in_trash' => __('There are no Events in the trash')
    ],
    'show_ui' => true,
    'show_in_rest' => true,
    'publicly_queryable' => true,
    'exclude_from_search' => true,
    'show_in_nav_menus' => false,
    'supports' => ['title', 'editor', 'excerpt', 'thumbnail', 'page-attributes']
  ]
);
register_post_type(
  'team',
  [
    'labels' => [
      'name' => __('Team'),
      'singular_name' => __('Team Member'),
      'add_new' => __('Add Team Member'),
      'add_new_item' => __('Add new Team Member'),
      'edit' => __('Edit'),
      'edit_item' => __('Edit Team Member'),
      'new_item' => __('New Team Member'),
      'view' => __('View Team Member'),
      'view_item' => __('View one Team Member'),
      'search_items' => __('Search Team Member'),
      'not_found' => __('Team Members are not found'),
      'not_found_in_trash' => __('There are no Team Members in the trash')
    ],
    'show_ui' => true,
    'show_in_rest' => true,
    'publicly_queryable' => true,
    'exclude_from_search' => true,
    'show_in_nav_menus' => false,
    'supports' => ['title', 'editor', 'excerpt', 'thumbnail', 'page-attributes'],
    'hierarchical' => false,
    'taxonomies' => ['team_type']
  ]
);

  register_taxonomy(
    'team_type',
    'team',
    [
      'labels' => [
        'name' => __('Team type'),
        'singular_name' => __('Type'),
      ],
      'hierarchical' => true,
      'show_admin_column' => true,
      'show_in_rest' => true
    ]
  );

  // sorting in admin panel
  if (is_admin()) {
    add_action('pre_get_posts', function ($query) {
      $post_type = $query->get('post_type');
      if ($post_type === 'team') {
        if ($query->get('orderby') === '') {
          $query->set('orderby', 'menu_order');
        }
        if ($query->get('order') === '') {
          $query->set('order', 'ASC');
        }
      }
    });
  }


register_post_type(
  'cp_contact_message',
  [
    'labels' => [
      'name' => __('Contact messages'),
      'singular_name' => __('contact message'),
      'add_new' => __('Add contact message'),
      'add_new_item' => __('Add new contact message'),
      'edit' => __('Edit'),
      'edit_item' => __('Edit contact message'),
      'new_item' => __('New contact message'),
      'view' => __('View contact messages'),
      'view_item' => __('View one contact message'),
      'search_items' => __('Search contact messages'),
      'not_found' => __('Contact messages are not found'),
      'not_found_in_trash' => __('There are no contact messages in the trash')
    ],
    'show_ui' => true,
    'publicly_queryable' => false,
    'exclude_from_search' => true,
    'show_in_nav_menus' => false,
    'supports' => ['title', 'editor']
  ]
);
 register_post_type(
    'th_section',
    [
      'labels' => [
        'name' => __('Page Sections'),
        'singular_name' => __('section'),
        'add_new' => __('Add Section'),
        'add_new_item' => __('Add new Section'),
        'edit' => __('Edit'),
        'edit_item' => __('Edit section'),
        'new_item' => __('New section'),
        'view' => __('View Section'),
        'view_item' => __('View one Sections'),
        'search_items' => __('Search Sections'),
        'not_found' => __('Sections are not found'),
        'not_found_in_trash' => __('There are no Sections in the trash')
      ],
      'show_ui' => true,
      'show_in_rest' => true,
      'show_in_menu' => 'edit.php?post_type=page',
      'publicly_queryable' => false,
      'exclude_from_search' => true,
      'show_in_nav_menus' => false,
      'supports' => ['title', 'editor', 'thumbnail', 'page-attributes'],
      'hierarchical' => false
    ]
  );
add_action('init', function () {
});
