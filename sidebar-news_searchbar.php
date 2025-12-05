<div class="search_panel">
  <form role="search" method="get" id="searchform" class="searchform" action="">
    <div class="search_form_main">
      <h2 class="search_form_left"><?php echo get_the_title(139); ?></h2>
      <div class="search_form_right">
        <?php $cats = get_categories(array('fields'=>'names')); ?>
        <?php $tags = get_tags(array('fields' => 'names')); ?>

        <div class="custom-select" id="filterSelect">
          <button class="select-button btn">
            <span class="selected-value"><?php _e( 'Filter By Type', 'awesomegroup' ); ?></span>
            <span class="arrow"></span>
          </button>
          <div class="select-dropdown-wrap">
            <ul class="select-dropdown" id="filter_options">
              <?php foreach($cats as $cat): 
              $s_cat = sanitize_title($cat); ?>
              <li role="option" class="filter_options">
                <input type="radio" id="<?php echo $s_cat; ?>" name="news_cat" value="<?php echo $s_cat; ?>"/>
                <label for="<?php echo $s_cat; ?>"><?php echo $cat; ?></label>
              </li>
              <?php endforeach; ?> 
            </ul> 
          </div>
        </div>

        <div class="custom-select" id="filterSelect-tags">
          <button class="select-button btn">
            <span class="selected-value"><?php _e( 'Filter By Newsroom', 'awesomegroup' ); ?></span>
            <span class="arrow"></span>
          </button>
          <div class="select-dropdown-wrap">  
            <div class="newsrooms-wrap">            
                <?php
                $args = array(
                  'theme_location' => '',
                  'menu' => 'newsrooms',
                  'container' => '',
                  'container_class' => '',
                  'container_id' => '',
                  'menu_class' => 'menu_head_top',
                  'menu_id' => '',
                  'echo' => true,
                  'fallback_cb' => 'wp_page_menu',
                  'before' => '',
                  'after' => '',
                  'link_before' => '',
                  'link_after' => '',
                  'items_wrap' => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                  'depth' => 0,
                  'walker' => ''
                );
                wp_nav_menu($args);
                ?>
            </div>
          </div>
        </div>
      </div> <!-- search_form_right END -->          
    </div>

    <div class="search_form_bottom-wrap">
      <?php
        if ( is_tag() ){
          $tag = get_queried_object();
          $name = $tag->name;
          echo '<a href="' . get_permalink(139) . '" class="tag-option-button">' . $name . '</a>';
        }
      ?>
      <ul class="search_form_bottom"></ul>
    </div>
  </form>
</div>