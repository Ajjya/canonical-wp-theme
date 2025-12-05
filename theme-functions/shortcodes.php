<?php


function shortcode_team_members($atts)
{
  $atts = shortcode_atts([
    'terms' => '',               // comma-separated term slugs
    'hide_empty' => 'true',      // 'true'|'false'
  ], $atts, 'team_members');

  // Parse & sanitize requested slugs
  $requested_slugs = array_filter(array_map('sanitize_title', array_map('trim', explode(',', $atts['terms']))));
  $hide_empty = filter_var($atts['hide_empty'], FILTER_VALIDATE_BOOL);

  // If no terms provided, do nothing (you asked for 1 or 2 only)
  if (empty($requested_slugs)) {
    return '';
  }

  // Fetch only requested terms
  $terms = get_terms([
    'taxonomy'   => 'team_type',
    'slug'       => $requested_slugs,
    'hide_empty' => $hide_empty,
  ]);

  if (is_wp_error($terms) || empty($terms)) {
    return '';
  }

  // Reorder terms to match input order
  $terms_by_slug = [];
  foreach ($terms as $t) {
    $terms_by_slug[$t->slug] = $t;
  }
  $ordered_terms = [];
  foreach ($requested_slugs as $slug) {
    if (isset($terms_by_slug[$slug])) {
      $ordered_terms[] = $terms_by_slug[$slug];
    }
  }

  ob_start(); ?>

  <section class="has-global-padding team_section">
    <div class="wrapper">
      <?php foreach ($ordered_terms as $term): ?>
        <h2><?php echo esc_html($term->name); ?></h2>
        <div class="term_desc"><?php echo wp_kses_post(term_description($term)); ?></div>

        <?php
        // Query all team posts in this term
        $people = get_posts([
          'post_type'      => 'team',
          'posts_per_page' => -1,
          'tax_query'      => [[
            'taxonomy' => 'team_type',
            'field'    => 'slug',
            'terms'    => $term->slug,
          ]],
          // adjust ordering as needed for your CPT
          'orderby'        => ['menu_order' => 'ASC', 'title' => 'ASC'],
          'order'          => 'ASC',
        ]);

        // Split into two columns (even/odd index)
        $even = $odd = [];
        foreach ($people as $k => $p) {
          ($k % 2 === 0) ? $even[] = $p : $odd[] = $p;
        }
        ?>

        <div class="team-columns">
          <div class="team-column team-column-1">
            <?php foreach ($even as $item1): ?>
              <div class="team-group">
                <?php
                $thumb_id = get_post_thumbnail_id($item1->ID);
                $srcset   = $thumb_id ? wp_get_attachment_image_srcset($thumb_id) : false;
                $position = get_post_meta($item1->ID, 'position', true);
                ?>
                <div class="team_photo"
                  <?php if ($srcset): ?>
                  data-img-sizes="<?php echo esc_attr($srcset); ?>"
                  <?php endif; ?>></div>
                <div class="team_item_bottom">
                  <h4><?php echo esc_html(get_the_title($item1)); ?></h4>
                  <?php if (!empty($position)): ?>
                    <div class="position"><?php echo esc_html($position); ?></div>
                  <?php endif; ?>
                  <?php if (!empty($item1->post_content)): ?>
                    <div class="hide_content_text team_item_content">
                      <a class="showMoreContent" href="#"></a>
                      <div class="team_text"><?php echo wp_kses_post($item1->post_content); ?></div>
                    </div>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>

          <div class="team-column team-column-2">
            <?php foreach ($odd as $item2): ?>
              <div class="team-group">
                <?php
                $thumb_id = get_post_thumbnail_id($item2->ID);
                $srcset   = $thumb_id ? wp_get_attachment_image_srcset($thumb_id) : false;
                $position = get_post_meta($item2->ID, 'position', true);
                ?>
                <div class="team_photo"
                  <?php if ($srcset): ?>
                  data-img-sizes="<?php echo esc_attr($srcset); ?>"
                  <?php endif; ?>></div>
                <div class="team_item_bottom">
                  <h4><?php echo esc_html(get_the_title($item2)); ?></h4>
                  <?php if (!empty($position)): ?>
                    <div class="position"><?php echo esc_html($position); ?></div>
                  <?php endif; ?>
                  <?php if (!empty($item2->post_content)): ?>
                    <div class="hide_content_text team_item_content">
                      <a class="showMoreContent" href="#"></a>
                      <div class="team_text"><?php echo wp_kses_post($item2->post_content); ?></div>
                    </div>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>

      <?php get_sidebar('our-people-text'); ?>
    </div>
  </section>

<?php
  return ob_get_clean();
}
add_shortcode('team_members', 'shortcode_team_members');

