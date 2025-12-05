<?php
declare(strict_types=1);

if (!defined('ABSPATH')) {
  exit;
}

add_action('admin_menu', function () {
  $post_id = !empty($_GET['post']) && is_index($_GET['post']) ? $_GET['post'] : null;

  if (empty($post_id)) {
    return false;
  }

  $post = get_post($post_id);
  $post_type = $post->post_type ?? '';
  $post_name = $post->post_name ?? '';

  add_meta_box('page_options', 'Page options', 'page_options', ['page'], 'normal', 'high');
  add_meta_box('event_options', 'Event options', 'event_options', ['event'], 'normal', 'high');
  add_meta_box('team_options', 'Team options', 'team_options', ['team'], 'normal', 'high');
  add_meta_box('office_options', 'Office options', 'office_options', ['office'], 'normal', 'high');

});
function page_options($post)
{
  wp_nonce_field(basename(__FILE__), 'options_metabox_nonce');
  $show_below = get_post_meta($post->ID, 'show_below', true);
  $checked_show_below = !empty($show_below) ? 'checked' : ''; ?>

  <div class="inside">
    <input type="checkbox" id="show_below" name="show_below" <?php echo $checked_show_below; ?> />
    <label for="show_below"><strong>Show below</strong></label>
  </div>

<?php
}
function event_options($post)
{
  wp_nonce_field(basename(__FILE__), 'options_metabox_nonce');
  $custom_date = get_post_meta( $post->ID, '_event_date_meta_key', true ); ?>

  <label for="custom_date">Custom date</label>
  <input name="event_date" type="date" value="<?php echo esc_attr($custom_date); ?>">

<?php
}
function team_options($post)
{
  wp_nonce_field(basename(__FILE__), 'options_metabox_nonce');
  mzk_add_input($post->ID , 'position' , 'Position');
    mzk_add_input($post->ID, 'team_emailto', 'Email');
  mzk_add_input($post->ID, 'team_lnkdn', 'Linkedin');
}
function office_options($post)
{
  wp_nonce_field(basename(__FILE__), 'options_metabox_nonce');
  mzk_add_input($post->ID, 'location', 'Locaton Name');
  mzk_add_input($post->ID, 'phone1', 'Phone 1');
  mzk_add_input($post->ID, 'email', 'Email');
  mzk_add_input($post->ID, 'website', 'Website');
  mzk_add_textarea($post->ID, 'address', 'Address');
  mzk_add_input($post->ID, 'cx', 'X Position');
  mzk_add_input($post->ID, 'cy', 'Y Position');
}





add_action('save_post', function ($post_id) {
  if (
    !isset($_POST['options_metabox_nonce'])
    || !wp_verify_nonce($_POST['options_metabox_nonce'], basename(__FILE__))
  ) {
    return $post_id;
  }

  if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
    return $post_id;
  }
  if (!current_user_can('edit_post', $post_id)) {
    return $post_id;
  }

  $post = get_post($post_id);
  $post_type = $post->post_type ?? '';
  $post_name = $post->post_name ?? '';

  if ($post->post_type === 'page') {
		$show_below = !empty($_POST['show_below']) ? 1 : 0;
		update_post_meta($post_id, 'show_below', $show_below);
	} else if ($post_type === 'event') {
     if ( array_key_exists( 'event_date', $_POST ) ) {
      update_post_meta(
         $post_id,
         '_event_date_meta_key', $_POST['event_date'] 
      );
   }
  } else if ($post_type === 'team') {
    mzk_save_metabox($post_id, 'position');
     mzk_save_metabox($post_id, 'team_emailto');
    mzk_save_metabox($post_id, 'team_lnkdn');
  } else if ($post_type === 'office') {
    mzk_save_metabox($post_id, 'location');
    mzk_save_metabox($post_id, 'phone1');
    mzk_save_metabox($post_id, 'email');
    mzk_save_metabox($post_id, 'website');
    mzk_save_metabox($post_id, 'address');
    mzk_save_metabox($post_id, 'cx');
    mzk_save_metabox($post_id, 'cy');
  }

  return $post_id;
});
