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

<section class="default_template">
  <?php the_content();   ?>
</section>


<?php } wp_reset_postdata(); 
if($show_below) { echo get_sidebar('news'); } 
get_footer();