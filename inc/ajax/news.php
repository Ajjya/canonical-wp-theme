<?php
if (!defined('ABSPATH')) {
  exit;
}

if (wp_doing_ajax()) {
  add_action('wp_ajax_loadmore_news', 'loadmore_news_handler');
  add_action('wp_ajax_nopriv_loadmore_news', 'loadmore_news_handler');
  function loadmore_news_handler()
  {
    check_ajax_referer('pvr_nonce', 'nonce_code');

    $take = isset($_POST['take']) ? $_POST['take'] * 1 : 8;
    $skip = isset($_POST['skip']) ? $_POST['skip'] * 1 : 0;
    $cat = isset($_POST['news_cat']) ? sanitize_text_field(wp_strip_all_tags($_POST['news_cat'])) : '';
    $s = isset($_POST['search']) ? sanitize_text_field(wp_strip_all_tags($_POST['search'])) : '';
    $news_sort = (isset($_POST['news_sort']) && !empty($_POST['news_sort'])) ? explode('__', sanitize_text_field(wp_strip_all_tags($_POST['news_sort']))) : [];
    $orderby = ($news_sort[0]) ? $news_sort[0] : 'date';
    $order = ($news_sort[1]) ? $news_sort[1] : 'DESC';
    $show_btn = false;

    $where_query = ($s) ?
      [ 's' => $s,
        'search_columns' => array( 'post_content', 'post_name', 'post_title' )] :
      [];

    $args = [
      'posts_per_page' => $take,
      'offset' => $skip,
      'orderby'   => $orderby,
      'order'   => $order,
      'post_type' => 'post',
      'post_status' => 'publish',
      'category_name' => $cat
    ];

    if ( ! empty($_POST['tag']) ) {
      $args['tag'] = sanitize_text_field($_POST['tag']);
    }


    $args = array_merge( $args, $where_query);

    // if (!empty($_POST['finrep']) && is_string($_POST['finrep'])) {
    //   $args['tax_query'] = [
    //     [
    //       'taxonomy' => 'financial_report',
    //       'field' => 'slug',
    //       'terms' => $_POST['finrep']
    //     ]
    //   ];
    // }

    $loop = new WP_Query($args);

    if ($loop->have_posts()) {
      $total_slides = $loop->found_posts;
      $html = '';
      $slides_counter = 0;
      $i = $skip;
      while ($loop->have_posts()) {
        $loop->the_post();
        $blogId = get_the_ID();
        $thumb_id =  get_post_thumbnail_id($blogId);
        $thumb_url = wp_get_attachment_image_url($thumb_id , 'large');

        $tags = get_the_tags();
        if ($tags && ! is_wp_error($tags)) {
            $tag = esc_html($tags[0]->name);
        }


        $html .= '<div class="blog_item blog_item_' . $i . '">';

        if($thumb_url){
          $html .= '<div style="background-image:url('.$thumb_url.')" class="blog_img"></div>';
        } else{
          $html .= '<div class="blog_img default_news_img"></div>';
        }

        if($i === 0){
          $html .= '<div class="blog-bottom"><div class="blog-bottom-row"><div class="blogs-item-date">' . get_the_date('M Y') . '</div><div class="blogs-item-tag">' . $tag . '</div></div><h3>' . get_the_title() .'</h3>
            <div class="blog-excerpt">' . get_the_excerpt() .'</div>
            <a class="more_info_link" href="' .get_the_permalink() .'">Read more</a></div>';
        } else{
          $html .= '<div class="blog-bottom"><div class="blog-bottom-row"><div class="blogs-item-date">' . get_the_date('M Y') . '</div><div class="blogs-item-tag">' . $tag . '</div></div><h5>' . get_the_title() .'</h5></div>
          <a class="more_info_link" href="' .get_the_permalink() .'">Read more</a>';
        }
                
        $html .= '</div>';





        $i++;
        $slides_counter++;
      }
    }

    wp_reset_postdata();

    if ($take + $skip < $total_slides) {
      $show_btn = true;
    }

    header200();
    header_json();
    echo json_encode([
      'status' => 'success', 'html' => $html, 'show_btn' => $show_btn,
    ]);
    die();
  }
}
