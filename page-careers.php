<?php
declare(strict_types=1);

if (!defined('ABSPATH')) {
  exit;
}

get_header();
if(have_posts()):
while(have_posts()):
  the_post();
  $show_below = get_post_meta($post->ID , 'show_below' , true);
?>


<section class="main_content">
	<?php the_content();?>
</section>

<?php endwhile;endif;
echo get_sidebar('careers_list');
echo get_sidebar('life_on_careers');
if($show_below) { echo get_sidebar('news'); } ?>
<?php get_footer();?>