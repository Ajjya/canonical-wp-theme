<?php 
$terms = get_terms( array(
    'taxonomy'   => 'team_type',
    'hide_empty' => true,
    'order'      => 'DESC'
) );
if(!empty($terms )): ?>
  <section class="has-global-padding team_section">
    <div class="wrapper">
      <?php foreach ($terms as $term): ?>
        <h2><?php echo  $term->name; ?></h2>
        <div class="term_desc"><?php echo term_description($term); ?></div>
        <?php 
        $args = array(
          'post_type' => 'team',
          'order' => 'ASC',
          'orderby' => 'menu_order',
          'posts_per_page' => -1,
          'tax_query' => array(
            array(
            'taxonomy' => 'team_type',
            'field' => 'slug',
            'terms' => $term->slug,
            ),
          ),
        );
        $people = get_posts( $args );
        $odd = array();
        $even = array();
        foreach ($people as $k => $v) {
            if ($k % 2 == 0) {
                $even[] = $v;
            }
            else {
                $odd[] = $v;
            }
        }
        ?>
        <div class="team-columns" id="<?php echo $term->slug ?>Type">
          <div class="team-column team-column-1">
            <?php foreach($even as $item1){ ?>
              <div class="team-group">
                <?php 
                $thumb_id =  get_post_thumbnail_id($item1->ID);
                $srcset = ($thumb_id ) ? wp_get_attachment_image_srcset($thumb_id) : false; 
                $position = get_post_meta($item1->ID, 'position', true);?>
                <div class="team_photo"
                  <?php if($srcset){ ?> 
                    data-img-sizes="<?php echo $srcset;?>" 
                  <?php }?>
                ></div>
                <div class="team_item_bottom">
                  <h4><?php echo $item1->post_title;  ?></h4>
                  <div class="position"><?php echo  $position;?></div>
                  <?php if($item1->post_content):  ?>
                    <div class="hide_content_text team_item_content">
                      <a class="showMoreContent" href="#"> </a>
                      <div class="team_text"><?php echo $item1->post_content;  ?></div>
                    </div>
                  <?php endif; ?>
                </div>
              </div>
            <?php } ?>   
          </div>
          <div class="team-column team-column-2">
             <?php foreach($odd as $item2){ ?>
              <div class="team-group">
                <?php 
                $thumb_id =  get_post_thumbnail_id($item2->ID);
                $srcset = ($thumb_id ) ? wp_get_attachment_image_srcset($thumb_id) : false; 
                $position = get_post_meta($item2->ID, 'position', true);?>
                <div class="team_photo"
                  <?php if($srcset){ ?> 
                    data-img-sizes="<?php echo $srcset;?>" 
                  <?php }?>
                ></div>
                <div class="team_item_bottom">
                  <h4><?php echo $item2->post_title;  ?></h4>
                  <div class="position"><?php echo  $position;?></div>
                  <?php if($item2->post_content):  ?>
                    <div class="hide_content_text team_item_content">
                      <a class="showMoreContent" href="#"></a>
                      <div class="team_text"><?php echo $item2->post_content;  ?></div>
                    </div>
                  <?php endif; ?>
                </div>
              </div>
            <?php } ?>   
          </div>
        </div>


      <?php endforeach; ?>
    </div>
  </section>
<?php endif;