/**
 * Shortcode: [team_members_4_in_row terms="our-retakaful-team,other-experts-in-the-awesome-group"]
 */
function shortcode_team_members_4_in_row($atts)
{
  $atts = shortcode_atts([
    'terms'      => '',      // comma-separated team_type slugs
    'hide_empty' => 'true',
    'show_terms' => 'true',
  ], $atts, 'team_members_4_in_row');

  $requested_slugs = array_filter(array_map('sanitize_title', array_map('trim', explode(',', $atts['terms']))));
  $hide_empty = filter_var($atts['hide_empty'], FILTER_VALIDATE_BOOLEAN);
  $show_terms = filter_var($atts['show_terms'], FILTER_VALIDATE_BOOLEAN);

  if (empty($requested_slugs)) return '';

  // fetch terms
  $terms = get_terms([
    'taxonomy'   => 'team_type',
    'slug'       => $requested_slugs,
    'hide_empty' => $hide_empty,
  ]);
  if (is_wp_error($terms) || empty($terms)) return '';

  // keep order of slugs
  $map = [];
  foreach ($terms as $t) $map[$t->slug] = $t;
  $ordered_terms = [];
  foreach ($requested_slugs as $slug) if (isset($map[$slug])) $ordered_terms[] = $map[$slug];

  ob_start(); ?>
  <section class="team-masonry-section">
    <div class="team-masonry-wrapper">
      <?php foreach ($ordered_terms as $term): ?>
        <?php if ($show_terms): ?>
           <h2 class="team-term-title"><?php echo esc_html($term->name); ?></h2> 
          <?php
          $desc = term_description($term);
          if (!empty($desc)): ?>
            <div class="team-term-desc"><?php echo wp_kses_post($desc); ?></div>
          <?php endif;
          ?>
        <?php endif;
        ?>

        <?php
        $people = get_posts([
          'post_type'      => 'team',
          'posts_per_page' => -1,
          'tax_query'      => [[
            'taxonomy' => 'team_type',
            'field'    => 'slug',
            'terms'    => $term->slug,
          ]],
          'orderby'        => ['menu_order' => 'ASC', 'title' => 'ASC'],
          'order'          => 'ASC',
        ]);
        if (!$people) continue;
        ?>

        <div class="team-masonry-grid">
          <?php foreach ($people as $p): ?>
            <?php
            $thumb_id = get_post_thumbnail_id($p->ID);
            $img_url  = $thumb_id ? wp_get_attachment_image_url($thumb_id, 'full') : '';
            $position = get_post_meta($p->ID, 'position', true);
            $email = get_post_meta($p->ID, 'team_emailto', true);

            $lnkdn = get_post_meta($p->ID, 'team_lnkdn', true);
            $content  = apply_filters('the_content', $p->post_content);
            $has_body = (strlen(trim(wp_strip_all_tags($content))) > 0);
            $panel_id = 'acc-' . $p->ID;
            ?>
            <article class="team-card masonry-item" itemscope itemtype="https://schema.org/Person">
              <?php if ($img_url): ?>
                <div class="team-card-media" style="background-image:url('<?php echo esc_url($img_url); ?>');"></div>
              <?php endif; ?>
              <div class="team-card-title">
                <div class="team-content-top">
                  <div class="team-name" itemprop="name"><?php echo esc_html(get_the_title($p)); ?></div>
                  <?php if ($lnkdn): ?>
                    <div class="team-lnkdn" itemprop="lnkdn"><a href="<?php echo ($lnkdn); ?>"></a></div>
                  <?php endif; ?>
                </div>
                <?php if ($position): ?>
                  <div class="team-position" itemprop="position"><?php echo esc_html($position); ?></div>
                <?php endif; ?>
              </div>
              <div class="team-content-top">
                <button class="team-card-head accordion-toggle btn" aria-expanded="false" aria-controls="<?php echo esc_attr($panel_id); ?>">
                  View Bio
                </button>
                <?php if ($email): ?>
                  <a href="mailto:<?php echo $email; ?>" class="btn team-email">Send an Email</a>
                <?php endif; ?>
              </div>
              <?php if ($has_body): ?>
                <div class="team-card-body accordion-panel" id="<?php echo esc_attr($panel_id); ?>" aria-hidden="true">
                  <div class="team-card-body-inner">
                    <div class="team-text" itemprop="description"><?php echo wp_kses_post($content); ?></div>
                  </div>
                </div>
              <?php endif; ?>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
<?php
  return ob_get_clean();
}
add_shortcode('team_members_4_in_row', 'shortcode_team_members_4_in_row');
