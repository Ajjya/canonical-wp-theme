<?php
/**
 * Title: List of posts, 3 columns
 * Slug: awesomegroup/template-query-loop-3
 * Categories: featured, query
 * Block Types: core/query
 * Keywords: news, main
 * Viewport width: 1300
 * Description: News section on the main page.
 *
 * @package    awesomegroup
 * @since      awesomegroup 1.0
 */
?>

<!-- wp:group {"className":"sections_news","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"","wideSize":""}} -->
<div class="wp-block-group sections_news" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:query {"queryId":11,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false},"metadata":{"categories":["posts"],"patternName":"core/query-grid-posts","name":"Grid"},"layout":{"type":"constrained","contentSize":"","wideSize":""}} -->
<div class="wp-block-query"><!-- wp:columns {"verticalAlignment":"center","className":"is-not-stacked-on-mobile","style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|50"},"blockGap":{"left":"0"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center is-not-stacked-on-mobile" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--50)"><!-- wp:column {"verticalAlignment":"center","width":"70%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:70%"><!-- wp:heading {"style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-font-4"}}},"typography":{"fontStyle":"normal","fontWeight":"500"}},"textColor":"accent-font-4"} -->
<h2 class="wp-block-heading has-accent-font-4-color has-text-color has-link-color" style="font-style:normal;font-weight:500">News and Insights</h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"align":"right"} -->
<p class="has-text-align-right"><a href="https://test.com/awesome_group/news-and-insights/" data-type="page" data-id="139">View More</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:post-template {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":null}} -->
<!-- wp:group {"style":{"spacing":{"padding":{"top":"0","right":"0","bottom":"0","left":"0"}}},"layout":{"inherit":false}} -->
<div class="wp-block-group" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:post-featured-image /-->

<!-- wp:group {"className":"blog-bottom-row","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group blog-bottom-row">
    
    <!-- wp:post-date {"format":"M Y","isLink":false,"style":{"typography":{"fontStyle":"normal","fontWeight":"500"}}} /-->
    
    <!-- wp:post-terms {"term":"post_tag"} /-->
    
</div>
<!-- /wp:group -->

<!-- wp:post-title {"level":5,"style":{"typography":{"fontStyle":"normal","fontWeight":"500"},"elements":{"link":{"color":{"text":"var:preset|color|alter-font"}}}},"textColor":"alter-font"} /-->

<!-- wp:read-more {"content":"Read More","style":{"elements":{"link":{"color":{"text":"var:preset|color|alter-font"}}}},"textColor":"alter-font"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->