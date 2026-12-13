<?php
/**
 * Title: Kid's favorites card
 * Slug: mister-family/kid-card
 * Categories: mister-family
 * Description: One kid's card: photo, name, age, and question/answer pairs. Duplicate a question/answer pair to add more.
 */
?>
<!-- wp:group {"className":"mf-fav","layout":{"type":"default"}} -->
<div class="wp-block-group mf-fav"><!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"large","className":"mf-fav-photo","lightbox":{"enabled":false}} -->
<figure class="wp-block-image size-large mf-fav-photo"><img alt="" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"mf-fav-head","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group mf-fav-head"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Name</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mf-age"} -->
<p class="mf-age">age 0</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"mf-q"} -->
<p class="mf-q">Favorite food</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mf-a"} -->
<p class="mf-a">Answer in their own words</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
