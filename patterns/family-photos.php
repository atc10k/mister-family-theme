<?php
/**
 * Title: Family photos gallery
 * Slug: mister-family/family-photos
 * Categories: mister-family, gallery
 * Description: A big gallery of the year's family photos. Drag photos onto the gallery to add them.
 */
?>
<!-- wp:group {"align":"full","className":"mf-photos-wrap","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull mf-photos-wrap" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Family Photos</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","className":"mf-lede"} -->
<p class="has-text-align-center mf-lede">Our family photos this year.</p>
<!-- /wp:paragraph -->

<!-- wp:gallery {"columns":3,"linkTo":"none","className":"mf-photos"} -->
<figure class="wp-block-gallery has-nested-images columns-3 is-cropped mf-photos"></figure>
<!-- /wp:gallery --></div>
<!-- /wp:group -->
