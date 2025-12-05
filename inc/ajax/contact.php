<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
  exit;
}

if (wp_doing_ajax()) {
  add_action('wp_ajax_send_contact_message', 'send_contact_message_handler');
  add_action('wp_ajax_nopriv_send_contact_message', 'send_contact_message_handler');
  add_action('wp_ajax_send_landing_message', 'send_landing_message_handler');
  add_action('wp_ajax_nopriv_send_landing_message', 'send_landing_message_handler');



  function send_contact_message_handler()
  {
    check_ajax_referer('pvr_nonce', 'nonce_code');

    $firstname = '';
    if (!empty($_POST['firstname']) && is_string($_POST['firstname'])) {
      $firstname = sanitize_text_field(wp_strip_all_tags($_POST['firstname']));
    }
    $lastname = '';
    if (!empty($_POST['lastname']) && is_string($_POST['lastname'])) {
      $lastname = sanitize_text_field(wp_strip_all_tags($_POST['lastname']));
    }
    $fullname = '';
    if (!empty($_POST['fullname']) && is_string($_POST['fullname'])) {
      $fullname = sanitize_text_field(wp_strip_all_tags($_POST['fullname']));
    }
    $email = '';
    if (!empty($_POST['email']) && is_string($_POST['email']) && is_email($_POST['email'])) {
      $email = sanitize_text_field(wp_strip_all_tags($_POST['email']));
    }
    $phone = '';
    if (!empty($_POST['phone']) && is_string($_POST['phone'])) {
      $phone = sanitize_text_field(wp_strip_all_tags($_POST['phone']));
    }

    $message = '';
    if (!empty($_POST['message']) && is_string($_POST['message'])) {
      $message = sanitize_text_field(wp_strip_all_tags($_POST['message']));
    }
    $source = '';
    if (!empty($_POST['source']) && is_string($_POST['source'])) {
      $source = sanitize_text_field(wp_strip_all_tags($_POST['source']));
    }

    /* file uploading */
    $files = array();
    $attachment = array();
    if (
      !empty($_FILES)
      && !empty($_FILES['files'])
    ) {
      $files = est_upload_files($_FILES['files']);

      foreach ($files as $one_file) {
        $attachment[] = $one_file['path'];
      }
    }

    $token = '';
    if (!empty($_POST['token']) && is_string($_POST['token'])) {
      $token = $_POST['token'];
    }
    $fullname = ($fullname)? $fullname : $firstname . ' ' . $lastname;
    if (
      empty($fullname) ||
      empty($email) ||
      empty($token)
    ) {
      header400();
      header_json();
      echo json_encode([
        'status' => 'fail',
        'code' => 'wrong_post_data'
      ]);
      die();
    }

    $recaptcha_resp = verify_google_recaptcha(
      get_option('recaptcha_secret'),
      $token,
      $_SERVER['REMOTE_ADDR']
    );

    if (!check_google_recaptcha_response($recaptcha_resp, 'contact_message', RECAPTCHA_SCORE_LEVEL)) {
      header200();
      header_json();
      echo json_encode([
        'status' => 'fail',
        'code' => 'bot_suspicion'
      ]);
      die();
    }

    $email_subject = 'Contact message "' . get_bloginfo('name') . '" ' . $fullname;

    $email_text = '<h3>Contact message "' . get_bloginfo('name') . '" </h3>';
    $email_text .= "<table>";
    $email_text .= "<tr><td><strong>Name: </strong></td><td>$fullname</td></tr>";
    $email_text .= "<tr><td><strong>Email: </strong></td><td>$email</td></tr>";
    $email_text .= "<tr><td><strong>Company: </strong></td><td>$phone</td></tr>";
    $email_text .= "<tr><td><strong>Message: </strong></td><td>$message</td></tr>";
    $email_text .= "<tr><td><strong>Source: </strong></td><td>$source page form</td></tr>";
    $email_text .= "</table>";

    if (!create_contact_message(
      $fullname,
      $email_text
    )) {
      header400();
      header_json();
      echo json_encode([
        'status' => 'fail',
        'code' => 'wrong_post_creating'
      ]);
      die();
    }


    $opt_email = get_option('email');
    $opt_email_dev = get_option('email_debug');
    $opt_emailto = ($source === 'Make a Claim' )? get_option('email_to_claims'): get_option('email_to');



    $to = [];

    if (!empty($opt_emailto) && is_email($opt_emailto)) {
      $to[] = $opt_emailto;
    }

    if (!empty($opt_email_dev) && is_email($opt_email_dev)) {
      $to[] = $opt_email_dev;
    }


    if (!empty($to)) {

      if (!send_html_email(
        $to,
        $opt_email,
        $email_subject,
        $email_text,
        $attachment
      )) {
        if (WP_DEBUG) {
          header400();
          header_json();
          echo json_encode([
            'status' => 'fail',
            'code' => 'wrong_sending_email'
          ]);
          die();
        }
      }
    }

    header200();
    header_json();
    echo json_encode([
      'status' => 'success'
    ]);
    die();
  }

  function est_validate_file($file_name, $file_error, $file_size, $file_path)
  {
    try {
      if (!$file_name) throw new RuntimeException('No file sent.');

      if (
        !isset($file_error) ||
        is_array($file_error)
      ) {
        throw new RuntimeException('Invalid parameters.');
      }

      switch ($file_error) {
        case UPLOAD_ERR_OK:
          break;
        case UPLOAD_ERR_NO_FILE:
          throw new RuntimeException('No file sent.');
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
          throw new RuntimeException('Exceeded filesize limit.');
        default:
          throw new RuntimeException('Unknown errors.');
      }

      if ($file_size > 2147483648) {
        throw new RuntimeException('Exceeded filesize limit.');
      }

      $finfo = new finfo(FILEINFO_MIME_TYPE);
      if (false === $ext = array_search(
        $finfo->file($file_path),
        array(
          'pdf' => 'application/pdf',
          'png' => 'image/png',
          'jpg' => 'image/jpeg',
          'jpeg' => 'image/jpeg',
          'doc' => 'application/msword',
          'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
          'xls' => 'application/vnd.ms-excel',
          'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
          'txt' => 'text/plain',
          'zip' => 'application/zip'
        ),
        true
      )) {
        throw new RuntimeException('Invalid file format.');
      }
    } catch (RuntimeException $e) {
      return false;
    }

    return true;
  }

  function est_upload_files($files)
  {
    $files_info = array();
    $upload_dir_info = est_create_folder();

    foreach ($files["name"] as $key => $one_file) {
      if (!est_validate_file($files["name"][$key], $files['error'][$key], $files['size'][$key], $files['tmp_name'][$key])) continue;
      $upload_path = $upload_dir_info['path'] . time() . "_" . $one_file;
      $upload_url = $upload_dir_info['url'] . time() . "_" . $one_file;

      move_uploaded_file($files['tmp_name'][$key], $upload_path);

      $files_info[] = array(
        'path' => $upload_path,
        'url' => $upload_url,
        'name' => $one_file
      );
    }

    return $files_info;
  }

  function est_create_folder()
  {
    $upload_dir_info = wp_upload_dir();

    $today = time();
    $dir = date('d', $today) . '/';

    $upload_path  = $upload_dir_info['path'] . "/" . $dir;
    $upload_url = $upload_dir_info['url'] . "/" . $dir;

    if (!is_dir($upload_path)) {
      mkdir($upload_path, 0777, true);
    }

    return array(
      'path' => $upload_path,
      'url' => $upload_url
    );
  }

  function create_contact_message(
    string $title,
    string $content
  ) {

    if (
      empty($title) ||
      empty($content)
    ) {
      return false;
    }

    $post_id = wp_insert_post([
      'post_title' => $title . ' ' . current_time('mysql', 1),
      'post_status' => 'publish',
      'post_content' => $content,
      'post_type' => 'cp_contact_message'
    ]);

    if (empty($post_id) || !is_index($post_id)) {
      return false;
    }

    // update_post_meta($post_id, 'fullname', $fullname);
    // update_post_meta($post_id, 'email', $email);
    // update_post_meta($post_id, 'enquiry', $enquiry);
    // update_post_meta($post_id, 'company', $company);
    // update_post_meta($post_id, 'files', $files);

    return $post_id;
  }
}
