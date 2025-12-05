<?php 

$footer_logo_image = home_url() . get_option('main_logo_image') ?? '';
$footer_descr = get_option('footer_descr');
$footer_copy = get_option('footer_copy');
$ln = get_option('linkedin_link');
?>

<footer class="contrast_2_bg">
	<div class="main_foot_wrapper">
		<div class="has-global-padding">
			<div class="wrapper">
				<div class="main_foot">
					<div class="foot_col foot_info">
						<a class="logo_head" data-aos="fade-right" data-aos-duration="500" href="<?php echo home_url(); ?>"><img
			            src="<?php echo $footer_logo_image ?>" alt="logo"></a>
			  		<div class="footer_desc"><?php echo $footer_descr; ?></div>
					</div>
					<div class="foot_col foot_nav">
						<div class="foot_title">Navigation</div>
						<?php
							$args = array(
								'menu'            => 'footer-nav',
								'echo'            => true,
								'fallback_cb'     => 'wp_page_menu',
								'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>',
								'depth'           => 0
							);
							wp_nav_menu( $args );
			      ?>
			    </div>
			    <div class="foot_col foot_legal">
			    	<div class="foot_title">Legal</div>
						<?php
						$args = array(
							'menu'            => 'legal-menu',
							'echo'            => true,
							'fallback_cb'     => '',
							'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>',
							'depth'           => 0
						);
						wp_nav_menu( $args );
			      ?>
			    </div>
			    <div class="foot_col foot_contact">
						<div class="foot_title">Contact us</div>
			      <div class="contact_info" >
			      	<p>33 Creechurch Lane,<br>London EC3A 5EB,<br>United Kingdom</p>
							<a class="contact_tel" href="tel:+44 (0)20 4559 1580">+44 (0)20 4559 1580</a>
							<a class="contact_email" href="mailto:info@awesomegroup.com">info@awesomegroup.com</a>
							<div class="contact_social">
								<a class="contact_ln" target="_blank" href="<?php echo $ln;?>"></a>
							</div>
			      </div>
			    </div>
			  </div>
		  </div>
		</div>
	</div>
	<div class="allrights">
		<div class="has-global-padding">
			<div class="wrapper">
				<div>
					© <?php echo $footer_copy; ?> <?php echo date('Y'); ?> 
				</div>
			</div>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>