<?php 
declare(strict_types=1);

if (!defined('ABSPATH')) {
  exit;
}

get_header();
$take = 13;
$tag = get_queried_object();
$slug = $tag->slug;

if ( $tag && isset($slug) ) {
    echo '<script>window.currentTagSlug = "' . esc_js($slug) . '";</script>';
}
?>
  <section class="news_page_main has-global-padding">
    <div class="wrapper">
        <?php $args = array(
                'post_type' => 'post',
                'posts_per_page' => $take,
                'order' => 'DESC',
                'tag' => $slug,
                );
        $i = 0;
        $blogs = new WP_Query($args);
        
          echo get_sidebar('news_searchbar');?>

          <?php if ($blogs->have_posts()) : ?>
          <div class="news_list">
            <?php while ($blogs->have_posts()) :  $blogs->the_post();
              $total = $blogs->found_posts;
              $blogId = get_the_ID();
              $thumb_id =  get_post_thumbnail_id();
              $thumb_id = ($thumb_id)? $thumb_id : 351;
              $thumb_url = wp_get_attachment_image_url($thumb_id , 'large');
              $srcset = wp_get_attachment_image_srcset($thumb_id);
              ?>
              <div class="blog_item blog_item_<?php echo $i; ?>">
                <div 
                  <?php if($srcset){ ?> 
                    data-img-sizes="<?php echo $srcset;?>" 
                    class="blog_img"
                  <?php }else{ ?> 
                    class="blog_img default_news_img"
                  <?php } ?>
                ></div>
               
                <?php if($i === 0){ ?>
                  <div class="blog-bottom">
                    <div class="blog-bottom-row">
                      <div class="blogs-item-date"><?php echo get_the_date('M Y') ?></div>
                      <div class="blogs-item-tag"><?php echo $tag->name; ?></div>
                    </div>
                    <h3><?php the_title();?></h3>
                    <div class="blog-excerpt"><?php the_excerpt();?></div>
                    <a class="more_info_link" href="<?php the_permalink();?>">Read more</a>
                  </div>
                <?php } else{?>
                  <div class="blog-bottom">
                    <div class="blog-bottom-row">
                      <div class="blogs-item-date"><?php echo get_the_date('M Y') ?></div>
                      <div class="blogs-item-tag"><?php echo $tag->name; ?></div>
                    </div>
                    <h5><?php the_title();?></h5>
                  </div>
                  <a class="more_info_link" href="<?php the_permalink();?>">Read more</a>
                <?php }?>
                
              </div>
            <?php $i++;
            endwhile;?>
          </div>
          <?php if($total > $take):?>
            <a href="" class="btn" id="load_news_btn">Show More</a>
          <?php endif; ?>
        <?php else:?>
          <div class="grey_bg pos_rel no-post-msg" data-aos="fade-up">
            <h4>Coming soon</h4>
          </div>
        <?php endif;wp_reset_postdata(); ?>
      </div>
    </div>
  </section>

<?php
get_footer();
?>
