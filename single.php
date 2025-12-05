<?php
declare(strict_types=1);

if (!defined('ABSPATH')) {
  exit;
}

get_header();

if (have_posts()) {
  the_post();
  ?>

<section class="single_wrap has-global-padding">
  <div class="wrapper">
    <h2><?php the_title(); ?></h2>
    <div class="post_date"><?php echo get_the_date( 'dS M Y' ); ?></div>
    <div class="single_content_wrap">
      <div class="top_single_banner">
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
        <?php endif; 
        $terms = wp_get_post_terms($post->ID, 'awesome_author');
        if ($terms && !is_wp_error($terms)) : ?>
          <div class="author_wrap">
            <?php foreach ($terms as $term) : 
              $termlink = get_term_link($term); 
              $image_id = get_term_meta( $term->term_id, 'rudr_img', true ); 
              $imagesrcset = wp_get_attachment_image_srcset( $image_id); ?>
              <img data-img-sizes="<?php echo $imagesrcset;?>">
              <div class="author_description">
                <span class="author_title">Author:</span>
                <div class="author_name"><?php echo $term->name; ?></div>
                <div class="author_desc"><?php echo $term->description; ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif;  ?>  
      </div>
      <?php if(has_excerpt()): ?>
        <div class="single_excerpt_wrap"><?php the_excerpt(); ?></div>
      <?php endif; ?>
      
      <div class="single_content_wrap">
        <?php the_content();   ?>
      </div>
    </div>

   
  

  </div> 
</section>


<?php } wp_reset_postdata(); 
get_footer();