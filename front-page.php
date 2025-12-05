<?php
declare(strict_types=1);

if (!defined('ABSPATH')) {
  exit;
}

get_header('with_large_banner');
if(have_posts()):
while(have_posts()):
  the_post();
  $show_below = get_post_meta($post->ID , 'show_below' , true);
?>


<section class="main_content">
	<?php the_content();?>

</section>

<?php endwhile;endif;

if($show_below) { echo get_sidebar('news'); } 
echo get_sidebar('job_bottom');
echo get_sidebar('contact_section');
get_footer();