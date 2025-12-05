<?php 
$blogargs = array(  
    'post_type' => 'th_section',
    'post_status' => 'publish',
    'p'   =>756,
    'posts_per_page' => 1
 );
$blog = new WP_Query($blogargs);
if ( $blog->have_posts() ) :  while ( $blog->have_posts() ) : $blog->the_post(); ?>
  <section class="latest_news_sidebar">
    <?php the_content(); ?>
  </section>
<?php endwhile; wp_reset_postdata(); endif;