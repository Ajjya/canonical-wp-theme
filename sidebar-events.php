<?php 
$args = array(
        'post_type' => 'event',
        'posts_per_page' => 12,
        'order' => 'DESC'
        );
$i = 500;
$blogs = new WP_Query($args);
if ($blogs->have_posts()) : ?>
  <section class="events">
    <div class="has-global-padding">
      <div class="wrapper">
        <h2 class="events_setion_title">Events</h2>
      </div>
    </div>
    <div class="events_list_wrap" data-aos="fade-left">
      <div class="swiper swiper--events">
        <div class="swiper-wrapper">
          <?php while ($blogs->have_posts()) :  $blogs->the_post();
            $thumb_id =  get_post_thumbnail_id();
            $srcset = ($thumb_id ) ? wp_get_attachment_image_srcset($thumb_id): false;
            $event_date = get_post_meta( $post->ID, '_event_date_meta_key', true );
            if($event_date ){
              $event_date = date_format(date_create($event_date),"d/m/Y");
            }

          ?>
            <div class="blogs-item swiper-slide">
              <div class="event_img"
                <?php if($srcset){ ?> 
                  data-img-sizes="<?php echo $srcset;?>" 
                <?php }?>
              ></div>
              <div class="event-bottom">
                <h2><?php the_title();?></h2>
                <div class="event-item-date"><?php echo $event_date;?></div>
                <div class="event-item-desc"><?php echo shrink_text(get_the_excerpt(), 300);?></div>
                <a class="btn" href="<?php the_permalink();?>">Read More</a>
              </div>
            </div>
          <?php endwhile;?>
        </div>
        <div class="swiper-pagination"></div>
          
      </div>
    </div>

  </section>
  <?php endif;wp_reset_postdata(); ?>
