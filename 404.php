<?php
declare(strict_types=1);

if (!defined('ABSPATH')) {
  exit;
}

get_header();

?>

<section class="single_wrap has-global-padding">
  <div class="wrapper">
    <div class="has-xx-large-font-size has-accent-2-color has-text-color">404</div>
    <div class="single_content_wrap">

        <div class="has-x-large-font-size has-accent-1-color has-text-color"><p>Page not found</p></div>
        <div class="has-medium-font-size">
          <p>We are sorry, the page you requested can not be found.<br>Please, go back to the <a class="more_info_link" href="<?php echo home_url(); ?>"> Homepage </a></p> 
        </div>
    
    </div>
  </div> 
</section>

<?php
get_footer();