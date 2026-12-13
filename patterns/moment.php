<?php
/**
 * Title: Timeline moment
 * Slug: mister-family/moment
 * Categories: mister-family
 * Description: One moment on the month-by-month timeline: date, title, a sentence or two, and a photo stack. Put it inside a "Month by month" timeline. Add more photos to the gallery to make a stack; visitors tap to see them all.
 */
?>
<!-- wp:group {"className":"mf-moment","layout":{"type":"default"}} -->
<div class="wp-block-group mf-moment"><!-- wp:group {"className":"mf-moment-text","layout":{"type":"default"}} -->
<div class="wp-block-group mf-moment-text"><!-- wp:paragraph {"className":"mf-date"} -->
<p class="mf-date">Month Day</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">What happened</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>A sentence or two about it.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:gallery {"linkTo":"none","className":"mf-stack"} -->
<figure class="wp-block-gallery has-nested-images columns-default is-cropped mf-stack"></figure>
<!-- /wp:gallery --></div>
<!-- /wp:group -->
