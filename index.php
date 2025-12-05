<?php
declare(strict_types=1);

if (!defined('ABSPATH')) {
  exit;
}

get_header();
if(have_posts()):
while(have_posts()):
  the_post();
?>


<section class="post">
	<div class="news_wrap">
		<div class="container">
            <h1 data-aos="fade-up" data-aos-duration="500"><?php the_title();?></h1>
            <p class="date_sky" data-aos="fade-up" data-aos-duration="500"> <?php the_date( 'jS F Y' ); ?></p>
            <div class="main_cont">
                    <?php the_content();?>
			</div>
		</div>
	</div>
</section>

<?php endwhile;endif;?>

<?php get_footer();?>
