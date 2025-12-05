<?php
declare(strict_types=1);

if (!defined('ABSPATH')) {
  exit;
}

get_header();

if (have_posts()) {
  the_post();
  $show_below = get_post_meta($post->ID , 'show_below' , true);
  ?>

<section class="single_wrap has-global-padding">
  <div class="wrapper">
    <h2><?php the_title(); ?></h2>
    <div class="single_content_wrap">
      <?php if(has_excerpt()): ?>
        <div class="single_excerpt_wrap"><?php the_excerpt();   ?></div>
      <?php endif; ?>
      <?php 
      if(has_post_thumbnail()):
        $thumb_id =  get_post_thumbnail_id();
        $thumb_url = wp_get_attachment_image_url($thumb_id , 'large');
        $srcset = wp_get_attachment_image_srcset($thumb_id);
        ?>
        <img class="single_main_img" <?php if($srcset){ ?> 
                data-img-sizes="<?php echo $srcset;?>" 
              <?php }else{ ?> 
                src="<?php echo $thumb_url;?>" 
              <?php } ?>
        />
      <?php endif; ?>
      <div class="single_content">
        <?php the_content();   ?>
      </div>
    </div>
  </div> 
</section>


<?php } wp_reset_postdata(); 
if($show_below) { echo get_sidebar('news'); } 
get_footer();