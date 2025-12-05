<?php	$args = array(
	      'post_type' => 'career',
	      'posts_per_page' => -1,
	      'order' => 'DESC'
	      );
	$i = 150;
	$careers = new WP_Query($args);
	if ($careers->have_posts()) : ?>
		<section class="careers_list_section has-global-padding">
			<div class="wrapper">
	
				<div data-aos="fade-right" class="career_list_title_row">
					<h3 data-aos="fade-left">Open Positions</h3>
					<!-- <a href="#" class="btn filter_careers">Sort by</a> -->
				</div>
				<div class="careers_list">
					<?php while ($careers->have_posts()) :  $careers->the_post(); 
						$location = get_the_terms( get_the_ID(), 'location' ); 
						$companies = get_the_terms( get_the_ID(), 'company' ); 
						if ($companies && !is_wp_error($companies)){
							$company = $companies[0];
						}
						
						?>
						<div class="career_item hide_content_text" data-aos="fade-right" data-aos-delay="<?php echo $i; ?>">
							<div class="career_item_head">
								<h5><?php the_title(); ?></h5>
								<div class="career_location">Location <span><?php echo $location[0]->name; ?></span></div>
								<div class="career_date"><span><?php echo esc_html($company->name); ?></span></div>

							</div>
							<a class="showMoreContent" href="#"> </a>
							<div class="career_item_desc">
								<?php the_content(); ?>
								<a class="btn" href="<?php echo get_permalink(721); ?>">Apply Now</a>
							</div>
							
						</div>
	        <?php $i = $i + 150; endwhile; ?>
				</div>

			</div>
		</section>
	<?php endif;wp_reset_postdata();
	