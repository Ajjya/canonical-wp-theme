<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
  exit;
}

get_header();

if (have_posts()) {
  the_post();
  ?>

<section class="contact_us_main has-global-padding">
  <div class="wrapper">
    <h2><?php the_title(); ?></h2>
    <div class="contact_content"><?php the_content();?></div>
    <?php echo get_sidebar('map'); ?>
   
    <div class="contact_wrap" data-aos="fade-up">
        <?php echo get_sidebar('contact_form'); ?>
        <?php echo get_sidebar('contact_info');  ?>
    </div>


  </div> 
</section>


<?php } wp_reset_postdata(); 
get_footer();
?>

